@extends('template.app')

@section('content')
<div class="container pt-5">
    <div class="w-75 d-block m-auto">
        <div style="width: 150px; height: 200px">
            <img src="{{ asset('storage/' . $movie['poster']) }}" alt="" class="w-100">
        </div>
        <div class="ms-5 mt-4">
            <h5>{{ $movie['title'] }}</h5>
            <table>
                <tr><td><b class="text-secondary">Genre</b></td><td class="px-3"></td><td>{{ $movie['genre'] }}</td></tr>
                <tr><td><b class="text-secondary">Durasi</b></td><td class="px-3"></td><td>{{ $movie['duration'] }}</td></tr>
                <tr><td><b class="text-secondary">Sutradara</b></td><td class="px-3"></td><td>{{ $movie['director'] }}</td></tr>
                <tr><td><b class="text-secondary">Rating Usia</b></td><td class="px-3"></td>
                    <td><span class="badge bg-danger">{{ $movie['age_rating'] }}</span></td></tr>
            </table>
        </div>
    </div>
    
    <div class="w-100 row mt-5">
        {{-- RATING + WATCHLIST --}}
        <div class="col-6 pe-5">
            <div class="d-flex flex-column justify-content-end align-items-end">
                <div class="d-flex align-items-center">
                    <h3 class="text-warning me-2">9.2</h3>
                    <i class="fas fa-star text-warning"></i>
                    <i class="fas fa-star text-warning"></i>
                    <i class="fas fa-star text-warning"></i>
                </div>
                <small>4.414 Vote</small>
            </div>
        </div>
        <div class="col-6 ps-5" style="border-left: 2px solid #c5c5c5">
            <div class="d-flex align-items-center">
                <div class="fas fa-heart text-danger me-2"></div>
                <b>Masukan Watchlist</b>
            </div>
            <small>9.000 Orang</small>
        </div>

        {{-- FILTERS --}}
        <div class="d-flex w-100 bg-light mt-3">
            <div class="dropdown me-2">
                <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">Bioskop</button>
                <ul class="dropdown-menu">
                    @foreach ($listCinema['schedules'] as $schedule)
                        <li><a href="?search-cinema={{ $schedule['cinema']['id'] }}" class="dropdown-item">{{ $schedule['cinema']['name'] }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div class="dropdown">
                <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">Sortir</button>
                @php
                    $typePrice = request()->get('sort-price') == 'ASC' ? 'DESC' : 'ASC';
                    $typeAlfabet = request()->get('sort-alfabet') == 'ASC' ? 'DESC' : 'ASC';
                @endphp
                <ul class="dropdown-menu">
                    <li><a href="?sort-price={{ $typePrice }}" class="dropdown-item">Harga</a></li>
                    <li><a href="?sort-alfabet={{ $typeAlfabet }}" class="dropdown-item">Alfabet</a></li>
                </ul>
            </div>
        </div>

        {{-- LIST JADWAL BIOSKOP --}}
        <div class="mb-5">
            @foreach ($movie['schedules'] as $schedule)
                <div class="w-100 my-3">
                    <div class="d-flex justify-content-between">
                        <div><i class="fa-solid fa-building"></i><b class="ms-2">{{ $schedule['cinema']['name'] }}</b></div>
                        <div><b>Rp.{{ number_format($schedule['price'], 0, ',', '.') }}</b></div>
                    </div>
                    <small class="ms-3">{{ $schedule['cinema']['location'] }}</small>
                    <div class="d-flex gap-2 ps-2 my-2">
                        @foreach ($schedule['hours'] as $index => $hours)
                            <div class="btn btn-outline-secondary" style="cursor: pointer"
                                onclick="selectedHour('{{ $schedule['id'] }}', '{{ $index }}', this)">
                                {{ $hours }}
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Tombol beli tiket tetap di bawah --}}
<div class="w-100 p-2 bg-light text-center fixed-bottom" id="wrapBtn">
    <a href="Javascript:void(0)" id="btnTicket"><i class="fa-solid fa-ticket"></i> BELI TIKET</a>
</div>
@endsection

@push('script')
<script>
    let elementBefore = null;
    function selectedHour(scheduleid, hourid, el){
        if (elementBefore){
            elementBefore.style.background = "";
            elementBefore.style.color = "";
            elementBefore.style.borderColor = "";
        }
        el.style.background = "#112264";
        el.style.color = "white";
        el.style.borderColor = "#112646";
        elementBefore = el;

        let wrapBtn = document.querySelector('#wrapBtn');
        let btnTicket = document.querySelector('#btnTicket');
        wrapBtn.classList.remove('bg-light');
        wrapBtn.style.background = '#112646';

        let url = "{{ route('schedules.show_seats', ['schedulesid' => ':schedulesid', 'hourid' => ':hourid']) }}"
            .replace(':schedulesid', scheduleid)
            .replace(':hourid', hourid);

        btnTicket.href = url;
        btnTicket.style.color = 'white';
    }
</script>
@endpush
