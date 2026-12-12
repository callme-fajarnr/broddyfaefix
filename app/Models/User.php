<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Concerns\LogsActivity;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    use LogsActivity;

    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    public const ACTIVITY_SUBJECT = 'Akun';

    public const ACTIVITY_LABEL = 'email';

    public const SUPERADMIN = 'superadmin';

    public const ADMIN = 'admin';

    /** Label role untuk tampilan. */
    public const ROLES = [
        self::SUPERADMIN => 'Super Admin',
        self::ADMIN => 'Admin',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * Ganti password lalu keluarkan akun ini dari perangkat lain
     * (sesi di database dan cookie "Ingat saya").
     */
    public function changePassword(string $password, ?string $keepSessionId = null): void
    {
        $this->forceFill([
            'password' => $password, // di-hash oleh cast
            'remember_token' => Str::random(60),
        ])->save();

        if (config('session.driver') === 'database') {
            DB::table(config('session.table', 'sessions'))
                ->where('user_id', $this->id)
                ->when($keepSessionId, fn ($query) => $query->where('id', '!=', $keepSessionId))
                ->delete();
        }

        // tautan "lupa password" yang masih beredar ikut dibatalkan
        Password::deleteToken($this);
    }

    public function isSuperadmin(): bool
    {
        return $this->role === self::SUPERADMIN;
    }

    public function roleLabel(): string
    {
        return self::ROLES[$this->role] ?? self::ROLES[self::ADMIN];
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
