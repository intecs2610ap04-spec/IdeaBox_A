<?php
session_start();               // セッション開始
include 'includes/function.php';        // 関数の読み込み
// エラーメッセージにnullをセット
$err = null;
// 質問一覧を表示するための情報を読み込む
$questions = getQuestion();          // 二次元連想配列にセット

// 削除ボタンが押されたときの処理
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'], $_POST['question_id'])) {
  // ログインしているか確認（$_SESSION['ID'] を使用）
  if (isset($_SESSION['userId'])) {
    $questionId = filter_input(INPUT_POST, 'question_id', FILTER_VALIDATE_INT);
    $login_userid = $_SESSION['userId'];

    if ($questionId !== false && $questionId !== null) {
      deleteQuestion($questionId);
    }
  }

  // 再読み込み時の二重送信を防ぐためリダイレクト
  header('Location: questions.php');
  exit;
}

?>
<!DOCTYPE html>
<html lang="jp">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>質問一覧</title>
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/questions_style.css">
</head>
<?php
// $_SESSION['userId'] = 1;
?> <!-- id に　1をセット（テスト用) -->
<?php include 'includes/header.php'; ?> <!-- ヘッダーの読み込み -->

<body>

  <?php if (count($questions) === 0): ?>
    <?php $err = "表示できる質問はありません" ?>
    <p class="err_msg"><?php echo $err ?></p>
  <?php else: ?>
    <p class="err_msg"><?php echo $err ?></p>
    <?php foreach ($questions as $question): ?>
      <p><?php echo $question['name'] ?></p>
      <p><?php echo $question['question'] ?></p>
      <p><?php echo $question['date'] ?></p>

      <div class="button">
        <form action="detail.php" method="get">
          <input type="hidden" name="questionId" value="<?= htmlspecialchars((string)($question['id'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
          <input type="submit" name="detail" value="詳細">
        </form>
        <?php if ($_SESSION['userId'] == $question['userId']): ?>
          <form method="post" action="" style="display:inline;" onsubmit="return confirm('本当に削除しますか？');">
            <input type="hidden" name="questionId" value="<?= htmlspecialchars((string)($row['question_id'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
            <input type="submit" name="delete" value="削除">
          </form>
        <?php endif; ?>
      </div>

    <?php endforeach; ?>
  <?php endif; ?>

</body>

</html>