@extends('template.app')

@section('content')
    <div class="container mt-5">
        <h1>Daftar Pengguna</h1>
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary mb-3">Tambah Staff</a>
        <a href="{{ Route('admin.users.export') }}" class="btn btn-secondary mb-3">Export</a>
        <a href="{{ route('admin.users.trash') }}" class="btn btn-primary mb-3">History Hapus</a>



        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <table class="table table-bordered" id="userTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
            </thead>
        </table>
    </div>
@endsection

@push('script')
<script>
    $(function(){
        $('#userTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('admin.users.datatables') }}", // pastikan route ini ada
            order: [[1, 'asc']], // default order by Nama
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'name', name: 'name' },
                { data: 'email', name: 'email' },
                { data: 'role_label', name: 'role', orderable: false, searchable: false }, // role_label berisi HTML badge
                { data: 'buttons', name: 'buttons', orderable: false, searchable: false },
            ]
        });
    });
</script>
@endpush
