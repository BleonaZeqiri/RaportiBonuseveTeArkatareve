<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "VivaFresh";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error)
    die("Lidhja deshtoi: " . $conn->connect_error);

$dataPoints = [];
$months = [
    1 => 'Janar',
    2 => 'Shkurt',
    3 => 'Mars',
    4 => 'Prill',
    5 => 'Maj',
    6 => 'Qershor',
    7 => 'Korrik',
    8 => 'Gusht',
    9 => 'Shtator',
    10 => 'Tetor',
    11 => 'Nëntor',
    12 => 'Dhjetor'
];

$sql = "SELECT ib.muaji, ib.viti, SUM(a.bonusi) AS total_bonus
        FROM import_batch ib
        LEFT JOIN arkataret a ON a.import_batch_id = ib.id
        GROUP BY ib.viti, ib.muaji
        ORDER BY ib.viti ASC, ib.muaji ASC";

$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $label = $months[$row['muaji']] . " " . $row['viti'];
        $dataPoints[] = ["label" => $label, "y" => floatval($row['total_bonus'])];
    }
}
$conn->close();
?>

<style>
    #chartWrapper2 {
        text-align: center;
        margin: auto;
        max-width: 900px;
    }

    #downloadBtn2 {
        margin-top: 15px;
        padding: 10px 20px;
        font-size: 16px;
        background-color: #243c65ff;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }

    /* Fsheh watermark CanvasJS */
    #a a {
        display: none !important;
    }
</style>

<div id="chartWrapper2">
    <div id="chartContainer2" style="height: 400px; width: 100%;"></div>
    <button id="downloadBtn2">Download Chart</button>
</div>

<script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>
<script>
    var dataPoints2 = <?php echo json_encode($dataPoints, JSON_NUMERIC_CHECK); ?>;
    var chart2 = new CanvasJS.Chart("chartContainer2", {
        animationEnabled: true,
        theme: "light2",
        title: { text: "Bonuset sipas muajve" },
        axisY: { includeZero: true, title: "Shuma e bonusit" },
        data: [{
            type: "column",
            indexLabelFontColor: "#5A5757",
            indexLabelPlacement: "outside",
            dataPoints: dataPoints2
        }]
    });
    chart2.render();

    document.getElementById("downloadBtn2").addEventListener("click", function () {
        chart2.exportChart({ format: "png" });
    });
</script>