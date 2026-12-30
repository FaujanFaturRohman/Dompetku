<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property Carbon|null $two_factor_confirmed_at
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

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
        ];
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        $initials = Str::initials($this->name, true);

        return Str::length($initials) > 1
            ? Str::substr($initials, 0, 1) . Str::substr($initials, -1)
            : $initials;
    }

    public function categories(): HasMany
    {
        return $this->hasMany(Category::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function createDefaultCategories(): void
    {
        $defaults = [
            ['name' => 'Uang Saku', 'type' => 'income', 'icon' => 'wallet', 'color' => '#0D9488'],
            ['name' => 'Usaha', 'type' => 'income', 'icon' => 'briefcase', 'color' => '#059669'],
            ['name' => 'Makan', 'type' => 'expense', 'icon' => 'utensils', 'color' => '#F43F5E'],
            ['name' => 'Transport', 'type' => 'expense', 'icon' => 'car', 'color' => '#F59E0B'],
            ['name' => 'Kuliah', 'type' => 'expense', 'icon' => 'book', 'color' => '#6366F1'],
            ['name' => 'Lainnya', 'type' => 'expense', 'icon' => 'dots', 'color' => '#64748B'],
        ];

        $this->categories()->createMany($defaults);
    }
}
