<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "VivaFresh";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error)
    die("Lidhja deshtoi: " . $conn->connect_error);

$dataPoints = [];

// Gjej import_batch_id më të fundit
$latestBatchResult = $conn->query("SELECT MAX(import_batch_id) AS latest_batch FROM arkataret");
$latestBatchRow = $latestBatchResult->fetch_assoc();
$latestBatch = $latestBatchRow['latest_batch'] ?? null;

if ($latestBatch) {
    $sql = "SELECT arkataret_pos_id, SUM(bonusi) as total_bonus
            FROM arkataret
            WHERE bonusi > 0 AND import_batch_id = $latestBatch
            GROUP BY arkataret_pos_id
            ORDER BY CAST(arkataret_pos_id AS UNSIGNED) ASC";

    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $dataPoints[] = [
                "label" => "Pika " . $row["arkataret_pos_id"],
                "y" => floatval($row["total_bonus"])
            ];
        }
    } else {
        $dataPoints[] = ["label" => "Nuk ka të dhëna", "y" => 1];
    }
} else {
    $dataPoints[] = ["label" => "Nuk ka të dhëna", "y" => 1];
}

$conn->close();
?>


<!DOCTYPE HTML>
<html>

<head>
    <script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .chart-wrapper {
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 100%;
            max-width: 900px;
            margin: auto;
        }

        #chartContainer {
            width: 100%;
            height: 400px;
        }

        #downloadBtn {
            margin-top: 15px;
            padding: 10px 20px;
            font-size: 16px;
            background-color: #243c65ff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        #downloadBtn:hover {
            background-color: #243c65ff;
        }

        a {
            display: none;
        }
    </style>
</head>

<body>
    <div class="chart-wrapper">

        <div id="chartContainer"></div>
        <button id="downloadBtn">Download Chart</button>

    </div>

    <script>
        var dataPoints = <?php echo json_encode($dataPoints, JSON_NUMERIC_CHECK); ?>;
        var chart;

        function renderChart() {
            if (chart) chart.destroy();

            var legendSettings = (window.innerWidth <= 768)
                ? { horizontalAlign: "center", verticalAlign: "bottom" }
                : { horizontalAlign: "right", verticalAlign: "center" };

            chart = new CanvasJS.Chart("chartContainer", {
                theme: "light2",
                animationEnabled: true,
                title: { text: "Bonuset sipas pikave POS", margin: 20 },
                legend: legendSettings,
                data: [{
                    type: "pie",
                    showInLegend: true,
                    legendText: "{label}",
                    yValueFormatString: "#,##0.00",
                    dataPoints: dataPoints
                }]
            });

            chart.render();
        }

        window.onload = renderChart;

        // Debounce resize
        let resizeTimeout;
        window.onresize = function () {
            clearTimeout(resizeTimeout);
            resizeTimeout = setTimeout(renderChart, 200);
        };

        // Download chart as PNG
        document.getElementById("downloadBtn").addEventListener("click", function () {
            chart.exportChart({ format: "png" });
        });
    </script>
</body>

</html>