<?php include "data.php"; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Danh sách hoa</title>
<style>
    body { font-family: Arial; width: 900px; margin: auto; }
    .flower { margin-bottom: 25px; border-bottom: 1px solid #ccc; padding-bottom: 20px; }
    img { width: 300px; border-radius: 6px; }
</style>
</head>
<body>

<h1> Danh sách các loài hoa</h1>

<?php foreach($flowers as $f): ?>
    <div class="flower">
        <h2><?= $f["name"] ?></h2>
        <img src="images/<?= $f["image"] ?>" alt="">
        <p><?= $f["desc"] ?></p>
    </div>
<?php endforeach; ?>

</body>
</html>
