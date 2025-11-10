<!DOCTYPE html>
<html>
<head>
    <title>Version Chart</title>
    <script src="<?= base_url('js/chart.js') ?>"></script>
    <script src="<?= base_url('js/jquery-3.7.1.min.js') ?>"></script>
    <link rel="stylesheet" href="<?= base_url('css/bootstrap.min.css') ?>">
</head>
<body class="p-4">

<a href="<?= base_url('preview/' . $version['id']); ?>" class="btn btn-secondary mb-3">Back</a>
<h4>State-wise Monthly Chart for: <?= esc($version['version_name']) ?></h4>
<hr>

<canvas id="myChart" style="width:100%; max-width:900px;"></canvas>

<script>
$(document).ready(function () {
    const versionId = "<?= esc($version['id']); ?>";

    $.ajax({
        url: `/preview/chartData/${versionId}`,
        type: 'GET',
        success: function (data) {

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
                type: 'bar', 
                data: {
                    labels: months,
                    datasets: datasets
                },
                options: {
                    responsive: true,
                    plugins: {
                        title: {
                            display: true,
                            text: 'State-wise Month-Wise Total'
                        }
                    },
                    scales: {
                        y: { beginAtZero: true }
                    }
                }
            });
        }
    });

});
</script>

</body>
</html>
