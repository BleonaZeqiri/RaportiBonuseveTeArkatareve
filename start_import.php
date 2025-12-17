<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "VivaFresh";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error)
    die("Lidhja dështoi: " . $conn->connect_error);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $muaji = (int) $_POST['muaji'];
    $viti = (int) $_POST['viti'];

    // Shto import_batch
    $stmt = $conn->prepare("INSERT INTO import_batch (muaji, viti) VALUES (?, ?)");
    $stmt->bind_param("ii", $muaji, $viti);
    $stmt->execute();
    $import_batch_id = $stmt->insert_id;
    $stmt->close();

    // Ruaj import_batch_id në sesion për upload
    $_SESSION['import_batch_id'] = $import_batch_id;

    // Redirect tek forma e upload-it
    header("Location: upload-form.php");
    exit();
}

$conn->close();
?>