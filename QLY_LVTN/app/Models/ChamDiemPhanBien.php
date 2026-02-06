<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChamDiemPhanBien extends Model
{
    protected $table = 'cham_diem_phan_bien';

    protected $fillable = [
        'detai_id',
        'sinhvien_id',
        'giangvien_id',
        'phan_tich',
        'thiet_ke',
        'hien_thuc',
        'bao_cao',
        'tong_phan_tram',
        'diem_10',
        'ghi_chu',
    ];

    public function deTai()
    {
        return $this->belongsTo(DeTai::class, 'detai_id');
    }

    public function sinhVien()
    {
        return $this->belongsTo(SinhVien::class, 'sinhvien_id');
    }

    public function giangVien()
    {
        return $this->belongsTo(GiangVien::class, 'giangvien_id');
    }
}

