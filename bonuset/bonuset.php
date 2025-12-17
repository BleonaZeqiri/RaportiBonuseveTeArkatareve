<?php
session_start();
$con = mysqli_connect("localhost", "root", "", "VivaFresh");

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

$currentYear = date('Y');
$selectedMonth = $selectedYear = $selectedSifraOE = $selectedEmri = null;

if (isset($_POST['filter_btn'])) {
    $selectedMonth = (int) $_POST['muaji'];
    $selectedYear = (int) $_POST['viti'];
    $selectedSifraOE = mysqli_real_escape_string($con, $_POST['sifra_oe']);
    $selectedEmri = !empty($_POST['emri_arkatares']) ? mysqli_real_escape_string($con, $_POST['emri_arkatares']) : null;
}

// lista e sifra_oe
$resOE = mysqli_query($con, "SELECT DISTINCT sifra_oe FROM arkataret     ORDER BY CAST(sifra_oe AS UNSIGNED) ASC");
$sifraOEList = [];
while ($row = mysqli_fetch_assoc($resOE)) {
    $sifraOEList[] = $row['sifra_oe'];
}

// merr import_batch_id
$batch_id = null;
if ($selectedMonth && $selectedYear) {
    $resBatch = mysqli_query($con, "SELECT id FROM import_batch WHERE muaji='$selectedMonth' AND viti='$selectedYear' LIMIT 1");
    if (mysqli_num_rows($resBatch) > 0) {
        $row = mysqli_fetch_assoc($resBatch);
        $batch_id = $row['id'];
    }
}



