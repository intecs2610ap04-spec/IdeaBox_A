<?php
session_start();               // セッション開始
include 'includes/function.php';        // 関数の読み込み
// 質問一覧を表示するための情報を読み込む
if (getQuestion() == true) {
  $question = getQuestion();          // 二次元連想配列にセット
} else {
  $errmsg = "表示できる質問がありません"; // エラーメッセージをセット
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/questions_style.css">
</head>
<?php include 'includes/header.php'; ?>            <!-- ヘッダーの読み込み --> 
<body>
  
</body>
</html>