</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="<?= $base_url ?>assets/js/script.js"></script>

<script>
    function updateClock() {
        const now = new Date();

        const jam = String(now.getHours()).padStart(2, '0');
        const menit = String(now.getMinutes()).padStart(2, '0');
        const detik = String(now.getSeconds()).padStart(2, '0');

        document.getElementById('clock').innerHTML =
            `${jam}:${menit}:${detik}`;
    }

    setInterval(updateClock, 1000);
    updateClock();

    // BAR CHART

    new Chart(document.getElementById('barChart'), {
        type: 'bar',

        data: {
            labels: <?= json_encode($label) ?>,

            datasets: [{
                data: <?= json_encode($data) ?>,
                backgroundColor: '#7380ec',
                barPercentage: 0.5,
                categoryPercentage: 0.7
            }]
        },

        options: {
            plugins: {
                legend: {
                    display: false
                }
            },

            scales: {
                x: {
                    grid: {
                        display: false, // Hilangkan garis vertikal
                        drawBorder: false
                    }
                },
                y: {
                    grid: {
                        display: false, // Hilangkan garis horizontal
                        drawBorder: false
                    },
                    beginAtZero: true
                }
            }
        }
    });


    // PIE CHART

    new Chart(
        document.getElementById('pieChart'), {
            type: 'doughnut',

            data: {
                labels: [
                    'Selesai',
                    'Proses',
                    'Menunggu'
                ],

                datasets: [{
                    data: [
                        <?= $totalSelesai ?>,
                        <?= $totalProses ?>,
                        <?= $totalMenunggu ?>
                    ]
                }]
            }
        });
</script>


</body>

</html>