@extends('template.app')

@section('content')
    <div class="container my-5">
        <div class="d-flex justify-content-end">
            <a href="{{route('staff.promos.index')}}" class="btn btn-secondary">Kembali</a>
        </div>
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        <h3 class="my-3">Data Sampah : Jadwal Tayangan</h3>
        <table class="table table-bordered">
            <tr>
                <th>Kode Promo</th>
                <th>Potongan</th>
                <th>Aksi</th>
            </tr>
            @forelse($promo as $promo)
                <tr>
                    <td>{{ $promo->promo_code }}</td>
                        <td>
                            @if($promo->type == 'rupiah')
                                Rp {{ number_format($promo->discount, 0, ',', '.') }}
                            @else
                                {{ $promo->discount }} %
                            @endif
                        </td>
                        <td class="d-flex align-item-center">
                        <form action="{{route('staff.promos.restore', $promo['id'])}}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success">Kembalikan</button>
                        </form>
                        <form action="{{route('staff.promos.delete_permanent', $promo['id'])}}" method="POST" class="ms-2">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus Selamanya</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center">Belum ada promo</td></tr>
            @endforelse
        </table>
    </div>
@endsection