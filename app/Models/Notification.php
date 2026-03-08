<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use \App\Traits\Auditable;

    protected $fillable = ['type', 'title', 'message', 'icon', 'link', 'user_id', 'student_id', 'guardian_id', 'is_read', 'is_global'];
    protected $casts = ['is_read' => 'boolean', 'is_global' => 'boolean'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function guardian()
    {
        return $this->belongsTo(Guardian::class);
    }

    // Helper: send notification
    public static function send($title, $message = null, $userId = null, $type = 'info', $link = null, $icon = 'bi-bell', $studentId = null, $guardianId = null)
    {
        return self::create([
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'icon' => $icon,
            'link' => $link,
            'user_id' => $userId,
            'student_id' => $studentId,
            'guardian_id' => $guardianId,
            'is_global' => $userId === null && $studentId === null && $guardianId === null,
        ]);
    }

    // Get unread for user (own + global)
    public static function forUser($userId)
    {
        return self::where(function ($q) use ($userId) {
            $q->where('user_id', $userId)->orWhere('is_global', true);
        })->where('is_read', false)->latest()->take(20)->get();
    }

    // Get unread for Student
    public static function forStudent($studentId)
    {
        return self::where(function ($q) use ($studentId) {
            $q->where('student_id', $studentId)->orWhere('is_global', true);
        })->where('is_read', false)->latest()->take(20)->get();
    }

    // Get unread for Guardian
    public static function forGuardian($guardianId)
    {
        return self::where(function ($q) use ($guardianId) {
            $q->where('guardian_id', $guardianId)->orWhere('is_global', true);
        })->where('is_read', false)->latest()->take(20)->get();
    }
}
