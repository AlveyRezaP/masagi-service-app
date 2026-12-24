<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Device;
use App\Models\Role;
use App\Models\ServiceLog;
use App\Models\ServiceOrder;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasagiCoreTest extends TestCase
{
    use RefreshDatabase;

    private int $counter = 0;

    private function makeUser(string $roleName): User
    {
        $this->counter++;
        $role = Role::firstOrCreate(
            ['name' => $roleName],
            ['label' => ucwords(str_replace('_', ' ', $roleName))]
        );

        return User::create([
            'role_id' => $role->id,
            'name' => 'Pengguna '.$this->counter,
            'email' => 'pengguna'.$this->counter.'@masagi.test',
            'password' => 'password',
            'is_active' => true,
        ]);
    }

    private function makeOrder(array $overrides = []): ServiceOrder
    {
        $this->counter++;
        $customer = Customer::create([
            'customer_type' => 'biasa',
            'name' => 'Customer '.$this->counter,
            'phone' => '0812345678'.$this->counter,
        ]);
        $device = Device::create([
            'customer_id' => $customer->id,
            'device_type' => 'laptop',
            'brand' => 'ASUS',
            'model' => 'ROG',
        ]);

        return ServiceOrder::create(array_merge([
            'receipt_code' => 'MC-LTP-12-2026-'.str_pad((string) $this->counter, 3, '0', STR_PAD_LEFT),
            'customer_id' => $customer->id,
            'device_id' => $device->id,
            'service_type' => 'pemeriksaan',
            'service_location' => 'toko',
            'complaint' => 'Perangkat tidak menyala.',
            'status' => ServiceOrder::STATUS_PEMERIKSAAN,
            'approval_status' => 'belum_perlu',
            'estimated_cost' => 300000,
            'service_fee' => 0,
            'sparepart_cost' => 0,
            'total_cost' => 0,
            'payment_status' => 'belum_bayar',
            'amount_paid' => 0,
            'received_at' => now(),
        ], $overrides));
    }

    public function test_root_redirects_to_tracking_and_guest_cannot_open_dashboard(): void
    {
        $this->get('/')->assertRedirect(route('tracking.index'));
        $this->get('/dashboard')->assertRedirect(route('login'));
    }

    public function test_role_restrictions_are_enforced(): void
    {
        $advisor = $this->makeUser('service_advisor');
        $technician = $this->makeUser('teknisi');

        $this->actingAs($advisor)->get(route('users.index'))->assertRedirect(route('dashboard'));
        $this->actingAs($technician)->get(route('service-orders.index'))->assertRedirect(route('technician.service-orders.index'));
    }

    public function test_tracking_requires_correct_phone_and_hides_internal_logs(): void
    {
        $order = $this->makeOrder([
            'status' => ServiceOrder::STATUS_MENUNGGU_PERSETUJUAN,
        ]);
        ServiceLog::create([
            'service_order_id' => $order->id,
            'actor_type' => 'internal',
            'old_status' => $order->status,
            'new_status' => $order->status,
            'title' => 'Catatan rahasia internal',
            'description' => 'Tidak boleh tampil ke customer.',
            'is_customer_visible' => false,
        ]);

        $this->post(route('tracking.search'), [
            'receipt_code' => $order->receipt_code,
            'phone' => '089999999999',
        ])->assertSessionHasErrors('receipt_code');

        $this->post(route('tracking.search'), [
            'receipt_code' => $order->receipt_code,
            'phone' => $order->customer->phone,
        ])->assertOk()
            ->assertSee($order->receipt_code)
            ->assertSee('300.000')
            ->assertDontSee('Catatan rahasia internal');
    }

    public function test_status_transition_and_approval_status_are_synchronized(): void
    {
        $advisor = $this->makeUser('service_advisor');
        $order = $this->makeOrder();

        $this->actingAs($advisor)->patch(route('service-orders.update-status', $order), [
            'status' => ServiceOrder::STATUS_SELESAI,
            'log_title' => 'Lompat status',
        ])->assertSessionHasErrors('status');
        $this->assertSame(ServiceOrder::STATUS_PEMERIKSAAN, $order->fresh()->status);

        $this->actingAs($advisor)->patch(route('service-orders.update-status', $order), [
            'status' => ServiceOrder::STATUS_MENUNGGU_PERSETUJUAN,
            'log_title' => 'Menunggu persetujuan',
        ])->assertSessionHasNoErrors();

        $order->refresh();
        $this->assertSame(ServiceOrder::STATUS_MENUNGGU_PERSETUJUAN, $order->status);
        $this->assertSame('menunggu', $order->approval_status);
    }

    public function test_payment_must_equal_total_cost(): void
    {
        $advisor = $this->makeUser('service_advisor');
        $order = $this->makeOrder([
            'status' => ServiceOrder::STATUS_SIAP_DIAMBIL,
            'service_fee' => 300000,
            'total_cost' => 300000,
        ]);

        $this->actingAs($advisor)->patch(route('service-orders.update-payment', $order), [
            'payment_status' => 'lunas',
            'payment_method' => 'transfer',
            'amount_paid' => 299999,
            'paid_at' => now()->subMinute()->format('Y-m-d H:i:s'),
        ])->assertSessionHasErrors('amount_paid');

        $this->actingAs($advisor)->patch(route('service-orders.update-payment', $order), [
            'payment_status' => 'lunas',
            'payment_method' => 'transfer',
            'amount_paid' => 300000,
            'paid_at' => now()->subMinute()->format('Y-m-d H:i:s'),
        ])->assertSessionHasNoErrors();

        $this->assertSame('lunas', $order->fresh()->payment_status);
        $this->assertEquals(300000, (float) $order->fresh()->amount_paid);
    }
    public function test_cost_change_after_payment_resets_payment_status(): void
    {
        $order = $this->makeOrder([
            'status' => ServiceOrder::STATUS_SIAP_DIAMBIL,
            'service_fee' => 300000,
            'total_cost' => 300000,
            'payment_status' => 'lunas',
            'payment_method' => 'transfer',
            'amount_paid' => 300000,
            'paid_at' => now()->subMinute(),
        ]);

        $order->update([
            'service_fee' => 310000,
            'total_cost' => 310000,
        ]);
        $order->refresh();

        $this->assertSame('belum_bayar', $order->payment_status);
        $this->assertEquals(0, (float) $order->amount_paid);
        $this->assertNull($order->payment_method);
        $this->assertNull($order->paid_at);
        $this->assertDatabaseHas('service_logs', [
            'service_order_id' => $order->id,
            'title' => 'Pembayaran dikembalikan ke Belum Bayar',
            'is_customer_visible' => false,
        ]);
    }

    public function test_completed_status_correction_requires_admin_and_reason(): void
    {
        $admin = $this->makeUser('super_admin');
        $advisor = $this->makeUser('service_advisor');
        $order = $this->makeOrder([
            'status' => ServiceOrder::STATUS_SELESAI,
            'picked_up_at' => now(),
        ]);

        $this->actingAs($advisor)->patch(route('service-orders.update-status', $order), [
            'status' => ServiceOrder::STATUS_SIAP_DIAMBIL,
            'log_title' => 'Koreksi status',
            'log_description' => 'Salah klik selesai.',
        ])->assertSessionHasErrors('status');

        $this->actingAs($admin)->patch(route('service-orders.update-status', $order), [
            'status' => ServiceOrder::STATUS_SIAP_DIAMBIL,
            'log_title' => 'Koreksi status',
        ])->assertSessionHasErrors('log_description');

        $this->actingAs($admin)->patch(route('service-orders.update-status', $order), [
            'status' => ServiceOrder::STATUS_SIAP_DIAMBIL,
            'log_title' => 'Koreksi status',
            'log_description' => 'Salah klik selesai.',
        ])->assertSessionHasNoErrors();

        $order->refresh();
        $this->assertSame(ServiceOrder::STATUS_SIAP_DIAMBIL, $order->status);
        $this->assertNull($order->picked_up_at);
    }

    public function test_report_revenue_uses_paid_amount_only(): void
    {
        $admin = $this->makeUser('super_admin');
        $this->makeOrder([
            'status' => ServiceOrder::STATUS_SELESAI,
            'service_fee' => 300000,
            'total_cost' => 300000,
            'payment_status' => 'lunas',
            'payment_method' => 'transfer',
            'amount_paid' => 300000,
            'paid_at' => now(),
        ]);
        $this->makeOrder([
            'status' => ServiceOrder::STATUS_SELESAI,
            'service_fee' => 600000,
            'total_cost' => 600000,
        ]);

        $this->actingAs($admin)
            ->get(route('reports.service-orders'))
            ->assertOk()
            ->assertSee('900.000')
            ->assertSee('300.000')
            ->assertSee('600.000');
    }

    public function test_customer_phone_is_normalized_and_validated(): void
    {
        $advisor = $this->makeUser('service_advisor');

        $this->actingAs($advisor)->post(route('customers.store'), [
            'customer_type' => 'biasa',
            'name' => 'Nomor Salah',
            'phone' => 'abc',
        ])->assertSessionHasErrors('phone');

        $this->actingAs($advisor)->post(route('customers.store'), [
            'customer_type' => 'biasa',
            'name' => 'Nomor Benar',
            'phone' => '+62 812-3456-7890',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('customers', [
            'name' => 'Nomor Benar',
            'phone' => '081234567890',
        ]);
    }
    public function test_duplicate_customer_email_and_device_serial_are_rejected(): void
    {
        $advisor = $this->makeUser('service_advisor');
        $customer = Customer::create([
            'customer_type' => 'biasa',
            'name' => 'Pelanggan Duplikat',
            'phone' => '081234567891',
            'email' => 'duplikat@masagi.test',
        ]);
        Device::create([
            'customer_id' => $customer->id,
            'device_type' => 'laptop',
            'serial_number' => 'SN-DUPLIKAT-1',
        ]);

        $this->actingAs($advisor)->post(route('customers.store'), [
            'customer_type' => 'biasa',
            'name' => 'pelanggan duplikat',
            'phone' => '+62 812-3456-7891',
        ])->assertSessionHasErrors('phone');

        $this->actingAs($advisor)->post(route('customers.store'), [
            'customer_type' => 'biasa',
            'name' => 'Nama Berbeda',
            'phone' => '081234567892',
            'email' => 'duplikat@masagi.test',
        ])->assertSessionHasErrors('email');

        $this->actingAs($advisor)->post(route('devices.store'), [
            'customer_id' => $customer->id,
            'device_type' => 'laptop',
            'serial_number' => 'sn-duplikat-1',
        ])->assertSessionHasErrors('serial_number');
    }
    public function test_institution_data_is_required_and_cleared_for_regular_customer(): void
    {
        $advisor = $this->makeUser('service_advisor');

        $this->actingAs($advisor)->post(route('customers.store'), [
            'customer_type' => 'instansi',
            'name' => 'Instansi Tanpa Data',
            'phone' => '081234567893',
        ])->assertSessionHasErrors(['institution_name', 'institution_contact_person']);

        $this->actingAs($advisor)->post(route('customers.store'), [
            'customer_type' => 'biasa',
            'name' => 'Pelanggan Biasa Instansi',
            'phone' => '081234567894',
            'institution_name' => 'Harus Dibersihkan',
            'institution_contact_person' => 'Harus Dibersihkan',
            'institution_phone' => '081234567895',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('customers', [
            'name' => 'Pelanggan Biasa Instansi',
            'institution_name' => null,
            'institution_contact_person' => null,
            'institution_phone' => null,
        ]);
    }
    public function test_cost_values_have_a_maximum_limit(): void
    {
        $advisor = $this->makeUser('service_advisor');
        $order = $this->makeOrder();

        $this->actingAs($advisor)->patch(route('service-orders.update-status', $order), [
            'status' => ServiceOrder::STATUS_PEMERIKSAAN,
            'service_fee' => 1000000000,
            'log_title' => 'Biaya terlalu besar',
        ])->assertSessionHasErrors('service_fee');
    }
    public function test_whatsapp_url_uses_indonesian_country_code(): void
    {
        $order = $this->makeOrder([
            'status' => ServiceOrder::STATUS_SIAP_DIAMBIL,
        ]);
        $order->load('customer');

        $url = $order->whatsappUrl();

        $this->assertNotNull($url);
        $this->assertStringStartsWith('https://wa.me/62812345678', $url);
        $this->assertStringContainsString(rawurlencode($order->receipt_code), $url);
    }
    public function test_report_filters_are_validated_and_paginated(): void
    {
        $admin = $this->makeUser('super_admin');
        $this->actingAs($admin)->get(route('reports.service-orders', [
            'date_from' => '2026-12-25', 'date_to' => '2026-12-24',
        ]))->assertSessionHasErrors('date_to');
        $this->actingAs($admin)->get(route('reports.service-orders', [
            'payment_status' => 'sebagian',
        ]))->assertSessionHasErrors('payment_status');
            foreach (range(1, 11) as $i) {
            $this->makeOrder(['payment_status' => 'lunas']);
        }
        $response = $this->actingAs($admin)->get(route('reports.service-orders', [
            'payment_status' => 'lunas',
        ]));
        $response->assertOk();
        $orders = $response->viewData('serviceOrders');
        $this->assertSame(10, $orders->count());
        $this->assertSame(11, $orders->total());    }
    public function test_report_export_is_real_csv(): void
    {
        $admin = $this->makeUser('super_admin');
        $order = $this->makeOrder(['payment_status' => 'lunas']);
        $response = $this->actingAs($admin)->get(route('reports.service-orders.export-csv'));
        $response->assertOk();
        $this->assertStringContainsString('text/csv', $response->headers->get('Content-Type'));
        $this->assertStringContainsString('.csv', $response->headers->get('Content-Disposition'));
        $response->assertSee('"Kode Resi";Pelanggan', false);
        $response->assertSee($order->receipt_code, false);
        $response->assertDontSee('<table', false);
    }
    public function test_customer_and_device_options_are_limited_to_five(): void
    {
        $admin = $this->makeUser('super_admin');
        $orders = collect(range(1, 7))->map(fn () => $this->makeOrder());
        $customers = $this->actingAs($admin)->getJson(route('service-orders.options.customers'))
            ->assertOk()->json();
        $this->assertCount(5, $customers);
        $devices = $this->actingAs($admin)->getJson(route('service-orders.options.devices', [
            'customer_id' => $orders->first()->customer_id,
        ]))->assertOk()->json();
        $this->assertCount(1, $devices);
        $this->assertSame($orders->first()->device_id, $devices[0]['id']);
    }

    public function test_activity_log_records_customer_and_service_order_changes(): void
    {
        $admin = $this->makeUser('super_admin');

        $this->actingAs($admin)->post(route('customers.store'), [
            'customer_type' => 'biasa',
            'name' => 'Pelanggan Audit',
            'phone' => '081234567896',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $admin->id,
            'action' => 'created',
            'subject_type' => 'Customer',
            'subject_label' => 'Pelanggan Audit',
        ]);

        $order = $this->makeOrder();
        $this->actingAs($admin)->delete(route('service-orders.destroy', $order));

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $admin->id,
            'action' => 'deleted',
            'subject_type' => 'ServiceOrder',
            'subject_label' => $order->receipt_code,
        ]);
    }

    public function test_stale_service_order_update_is_rejected(): void
    {
        $admin = $this->makeUser('super_admin');
        $order = $this->makeOrder(['complaint' => 'Keluhan awal']);

        $this->actingAs($admin)->put(route('service-orders.update', $order), [
            'expected_updated_at' => $order->updated_at->timestamp - 60,
            'customer_id' => $order->customer_id,
            'device_id' => $order->device_id,
            'service_type' => $order->service_type,
            'service_location' => $order->service_location,
            'complaint' => 'Keluhan tertimpa',
        ])->assertSessionHas('error');

        $this->assertSame('Keluhan awal', $order->fresh()->complaint);
    }

    public function test_service_order_delete_rules_and_restore(): void
    {
        $admin = $this->makeUser('super_admin');
        $advisor = $this->makeUser('service_advisor');
        $running = $this->makeOrder(['status' => ServiceOrder::STATUS_PERBAIKAN_SERVIS]);
        $early = $this->makeOrder(['status' => ServiceOrder::STATUS_PEMERIKSAAN]);

        $this->actingAs($advisor)->delete(route('service-orders.destroy', $early))->assertSessionHas('error');
        $this->assertNotSoftDeleted($early);

        $this->actingAs($admin)->delete(route('service-orders.destroy', $running))->assertSessionHas('error');
        $this->assertNotSoftDeleted($running);

        $this->actingAs($admin)->delete(route('service-orders.destroy', $early));
        $this->assertSoftDeleted($early);

        $this->actingAs($admin)->post(route('service-orders.restore', $early->id));
        $this->assertNotSoftDeleted($early->fresh());
    }

    public function test_deactivating_technician_requires_and_uses_replacement(): void
    {
        $admin = $this->makeUser('super_admin');
        $technician = $this->makeUser('teknisi');
        $replacement = $this->makeUser('teknisi');
        $order = $this->makeOrder([
            'technician_id' => $technician->id,
            'status' => ServiceOrder::STATUS_PERBAIKAN_SERVIS,
        ]);
        $payload = [
            'role_id' => $technician->role_id,
            'name' => $technician->name,
            'email' => $technician->email,
        ];

        $this->actingAs($admin)->put(route('users.update', $technician), $payload)
            ->assertSessionHas('error');
        $this->assertTrue($technician->fresh()->is_active);

        $this->actingAs($admin)->put(route('users.update', $technician), $payload + [
            'replacement_technician_id' => $replacement->id,
        ])->assertSessionHasNoErrors();

        $this->assertFalse($technician->fresh()->is_active);
        $this->assertSame($replacement->id, $order->fresh()->technician_id);
    }

    public function test_customer_detail_with_device_renders(): void
    {
        $advisor = $this->makeUser('service_advisor');
        $order = $this->makeOrder();

        $this->actingAs($advisor)->get(route('customers.show', $order->customer))->assertOk()->assertSee('Perangkat Pelanggan');
    }
}
