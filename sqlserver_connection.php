<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('max_execution_time', 0);

// Lidhja me SQL Server përmes ODBC
$conn = odbc_connect(
    "Driver={ODBC Driver 18 for SQL Server};
     Server=192.168.100.180,1433;
     Database=wtrgksvf110925;
     Encrypt=no;
     TrustServerCertificate=yes;
     TDS_Version=8.0;",
    "shuajb.qerimi",
    "shubi2020"
);

// Lidhja me MySQL lokal
$connLocal = new mysqli("127.0.0.1", "root", "", "VivaFresh");

if ($connLocal->connect_error) {
    die("Nuk u lidh me MySQL: " . $connLocal->connect_error);
}

if (!$conn) {
    die("Connection failed: " . odbc_errormsg());
}

/////////////////////////////////////////////////////
// 1) FORMULARI – para se të zgjidhet muaji/viti
/////////////////////////////////////////////////////

if (!isset($_GET['muaji']) || !isset($_GET['viti'])) {

    echo "
    <form method='GET' style='margin:20px;'>
        <label><strong>Zgjidh Muajin:</strong></label>
        <select name='muaji' required>
            <option value='1'>Janar</option>
            <option value='2'>Shkurt</option>
            <option value='3'>Mars</option>
            <option value='4'>Prill</option>
            <option value='5'>Maj</option>
            <option value='6'>Qershor</option>
            <option value='7'>Korrik</option>
            <option value='8'>Gusht</option>
            <option value='9'>Shtator</option>
            <option value='10'>Tetor</option>
            <option value='11'>Nëntor</option>
            <option value='12'>Dhjetor</option>
        </select>

        <label style='margin-left:20px;'><strong>Zgjidh Vitin:</strong></label>
        <select name='viti' required>
    ";

    for ($y = 2023; $y <= 2035; $y++) {
        echo "<option value='$y'>$y</option>";
    }

    echo "
        </select>

        <button type='submit' class='Filtersbutton' style='margin-left:20px;'>Filtro</button>
    </form>
    ";

    exit("<p style='margin:20px;color:blue;'>Zgjidh muajin dhe vitin për të vazhduar.</p>");
}


/////////////////////////////////////////////////////
// 2) Pasi user-i zgjedh muajin & vitin → generoj datat
/////////////////////////////////////////////////////

$muaji = intval($_GET['muaji']);
$viti = intval($_GET['viti']);

$firstdate = sprintf("%04d-%02d-25", $viti, $muaji);

$muaji_tjeter = $muaji + 1;
$viti_tjeter = $viti;

if ($muaji_tjeter == 13) {
    $muaji_tjeter = 1;
    $viti_tjeter++;
}

$seconddate = sprintf("%04d-%02d-25", $viti_tjeter, $muaji_tjeter);


/////////////////////////////////////////////////////
// 3) Ruaj batch në MySQL
/////////////////////////////////////////////////////

$insertBatch = "
    INSERT INTO import_batch (start_date, end_date)
    VALUES ('$firstdate', '$seconddate')
";
$connLocal->query($insertBatch);
$batchId = $connLocal->insert_id;


/////////////////////////////////////////////////////
// 4) SQL query kryesor
/////////////////////////////////////////////////////

