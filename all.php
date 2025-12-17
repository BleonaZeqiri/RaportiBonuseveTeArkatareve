<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "VivaFresh";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Lidhja dështoi: " . $conn->connect_error);
}

$sql = "
    SELECT 
        a.id,
        a.shifra_arkatares,
        a.sifra_oe,
        a.emri_arkatares,
        a.shitjet_apos_ne_vlere_euro,
        a.nr_trans_te_shitjeve_apos,
        a.vlera_euro_trans_skanuara_loyalty,
        a.nr_trans_te_skanuara_loyalty,
        a.skanimet_e_karteles_te_pikes,
        a.skanimet_unike_per_konsumator,
        a.pika_user_arkatar,
        p.pos_vfs,
        p.numri_arkatareve
    FROM 
        arkataret a
    LEFT JOIN 
        arkataret_pos p ON a.arkataret_pos_id = p.id
        ORDER BY 
        a.sifra_oe * 1 ASC
";

$result = $conn->query($sql);

$sql_total = "
    SELECT 
        p.pos_vfs,
        SUM(a.shitjet_apos_ne_vlere_euro) AS total_shitje,
        p.numri_arkatareve
    FROM 
        arkataret a
    LEFT JOIN 
        arkataret_pos p ON a.arkataret_pos_id = p.id
    GROUP BY 
        p.pos_vfs, p.numri_arkatareve
          ORDER BY 
    CAST(p.pos_vfs AS UNSIGNED) ASC
";
$totals = [];
$result_total_calc = $conn->query($sql_total);
if ($result_total_calc->num_rows > 0) {
    while ($row_total = $result_total_calc->fetch_assoc()) {
        $total_pjestuar = 0;
        if ($row_total['numri_arkatareve'] > 0) {
            $total_pjestuar = $row_total['total_shitje'] / $row_total['numri_arkatareve'];
        }
        $totals[$row_total['pos_vfs']] = $total_pjestuar * 0.7;
    }
}



