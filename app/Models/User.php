<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

#[Fillable(['name', 'organisation', 'phone', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['password' => 'hashed', 'is_admin' => 'boolean', 'suspended_at' => 'datetime'];
    }

    /**
     * Store every phone number the same way, 0712345678, however it was typed.
     */
    public static function normalisePhone(?string $phone): string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);

        if (str_starts_with($digits, '255') && strlen($digits) === 12) {
            return '0'.substr($digits, 3);
        }

        return strlen($digits) === 9 ? '0'.$digits : $digits;
    }

    /**
     * 0712345678 becomes 255712345678, the form WhatsApp and SMS networks need.
     */
    public static function internationalPhone(?string $phone): string
    {
        $local = self::normalisePhone($phone);

        return str_starts_with($local, '0') ? '255'.substr($local, 1) : $local;
    }

    public static function whatsappLink(?string $phone, string $text = ''): string
    {
        return 'https://wa.me/'.(filled($phone) ? self::internationalPhone($phone) : '').'?text='.rawurlencode($text);
    }

    /** @return HasMany<Booking, $this> */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
