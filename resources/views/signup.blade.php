@extends('template.app')

@section('content')


<form class="w-75 d-block mx-auto" method="POST" action="{{ route('register.singup') }}">
  <!-- 2 column grid layout with text inputs for the first and last names -->
  @csrf

  <div class="row mb-4">
    <div class="col">
      <div data-mdb-input-init class="form-outline">
        <input type="text" id="form3Example1" class="form-control" name="nama_depan" @error('email') is-invalid @enderror  value="{{ old('nama_depan') }}"/>
        <label class="form-label" for="form3Example1"  >Nama Depan</label>
      </div>
          @error('nama_depan')
            <small class="text-danger">{{ $message }}</small> 
          @enderror
    </div>
    <div class="col">
      <div data-mdb-input-init class="form-outline">
        <input type="text" id="form3Example2" class="form-control" name="nama_belakang" @error('email') is-invalid @enderror  value="{{ old('nama_belakang') }}" />
        <label class="form-label" for="form3Example2">Nama Belakang</label>
      </div>
        @error('nama_belakang')
          <small class="text-danger">{{ $message }}</small> 
        @enderror
    </div>
  </div>

  <!-- Email input -->
  @error('email')
      <small class="text-danger">{{ $message }}</small> 
  @enderror
  <div data-mdb-input-init class="form-outline mb-4">
    <input type="email" id="form3Example3" class="form-control" name="email" @error('email') is-invalid @enderror  value="{{ old('email') }}"/>
    <label class="form-label" for="form3Example3" >Email</label>
  </div>

  <!-- Password input -->
  @error('Password')
      <small class="text-danger">{{ $message }}</small> 
  @enderror
  <div data-mdb-input-init class="form-outline mb-4">
    <input type="password" id="form3Example4" class="form-control" name="password" @error('email') is-invalid @enderror  value="{{ old('password') }}"/>
    <label class="form-label" for="form3Example4" >Password</label>
  </div>

  <!-- Checkbox -->
  <div class="form-check d-flex justify-content-center mb-4">
    <input class="form-check-input me-2" type="checkbox" value="" id="form2Example33" checked />
    <label class="form-check-label" for="form2Example33">
      Subscribe to our newsletter
    </label>
  </div>

  <!-- Submit button -->
  <button data-mdb-ripple-init type="submit" class="btn btn-primary btn-block mb-4">Sign up</button>

  <!-- Register buttons -->
  <div class="text-center">
    <p>or sign up with:</p>
    <button data-mdb-ripple-init type="button" class="btn btn-secondary btn-floating mx-1">
      <i class="fab fa-facebook-f"></i>
    </button>

    <button data-mdb-ripple-init type="button" class="btn btn-secondary btn-floating mx-1">
      <i class="fab fa-google"></i>
    </button>

    <button data-mdb-ripple-init type="button" class="btn btn-secondary btn-floating mx-1">
      <i class="fab fa-twitter"></i>
    </button>

    <button data-mdb-ripple-init type="button" class="btn btn-secondary btn-floating mx-1">
      <i class="fab fa-github"></i>
    </button>
  </div>
</form>

@endsection