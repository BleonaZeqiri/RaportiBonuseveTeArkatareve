<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "VivaFresh";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error)
    die("Connection failed: " . $conn->connect_error);

$pos_id = isset($_POST['pos_id']) ? (int) $_POST['pos_id'] : 0;
if (!$pos_id) {
    echo '<option value="">-- Zgjidh Arkatare --</option>';
    exit;
}

// Marrim PER ARKATARET vetem rreshtin me created_at me te fundit per secilin emri_arkatares
$sql = "
SELECT a.id, a.emri_arkatares
FROM arkataret a
WHERE a.arkataret_pos_id = ?
  AND a.emri_arkatares <> 'Administratori'
  AND a.import_batch_id = (
      SELECT MAX(a2.import_batch_id) 
      FROM arkataret a2 
      WHERE a2.emri_arkatares = a.emri_arkatares
  )
ORDER BY a.emri_arkatares ASC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $pos_id);
$stmt->execute();
$result = $stmt->get_result();

$options = '<option value="">-- Zgjidh Arkatare --</option>';
while ($row = $result->fetch_assoc()) {
    $options .= '<option value="' . (int) $row['id'] . '">' . htmlspecialchars($row['emri_arkatares']) . '</option>';
}
echo $options;
$conn->close();
