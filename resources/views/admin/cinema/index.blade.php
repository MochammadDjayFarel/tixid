@extends('template.app')

@section('content')
    <div class="container mt-5">
        @if (Session::get('failed'))
            <div class="alert alert-danger">{{Session::get('failed')}}</div>
        @endif
        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.cinema.create') }}" class="btn btn-success me-2">Tambah Data</a>
            <a href="{{ Route('admin.cinema.export') }}" class="btn btn-secondary me-2">Export</a>
            <a href="{{ route('admin.cinema.trash') }}" class="btn btn-primary me-2">History Hapus</a>
        </div>
        @if (Session::get('success'))
            <div class="alert alert-success">{{Session::get('success')}}</div>
        @endif

        <table class="table table-responsive table-bordered mt-3" id="cinemaTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Bioskop</th>
                    <th>Lokasi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
        </table>
    </div>
@endsection

@push('script')
<script>
    $(function(){
        $('#cinemaTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ Route('admin.cinema.datatables') }}", // pastikan route ini ada
            order: [[1, 'asc']], // default order by Nama
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'name', name: 'name', orderable: true, searchable: true },
                { data: 'location', name: 'location', orderable: true, searchable: true },
                { data: 'buttons', name: 'buttons', orderable: false, searchable: false },
            ]
        });
    });
</script>
@endpush