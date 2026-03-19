@extends('layout')

@section('content')

<div class="card shadow">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Danh sách danh mục</h5>
        <a href="/danhmuc/create" class="btn btn-success">
            + Thêm
        </a>
    </div>

    <div class="card-body">
        <table class="table table-hover table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Tên danh mục</th>
                </tr>
            </thead>

            <tbody>
                @foreach($danhmucs as $key => $dm)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $dm->ten_danh_muc }}</td>
                </tr>
                @endforeach
            </tbody>

        </table>
    </div>
</div>

@endsection