$sql = "
SELECT 
    oper.Sifra_Oper AS [Shifra e Arkatares],
    prom.Sifra_Oe,
    oper.Ime_Oper AS [Emri Arkatares],

    SUM(sp.Kolic * sp.Cena - IIF(sp.Popust = 0, 0, sp.Kolic * sp.Cena * (sp.Popust / 100.0)))
        AS [Shitjet Apos ne vlere Euro],

    COUNT(CASE WHEN sp.Rbr = 1 THEN 1 END) AS [Nr. Trans. te shitjeve Apos],

    SUM(CASE WHEN prom.OpisAdr LIKE 'klub%' THEN 
        (sp.Kolic * sp.Cena - IIF(sp.Popust=0,0,sp.Kolic*sp.Cena*(sp.Popust/100.0))) 
        ELSE 0 END) 
        AS [Vlera euro Trans. te skanuara Loyalty],

    COUNT(CASE WHEN sp.Rbr = 1 AND prom.OpisAdr LIKE 'klub%' THEN 1 END)
        AS [Nr. Trans. te skanuara Loyalty],

    (
        SELECT COUNT(*) FROM sPromet sp2
        JOIN SPrometAdh sa2 ON sa2.broj_ska = sp2.broj_ska
            AND sa2.grp_kasa = sp2.grp_kasa
            AND sa2.sifra_oe = sp2.sifra_oe
            AND sa2.brkasa = sp2.brkasa
            AND sa2.KlucSodrz = 'VFLOYALTY'
        JOIN Promet pr2 ON pr2.broj_ska = sp2.broj_ska
            AND pr2.grp_kasa = sp2.grp_kasa
            AND pr2.sifra_oe = sp2.sifra_oe
            AND pr2.brkasa = sp2.brkasa
        WHERE pr2.datum_evid BETWEEN '$firstdate' AND '$seconddate'
          AND pr2.Sifra_Oper = oper.Sifra_Oper
          AND pr2.Sifra_Oe = prom.Sifra_Oe
    ) AS [SkanimetEKartelesTePikes],

    (
        SELECT COUNT(DISTINCT sa3.OpisAdh)
        FROM sPromet sp3
        JOIN SPrometAdh sa3 ON sa3.broj_ska = sp3.broj_ska
            AND sa3.grp_kasa = sp3.grp_kasa
            AND sa3.sifra_oe = sp3.sifra_oe
            AND sa3.brkasa = sp3.brkasa
            AND sa3.KlucSodrz = 'VFLOYALTY'
        JOIN Promet pr3 ON pr3.broj_ska = sp3.broj_ska
            AND pr3.grp_kasa = sp3.grp_kasa
            AND pr3.sifra_oe = sp3.sifra_oe
            AND pr3.brkasa = sp3.brkasa
        WHERE pr3.datum_evid BETWEEN '$firstdate' AND '$seconddate'
          AND pr3.Sifra_Oper = oper.Sifra_Oper
          AND pr3.Sifra_Oe = prom.Sifra_Oe
    ) AS [SkanimetUnikePerKonsumator],

    COUNT(DISTINCT prom.sifra_oe) AS [Pika qe eshte perdor user i arkatares]

FROM sPromet sp
JOIN Promet prom ON prom.broj_ska = sp.broj_ska
    AND prom.grp_kasa = sp.grp_kasa
    AND prom.sifra_oe = sp.sifra_oe
    AND prom.brkasa = sp.brkasa
JOIN Operatori oper ON oper.Sifra_Oper = prom.Sifra_Oper
    AND oper.Aktiven = 'D'

WHERE prom.datum_evid BETWEEN '$firstdate' AND '$seconddate'

GROUP BY oper.Sifra_Oper, oper.Ime_Oper, prom.Sifra_Oe
ORDER BY [SkanimetEKartelesTePikes] DESC
";

$result = odbc_exec($conn, $sql);


/////////////////////////////////////////////////////
// 5) Tabela e rezultateve + ruajtja në MySQL
/////////////////////////////////////////////////////

echo "<h2 style='margin:20px;'>Rezultatet për muajin $muaji / $viti</h2>";

echo "<table border='1' cellpadding='6' cellspacing='0' style='margin:20px;border-collapse:collapse;'>";
echo "<tr><th>ID</th>";

$columns = odbc_num_fields($result);
for ($i = 1; $i <= $columns; $i++) {
    echo "<th>" . odbc_field_name($result, $i) . "</th>";
}
echo "</tr>";

$id = 1;

while ($row = odbc_fetch_array($result)) {

    // Ruaj në MySQL
    $stmt = $connLocal->prepare("
        INSERT INTO arkataret_import (
            batch_id, shifra_arkatares, sifra_oe, emri_arkatares,
            shitjet_apos_ne_vlere_euro, nr_trans_te_shitjeve_apos,
            vlera_euro_trans_skanuara_loyalty, nr_trans_te_skanuara_loyalty,
            skanimet_e_karteles_te_pikes, skanimet_unike_per_konsumator,
            pika_perdorur_user
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "isssdiidiii",
        $batchId,
        $row["Shifra e Arkatares"],
        $row["Sifra_Oe"],
        $row["Emri Arkatares"],
        $row["Shitjet Apos ne vlere Euro"],
        $row["Nr. Trans. te shitjeve Apos"],
        $row["Vlera euro Trans. te skanuara Loyalty"],
        $row["Nr. Trans. te skanuara Loyalty"],
        $row["SkanimetEKartelesTePikes"],
        $row["SkanimetUnikePerKonsumator"],
        $row["Pika qe eshte perdor user i arkatares"]
    );

    $stmt->execute();

    // Printo rreshtin
    echo "<tr><td>" . $id++ . "</td>";
    foreach ($row as $value) {
        echo "<td>" . htmlspecialchars($value) . "</td>";
    }
    echo "</tr>";
}

echo "</table>";

?>