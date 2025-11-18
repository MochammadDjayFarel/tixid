@extends('template.app')

@section('content')
<div class="container">
    <h2>Tambah Promo</h2>
    <form action="{{ route('staff.promos.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Kode Promo</label>
            <input type="text" name="promo_code" class="form-control" value="{{ old('promo_code') }}" required>
            @error('promo_code') <div class="text-danger">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label>Jenis Potongan</label>
            <select name="type" class="form-control" required>
                <option value="rupiah" {{ old('type')=='rupiah'?'selected':'' }}>Rupiah</option>
                <option value="percent" {{ old('type')=='percent'?'selected':'' }}>Persen</option>
            </select>
            @error('type') <div class="text-danger">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label>Potongan</label>
            <input type="number" name="discount" class="form-control" value="{{ old('discount') }}" required>
            @error('discount') <div class="text-danger">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="actived" class="form-control" required>
                <option value="1" {{ old('actived')=='1'?'selected':'' }}>Aktif</option>
                <option value="0" {{ old('actived')=='0'?'selected':'' }}>Nonaktif</option>
            </select>
            @error('actived') <div class="text-danger">{{ $message }}</div> @enderror
        </div>
        <button class="btn btn-success">Simpan</button>
    </form>
</div>
@endsection
