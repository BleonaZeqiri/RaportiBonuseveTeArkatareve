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

// Merr të gjithë import_batch ekzistues
$existingBatches = mysqli_query($con, "SELECT muaji, viti FROM import_batch");
$importedMonths = [];
while ($row = mysqli_fetch_assoc($existingBatches)) {
    $importedMonths[$row['viti']][] = $row['muaji'];
}
$currentYear = date('Y');
if (isset($_SESSION['import_exists'])) {
    $muaji = $_SESSION['import_exists']['muaji'];
    $viti = $_SESSION['import_exists']['viti'];
    echo "<p style='color:red; font-weight:bold; width:100%;'>Për muajin {$months[$muaji]} $viti është bërë upload një herë!</p>";
    unset($_SESSION['import_exists']);
}

?>

<style>
    .container-excel {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
    }

    .upload_form {
        display: flex;
        gap: 10px
    }

    .upload_form .mb-3 {
        margin-bottom: 15px;
    }

    .form-control {
        width: 100%;

        border: 1px solid #ccc;
        border-radius: 4px;
        font-size: 14px;
        cursor: pointer;
        padding: 3px;
    }

    .select {
        border: 1px solid #ccc;
        border-radius: 4px;
        font-size: 14px;
        cursor: pointer;
        height: 72%;
    }

    .select:focus-visible {
        border: 1px solid #ccc;

    }

    .btn {
        color: white;

    }

    .btn:hover {
        color: white;

    }



    @media only screen and (max-width: 900px) {
        .upload_form {
            display: flex;
            flex-direction: column;
        }

        .form-control {
            width: 75%;
            height: 100%;
        }
    }
</style>

<form action="code.php" method="POST" enctype="multipart/form-data" class="upload_form">

    <div>
        <input class="form-control" type="file" name="import_file" required>
    </div>

    <div>
        <label for="muaji">Muaji:</label>
        <select name="muaji" id="muajiSelect" class="select" required>
            <?php
            for ($i = 1; $i <= 12; $i++) {
                echo "<option value='$i'>{$months[$i]}</option>";
            }
            ?>
        </select>

        <label for="viti">Viti:</label>
        <select name="viti" id="vitiSelect" class="select" required>
            <?php
            for ($i = $currentYear; $i <= $currentYear + 5; $i++) {
                echo "<option value='$i'>$i</option>";
            }
            ?>
        </select>
    </div>

    <div>
        <button type="submit" name="import_file_btn" class="btn">Shkarko nga Excel</button>
    </div>
</form>

<script>
    const importedMonths = <?php echo json_encode($importedMonths); ?>;
    const importMessage = document.getElementById('importMessage');
    const muajiSelect = document.getElementById('muajiSelect');
    const vitiSelect = document.getElementById('vitiSelect');

    function checkImported() {
        const muaji = parseInt(muajiSelect.value);
        const viti = parseInt(vitiSelect.value);
        if (importedMonths[viti] && importedMonths[viti].includes(muaji)) {
            importMessage.style.display = 'block';
            importMessage.textContent = `Për muajin ${muajiSelect.options[muajiSelect.selectedIndex].text} ${viti} është bërë upload një herë!`;
        } else {
            importMessage.style.display = 'none';
        }
    }

    muajiSelect.addEventListener('change', checkImported);
    vitiSelect.addEventListener('change', checkImported);

    // Kontrollo fillimisht kur ngarkohet faqja
    checkImported();
</script>