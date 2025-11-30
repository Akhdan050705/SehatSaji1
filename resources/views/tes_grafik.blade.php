<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tes Grafik Sederhana</title>
</head>
<body>

    <h1 style="text-align: center;">Halaman Tes Grafik</h1>

    {{-- Wadah untuk grafik tes --}}
    <div id="testChart" style="max-width: 650px; margin: 35px auto;"></div>

    {{-- Script Library ApexCharts --}}
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

    {{-- Script untuk menggambar grafik --}}
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            console.log("Halaman tes: DOM Loaded.");

            var options = {
              series: [{
                name: "Desktops",
                data: [10, 41, 35, 51, 49, 62, 69, 91, 148]
              }],
              chart: {
                height: 350,
                type: 'line',
                zoom: {
                  enabled: false
                }
              },
              dataLabels: {
                enabled: false
              },
              stroke: {
                curve: 'straight'
              },
              title: {
                text: 'Product Trends by Month',
                align: 'left'
              },
              grid: {
                row: {
                  colors: ['#f3f3f3', 'transparent'], // takes an array which will be repeated on columns
                  opacity: 0.5
                },
              },
              xaxis: {
                categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep'],
              }
            };

            var chart = new ApexCharts(document.querySelector("#testChart"), options);
            chart.render();
        });
    </script>

</body>
</html>