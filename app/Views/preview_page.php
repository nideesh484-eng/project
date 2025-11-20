<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Version Preview</title>

  <link rel="stylesheet" href="<?= base_url('css/bootstrap.min.css') ?>">
  <script src="<?= base_url('js/jquery-3.7.1.min.js') ?>"></script>
  <script src="<?= base_url('js/chart.js') ?>"></script>
</head>

<body>
<div class="container mt-4">

  <p class="mb-3">Preview for: <strong><?= esc($version['version_name']) ?></strong></p>
  <p>Version Date: <?= esc($version['version_date']) ?></p>

  <a href="<?= base_url('dashboard') ?>" class="btn btn-secondary mb-3">Back</a>

  <canvas id="myChart" style="width:100%; max-width:900px;"></canvas>
  <canvas id="mixedChart" style="max-width:900px; margin-top:50px;"></canvas>


</div>

<script>
$(document).ready(function () {

    const versionId = "<?=esc($version['id']) ?>";
    const chartType = "<?= $chartType ?>";

    $.ajax({
        url: `/preview/chartData/${versionId}`,
        type: 'GET',
        success: function(data) {

            if (chartType === "scatter") {

                new Chart(document.getElementById('myChart'), {
                    type: "scatter",
                    data: {
                        datasets: [{
                            label: "Scatter state wise",
                            data: data,
                            borderWidth: 2
                        }]
                    },
                    options: {
                        parsing: false,
                        scales: {
                            x: {
                                title: { display: true, text: "State Index" },
                                ticks: {
                                    callback: (value) => {
                                        const item = data[value - 1];
                                        return item ? item.state : value; 
                                    }
                                }
                            },
                            y: {
                                title: { display: true, text: "Total Value" },
                                beginAtZero: true
                            }
                        }
                    }
                });

                return;
            }

            const months = ["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"];

            const datasets = data.map(item => {
                return {
                    label: item.state,
                    data: [
                        item.jan, item.feb, item.mar, item.apr, item.may, item.jun,
                        item.jul, item.aug, item.sep, item.oct, item.nov, item.dec
                    ],
                    borderWidth: 2
                };
            });

            new Chart(document.getElementById('myChart'), {
                type: chartType,
                data: {
                    labels: months,
                    datasets: datasets
                },
                options: {
                    responsive: true,
                    scales: {
                        y: { beginAtZero: true }
                    }
                }
            });


        }
    });
    $.ajax({
    url: `/preview/mixedchart/${versionId}`,
    type: "GET",
    dataType: "json",
    success: function (res) {
        console.log("Mixed chart data:", res);

        if (res.status !== 'success') {
            console.warn(res.message || 'No data available for mixed chart.');
            return;
        }

        const ctx = document.getElementById('mixedChart').getContext('2d');

        if (window.mixedChart && typeof window.mixedChart.destroy === 'function') {
            window.mixedChart.destroy();
        }
        window.mixedChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: res.labels,
                datasets: res.datasets
            },
            options: {
                responsive: true,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    title: {
                        display: true,
                        text: 'January vs February (Bar + Line)'
                    },
                    legend: { position: 'bottom' }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: { display: true, text: 'January (Bar Axis)' }
                    },
                    y1: {
                        beginAtZero: true,
                        position: 'right',
                        title: { display: true, text: 'February (Line Axis)' },
                        grid: { drawOnChartArea: false }
                    }
                }
            }
        });
    },
    error: function (xhr, status, error) {
        console.error('AJAX error:', status, error);
        alert('Failed to load mixed chart data.');
    }
});



});

</script>

</body>
</html>