if ($result->num_rows > 0) {
    echo "<!DOCTYPE html>
    <html>
    <head>
        <link rel='stylesheet' href='style.css'>
 


 <script>
            function exportTableToExcel(tableID, filename = ''){
                var downloadLink;
                var dataType = 'application/vnd.ms-excel';
                var tableSelect = document.getElementById(tableID);
                var tableHTML = tableSelect.outerHTML.replace(/ /g, '%20');
                filename = filename ? filename + '.xls' : 'excel_data.xls';
                downloadLink = document.createElement('a');
                document.body.appendChild(downloadLink);
                if(navigator.msSaveOrOpenBlob){
                    var blob = new Blob(['\ufeff', tableHTML], { type: dataType });
                    navigator.msSaveOrOpenBlob(blob, filename);
                } else {
                    downloadLink.href = 'data:' + dataType + ', ' + tableHTML;
                    downloadLink.download = filename;
                    downloadLink.click();
                }
            }
        </script>
     </head>
    <body>";
    echo "
<div class='container mt-5'>
    <div class='row'>
";
    include 'upload-form.php';
    echo "
    </div>
</div>";

    echo "
    <div class='btn-container'>
    <button class='btn' onclick=\"exportTableToExcel('tabela', 'raporti')\">Shkarko në Excel</button>
    </div>
    ";

    echo "<table id='tabela' border='1' cellpadding='8' cellspacing='0'>";
    echo "<tr>
            <th>ID</th>
            <th>Shifra Arkatares</th>
            <th>Sifra OE</th>
            <th>Emri Arkatares</th>
            <th>Shitjet në Vlerë Euro</th>
            <th>Nr. Trans. Shitjeve Apos</th>
            <th>Vlera Euro Trans. Skanuara Loyalty</th>
            <th>Nr. Trans. Skanuara Loyalty</th>
            <th>Skanimet e Kartelës te Pikës</th>
            <th>Skanimet Unike për Konsumator</th>
            <th>Pika User Arkatar</th>


            <th>POS VFS</th>
            <th>Numri Arkatareve</th>
            <th>Krahasim me Totalin (70%)</th>
            <th> Përqindja e skenimit te APLIKACIONIT te LOJALITETIT</th>
            <th> Frekuenca</th>
             <th>Validiteti i Frekuencës</th>
             <th>Bonusi</th>


          </tr>";

    while ($row = $result->fetch_assoc()) {
        // ✅ Llogarit Krahasimin
        $krahasim = "N/A";
        if (isset($totals[$row['pos_vfs']])) {
            if ($row['shitjet_apos_ne_vlere_euro'] > $totals[$row['pos_vfs']]) {
                $krahasim = "<span style='color:green; font-weight:bold;'>Kalon</span>";
            } else {
                $krahasim = "<span style='color:red; font-weight:bold;'>Nuk Kalon</span>";
            }
        }

        if (strip_tags($krahasim) !== "Kalon") {
            continue;
        }

        // ✅ Llogarit Përqindjen e Skenimit
        $perqindja_skanimit = 0;
        if ($row['nr_trans_te_shitjeve_apos'] > 0) {
            $perqindja_skanimit =
                (($row['nr_trans_te_skanuara_loyalty'] - $row['skanimet_e_karteles_te_pikes']) / $row['nr_trans_te_shitjeve_apos']) * 100;
        }
        $perqindja_skanimit_formatuar = number_format($perqindja_skanimit, 2, ',', '.') . '%';

        $frekuenca = 0;
        if ($row['skanimet_unike_per_konsumator'] > 0) {
            $frekuenca = $row['nr_trans_te_skanuara_loyalty'] / $row['skanimet_unike_per_konsumator'];
        }
        $frekuenca_formatuar = number_format($frekuenca, 2, ',', '.');

        if ($frekuenca > 10) {
            continue;
        }

        $validiteti_frekuences = "<span style='color:green; font-weight:bold;'>Kalon</span>";

        $bonusi = "pa fitim";
        if ($perqindja_skanimit > 90) {
            $bonusi = "70";
        } elseif ($perqindja_skanimit > 80) {
            $bonusi = "50";
        } elseif ($perqindja_skanimit > 70) {
            $bonusi = "40";
        } elseif ($perqindja_skanimit > 60) {
            $bonusi = "30";
        } elseif ($perqindja_skanimit > 50) {
            $bonusi = "20";
        }

        if ($bonusi === "pa fitim") {
            continue;
        }

        echo "<tr>
        <td>{$row['id']}</td>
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
        <td>{$row['pos_vfs']}</td>
        <td>{$row['numri_arkatareve']}</td>
        <td>{$krahasim}</td>
        <td>{$perqindja_skanimit_formatuar}</td>
        <td>{$frekuenca_formatuar}</td>
        <td>{$validiteti_frekuences}</td> 
        <td>{$bonusi}€</td>

      </tr>";
    }



    echo "</table>";

    $result_total = $conn->query($sql_total);
    if ($result_total->num_rows > 0) {
        echo "<br><table border='1' cellpadding='8' cellspacing='0'>";
        echo "<tr><th colspan='13'>Totali i shitjeve sipas POS VFS</th></tr>";
        echo "<tr>
                <th colspan='4'>POS VFS</th>
                <th colspan='3'>Total Shitjet në Vlerë Euro</th>
                <th colspan='3'>Total i Pjestuar</th>
                <th colspan='3'>Total i shumzuar me 70%</th>
              </tr>";
        while ($row_total = $result_total->fetch_assoc()) {
            $total_pjestuar = 0;
            if ($row_total['numri_arkatareve'] > 0) {
                $total_pjestuar = $row_total['total_shitje'] / $row_total['numri_arkatareve'];
            }
            $total_shumzuar_70 = $total_pjestuar * 0.7;

            echo "<tr>
                    <td colspan='4'>{$row_total['pos_vfs']}</td>
                    <td colspan='3'>" . number_format($row_total['total_shitje'], 2, ',', '.') . " €</td>
                    <td colspan='3'>" . number_format($total_pjestuar, 2, ',', '.') . " €</td>
                    <td colspan='3'>" . number_format($total_shumzuar_70, 2, ',', '.') . " €</td>
                  </tr>";
        }
        echo "</table>";
    }
} else {
    echo "Nuk u gjetën të dhëna.";
}

$conn->close();
?>