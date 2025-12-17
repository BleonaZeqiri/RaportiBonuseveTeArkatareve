<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "VivaFresh";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error)
    die("Connection failed: " . $conn->connect_error);

$pos_id = isset($_POST['pos_id']) ? (int) $_POST['pos_id'] : 0;
$arkatare_id = isset($_POST['arkatare_id']) ? (int) $_POST['arkatare_id'] : 0;
$bonus_code = isset($_POST['bonus_code']) ? trim($_POST['bonus_code']) : '';

if (!$pos_id || !$arkatare_id) {
    echo "<div style='color:red;'>Ju lutem zgjidh POS dhe arkatare.</div>";
    exit;
}
if ($bonus_code === '') {
    echo "<div style='color:red;'>Ju lutem vendosni kodin për të parë bonusin.</div>";
    exit;
}

// Merr rreshtin e fundit të arkatares sipas id-së (arkatare_id vjen nga fetch_arkatare.php)

$stmt = $conn->prepare("
    SELECT a.*, p.pos_vfs
    FROM arkataret a
    LEFT JOIN arkataret_pos p ON a.arkataret_pos_id = p.id
    WHERE a.id = ?
    ORDER BY a.import_batch_id DESC
    LIMIT 1
");

$stmt->bind_param("i", $arkatare_id);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows == 0) {
    echo "<div style='color:red;'>Nuk u gjetën të dhëna për arkataren.</div>";
    exit;
}
$row = $res->fetch_assoc();

// Verifikimi i kodit të arkatares
$emri = $row['emri_arkatares'];
$stmt2 = $conn->prepare("SELECT kodi FROM emri_arkatareve WHERE emri_arkatares = ? LIMIT 1");
$stmt2->bind_param("s", $emri);
$stmt2->execute();
$res2 = $stmt2->get_result();
if ($res2->num_rows == 0) {
    echo "<div style='color:red;'>Nuk u gjet kodi për këtë arkatare.</div>";
    exit;
}
$expected_code = $res2->fetch_assoc()['kodi'];
if ($expected_code !== $bonus_code) {
    echo "<div style='color:red;'>Kodi i gabuar!</div>";
    exit;
}

// Shfaq bonusin
$bonusi = $row['bonusi'] ?? 0;
echo "<div style='font-size:20px; font-weight:bold; margin-bottom:12px;'>Bonusi: " . htmlspecialchars($bonusi) . " €</div>";

// Shfaq tabelën me të dhënat e arkatares (nga created_at më i fundit)
echo "<table style='width:100%; border-collapse:collapse;' border='1' cellpadding='8'>";
echo "<tr style='background:#0d4058; color:#fff;'>
        <th>Id</th>
        <th>Shifra Arkatares</th>
        <th>Sifra Oe</th>
        <th>Emri Arkatares</th>
        <th>Shitjet Apos (€)</th>
        <th>Nr. Trans. Shitjeve</th>
        <th>Vlera € Loyalty</th>
        <th>Nr. Trans. Loyalty</th>
        <th>Skanimet Kartelës</th>
        <th>Skanimet Unike</th>
        <th>Pika User</th>
        <th>POS VFS</th>
        <th>Bonusi</th>
        <th>Data Importit</th>
      </tr>";

echo "<tr>
        <td>" . htmlspecialchars($row['id']) . "</td>
        <td>" . htmlspecialchars($row['shifra_arkatares']) . "</td>
        <td>" . htmlspecialchars($row['sifra_oe']) . "</td>
        <td>" . htmlspecialchars($row['emri_arkatares']) . "</td>
        <td>" . htmlspecialchars($row['shitjet_apos_ne_vlere_euro']) . "</td>
        <td>" . htmlspecialchars($row['nr_trans_te_shitjeve_apos']) . "</td>
        <td>" . htmlspecialchars($row['vlera_euro_trans_skanuara_loyalty']) . "</td>
        <td>" . htmlspecialchars($row['nr_trans_te_skanuara_loyalty']) . "</td>
        <td>" . htmlspecialchars($row['skanimet_e_karteles_te_pikes']) . "</td>
        <td>" . htmlspecialchars($row['skanimet_unike_per_konsumator']) . "</td>
        <td>" . htmlspecialchars($row['pika_user_arkatar']) . "</td>
        <td>" . htmlspecialchars($row['pos_vfs']) . "</td>
        <td>" . htmlspecialchars($bonusi) . "</td>
        <td>" . htmlspecialchars($row['created_at']) . "</td>
      </tr>";
echo "</table>";

$conn->close();
