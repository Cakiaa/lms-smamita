<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Sanctum\HasApiTokens;

/**
 * @property-read string $initials
 * @property-read int    $total_points
 * @property-read string|null $primary_role
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes, HasApiTokens, TwoFactorAuthenticatable;

    // Nama role bawaan (untuk shortcut)
    public const SUPER_ADMIN   = 'super_admin';
    public const ADMIN         = 'admin_akademik';
    public const TEACHER       = 'guru';
    public const STUDENT       = 'siswa';
    public const GUARDIAN      = 'orang_tua';
    public const PROCTOR       = 'pengawas_ujian';

    protected $fillable = [
        'name', 'username', 'email', 'password', 'phone', 'avatar', 'gender',
        'birth_date', 'address', 'nis_nip', 'is_active', 'is_online', 'last_seen_at',
    ];

    protected $hidden = [
        'password', 'remember_token', 'two_factor_secret', 'two_factor_recovery_codes',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'two_factor_confirmed_at' => 'datetime',
            'last_seen_at' => 'datetime',
            'birth_date' => 'date',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'is_online' => 'boolean',
        ];
    }

    /* ===================== RBAC ===================== */

    public function roles()
    {
        return $this->belongsToMany(Role::class);
    }

    public function directPermissions()
    {
        return $this->belongsToMany(Permission::class, 'permission_user');
    }

    public function hasRole(string|array $names): bool
    {
        $names = (array) $names;
        return $this->roles->whereIn('name', $names)->isNotEmpty();
    }

    public function assignRole(string $name): void
    {
        $role = Role::where('name', $name)->first();
        if ($role) $this->roles()->syncWithoutDetaching([$role->id]);
    }

    /** Cek permission: via role ATAU permission langsung. Super admin selalu true. */
    public function hasPermission(string $permission): bool
    {
        if ($this->hasRole(self::SUPER_ADMIN)) {
            return true;
        }
        if ($this->directPermissions->contains('name', $permission)) {
            return true;
        }
        return $this->roles->loadMissing('permissions')
            ->pluck('permissions')->flatten()
            ->contains('name', $permission);
    }

    public function isSuperAdmin(): bool { return $this->hasRole(self::SUPER_ADMIN); }
    public function isTeacher(): bool { return $this->hasRole(self::TEACHER); }
    public function isStudent(): bool { return $this->hasRole(self::STUDENT); }

    /* ===================== Relasi domain ===================== */

    public function enrollments() { return $this->hasMany(Enrollment::class); }
    public function courses() { return $this->belongsToMany(Course::class, 'enrollments')->withPivot('progress', 'status')->withTimestamps(); }
    public function taughtCourses() { return $this->hasMany(Course::class, 'instructor_id'); }
    public function classrooms() { return $this->belongsToMany(Classroom::class, 'classroom_student'); }
    public function children() { return $this->belongsToMany(User::class, 'guardian_student', 'guardian_id', 'student_id'); }
    public function guardians() { return $this->belongsToMany(User::class, 'guardian_student', 'student_id', 'guardian_id'); }
    public function quizAttempts() { return $this->hasMany(QuizAttempt::class); }
    public function submissions() { return $this->hasMany(AssignmentSubmission::class); }
    public function attendances() { return $this->hasMany(Attendance::class); }
    public function badges() { return $this->belongsToMany(Badge::class, 'user_badges')->withPivot('awarded_at'); }
    public function pointLogs() { return $this->hasMany(PointLog::class); }
    public function loginHistories() { return $this->hasMany(LoginHistory::class); }
    public function activityLogs() { return $this->hasMany(ActivityLog::class); }
    public function chatRooms() { return $this->belongsToMany(ChatRoom::class, 'chat_room_user')->withPivot('last_read_at'); }

    /* ===================== Aksesori ===================== */

    public function getInitialsAttribute(): string
    {
        $parts = preg_split('/\s+/', trim($this->name));
        return collect($parts)->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('');
    }

    public function getTotalPointsAttribute(): int
    {
        return (int) $this->pointLogs()->sum('points');
    }

    public function getPrimaryRoleAttribute(): ?string
    {
        return $this->roles->first()?->display_name;
    }
}
