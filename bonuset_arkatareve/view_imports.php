<?php
session_start();
$con = mysqli_connect("localhost", "root", "", "VivaFresh");

// Kontrollo lidhjen
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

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
$selectedMonth = $selectedYear = null;
$filterBonusi = false;

// Filtro të zakonshëm
if (isset($_POST['filter_btn'])) {
    $selectedMonth = (int) $_POST['muaji'];
    $selectedYear = (int) $_POST['viti'];
}

// Filtro vetëm arkataret me bonuse
if (isset($_POST['filter_bonus_btn'])) {
    $selectedMonth = (int) $_POST['muaji'];
    $selectedYear = (int) $_POST['viti'];
    $filterBonusi = true;
}

// DELETE button
if (isset($_POST['delete_btn'])) {
    $delMonth = (int) $_POST['muaji'];
    $delYear = (int) $_POST['viti'];

    $resBatch = mysqli_query($con, "SELECT id FROM import_batch WHERE muaji='$delMonth' AND viti='$delYear' LIMIT 1");
    if (!$resBatch)
        die("Query error: " . mysqli_error($con));

    if (mysqli_num_rows($resBatch) > 0) {
        $batchRow = mysqli_fetch_assoc($resBatch);
        $batchId = $batchRow['id'];

        $delRes = mysqli_query($con, "DELETE FROM arkataret WHERE import_batch_id='$batchId'");
        if ($delRes) {
            $checkRemaining = mysqli_query($con, "SELECT COUNT(*) as cnt FROM arkataret WHERE import_batch_id='$batchId'");
            $rowCount = mysqli_fetch_assoc($checkRemaining);

            if ($rowCount['cnt'] == 0) {
                mysqli_query($con, "DELETE FROM import_batch WHERE id='$batchId'");
            }

            $deleteMessage = "Të dhënat për muajin {$months[$delMonth]} $delYear u fshinë me sukses!";
        } else {
            $deleteMessage = "Gabim gjatë fshirjes së të dhënave: " . mysqli_error($con);
        }
    } else {
        $deleteMessage = "Nuk u gjet import për këtë muaj dhe vit.";
    }
}

// Merr import_batch_id për muaj/vitin e zgjedhur
$batch_id = null;
if ($selectedMonth && $selectedYear) {
    $res = mysqli_query($con, "SELECT id FROM import_batch WHERE muaji='$selectedMonth' AND viti='$selectedYear' LIMIT 1");
    if ($res && mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);
        $batch_id = $row['id'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Shfaq Importet</title>
    <link href="../style.css" rel="stylesheet" type="text/css">
    <style>
        form {
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
            align-items: center;
            /* flex-wrap: wrap; */
        }

        .button-container {
            width: 100%;
            display: flex;
            gap: 10px;
            justify-content: space-between;
            flex-wrap: wrap;
            margin-top: 10px;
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

        .message {
            color: green;
            font-weight: bold;
            margin-bottom: 15px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
        }

        table,
        th,
        td {
            border: 1px solid #ccc;
        }

        th,
        td {
            padding: 8px;
            text-align: left;
        }
    </style>
</head>

<body>

    <h3>Shfaq Importet për Muajin dhe Vitin e Zgjedhur</h3>

    <?php
    if (isset($deleteMessage)) {
        echo "<p class='message'>{$deleteMessage}</p>";
    }
    ?>

    <form method="POST" action="">
        <label>Muaji:</label>
        <select name="muaji" required>
            <?php
            for ($i = 1; $i <= 12; $i++) {
                $sel = (isset($selectedMonth) && $selectedMonth == $i) ? 'selected' : '';
                echo "<option value='$i' $sel>{$months[$i]}</option>";
            }
            ?>
        </select>

        <label>Viti:</label>
        <select name="viti" required>
            <?php
            for ($i = $currentYear; $i <= $currentYear + 5; $i++) {
                $sel = (isset($selectedYear) && $selectedYear == $i) ? 'selected' : '';
                echo "<option value='$i' $sel>$i</option>";
            }
            ?>
        </select>

        <div class="button-container">
            <div>
                <button type="submit" name="filter_btn" class="btn">Filtro</button>
                <button type="submit" name="filter_bonus_btn" class="btn">Filtro Bonuse</button>
            </div>

            <button type="submit" name="delete_btn" class="btn"
                onclick="return confirm('Jeni i sigurt që dëshironi të fshini importin?')">Delete</button>
        </div>
    </form>

    <?php
    $numRows = 0;
    if ($batch_id) {
        $query = "SELECT * FROM arkataret WHERE import_batch_id='$batch_id'";
        if ($filterBonusi) {
            $query .= " AND bonusi > 0";
        }
        $query .= " ORDER BY CAST(sifra_oe AS UNSIGNED) ASC";
        $resData = mysqli_query($con, $query);
        $numRows = mysqli_num_rows($resData);
    }

    if ($numRows > 0) {
        $counter = 1;
        echo "<table>
    <tr>
        <th>Id</th>
        <th>Shifra Arkatares</th>
        <th>Sifra OE</th>
        <th>Emri</th>
        <th>Shitjet Apos (€)</th>
        <th>Nr Trans Apos</th>
        <th>Vlera Loyalty (€)</th>
        <th>Nr Trans Loyalty</th>
        <th>Skanimet Kartelë</th>
        <th>Skanimet Unike</th>
        <th>Pika User</th>
        <th>Bonusi</th>
    </tr>";

        while ($row = mysqli_fetch_assoc($resData)) {
            $bonusi = $row['bonusi'] !== null ? $row['bonusi'] : 0;
            echo "<tr>
            <td>{$counter}</td>
            <td>{$row['shifra_arkatares']}</td>
            <td>{$row['sifra_oe']}</td>
            <td>{$row['emri_arkatares']}</td>
            <td>{$row['shitjet_apos_ne_vlere_euro']}</td>
            <td>{$row['nr_trans_te_shitjeve_apos']}</td>
            <td>{$row['vlera_euro_trans_skanuara_loyalty']}</td>
            <td>{$row['nr_trans_te_skanuara_loyalty']}</td>
            <td>{$row['skanimet_e_karteles_te_pikes']}</td>
            <td>{$row['skanimet_unike_per_konsumator']}</td>
            <td>{$row['pika_user_arkatar']}</td>
            <td>{$bonusi} €</td>
        </tr>";
            $counter++;
        }
        echo "</table>";
    } else {
        echo "<p style='color:red;'>Nuk ka të dhëna për këtë muaj dhe vit.</p>";
    }
    ?>
</body>

</html>