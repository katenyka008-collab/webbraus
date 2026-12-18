<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Laravel\Fortify\Contracts\PasskeyUser;
use Laravel\Fortify\PasskeyAuthenticatable;
use Laravel\Fortify\TwoFactorAuthenticatable;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property string $role
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property Carbon|null $two_factor_confirmed_at
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['name', 'email', 'password', 'role'])]
#[Hidden(['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail, PasskeyUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, PasskeyAuthenticatable, TwoFactorAuthenticatable;

    public const ROLE_ADMIN = 'admin';

    public const ROLE_USER = 'user';

    /**
     * Human readable role names shown in the interface.
     *
     * @var array<string, string>
     */
    public const ROLE_LABELS = [
        self::ROLE_ADMIN => 'Адміністратор',
        self::ROLE_USER => 'Користувач',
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
            'password' => 'hashed',
            'two_factor_confirmed_at' => 'datetime',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    /**
     * @return HasMany<Application, $this>
     */
    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    /**
     * @return HasMany<Item, $this>
     */
    public function createdItems(): HasMany
    {
        return $this->hasMany(Item::class, 'created_by');
    }

    public function roleLabel(): string
    {
        return self::ROLE_LABELS[$this->role] ?? self::ROLE_LABELS[self::ROLE_USER];
    }

    /**
     * Capabilities the user has access to in their account.
     *
     * @return array<int, array{title: string, description: string, adminOnly: bool}>
     */
    public function capabilities(): array
    {
        $capabilities = [
            [
                'title' => 'Особистий кабінет',
                'description' => 'Перегляд профілю, ролі та стану акаунта.',
                'adminOnly' => false,
            ],
            [
                'title' => 'Керування профілем',
                'description' => 'Зміна імені та електронної пошти.',
                'adminOnly' => false,
            ],
            [
                'title' => 'Безпека акаунта',
                'description' => 'Зміна пароля, двофакторна автентифікація й парольні ключі.',
                'adminOnly' => false,
            ],
            [
                'title' => 'Налаштування вигляду',
                'description' => 'Світла, темна або системна тема інтерфейсу.',
                'adminOnly' => false,
            ],
        ];

        if ($this->isAdmin()) {
            $capabilities = [
                ...$capabilities,
                [
                    'title' => 'Панель адміністратора',
                    'description' => 'Доступ до статистики та списку всіх користувачів.',
                    'adminOnly' => true,
                ],
                [
                    'title' => 'Керування ролями',
                    'description' => 'Призначення та зняття ролі адміністратора.',
                    'adminOnly' => true,
                ],
                [
                    'title' => 'Керування користувачами',
                    'description' => 'Видалення акаунтів користувачів.',
                    'adminOnly' => true,
                ],
            ];
        }

        return $capabilities;
    }
}
