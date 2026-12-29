<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Setting;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    public static function getKetuaLppm()
    {
        $settingId = Setting::where('key', 'active_ketua_lppm_id')->value('value');
        if ($settingId) {
            $user = self::find($settingId);
            if ($user) {
                return $user;
            }
        }
        return self::where('role', 'lppm')->first();
    }

    public static function getDirektur()
    {
        $settingId = Setting::where('key', 'active_direktur_id')->value('value');
        if ($settingId) {
            $user = self::find($settingId);
            if ($user) {
                return $user;
            }
        }
        return self::where('role', 'direktur')->first();
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'nidn',
        'email',
        'password',
        'jabatan',
        'prodi',
        'tahun_masuk',
        'no_hp',
        'role', // lppm, dosen, administrasi, keuangan
        'is_active',
        'foto_profil',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
}
