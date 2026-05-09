document.addEventListener("DOMContentLoaded", function () {

    if (typeof trenTransaksi === "undefined") return;

    const labels = trenTransaksi.map(item => item.bulan);
    const totals = trenTransaksi.map(item => item.total);

    const ctx = document.getElementById('chartTransaksi');
    if (!ctx) return;

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Jumlah Transaksi',
                data: totals,
                borderColor: '#2c3e50',
                backgroundColor: 'rgba(44,62,80,0.1)',
                tension: 0.3,
                fill: true
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });

});