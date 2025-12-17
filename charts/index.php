<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "VivaFresh";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error)
    die("Lidhja deshtoi: " . $conn->connect_error);

$dataPoints = [];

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
}
$conn->close();
?>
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
<div class="chart-wrapper" style="text-align:center;">
    <div id="chartContainer1" style="height: 400px; width: 100%;"></div>
    <button id="downloadBtn1"
        style="margin-top:15px;padding:10px 20px;font-size:16px;background-color:#243c65ff;color:white;border:none;border-radius:5px;cursor:pointer;">
        Download Chart
    </button>
</div>

<script>
    var dataPoints1 = <?php echo json_encode($dataPoints, JSON_NUMERIC_CHECK); ?>;
    var chart1 = new CanvasJS.Chart("chartContainer1", {
        theme: "light2",
        animationEnabled: true,
        title: { text: "Bonuset sipas pikave POS" },
        legend: {
            verticalAlign: "center",
            horizontalAlign: "right"
        },
        data: [{
            type: "pie",
            showInLegend: true,
            legendText: "{label}",
            yValueFormatString: "#,##0.00",
            dataPoints: dataPoints1
        }]
    });

    chart1.render();

    // download button
    document.getElementById("downloadBtn1").addEventListener("click", function () {
        chart1.exportChart({ format: "png" });
    });
</script>