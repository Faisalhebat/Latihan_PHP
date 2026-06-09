<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <table border="1">
        <tr>
            <th>#</th>
            <th>Nis</th>
            <th>Nama</th>
            <th>Jurusan</th>
        </tr>

        <?php
        //buat array
        $siswa = [
            [
                "nis" => "12345",
                "nama" => "Rizky",
                "jurusan" => "RPL",
            ],
            [
                "nis" => "23456",
                "nama" => "Dimas",
                "jurusan" => "TKJ"
            ],
            [
                "nis" => "34567",
                "nama" => "Siti",
                "jurusan" => "RPL"
            ]
        ];

        foreach ($siswa as $key => $value) {
            echo "<tr>";
            echo "<td>", ($key + 1), "</td>";
            echo "<td>", $value["nis"], "</td>";
            echo "<td>", $value["nama"], "</td>";
            echo "<td>", $value["jurusan"], "</td>";
            echo "</tr>";
        }
        ?>
    </table>
</body>

</html>