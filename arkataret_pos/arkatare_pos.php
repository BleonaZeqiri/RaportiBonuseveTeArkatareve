<?php
// Database connection details
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "VivaFresh";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Lidhja dështoi: " . $conn->connect_error);
}

// Initialize edit variables
$edit_id = '';
$edit_pos_vfs = '';
$edit_numri_arkatareve = '';

// Fetch data for edit
if (isset($_GET['edit_id'])) {
    $edit_id = $_GET['edit_id'];
    $sql_edit = "SELECT * FROM arkataret_pos WHERE id = $edit_id";
    $result_edit = $conn->query($sql_edit);

    if ($result_edit->num_rows == 1) {
        $row_edit = $result_edit->fetch_assoc();
        $edit_pos_vfs = $row_edit['pos_vfs'];
        $edit_numri_arkatareve = $row_edit['numri_arkatareve'];
    }
}

// Handle form submission (Insert or Update)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $pos_vfs = $conn->real_escape_string($_POST['pos_vfs']);
    $numri_arkatareve = $_POST['numri_arkatareve'];

    if (isset($_POST['edit_mode']) && $_POST['edit_mode'] === "1") {
        // Update existing row AND set id = pos_vfs
        $new_id = $pos_vfs;
        $current_id = intval($_GET['edit_id']);

        // Check if the new ID already exists (to prevent duplicate PK error)
        $check_sql = "SELECT id FROM arkataret_pos WHERE id='$new_id' AND id<>$current_id";
        $check_result = $conn->query($check_sql);

        if ($check_result->num_rows > 0) {
            echo "<script>alert('Gabim: ID ekziston tashmë. Zgjidh një POS VFS tjetër.');</script>";
        } else {
            $sql_update = "UPDATE arkataret_pos 
                           SET pos_vfs='$pos_vfs', id='$new_id', numri_arkatareve='$numri_arkatareve'
                           WHERE id=$current_id";
            if ($conn->query($sql_update) === TRUE) {
                echo "<script>alert('Të dhënat u përditësuan me sukses!');</script>";
            } else {
                echo "<script>alert('Gabim gjatë përditësimit: " . $conn->error . "');</script>";
            }
        }
    } else {
        // Insert new row (id = pos_vfs)
        $id = $pos_vfs;
        $check_sql = "SELECT id FROM arkataret_pos WHERE id='$id'";
        $check_result = $conn->query($check_sql);
        if ($check_result->num_rows > 0) {
            echo "<script>alert('Gabim: ID ekziston tashmë. Zgjidh një POS VFS tjetër.');</script>";
        } else {
            $sql_insert = "INSERT INTO arkataret_pos (id, pos_vfs, numri_arkatareve)
                           VALUES ('$id', '$pos_vfs', '$numri_arkatareve')";
            if ($conn->query($sql_insert) === TRUE) {
                echo "<script>alert('Të dhënat u shtuan me sukses!');</script>";
            } else {
                echo "<script>alert('Gabim gjatë shtimit të të dhënave: " . $conn->error . "');</script>";
            }
        }
    }

    echo "<script>window.location.href = window.location.pathname;</script>";
}




// Handle delete
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $sql_delete = "DELETE FROM arkataret_pos WHERE id = $delete_id";

    if ($conn->query($sql_delete) === TRUE) {
        echo "<script>alert('Rreshti u fshi me sukses!');</script>";
        echo "<script>window.location.href = window.location.pathname;</script>";
    } else {
        echo "<script>alert('Gabim gjatë fshirjes: " . $conn->error . "');</script>";
    }
}

// Fetch all rows
$sql = "SELECT id, pos_vfs, numri_arkatareve FROM arkataret_pos";
$result = $conn->query($sql);

