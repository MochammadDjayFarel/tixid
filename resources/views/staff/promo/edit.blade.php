@extends('template.app')

@section('content')
<div class="container">
    <h2>Edit Promo</h2>
    <form action="{{ route('staff.promos.update', $promo->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Kode Promo</label>
            <input type="text" name="promo_code" class="form-control" value="{{ old('promo_code', $promo->promo_code) }}" required>
            @error('promo_code') <div class="text-danger">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label>Jenis Potongan</label>
            <select name="type" class="form-control" required>
                <option value="rupiah" {{ $promo->type=='rupiah'?'selected':'' }}>Rupiah</option>
                <option value="percent" {{ $promo->type=='percent'?'selected':'' }}>Persen</option>
            </select>
            @error('type') <div class="text-danger">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label>Potongan</label>
            <input type="number" name="discount" class="form-control" value="{{ old('discount', $promo->discount) }}" required>
            @error('discount') <div class="text-danger">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="actived" class="form-control" required>
                <option value="1" {{ $promo->actived ? 'selected' : '' }}>Aktif</option>
                <option value="0" {{ !$promo->actived ? 'selected' : '' }}>Nonaktif</option>
            </select>
            @error('actived') <div class="text-danger">{{ $message }}</div> @enderror
        </div>
        <button class="btn btn-success">Update</button>
    </form>
</div>
@endsection
