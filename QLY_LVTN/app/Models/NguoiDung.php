<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class NguoiDung extends Authenticatable
{
    use Notifiable;

    protected $table = 'nguoidung';

    protected $fillable = [
        'hoten',
        'email',
        'matkhau',
        'sdt',
        'vaitro',
    ];

    protected $hidden = [
        'matkhau',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    // Override để sử dụng cột matkhau thay vì password
    public function getAuthPassword()
    {
        return $this->matkhau;
    }

    // Override để sử dụng hoten thay vì name
    public function getNameAttribute()
    {
        return $this->hoten;
    }

    // Thêm accessor để có thể dùng $user->name
    public function getPasswordAttribute()
    {
        return $this->matkhau;
    }
}

