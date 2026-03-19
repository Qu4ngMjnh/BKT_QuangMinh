@extends('layout')

@section('content')
<h3>Thêm sản phẩm</h3>

<form method="POST" action="/sanpham">
    @csrf

    <input class="form-control mb-2" 
           name="ten_san_pham" 
           placeholder="Tên sản phẩm">

    <input class="form-control mb-2" 
           name="gia" 
           placeholder="Giá">

    <select name="danh_muc_id" class="form-control mb-2">
        @foreach($danhmucs as $dm)
            <option value="{{ $dm->id }}">
                {{ $dm->ten_danh_muc }}
            </option>
        @endforeach
    </select>

    <button class="btn btn-success">Lưu</button>
</form>
@endsection