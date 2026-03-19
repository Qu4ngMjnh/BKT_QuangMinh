<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\DanhMuc;

class SanPham extends Model
{
    use HasFactory;
    protected $fillable = [
    'ten_san_pham',
    'gia',
    'danh_muc_id'
];
    public function danhMuc(){
    return $this->belongsTo(DanhMuc::class);
    }
    public function index(){
    $sanphams = SanPham::with('danhMuc')->get();
    return view('sanpham.index', compact('sanphams'));
}
}
