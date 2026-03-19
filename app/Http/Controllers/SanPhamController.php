<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SanPham;
use App\Models\DanhMuc;

class SanPhamController extends Controller
{
    public function index(){
        $sanphams = SanPham::with('danhMuc')->get();
        return view('sanpham.index', compact('sanphams'));
    }

    public function create(){
        $danhmucs = DanhMuc::all();
        return view('sanpham.create', compact('danhmucs'));
    }

    public function store(Request $request){
        $request->validate([
            'ten_san_pham' => 'required',
            'gia' => 'required|numeric',
            'danh_muc_id' => 'required'
        ]);

        SanPham::create($request->all());
        return redirect('/sanpham');
    }

    public function edit($id){
        $sp = SanPham::findOrFail($id);
        $danhmucs = DanhMuc::all();
        return view('sanpham.edit', compact('sp','danhmucs'));
    }

    public function update(Request $request, $id){
        $request->validate([
            'ten_san_pham' => 'required',
            'gia' => 'required|numeric',
            'danh_muc_id' => 'required'
        ]);

        $sp = SanPham::findOrFail($id);
        $sp->update($request->all());

        return redirect('/sanpham');
    }

    public function destroy($id){
        SanPham::destroy($id);
        return redirect('/sanpham');
    }
}