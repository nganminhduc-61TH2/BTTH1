<?php include "data.php"; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Quản trị danh sách hoa</title>
<style>
    table { width: 100%; border-collapse: collapse; }
    th, td { border: 1px solid #888; padding: 8px; text-align: center; }
    img { width: 80px; }
    th { background: #f0f0f0; }
</style>
</head>
<body>

<h1> Quản trị danh sách hoa</h1>

<table>
    <tr>
        <th>STT</th>
        <th>Tên hoa</th>
        <th>Mô tả</th>
        <th>Hình ảnh</th>
        <th>Thao tác</th>
    </tr>

    <?php foreach($flowers as $i => $f): ?>
    <tr>
        <td><?= $i+1 ?></td>
        <td><?= $f["name"] ?></td>
        <td><?= $f["desc"] ?></td>
        <td><img src="images/<?= $f["image"] ?>"></td>
        <td>
            <button>Sửa</button>
            <button>Xóa</button>
        </td>
    </tr>
    <?php endforeach; ?>

</table>

</body>
</html>
