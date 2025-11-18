@extends('template.app')

@section('content')
<div class="container card my-2" style="margin-bottom: 70px;">
    <div class="card-body">
        <b>{{ $schedule['cinema']['name'] }}</b><br>
        <b>{{ \Carbon\Carbon::now()->format('d M, Y') }} | {{ $hour }}</b>
        <div class="d-flex justify-content-center my-3">
            <div class="row w-50">
                <div class="col-4 d-flex align-items-center">
                    <div style="width: 25px; height: 25px; background: #112646;"></div>
                    <p class="ms-2 mb-0">Kursi Kosong</p>
                </div>
                <div class="col-4 d-flex align-items-center">
                    <div style="width: 25px; height: 25px; background: #c5c5c6;"></div>
                    <p class="ms-2 mb-0">Kursi Terjual</p>
                </div>
                <div class="col-4 d-flex align-items-center">
                    <div style="width: 25px; height: 25px; background: #2059af;"></div>
                    <p class="ms-2 mb-0">Kursi Dipilih</p>
                </div>
            </div>
        </div>

        @php
            $row = range('A', 'H');
            $col = range(1, 18);
        @endphp

        @foreach ($row as $baris)
            <div class="d-flex justify-content-center my-1">
                @foreach ($col as $kursi)
                    @if ($kursi == 7)
                        <div style="width: 35px;"></div>
                    @endif
                    @php
                        $seat = $baris . "-" . $kursi
                    @endphp
                    @if (in_array($seat, $seatsFormat))
                        <div style="background: #c5c5c6; border-radius:10px; width:45px; height:45px; cursor:pointer;"
                        class="p-2 mx-1 text-white text-center d-flex align-items-center justify-content-center">
                        <span style="font-size: 12px;">{{ $baris }}-{{ $kursi }}</span>
                    </div>
                    @else
                    <div style="background: #112646; border-radius:10px; width:45px; height:45px; cursor:pointer;"
                        class="p-2 mx-1 text-white text-center d-flex align-items-center justify-content-center"
                        onclick="selectedSeat('{{ $schedule->price }}', '{{ $baris }}', '{{ $kursi }}', this)">
                        <span style="font-size: 12px;">{{ $baris }}-{{ $kursi }}</span>
                    </div>
                    @endif
                @endforeach
            </div>
        @endforeach
    </div>
</div>

<div class="w-100 p-2 bg-light text-center fixed-bottom shadow-lg" id="wrapBtn" style="bottom: 5px;">
    <b class="text-center p-2 d-block">LAYAR BIOSKOP</b>
    <div class="row m-0" style="border: 1px solid #112646;">
        <div class="col-6 text-center p-2" style="border:1px solid #112646;">
            <p class="mb-1">Total Harga</p>
            <p id="totalPrice" class="fw-bold mb-0">Rp 0</p>
        </div>
        <div class="col-6 text-center p-2" style="border:1px solid #112646;">
            <p class="mb-1">Kursi Dipilih</p>
            <h5 id="selectedSeats" class="mb-0">-</h5>
        </div>
    </div>

    <input type="hidden" id="user_id" value="{{ Auth::user()->id }}" name="user_id">
    <input type="hidden" id="schedule_id" value="{{ $schedule->id }}" name="schedule_id">
    <input type="hidden" id="hour" value="{{ $hour }}" name="hour">
    <div class="w-100 text-center py-3"
        style="color: black; font-weight:bold; cursor:not-allowed; background:#ccc;"
        id="btnOrder">
        RINGKASAN PESANAN
    </div>
</div>
@endsection

@push('script')
<script>
    let seats = [];
    let totalPriceData = 0;

    function selectedSeat(price, row, col, el) {
        const seatItem = row + "-" + col;
        const indexSeat = seats.indexOf(seatItem);

        if (indexSeat === -1) {
            seats.push(seatItem);
            el.style.background = "#2059af";
        } else {
            seats.splice(indexSeat, 1);
            el.style.background = "#112646";
        }

        totalPriceData = price * seats.length;
        document.querySelector("#totalPrice").innerText = "Rp " + totalPriceData.toLocaleString();
        document.querySelector("#selectedSeats").innerText = seats.length > 0 ? seats.join(", ") : "-";

        let btnOrder = document.querySelector("#btnOrder");
        if (seats.length > 0) {
            btnOrder.style.background = "#112646";
            btnOrder.style.color = "#fff";
            btnOrder.style.cursor = "pointer";
            btnOrder.onclick = createTicketData;
        } else {
            btnOrder.style.background = "#ccc";
            btnOrder.style.color = "black";
            btnOrder.style.cursor = "not-allowed";
            btnOrder.onclick = null;
        }
    }

    function createTicketData() {
        $.ajax({
            url: "{{ route('tickets.store') }}",
            method: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                user_id: $("#user_id").val(),
                schedule_id: $("#schedule_id").val(),
                rows_of_seates: seats,
                quantity: seats.length,
                total_price: totalPriceData,
                hour: $("#hour").val()
            },
            success: function(response) {
                // console.log(response);
                let ticketId = response.data.id;
                window.location.href = `/tickets/${ticketId}/order`;
            },
            error: function(error) {
                console.log(error);
                alert("Terjadi kesalahan ketika membuat data tiket!");
            }
        });
    }
</script>
@endpush
