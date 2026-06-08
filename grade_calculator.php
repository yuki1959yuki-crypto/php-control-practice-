<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>成績判定システム</title>
</head>

<body>
    <h1>成績判定システム</h1>

    <h2>【個別成績】</h2>
    <?php
    //学生データの定義
    $students = [
        ['name' => "田中太郎", 'score' => 85],
        ['name' => "佐藤花子", 'score' => 92],
        ['name' => "鈴木一郎", 'score' => 78],
        ['name' => "高橋美咲", 'score' => 65],
        ['name' => "伊藤健太", 'score' => 58],
    ];

    //成績判定
    foreach ($students as $student) {
        echo $student['name'].": " . $student['score'] ."点 ― ";
        if ($student['score'] >= 90) {
            echo "評価A 優秀<br>";
        } elseif ($student['score'] >= 80) {
            echo "評価B 良好<br>";
        } elseif ($student['score'] >= 70) {
            echo "評価C 普通<br>";
        } elseif ($student['score'] >= 60) {
            echo "評価D 要努力<br>";
        } else {
            echo "評価F 不合格<br>";
        }
    }
    ?>

    <h2>【統計情報】</h2>
    <?php
    $pass_count = 0;
    $fail_count = 0;

    foreach ($students as $student) {
        if ($student["score"] >= 60) {
            $pass_count++;
        } else {
            $fail_count++;
        }
    }
    echo "合格者数: " . $pass_count . "人<br>";
    echo "不合格者数: " . $fail_count . "人<br>";
   
    $total_score = 0;
    foreach ($students as $student) {
        $total_score += $student["score"];
    }
    $average = $total_score / count($students);
    echo "平均点: " . round($average, 2) . "点<br>";
    

    ?>
</html>
