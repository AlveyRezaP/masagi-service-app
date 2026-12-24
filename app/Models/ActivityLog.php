<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class ActivityLog extends Model
{
    protected $fillable = ['user_id','action','subject_type','subject_id','subject_label','description'];
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public static function record(string $action, Model $subject, string $label, ?string $description = null): void
    {
        static::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'subject_type' => class_basename($subject),
            'subject_id' => $subject->getKey(),
            'subject_label' => $label,
            'description' => $description,
        ]);
    }
}
