@extends('template.app')

@section('content')
    <div class="container mt-5">
        <h5>Grafik Pembelian Tiket</h5>
        <div class="row">
            <div class="col-6">
                <h5>Data Pembalian Tiket Bulan {{ now()->format('F') }}</h5>
                <canvas id="myChart"></canvas>
            </div>
            <div class="col-6">
                <h5>Data Film Berdasarkan status</h5>
                <canvas id="chartDou" class="w-50 h-75 ps-5"></canvas>
            </div>
        </div>
    </div>

@endsection

@push('script')
    <script>
        let labelBar = [];
        let dataBar = [];
        let labelDou =[];
        let dataDou = [];
        $(function(){
            $.ajax({
                url: "{{ route('admin.tickets-chart')}}",
                method : "GET",
                success: function(response){
                    labelBar = response.labels;
                    dataBar = response.data;
                    myChart();
                },
                error: function(err){
                    alert('Gagal membuat chart')
                }
        });
            $.ajax({
                url: "{{ route('admin.movies.chart') }}",
                method : "GET",
                success: function(response){
                    labelDou = response.labels;
                    dataDou = response.data;
                    chartDou();
                },
                error: function(err){
                    alert('Gagal membuat data')
                }
        });
        });
        const ctx = document.getElementById('myChart');
        function myChart(){
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labelBar,
                    datasets: [{
                        label: 'Penjualan Ticket Bulan Ini',
                        data: dataBar,
                        borderWidth: 1
                    }]
                },
                options:{
                    scales:{
                        y:{
                            beginAtZero: true
                        }
                    }
                }
            });
        }

        const ctx2 = document.getElementById('chartDou');
        function chartDou(){
            new Chart(ctx2, {
                type: 'doughnut',
                data: {
                    labels: labelDou,
                    datasets: [{
                        label: 'Data Berdasarkan Status Film',
                        data: dataDou,  
                        backgroundColor:[
                            'rgb(255, 99, 132)',
                            'rgb(54, 162, 235)'
                        ],
                        hoverOffset: 4
                    }]
                }
            });
        }

    </script>
@endpush