// Start HTML
echo "<!DOCTYPE html>";
echo "<html lang='en'>";
echo "<head>";
echo "<meta charset='UTF-8'>";
echo "<title>Arkataret POS</title>";
echo "<style>
        body {
            font-family: Arial, sans-serif;
        }
        table {
            border-collapse: collapse;
            width: 60%;
            margin: 20px auto;
        }
        th, td {
            border: 1px solid #333;
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #28324c;
            color: #fff;
        }
        .add-button {
            display: block;
            width: 120px;
            margin: 20px auto;
            padding: 10px;
            background-color: #28324c;
            color: #fff;
            text-align: center;
            text-decoration: none;
            border-radius: 5px;
            cursor: pointer;
            border:none;
        }
        .add-button:hover {
            background-color: #28324c;
        }
        .delete-button, .edit-button {
            background: #28324c;
            color: #ffff;
            padding: 6px 16px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 14px;
        }
        .delete-button:hover, .edit-button:hover {
            padding: 5px 15px;
            background-color: #fff;
            color: #28324c;
            border: 1px solid #28324c;
        }
        .modal {
            display: none; 
            position: fixed; 
            z-index: 1; 
            left: 0;
            top: 0;
            width: 100%; 
            height: 100%; 
            overflow: auto; 
            background-color: rgba(0,0,0,0.4); 
        }
        .modal-content {
            background-color: #fff;
            margin: 10% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 30%;
            border-radius: 8px;
        }
        .close {
            color: #aaa;
            float: right;
            font-size: 24px;
            font-weight: bold;
            cursor: pointer;
        }
        .close:hover {
            color: black;
        }
        input[type='text'], input[type='number'] {
            width: 95%;
            padding: 8px;
            margin: 5px 0;
        }
        input[type='submit'] {
            width: 100%;
            padding: 10px;
            background-color: #0d4058;
            color: #fff;
            border: none;
            border-radius: 5px;
        }
        input[type='submit']:hover {
            background-color: #083040;
        }
@media only screen and (max-width: 767px) {
    .mobile-scroll {
        overflow-x: auto;
    }
    .mobile-scroll table {
        width: 100%; /* ruan tabelën në desktop normal */
        min-width: 500px; /* siguron që kolona nuk tkurren shumë */
    }
    .text{
    font-size:20px;
     }

}

      </style>";
echo "</head>";
echo "<body>";

echo "<h2 style='text-align: center;' class='text'>Të dhënat nga Arkataret Pos</h2>";
echo "<button class='add-button' onclick='openModal()'>" . (isset($_GET['edit_id']) ? "Përditëso" : "Shto Pos") . "</button>";

// Modal Form
echo "
<div id='myModal' class='modal'>
  <div class='modal-content'>
    <span class='close' onclick='closeModal()'>&times;</span>
    <h3>" . (isset($_GET['edit_id']) ? "Përditëso Arkatarin" : "Shto Arkatar të Ri") . "</h3>
<form method='POST'>
    <input type='hidden' name='edit_mode' value='" . (isset($_GET['edit_id']) ? "1" : "0") . "'>
    
    <label>POS VFS:</label><br>
    <input type='text' name='pos_vfs' value='" . htmlspecialchars($edit_pos_vfs) . "' required><br>
    
    <label>Numri i Arkatareve:</label><br>
    <input type='number' name='numri_arkatareve' value='" . htmlspecialchars($edit_numri_arkatareve) . "' required><br><br>
    
    <input type='submit' value='" . (isset($_GET['edit_id']) ? "Përditëso" : "Shto") . "'>
</form>




  </div>
</div>
";


// Table
$nr_id = 1;
if ($result->num_rows > 0) {
    echo "<div class='mobile-scroll'>"; // rrethimi i tabelës
    echo "<table>";
    echo "<tr><th>ID</th><th>POS VFS</th><th>Numri i Arkatareve</th><th>Edit</th><th>Delete</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>{$nr_id}</td>";
        echo "<td>" . $row["pos_vfs"] . "</td>";
        echo "<td>" . $row["numri_arkatareve"] . "</td>";
        echo "<td><a class='edit-button' href='?edit_id=" . $row["id"] . "'>Edit</a></td>";
        echo "<td><a class='delete-button' href='?delete_id=" . $row["id"] . "' onclick='return confirm(\"A je i sigurt që dëshiron ta fshish këtë rresht?\")'>Delete</a></td>";
        echo "</tr>";
        $nr_id++;
    }
    echo "</table>";
    echo "</div>";

} else {
    echo "<p style='text-align: center;'>Nuk ka të dhëna në tabelë.</p>";
}

// JavaScript
echo "<script>
function openModal() {
    document.getElementById('myModal').style.display = 'block';
}
function closeModal() {
    document.getElementById('myModal').style.display = 'none';
}
window.onclick = function(event) {
    var modal = document.getElementById('myModal');
    if (event.target == modal) {
        modal.style.display = 'none';
    }
}
window.onload = function () {
    if (window.location.search.includes('edit_id')) {
        openModal();
    }
};
</script>";

echo "</body>";
echo "</html>";

$conn->close();
?>