<?php
include './includes/function.php';
session_start();

// 直接アクセスされた場合は質問一覧画面へ遷移
if (!isset($_GET['questionId'])) {
  header('Location: questions.php');
  exit();
}

// POST送信時
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // addAnswer関数で回答を追加。戻り値がtrueなら質問詳細画面へ遷移
  if (addAnswer($_SESSION['userId'], $_POST['questionId'], $_POST['answer'])) {
    header('Location: detail.php?questionId='.$_POST['questionId']);
    exit();
  }
}

// 未ログイン時はページ情報をGETで持ってログイン画面へ遷移
if (!isset($_SESSION['userId'])) {
  header('Location: index.php?page=' . $_GET['page'] . '?questionId=' . $_GET['questionId']);
  exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
  $questionInfo = getQuestionById($_GET['questionId']);
}
?>
<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>アイデア倉庫|回答入力</title>
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/answer.css">
</head>

<body>
  <?php include 'includes/header.php'; ?>
  <div class="container answer-container">
    <h2>質問</h2>
    <div class="question-area">
      <h3><?php echo $questionInfo['name']; ?></h3>
      <p><?php echo $questionInfo['question']; ?></p>
      <p><?php echo $questionInfo['date']; ?></p>
    </div>
    <div class="answer-area">
      <h2>回答</h2>
      <form action="answer.php" method="post">
        <input type="textarea" name="answer" class="answer">
        <input type="hidden" name="questionId" value="<?= $_GET['questionId'] ?>">
        <input type="submit" value="登録">
      </form>
    </div>
    <form action="detail.php" method="get">
      <input type="hidden" name="questionId" value="<?= $_GET['questionId'] ?>">
      <input type="submit" value="戻る">
    </form>
  </div>
</body>

</html>