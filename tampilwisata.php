<?php
function curl($url){
    $ch = curl_init();
    curl_setopt($ch,CURLOPT_URL, $url);
    curl_setopt($ch,CURLOPT_RETURNTRANSFER, 1);
    $output = curl_exec($ch);
    curl_close($ch);
    return $output;
}

// Ambil data JSON dari getwisata.php
$send = curl("http://localhost/json/getwisata.php");
$data = json_decode($send, TRUE);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Wisata</title>
    <style>
        table {
            border-collapse: collapse;
            width: 50%;
        }
        th, td {
            border: 1px solid black;
            padding: 10px;
            text-align: left;
        }
        th {
            font-weight: bold;
        }
    </style>
</head>
<body>

<h3><mark><u>Latihan (2.A.2):</u></mark></h3>
<p><mark>Hasil decode data JSON diatas tampilkan ke dalam bentuk HTML Tabel seperti berikut:</mark></p>

<table>
    <tr>
        <th>KOTA</th>
        <th>LANDMARK</th>
        <th>TARIF</th>
    </tr>
    <?php
    foreach($data as $row){
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row["kota"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["landmark"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["tarif"]) . "</td>";
        echo "</tr>";
    }
    ?>
</table>

</body>
</html>
