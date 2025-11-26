<?php
// Đọc file
$lines = file("Quiz.txt", FILE_IGNORE_NEW_LINES);

$questions = [];
$temp = [];

foreach ($lines as $line) {
    if (trim($line) === "") { 
        if (!empty($temp)) {
            $questions[] = $temp;
            $temp = [];
        }
    } else {
        $temp[] = $line;
    }
}

// Thêm câu cuối nếu không có dòng trống
if (!empty($temp)) {
    $questions[] = $temp;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Bài Trắc Nghiệm</title>
<style>
    body { font-family: Arial; width: 800px; margin: auto; }
    .question { margin-bottom: 30px; padding: 15px; border: 1px solid #ccc; border-radius: 8px; }
    .title { font-weight: bold; margin-bottom: 10px; }
</style>
</head>
<body>

<h1> Bài Thi Trắc Nghiệm</h1>

<form method="post">

<?php
$qNumber = 1;

foreach ($questions as $q) {
    // q[0] = câu hỏi
    // q[1]..q[4] = A–D
    // q[5] = ANSWER: X
    echo "<div class='question'>";
    echo "<div class='title'>Câu $qNumber: $q[0]</div>";

    $answers = ["A","B","C","D"];

    for ($i=0; $i<4; $i++) {
        echo "<label>";
        echo "<input type='radio' name='q$qNumber' value='{$answers[$i]}'> ";
        echo $q[$i+1];
        echo "</label><br>";
    }

    echo "</div>";
    $qNumber++;
}
?>

<button type="submit">Nộp Bài</button>

</form>

</body>
</html>
