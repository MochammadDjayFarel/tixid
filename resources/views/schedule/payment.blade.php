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
            @if($ticket['promo_id'])
                <tr>
                    <td>Promo ({{ $ticket->promo->name }})</td>
                    <td style="padding: 0 38px"></td>
                    <td><b>-Rp. {{ number_format(($ticket['schedule']['price'] * $ticket['quantity'] + $ticket['service_fee']) - $ticket['total_price'], 0, ',', '.') }}</b></td>
                </tr>
            @endif
            <tr>
                <td><b>Total</b></td>
                <td style="padding: 0 38px"></td>
                <td><b>Rp.{{ number_format($ticket['total_price'] + $ticket['service_fee'], 0, ',', '.') }}</b></td>
            </tr>
        </table>
        <hr>
        <div class="text-center">
            <h5>Scan QR Code untuk Pembayaran</h5>
            @if($ticket->ticketPayment)
                <img src="{{ asset('storage/' . $ticket->ticketPayment->barcode) }}" alt="QR Code" class="img-fluid" style="max-width: 200px;">
            @else
                <p class="text-danger">QR Code tidak tersedia.</p>
            @endif
        </div>
        <hr>
        <div class="text-center">
            <form action="{{ route('tickets.payment.proof', $ticket->id) }}" method="POST" style="display: inline;">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-success btn-lg">Pembayaran Selesai</button>
            </form>
        </div>
    </div>
@endsection
