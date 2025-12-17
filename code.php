<?php
session_start();
$con = mysqli_connect("localhost", "root", "", "VivaFresh");
require 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;

if (isset($_POST["import_file_btn"])) {

    $muaji = (int) $_POST['muaji'];
    $viti = (int) $_POST['viti'];

    // Kontrollo nëse për këtë muaj/vit ekziston batch
    $checkBatch = mysqli_query($con, "SELECT id FROM import_batch WHERE muaji='$muaji' AND viti='$viti' LIMIT 1");
    if (mysqli_num_rows($checkBatch) > 0) {
        $row = mysqli_fetch_assoc($checkBatch);
        $_SESSION['import_exists'] = [
            'muaji' => $muaji,
            'viti' => $viti
        ];
        header("Location: imports.php");
        exit(0);
    }



    // Krijo import_batch dhe merr ID-në
    $insertBatch = mysqli_query($con, "INSERT INTO import_batch (muaji, viti) VALUES ('$muaji','$viti')");
    $batch_id = mysqli_insert_id($con);

    $allowed_ext = ['xls', 'xlsx', 'csv'];
    $fileName = $_FILES['import_file']['name'];
    $file_ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    if (!in_array($file_ext, $allowed_ext)) {
        $_SESSION['status'] = "Invalid File Format";
        header("Location: imports.php");
        exit(0);
    }

    $targetPath = $_FILES['import_file']['tmp_name'];
    $reader = IOFactory::createReaderForFile($targetPath);
    $reader->setReadDataOnly(true);
    $spreadsheet = $reader->load($targetPath);
    $worksheet = $spreadsheet->getActiveSheet();

    $rowIterator = $worksheet->getRowIterator();
    $isFirstRow = true;

    foreach ($rowIterator as $row) {
        $cellIterator = $row->getCellIterator();
        $cellIterator->setIterateOnlyExistingCells(false);
        $rowData = [];
        foreach ($cellIterator as $cell) {
            $rowData[] = mysqli_real_escape_string($con, $cell->getValue());
        }

        if ($isFirstRow) {
            $isFirstRow = false;
            continue;
        }

        $shifra_arkatares = $rowData[1];
        $sifra_oe = $rowData[2];
        $emri_arkatares = $rowData[3];
        $shitjet_apos_ne_vlere_euro = (float) $rowData[4];
        $nr_trans_te_shitjeve_apos = (int) $rowData[5];
        $vlera_euro_trans_skanuara_loyalty = (float) $rowData[6];
        $nr_trans_te_skanuara_loyalty = (int) $rowData[7];
        $skanimet_e_karteles_te_pikes = (int) $rowData[8];
        $skanimet_unike_per_konsumator = (int) $rowData[9];
        $pika_user_arkatar = $rowData[10];

        // Llogarit bonusin
        $perqindja_skanimit = 0;
        if ($nr_trans_te_shitjeve_apos > 0) {
            $perqindja_skanimit = (($nr_trans_te_skanuara_loyalty - $skanimet_e_karteles_te_pikes) / $nr_trans_te_shitjeve_apos) * 100;
        }

        $bonusi = NULL;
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

        // Insert në arkataret
        $in_query = "INSERT INTO arkataret (
            shifra_arkatares, sifra_oe, emri_arkatares,
            shitjet_apos_ne_vlere_euro, nr_trans_te_shitjeve_apos,
            vlera_euro_trans_skanuara_loyalty, nr_trans_te_skanuara_loyalty,
            skanimet_e_karteles_te_pikes, skanimet_unike_per_konsumator,
            pika_user_arkatar, bonusi, import_batch_id, created_at, deleted_at
        ) VALUES (
            '$shifra_arkatares','$sifra_oe','$emri_arkatares',
            '$shitjet_apos_ne_vlere_euro','$nr_trans_te_shitjeve_apos',
            '$vlera_euro_trans_skanuara_loyalty','$nr_trans_te_skanuara_loyalty',
            '$skanimet_e_karteles_te_pikes','$skanimet_unike_per_konsumator',
            '$pika_user_arkatar', " . ($bonusi !== NULL ? $bonusi : "NULL") . ",
            '$batch_id', NOW(), NULL
        )";

        mysqli_query($con, $in_query);
    }

    $_SESSION['status'] = "Imported Successfully (Batch $batch_id)";
    header("Location: imports.php");
    exit(0);
}

?>