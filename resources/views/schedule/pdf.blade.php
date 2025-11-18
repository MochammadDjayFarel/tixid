<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Pembelian Ticket</title>
    <style>
        .wrapper{
            width: 400px;
            display: block;
            margin: 20px auto;

        }
    </style>
</head>
<body>
    <div class="wrapper">
        @foreach ($ticket['rows_of_seates'] as $kursi )
            <div style="margin-button: 10px;">
                <b>{{ $ticket['schedule']['cinema']['name'] }}</b>
                <hr>
                <b>{{ $ticket['schedule']['movie']['title'] }}</b>
                    <p>Tanggal : {{ \Carbon\Carbon::parse($ticket['ticket_payment']['booked_date'])->format('d F, Y') }}</p>
                    <p>Waktu : {{ \Carbon\Carbon::parse($ticket['hour'])->format('H:1') }}</p>
                    <p>Kursi : {{ $kursi }}</p>
                    <p>Harga ticket : Rp. {{ number_format($ticket['schedule']['price'], 0, ',', '.') }} </p>
            </div>
        @endforeach
    </div>
</body>
</html>