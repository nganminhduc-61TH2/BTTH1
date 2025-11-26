<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Danh sách tài khoản từ CSV</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background: #f7f7f7;
        padding: 20px;
    }
    h2 {
        font-size: 24px;
        margin-bottom: 15px;
    }
    table {
        border-collapse: collapse;
        width: 100%;
        background: white;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    th {
        background: #e5e5e5;
        font-weight: bold;
        padding: 10px;
        border: 1px solid #ccc;
        text-align: center;
    }
    td {
        padding: 10px;
        border: 1px solid #ccc;
        text-align: left;
    }
    tr:nth-child(even) {
        background: #fafafa;
    }
</style>
</head>
<body>

<h2> Danh sách điểm danh 65HTTT</h2>

<?php
$filename = "65HTTT_Danh_sach_diem_danh.csv";

if (!file_exists($filename)) {
    echo "<p style='color:red;'>❌ File 65HTTT_Danh_sach_diem_danh.csv không tồn tại!</p>";
    exit;
}

$file = fopen($filename, "r");
echo "<table>";

$lineIndex = 0;

while (($row = fgetcsv($file)) !== false) {
    echo "<tr>";

    // Dòng tiêu đề → in thẻ <th>
    if ($lineIndex == 0) {
        foreach ($row as $cell) {
            echo "<th>" . htmlspecialchars($cell) . "</th>";
        }
    } 
    // Các dòng dữ liệu → in thẻ <td>
    else {
        foreach ($row as $cell) {
            echo "<td>" . htmlspecialchars($cell) . "</td>";
        }
    }

    echo "</tr>";
    $lineIndex++;
}

echo "</table>";
fclose($file);
?>

</body>
</html>
