@extends('template.app')

@section('content')
    <div class="container my-5">
        <div class="d-flex justify-content-end">
            <div class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalAdd">Tambah Data</div>
            <a href="{{ route('staff.schedules.trash') }}" class="btn btn-primary">History Hapus</a>
        </div>
        @if (Session::get('success'))
            <div class="alert alert-success">{{Session::get('success')}}</div>
        @elseif (Session::get('error'))
            <div class="alert alert-danger">{{Session::get('error')}}</div>
        @endif
        <h3 class="my-3">Jadwal Tayang</h3>
        <table class="table table-bordered" id="scheduleTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Bioskop</th>
                    <th>Judul Film</th>
                    <th>Harga</th>
                    <th>Jam Tayang</th>
                    <th>Aksi</th>
                </tr>
            </thead>
        </table>
        <div class="modal fade" id="modalAdd" tabindex="-1" aria-labelledby="modalAddLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="modalAddLabel">Tambah data</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form method="POST" action="{{ route('staff.schedules.store') }}">
                    @csrf
                <div class="modal-body">
                        <div class="mb-3">
                            <label for="recipient-name" class="col-form-label">Bioskop</label>
                            <select name="cinema_id" id="cinema_id" class="form-select @error('cinema_id') is-invalid
                            @enderror">
                                <option disabled hidden selected>Pilih Bioskop</option>
                                @foreach ($cinemas as $cinema)
                                    <option value="{{ $cinema['id'] }}">{{ $cinema['name'] }}</option>
                                @endforeach
                            </select>
                            @error('cinema_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="recipient-name" class="col-form-label">Film</label>
                            <select name="movie_id" id="movied_id" class="form-select @error('movie_id') is-invalid
                            @enderror">
                                <option disabled hidden selected>Pilih Film</option>
                                    @foreach ($movie as $movie)
                                        <option value="{{ $movie['id'] }}">{{ $movie['title'] }}</option>
                                    @endforeach
                            </select>
                            @error('movie_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="" class="col-form-label">Harga</label>
                            <input type="number" name="price" id="price" class="form-control @error('price') is-invalid @enderror">
                            @error('price')
                                <small class="text-danger">{{$message}}</small>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="hours" class="form-label">Jam tayang : </label>
                            @if ($errors->has('hours.*'))
                                <small class="text-danger">{{ $errors->first('hours.*') }}</small>
                            @endif
                            <input type="time" name="hours[]" id="hours" class="form-control @if ($errors->first('hours.*'))
                                is-invalid
                            @endif">   
                            <div id="additionalInput"> </div>
                            <span class="text-primary my-3" style="cursor: pointer" onclick="addInput()">+Tambah Input Jam</span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Kirim</button>
                    </div>
                </div>
            </form>
            </div>
        </div>
    </div>
@endsection

@push('script')
<script>
    $(function() {
        $('#scheduleTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('staff.schedules.datatables') }}", // pastikan route ini sesuai
            order: [[1, 'asc']], // urutkan berdasarkan bioskop (kolom ke-2)
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'cinema_name', name: 'cinema_name', orderable: true, searchable: true },
                { data: 'movie_title', name: 'movie_title', orderable: true, searchable: true },
                { data: 'price_formatted', name: 'price_formatted', orderable: true, searchable: false },
                { data: 'hours_list', name: 'hours_list', orderable: false, searchable: false },
                { data: 'buttons', name: 'buttons', orderable: false, searchable: false },
            ]
        });
    });
</script>

    <script>
        function addInput(){
            let content = `<input type="time" name="hours[]" id="hours" class="form-control">`
            let wrap = document.querySelector("#additionalInput");
            wrap.innerHTML += content;
        }
    </script>
    @if ($errors->any())
        <script>
            let modalAdd = document.querySelector("#modalAdd");
            new bootstrap.Modal(modalAdd).show();
        </script>
    @endif
@endpush