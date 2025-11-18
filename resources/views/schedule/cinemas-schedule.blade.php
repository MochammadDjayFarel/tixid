@extends('template.app')

@section('content')
<div class="container pt-5">
    <div class="w-75 d-block m-auto">
        <i class="fa-solid fa-location-dot me-3"></i>{{ $schedules[0]['cinema']['location'] }}
        <hr>
        @foreach ($schedules as $schedule)
            <div class="my-2">
                <div class="d-flex">
                    <div style="width: 150px; height: 200px">
                        <img src="{{ asset('storage/' . $schedule['movie']['poster']) }}" alt="" class="w-100">
                    </div>
                    <div class="ms-5 mt-4">
                        <h5>{{ $schedule['movie']['title'] }}</h5>
                        <table>
                            <tr><td><b class="text-secondary">Genre</b></td><td class="px-3"></td><td>{{ $schedule['movie']['genre'] }}</td></tr>
                            <tr><td><b class="text-secondary">Durasi</b></td><td class="px-3"></td><td>{{ $schedule['movie']['duration'] }}</td></tr>
                            <tr><td><b class="text-secondary">Sutradara</b></td><td class="px-3"></td><td>{{ $schedule['movie']['director'] }}</td></tr>
                            <tr><td><b class="text-secondary">Rating Usia</b></td><td class="px-3"></td>
                                <td><span class="badge bg-danger">{{ $schedule['movie']['age_rating'] }}</span></td></tr>
                        </table>
                    </div>
                </div>
                <div class="w-100 my-3">
                        <div><b>Rp.{{ number_format($schedule['price'], 0, ',', '.') }}</b></div>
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
            </div>
            <hr>
        @endforeach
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
