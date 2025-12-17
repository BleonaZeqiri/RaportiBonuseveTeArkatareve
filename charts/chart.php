<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "VivaFresh";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error)
    die("Lidhja deshtoi: " . $conn->connect_error);

// Emrat e muajve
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

// Marrim vitin aktual
$currentYear = date("Y");

// Lexojmë filtrat
$selectedMonth = isset($_POST['muaji']) ? (int) $_POST['muaji'] : 1;
$selectedYear = isset($_POST['viti']) ? (int) $_POST['viti'] : $currentYear;

$dataPoints = [];

// Gjej import_batch_id sipas muaj/viti
$batch_id = null;
if ($selectedMonth && $selectedYear) {
    $res = $conn->query("SELECT id FROM import_batch 
                         WHERE muaji='$selectedMonth' AND viti='$selectedYear' LIMIT 1");
    if ($res && $res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $batch_id = $row['id'];
    }
}

// Nëse gjetëm batch → mbushim chart
if ($batch_id) {
    $sql = "SELECT arkataret_pos_id, SUM(bonusi) as total_bonus
            FROM arkataret
            WHERE bonusi > 0 AND import_batch_id = $batch_id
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
        $dataPoints[] = ["label" => "Nuk ka të dhëna", "y" => 0];
    }
} else {
    $dataPoints[] = ["label" => "Nuk ka të dhëna", "y" => 0];
}

$conn->close();
?>

<style>
    body {
        font-family: Arial, sans-serif;
    }

    .chart-wrapper {
        text-align: center;
        margin: auto;
        max-width: 900px;
    }

    form {
        margin-bottom: 20px;
        display: flex;
        gap: 10px;
        justify-content: center;
        align-items: center;
    }

    select,
    button {
        padding: 7px 12px;
        font-size: 14px;
    }

    #downloadBtnFilter,
    .btn {
        padding: 8px 20px;
        font-size: 16px;
        background-color: #243c65ff;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }

    .btn:hover {
        color: white;

    }
</style>

<div class="chart-wrapper">
    <!-- Form filtrimi -->
    <form method="POST">
        <label>Muaji:</label>
        <select name="muaji" required>
            <option value="">--Zgjidh--</option>
            <?php foreach ($months as $num => $name): ?>
                <option value="<?= $num ?>" <?= ($selectedMonth == $num ? 'selected' : '') ?>>
                    <?= $name ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Viti:</label>
        <select name="viti" required>
            <?php for ($i = $currentYear - 2; $i <= $currentYear + 2; $i++): ?>
                <option value="<?= $i ?>" <?= ($selectedYear == $i ? 'selected' : '') ?>>
                    <?= $i ?>
                </option>
            <?php endfor; ?>
        </select>

        <button type="submit" class="btn">Filtro</button>
    </form>

    <!-- Chart -->
    <div id="chartContainerFilter" style="height: 400px; width: 100%;"></div>
    <button id="downloadBtnFilter">Download Chart</button>
</div>

<script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>
<script>
    // Merr muajin dhe vitin nga PHP
    var selectedMonth = "<?php echo $selectedMonth; ?>";
    var selectedYear = "<?php echo $selectedYear; ?>";
    var months = <?php echo json_encode($months); ?>;

    // Krijo tekstin për titull
    var chartTitle = "Bonuset sipas pikave POS: ";
    if (selectedMonth && selectedYear) {
        chartTitle += months[selectedMonth] + " " + selectedYear;
    }

    var dataPointsFilter = <?php echo json_encode($dataPoints, JSON_NUMERIC_CHECK); ?>;
    var chartFilter = new CanvasJS.Chart("chartContainerFilter", {
        theme: "light2",
        animationEnabled: true,
        title: { text: chartTitle },
        legend: { verticalAlign: "center", horizontalAlign: "right" },
        data: [{
            type: "pie",
            showInLegend: true,
            legendText: "{label}",
            yValueFormatString: "#,##0.00",
            dataPoints: dataPointsFilter
        }]
    });
    chartFilter.render();

    document.getElementById("downloadBtnFilter").addEventListener("click", function () {
        chartFilter.exportChart({ format: "png" });
    });
</script>