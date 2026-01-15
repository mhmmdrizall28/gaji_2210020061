@extends('adminlte::page')

@section('title', 'Grafik Jabatan')

@section('content_header')
<h1 class="m-0 text-dark">Grafik Data Jabatan</h1>
@stop

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><strong>Grafik Gaji Pokok per Jabatan</strong></h3>
                <a href="{{ route('jabatan.index') }}" class="btn btn-primary btn-md float-right"> Kembali</a>
            </div>
            <div class="card-body">
                <canvas id="jabatanChart" style="height: 400px;"></canvas>
            </div>
        </div>
    </div>
</div>
@stop

@push('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
$(document).ready(function() {
    $.ajax({
        url: '{{ route("get.grafik.jabatan") }}',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            var labels = [];
            var data = [];

            response.data.forEach(function(item) {
                labels.push(item.nama_jabatan);
                data.push(item.gapok_jabatan);
            });

            var ctx = document.getElementById('jabatanChart').getContext('2d');
            var chart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Gaji Pokok',
                        data: data,
                        backgroundColor: 'rgba(54, 162, 235, 0.6)',
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return 'Rp ' + value.toLocaleString('id-ID');
                                }
                            }
                        }
                    },
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return 'Gaji Pokok: Rp ' + context.parsed.y.toLocaleString('id-ID');
                                }
                            }
                        }
                    }
                }
            });
        },
        error: function(xhr, status, error) {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat memuat data grafik');
        }
    });
});
</script>
@endpush
