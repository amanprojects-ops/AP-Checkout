<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name', 'mobile', 'role', 'password', 'is_otp', 'otp', 'otp_expiry',
        'whatsapp_alert', 'email_alert', 'email', 'company', 'pin', 'pan',
        'aadhaar', 'location', 'user_token', 'expiry', 'callback_url',
        'bptoken', 'upiid', 'acc_lock', 'acc_ban', 'upi_id',
        'phonepe_connected', 'hdfc_connected', 'paytm_connected',
        'bharatpe_connected', 'googlepay_connected', 'mobikwik_connected',
        'sbi_connected', 'freecharge_connected', 'amazonpay_connected',
        'instance_id', 'instance_secret', 'fixed_navbar', 'fixed_layout',
        'sidebar_layout', 'box_style', 'theme_color', 'telegram_chat_id', 'wallet_balance',
    ];

    protected $hidden = [
        'password', 'remember_token', 'otp', 'pan', 'aadhaar',
    ];

    protected $casts = [
        'otp_expiry'     => 'datetime',
        'expiry'         => 'date',
        'password'       => 'hashed',
        'is_otp'         => 'string',
        'acc_lock'       => 'integer',
        'wallet_balance' => 'decimal:2',
    ];

    // ─── Roles ────────────────────────────────────────────────

    public function isAdmin(): bool
    {
        return $this->role === 'Admin';
    }

    public function isUser(): bool
    {
        return $this->role === 'User';
    }

    public function isMerchant(): bool
    {
        return $this->role === 'Merchant';
    }

    public function getStatusAttribute(): string
    {
        return $this->isAccountBanned() ? 'Banned' : 'Active';
    }

    public function setStatusAttribute($value): void
    {
        $this->attributes['acc_ban'] = strtolower($value) === 'banned' ? 'on' : 'off';
    }

    // ─── Relationships ────────────────────────────────────────

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    public function settlements(): HasMany
    {
        return $this->hasMany(Settlement::class, 'userid');
    }

    // ─── Scopes ───────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('acc_ban', 'off')->where('acc_lock', 0);
    }

    public function scopeAdmins($query)
    {
        return $query->where('role', 'Admin');
    }

    // ─── Helpers ──────────────────────────────────────────────

    public static function generateInstanceId(string|int $prefixOrLength = 16): string
    {
        $prefix = 'I';
        $length = 16;

        if (is_int($prefixOrLength)) {
            $length = $prefixOrLength;
        } elseif (is_string($prefixOrLength) && !empty($prefixOrLength)) {
            $prefix = strtoupper(substr($prefixOrLength, 0, 3));
        }

        $characters  = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $randomString = $prefix;
        $loopCount = max(4, $length - strlen($prefix) - 9);
        for ($i = 0; $i < $loopCount; $i++) {
            $randomString .= $characters[random_int(0, strlen($characters) - 1)];
        }
        $lastSixDigits = substr((string) time(), -6);
        $randint = random_int(100, 900);
        return $randomString . $randint . $lastSixDigits;
    }

    public static function generateUserToken(): string
    {
        return md5(random_int(0, PHP_INT_MAX));
    }

    public function isOtpExpired(): bool
    {
        return $this->otp_expiry && now()->greaterThan($this->otp_expiry);
    }

    public function isAccountBanned(): bool
    {
        return $this->acc_ban === 'on' || $this->acc_lock > 0;
    }
}
