<?php
// Lidhja me DB
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "VivaFresh";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error)
    die("Lidhja dështoi: " . $conn->connect_error);

// Update pos_id
$update_sql = "UPDATE arkataret a
               JOIN arkataret_pos p ON a.sifra_oe = p.pos_vfs
               SET a.arkataret_pos_id = p.id";
$conn->query($update_sql);

// Marrja e të dhënave
$sql = "SELECT a.id, a.shifra_arkatares, a.sifra_oe, a.emri_arkatares, 
               a.shitjet_apos_ne_vlere_euro, a.nr_trans_te_shitjeve_apos,
               a.vlera_euro_trans_skanuara_loyalty, a.nr_trans_te_skanuara_loyalty,
               a.skanimet_e_karteles_te_pikes, a.skanimet_unike_per_konsumator,
               a.pika_user_arkatar, p.pos_vfs, p.numri_arkatareve
        FROM arkataret a
        LEFT JOIN arkataret_pos p ON a.arkataret_pos_id = p.id
        WHERE a.deleted_at IS NULL
        ORDER BY a.sifra_oe * 1 ASC";
$result = $conn->query($sql);

// Totals
$sql_total = "SELECT p.pos_vfs, SUM(a.shitjet_apos_ne_vlere_euro) AS total_shitje, p.numri_arkatareve
              FROM arkataret a
              LEFT JOIN arkataret_pos p ON a.arkataret_pos_id = p.id
              GROUP BY p.pos_vfs, p.numri_arkatareve";
$totals = [];
$result_total_calc = $conn->query($sql_total);
if ($result_total_calc->num_rows > 0) {
    while ($row_total = $result_total_calc->fetch_assoc()) {
        $total_pjestuar = $row_total['numri_arkatareve'] > 0
            ? $row_total['total_shitje'] / $row_total['numri_arkatareve']
            : 0;
        $totals[$row_total['pos_vfs']] = $total_pjestuar * 0.7;
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container-excel">

        <!-- Upload form -->
        <div class="row excel-row">
            <?php include_once 'upload-form.php'; ?>
        </div>

        <!-- Dropdown muajsh -->
        <!-- <div class="row select-date-container">
            <form method="POST" action="start_import.php">
                <label for="muaji">Muaji:</label>
                <select name="muaji" required>
                    <?php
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
                    foreach ($months as $num => $name) {
                        echo "<option value='$num'>$name</option>";
                    }
                    ?>
                </select>

                <label for="viti">Viti:</label>
                <select name="viti" required>
                    <?php
                    $currentYear = date('Y');
                    for ($i = $currentYear; $i <= $currentYear + 5; $i++) {
                        echo "<option value='$i'>$i</option>";
                    }
                    ?>
                </select>

                <button type="submit">Fillo Importin</button>
            </form>


        </div> -->

        <!-- Butoni -->
        <div class="btn-container">
            <button class="btn" id="exportBtn">Shkarko në Excel</button>
        </div>
    </div>
    <!-- Tabela -->
    <?php if ($result->num_rows > 0): ?>
        <table id="tabela" border="1" cellpadding="8" cellspacing="0">
            <tr>
                <th>Id</th>
                <th>Shifra Arkatares</th>
                <th>Sifra Oe</th>
                <th>Emri Arkatares</th>
                <th>Shitjet Apos në Vlerë Euro</th>
                <th>Nr. Trans. Shitjeve Apos</th>
                <th>Vlera Euro Trans. te skanuara Loyalty</th>
                <th>Nr. Trans. te skanuara Loyalty</th>
                <th>Skanimet e Kartelës te Pikës</th>
                <th>Skanimet Unike për Konsumator</th>
                <th>Pika qe eshte perdor user i arkatares</th>
                <th>POS VFS</th>
                <th>Përqindja e skenimit te aplikacionit te Loyalty</th>
                <th>Frekuenca</th>
                <th>Validiteti i Frekuencës</th>
                <th>Bonusi</th>
            </tr>
            <?php $nr_rendor = 1;
            while ($row = $result->fetch_assoc()):
                $perqindja_skanimit = $row['nr_trans_te_shitjeve_apos'] > 0
                    ? (($row['nr_trans_te_skanuara_loyalty'] - $row['skanimet_e_karteles_te_pikes']) / $row['nr_trans_te_shitjeve_apos']) * 100
                    : 0;
                $perqindja_skanimit_formatuar = number_format($perqindja_skanimit, 2, ',', '.') . '%';
                $frekuenca = $row['skanimet_unike_per_konsumator'] > 0
                    ? $row['nr_trans_te_skanuara_loyalty'] / $row['skanimet_unike_per_konsumator']
                    : 0;
                $frekuenca_formatuar = number_format($frekuenca, 2, ',', '.');
                $validiteti_frekuences = $frekuenca > 10 ? "<span style='color:red;font-weight:bold;'>Nuk Kalon</span>" : "<span style='color:green;font-weight:bold;'>Kalon</span>";

                // Bonusi
                $bonusi = null;
                if ($perqindja_skanimit > 90)
                    $bonusi = 70;
                elseif ($perqindja_skanimit > 80)
                    $bonusi = 50;
                elseif ($perqindja_skanimit > 70)
                    $bonusi = 40;
                elseif ($perqindja_skanimit > 60)
                    $bonusi = 30;
                elseif ($perqindja_skanimit > 50)
                    $bonusi = 20;
                if ($bonusi === null)
                    continue;
                ?>
                <tr>
                    <td><?php echo $nr_rendor; ?></td>
                    <td><?php echo $row['shifra_arkatares']; ?></td>
                    <td><?php echo $row['sifra_oe']; ?></td>
                    <td><?php echo $row['emri_arkatares']; ?></td>
                    <td><?php echo $row['shitjet_apos_ne_vlere_euro']; ?></td>
                    <td><?php echo $row['nr_trans_te_shitjeve_apos']; ?></td>
                    <td><?php echo $row['vlera_euro_trans_skanuara_loyalty']; ?></td>
                    <td><?php echo $row['nr_trans_te_skanuara_loyalty']; ?></td>
                    <td><?php echo $row['skanimet_e_karteles_te_pikes']; ?></td>
                    <td><?php echo $row['skanimet_unike_per_konsumator']; ?></td>
                    <td><?php echo $row['pika_user_arkatar']; ?></td>
                    <td><?php echo $row['pos_vfs']; ?></td>
                    <td><?php echo $perqindja_skanimit_formatuar; ?></td>
                    <td><?php echo $frekuenca_formatuar; ?></td>
                    <td><?php echo $validiteti_frekuences; ?></td>
                    <td><?php echo $bonusi; ?>€</td>
                </tr>
                <?php $nr_rendor++; endwhile; ?>
        </table>
    <?php else: ?>
        <p>Nuk u gjetën të dhëna.</p>
    <?php endif; ?>

    </div>

    <script src="export.js"></script> <!-- JS i veçantë për export -->
</body>

</html>

<?php $conn->close(); ?>