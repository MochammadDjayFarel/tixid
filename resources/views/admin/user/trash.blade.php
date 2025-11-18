@extends('template.app')

@section('content')
    <div class="container my-5">
        <div class="d-flex justify-content-end">
            <a href="{{route('admin.users.index')}}" class="btn btn-secondary">Kembali</a>
        </div>
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        <h3 class="my-3">Data Sampah : Movie</h3>
        <table class="table table-bordered">
            <tr>
                <th>#</th>
                <th>Poster</th>
                <th>Judul Film</th>
                <th>Aksi</th>
            </tr>
            @foreach ($users as $key => $movie)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $users->title }}</td>
                    <td class="d-flex align-item-center">
                        <form action="{{route('admin.users.restore', $users['id'])}}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success">Kembalikan</button>
                        </form>
                        <form action="{{route('admin.users.deletepermanent', $users['id'])}}" method="POST" class="ms-2">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus Selamanya</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
@endsection