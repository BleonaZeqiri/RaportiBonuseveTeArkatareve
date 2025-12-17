<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "VivaFresh";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error)
    die("Lidhja dështoi: " . $conn->connect_error);

if (isset($_POST['mark_deleted'])) {
    $sql = "UPDATE arkataret SET deleted_at = NOW() WHERE deleted_at IS NULL";
    $conn->query($sql);
}
$conn->close();
?>