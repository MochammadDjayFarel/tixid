@extends('template.app')

@section('content')
<div class="container">
    <h2>Daftar Promo</h2>
    <a href="{{ route('staff.promos.create') }}" class="btn btn-primary mb-3">Tambah Promo</a>
    <a href="{{ route('staff.promos.trash') }}" class="btn btn-primary mb-3">History Hapus</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered" id="promoTable">
        <thead>
            <tr>
                <th>#</th>
                <th>Kode Promo</th>
                <th>Potongan</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
    </table>
</div>
@endsection

@push('script')
<script>
    $(function(){
        $('#promoTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ Route('staff.promos.datatables') }}", // pastikan route ini ada
            order: [[1, 'asc']], // default order by Nama
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'promo_code', name: 'promo_code', orderable: true, searchable: true },
                { data: 'diskon', name: 'diskon', orderable: false, searchable: false },
                { data: 'activedBadge', name: 'activedBadge', orderable: false, searchable: false },
                { data: 'buttons', name: 'buttons', orderable: false, searchable: false },
            ]
        });
    });
</script>
@endpush