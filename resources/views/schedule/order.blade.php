@extends('template.app')

@section('content')
    <div class="container card my-5 p-4">
        <h3 class="text-center mb-4">
            <div class="d-flex">
                <img src="{{ asset('storage/'.$ticket['schedule']['movie']['poster']) }}" alt="" class="" width="140">
            </div>
            <div class="">
                <h4 class="text-warning">{{ $ticket['schedule']['cinema']['name'] }}</h4>
                <h4 class="text-warning">{{ $ticket['schedule']['movie']['title'] }}</h4>
                <table>
                    <tr>
                        <td class="text-secondary"><b>Genre</b></td>
                        <td>{{ $ticket['schedule']['movie']['genre'] }}</td>
                    </tr>
                    <tr>
                        <td class="text-secondary"><b>Durasi</b></td>
                        <td>{{ $ticket['schedule']['movie']['duration'] }}</td>
                    </tr>
                    <tr>
                        <td class="text-secondary"><b>sutradara</b></td>
                        <td>{{ $ticket['schedule']['movie']['director'] }}</td>
                    </tr>
                    <tr>
                        <td class="text-secondary"><b>Rating usia</b></td>
                        <td>{{ $ticket['schedule']['movie']['age_rating'] }}</td>
                    </tr>
                </table>
            </div>
        </h3>
        <b class="text-secondary">Nomor Pesanan: {{ $ticket['id'] }}</b>
        <hr>
        <b>Detail Teransaksi</b>
        <table>
            <tr>
                <td>Ticket ({{ $ticket['quantity'] }}x)</td>
                <td style="padding: 0 38px"></td>
                <td><b>Rp.{{ number_format($ticket['schedule']['price'] * $ticket['quantity'], 0, ',', '.') }}</b></td>
            </tr>
            <tr>
                <td>Biaya Layanan</td>
                <td style="padding: 0 38px"></td>
                <td><b>Rp.{{ number_format($ticket['service_fee'], 0, ',', '.') }}</b></td>
            </tr>
            <tr>
                <td><b>Total</b></td>
                <td style="padding: 0 38px"></td>
                <td><b>Rp.{{ number_format($ticket['total_price'] + $ticket['service_fee'], 0, ',', '.') }}</b></td>
            </tr>
        </table>
        <hr>
        <p>pilih promo</p>
        <select name="promo_id" id="promo_id" class="form-select">
            <option selected hidden disabled>pilih</option>
            @foreach ($promos as $promo)
                <option value="{{ $promo['id'] }}">{{ $promo['promo_code'] }}-{{ $promo['type'] == 'percent' ? $promo['discount'] . '%' : 'RP. ' . number_format($promo['discount'], 0, ',', '.') }}</option>
            @endforeach
        </select>
    </div>
    <div class="fixed-bottom w-100 p-3 text-center" style="font-weight: bold; cursor: pointer; background:#204884; color:#fff;" onclick="createBarcode('{{ $ticket['id'] }}')">Bayar Sekarang</div>
@endsection

@push('script')
    <script>
        function createBarcode(ticketId){
            let promo = $('#promo_id').val();
            $.ajax({
                url: "{{ route('tickets.barcode', ['ticketId'=>':ticketId']) }}". replace(":ticketId", ticketId),
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    promo_id: promo
                },
                success: function(response) {
                    window.location.href = `/tickets/${ticketId}/payment`;
                },
                error: function(message){
                    console.log(message);
                    alert('Gagal membuat barcode pembayaran');
                }
            });
        }
    </script>
@endpush