// lista e emrave sipas sifra_oe, vetëm kur është selektuar
$emriList = [];
if (!empty($selectedSifraOE) && $selectedSifraOE !== "all") {
    $resEmri = mysqli_query($con, "SELECT DISTINCT emri_arkatares FROM arkataret 
                                   WHERE sifra_oe='$selectedSifraOE'
                                   ORDER BY emri_arkatares ASC");
    while ($row = mysqli_fetch_assoc($resEmri)) {
        $emriList[] = $row['emri_arkatares'];
    }
}

$filterBonusi = false;
if (isset($_POST['filter_btn'])) {
    $selectedMonth = (int) $_POST['muaji'];
    $selectedYear = (int) $_POST['viti'];
    $selectedSifraOE = $_POST['sifra_oe'];
    $selectedEmri = !empty($_POST['emri_arkatares']) ? mysqli_real_escape_string($con, $_POST['emri_arkatares']) : null;
    $filterBonusi = isset($_POST['vetem_bonus']); // kontrollojmë nëse është selektuar
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Filtrimi i Arkatareve</title>
    <link href="../style.css" rel="stylesheet" type="text/css">

    <style>
        form {
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
            align-items: baseline;
        }

        .button-container {
            width: 100%;
            display: flex;
            gap: 10px;
            justify-content: space-between;
        }

        .btn {
            padding: 5px 20px;
        }

        .btn:hover {
            color: white;
        }

        select {
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 14px;
            cursor: pointer;
            height: 72%;
            padding: 7px;
        }

        select:focus-visible {
            border: 1px solid #ccc;

        }
    </style>
</head>

<body>
    <h3>Filtrimi i Arkatareve sipas Muajit, Vitit, Sifra OE dhe Emrit</h3>

    <form method="POST">
        <label>Muaji:</label>
        <select name="muaji" required>
            <option value="0" <?= ($selectedMonth === 0 ? 'selected' : '') ?>>Të gjithë muajt</option>
            <?php for ($i = 1; $i <= 12; $i++):
                $sel = ($selectedMonth == $i) ? 'selected' : ''; ?>
                <option value="<?= $i ?>" <?= $sel ?>><?= $months[$i] ?></option>
            <?php endfor; ?>
        </select>


        <label>Viti:</label>
        <select name="viti" required>
            <?php for ($i = $currentYear; $i <= $currentYear + 5; $i++):
                $sel = ($selectedYear == $i) ? 'selected' : ''; ?>
                <option value="<?= $i ?>" <?= $sel ?>><?= $i ?></option>
            <?php endfor; ?>
        </select>

        <label>Sifra OE:</label>
        <select name="sifra_oe" required>
            <option value="">--Zgjidh--</option>
            <option value="all" <?= ($selectedSifraOE === "all" ? 'selected' : '') ?>>Të gjitha</option>
            <?php foreach ($sifraOEList as $oe):
                $sel = ($selectedSifraOE == $oe) ? 'selected' : ''; ?>
                <option value="<?= $oe ?>" <?= $sel ?>><?= $oe ?></option>
            <?php endforeach; ?>
        </select>

        <?php if (!empty($emriList)): ?>
            <label>Emri Arkatares:</label>
            <select name="emri_arkatares">
                <option value="">--Zgjidh Emrin--</option>
                <?php foreach ($emriList as $emri):
                    $sel = ($selectedEmri == $emri) ? 'selected' : ''; ?>
                    <option value="<?= $emri ?>" <?= $sel ?>><?= $emri ?></option>
                <?php endforeach; ?>
            </select>
        <?php endif; ?>
        <label>
            <input type="checkbox" name="vetem_bonus" value="1" <?= $filterBonusi ? 'checked' : '' ?>>
            Vetëm arkataret me Bonus
        </label>

        <button type="submit" name="filter_btn" class="btn">Filtro</button>
    </form>

    <?php

    if ($selectedYear && $selectedSifraOE) {
        $query = "SELECT a.sifra_oe, a.shifra_arkatares, a.emri_arkatares, a.bonusi, b.muaji, b.viti
                  FROM arkataret a
                  JOIN import_batch b ON a.import_batch_id = b.id
                  WHERE b.viti='$selectedYear'";

        if ($selectedSifraOE !== "all" && !empty($selectedSifraOE)) {
            $query .= " AND a.sifra_oe='$selectedSifraOE'";
        }

        if ($selectedMonth > 0) {
            $query .= " AND b.muaji='$selectedMonth'";
        }
        if ($selectedEmri) {
            $query .= " AND a.emri_arkatares='$selectedEmri'";
        }
        if ($filterBonusi) {
            $query .= " AND a.bonusi IS NOT NULL AND a.bonusi > 0";
        }

        $query .= " ORDER BY b.viti, b.muaji, CAST(a.sifra_oe AS UNSIGNED) ASC, a.shifra_arkatares ASC";




        $resData = mysqli_query($con, $query);
        if (mysqli_num_rows($resData) > 0) {
            echo "<table>
    <tr>
        <th>Nr</th>
        <th>Muaji</th>
        <th>Sifra OE</th>
        <th>Shifra Arkatares</th>
        <th>Emri Arkatares</th>
        <th>Bonusi (€)</th>
    </tr>";
            $nr = 1;
            $totalBonusi = 0;
            while ($row = mysqli_fetch_assoc($resData)) {
                $muajiText = $months[(int) $row['muaji']] . " " . $row['viti'];
                $bonusi = !empty($row['bonusi']) ? $row['bonusi'] : 0;
                $totalBonusi += (float) $bonusi;
                echo "<tr>
        <td>{$nr}</td>
        <td>{$muajiText}</td>
        <td>{$row['sifra_oe']}</td>
        <td>{$row['shifra_arkatares']}</td>
        <td>{$row['emri_arkatares']}</td>
        <td>{$bonusi} €</td>
    </tr>";
                $nr++;
            }

            echo "</table>";

            // Shfaqim totalin
            echo "<div style='margin-top:15px; display:flex; justify-content:flex-end;'>
            <div style='padding:10px 20px; border:2px solid red; 
                        font-size:18px; font-weight:bold;'>
                Totali i Bonusit: {$totalBonusi} €
            </div>
          </div>";
        } else {
            echo "<p style='color:red;'>Nuk ka të dhëna për këtë kombinim.</p>";
        }
    }
    ?>
</body>

</html>