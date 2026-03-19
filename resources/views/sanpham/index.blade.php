@extends('layout')

@section('content')

<div class="card shadow">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Danh sách sản phẩm</h5>
        <a href="/sanpham/create" class="btn btn-success">
            <i class="fa fa-plus"></i> Thêm
        </a>
    </div>

    <div class="card-body">
        <table class="table table-hover table-bordered align-middle">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Tên</th>
                    <th>Giá</th>
                    <th>Danh mục</th>
                    <th width="150">Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach($sanphams as $key => $sp)
                <tr>
                    <td>{{ $key+1 }}</td>
                    <td>{{ $sp->ten_san_pham }}</td>
                    <td><span class="badge bg-success">{{ $sp->gia }} đ</span></td>
                    <td>{{ $sp->danhMuc->ten_danh_muc }}</td>
                    <td>
                        <a href="/sanpham/{{ $sp->id }}/edit" class="btn btn-warning btn-sm">
                            <i class="fa fa-edit"></i>
                        </a>

                        <form action="/sanpham/{{ $sp->id }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">
                                <i class="fa fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>

        </table>
    </div>
</div>

@endsection