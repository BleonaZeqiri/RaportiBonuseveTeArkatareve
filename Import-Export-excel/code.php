<?php
session_start();
$con = mysqli_connect("localhost", "root", "", "VivaFresh");
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

if (isset($_POST["import_file_btn"])) {
    $allowed_ext = ['xls', 'csv', 'xlsx'];
    $fileName = $_FILES['import_file']['name'];
    $checking = explode('.', $fileName);
    $file_ext = strtolower(end($checking));

    if (in_array($file_ext, $allowed_ext)) {
        ini_set('memory_limit', '512M');
        ini_set('max_execution_time', 300);

        $targetPath = $_FILES['import_file']['tmp_name'];
        $reader = IOFactory::createReaderForFile($targetPath);
        $reader->setReadDataOnly(true);
        $spreadsheet = $reader->load($targetPath);
        $worksheet = $spreadsheet->getActiveSheet();

        $rowIterator = $worksheet->getRowIterator();
        $isFirstRow = true;

        // create unique batch ID for this import
// create unique incremental batch ID
        $getBatch = mysqli_query($con, "SELECT IFNULL(MAX(import_batch_id), 0) + 1 AS next_id FROM arkataret");
        $row = mysqli_fetch_assoc($getBatch);
        $batch_id = $row['next_id'];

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

            // Marrim të dhënat sipas kolonave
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

            // Llogaritja e bonusit
            $perqindja_skanimit = 0;
            if ($nr_trans_te_shitjeve_apos > 0) {
                $perqindja_skanimit = (($nr_trans_te_skanuara_loyalty - $skanimet_e_karteles_te_pikes) / $nr_trans_te_shitjeve_apos) * 100;
            }

            $bonusi = NULL; // default pa bonus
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

            // Inserto gjithmonë (pa kontroll për duplikata)
            $in_query = "INSERT INTO arkataret (
                shifra_arkatares, sifra_oe, emri_arkatares,
                shitjet_apos_ne_vlere_euro, nr_trans_te_shitjeve_apos,
                vlera_euro_trans_skanuara_loyalty, nr_trans_te_skanuara_loyalty,
                skanimet_e_karteles_te_pikes, skanimet_unike_per_konsumator,
                pika_user_arkatar, bonusi, import_batch_id, created_at, deleted_at
            ) VALUES (
                '$shifra_arkatares', '$sifra_oe', '$emri_arkatares',
                '$shitjet_apos_ne_vlere_euro', '$nr_trans_te_shitjeve_apos',
                '$vlera_euro_trans_skanuara_loyalty', '$nr_trans_te_skanuara_loyalty',
                '$skanimet_e_karteles_te_pikes', '$skanimet_unike_per_konsumator',
                '$pika_user_arkatar', " . ($bonusi !== NULL ? $bonusi : "NULL") . ",
                '$batch_id', NOW(), NULL
            )";

            mysqli_query($con, $in_query);
        }

        $_SESSION['status'] = "Imported Successfully (Batch $batch_id)";
        header("Location: index.php");
        exit(0);
    } else {
        $_SESSION['status'] = "Invalid File Format";
        header("Location: index.php");
        exit(0);
    }
}
?>