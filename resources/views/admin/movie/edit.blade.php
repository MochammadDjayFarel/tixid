@extends('template.app')

@section('content')
<div class="w-75 d-block mx-auto my-5">
    <form action="{{ route('admin.movies.update', $movies->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row mb-3">
            <div class="col-6">
                <label for="title" class="form-label">Judul Film</label>
                <input type="text" name="title" id="title"
                    class="form-control @error('title') is-invalid @enderror"
                    value="{{ old('title', $movies->title) }}">
                @error('title')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="col-6">
                <label for="duration" class="form-label">Durasi Film</label>
                <input type="time" name="duration" id="duration"
                    class="form-control @error('duration') is-invalid @enderror"
                    value="{{ old('duration', isset($movies->duration) ? substr($movies->duration, 0, 5) : '') }}">
                @error('duration')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-6">
                <label for="genre" class="form-label">Genre Film</label>
                <input type="text" name="genre" id="genre" placeholder="Romantis, Komedi"
                    class="form-control @error('genre') is-invalid @enderror"
                    value="{{ old('genre', $movies->genre) }}">
                @error('genre')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="col-6">
                <label for="director" class="form-label">Sutradara</label>
                <input type="text" name="director" id="director"
                    class="form-control @error('director') is-invalid @enderror"
                    value="{{ old('director', $movies->director) }}">
                @error('director')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-6">
                <label for="age_rating" class="form-label">Usia Minimal</label>
                <input type="text" name="age_rating" id="age_rating"
                    class="form-control @error('age_rating') is-invalid @enderror"
                    value="{{ old('age_rating', $movies->age_rating) }}">
                @error('age_rating')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="col-6">
                <label for="poster" class="form-label">Poster</label>
                @if (!empty($movies->poster))
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $movies->poster) }}" alt="Poster {{ $movies->title }}" class="img-thumbnail" style="height:150px;">
                    </div>
                @endif
                <input type="file" name="poster" id="poster" class="form-control @error('poster') is-invalid @enderror" accept="image/*">
                @error('poster')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Sinopsis</label>
            <textarea name="description" id="description" rows="5"
                class="form-control @error('description') is-invalid @enderror">{{ old('description', $movies->description) }}</textarea>
            @error('description')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection