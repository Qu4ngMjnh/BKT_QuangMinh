@extends('layout')

@section('content')
<h3>Sửa sản phẩm</h3>

<form method="POST" action="/sanpham/{{ $sp->id }}">
    @csrf
    @method('PUT')

    <input class="form-control mb-2" 
           name="ten_san_pham" 
           value="{{ $sp->ten_san_pham }}">

    <input class="form-control mb-2" 
           name="gia" 
           value="{{ $sp->gia }}">

    <select name="danh_muc_id" class="form-control mb-2">
        @foreach($danhmucs as $dm)
            <option value="{{ $dm->id }}" 
                {{ $dm->id == $sp->danh_muc_id ? 'selected' : '' }}>
                {{ $dm->ten_danh_muc }}
            </option>
        @endforeach
    </select>

    <button class="btn btn-primary">Cập nhật</button>
</form>
@endsection 