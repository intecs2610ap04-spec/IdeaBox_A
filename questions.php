<?php
session_start();               // セッション開始
$_SESSION['page'] = basename($_SERVER['SCRIPT_NAME']); //画面名をセッション関数にセット
include 'includes/function.php';        // 関数の読み込み
// エラーメッセージにnullをセット
$err = null;
// 質問一覧を表示するための情報を読み込む
$questions = getQuestion();          // 二次元連想配列にセット

// 削除ボタンが押されたときの処理
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'], $_POST['questionId'])) {
  // ログインしているか確認（$_SESSION['userId'] を使用）
  if (isset($_SESSION['userId'])) {
    $questionId = filter_input(INPUT_POST, 'questionId', FILTER_VALIDATE_INT);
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
  <title>アイデア倉庫|質問一覧</title>
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/questions_style.css">
</head>
<?php include 'includes/header.php'; ?> <!-- ヘッダーの読み込み -->

<body>
  <div class="container">
    <?php if (count($questions) === 0): ?>
      <?php $err = "表示できる質問は存在しません" ?>
      <p class="err_msg"><?php echo $err ?></p>
    <?php else: ?>
      <p><?php echo '質問総数：' . count($questions) . '件' ?></p>
      <?php foreach ($questions as $question): ?>
        <div class="question">
          <h2><?php echo nl2br(htmlspecialchars($question['name'], ENT_QUOTES, 'UTF-8')) ?></h2>
          <h3 class="q_text"><?php echo nl2br(htmlspecialchars($question['question'], ENT_QUOTES, 'UTF-8')) ?></h3>
          <p><?php echo $question['date'] ?></p>

          <div class="button">
            <form action="detail.php" method="get"> <!-- 詳細ボタンを押すと質問詳細画面へ -->
              <input type="hidden" name="questionId" value="<?= htmlspecialchars((string)($question['id'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
              <input type="submit" name="detail" value="詳細">
            </form>
            <!--ログインしていて、ログインユーザーが作成した質問に質問削除ボタンを表示する -->
            <?php if (isset($_SESSION['userId']) && (int)$_SESSION['userId'] === (int)$question['userId']): ?>
              <form method="post" action="" style="display:inline;" onsubmit="return confirm('本当に削除しますか？');">
                <input type="hidden" name="questionId" value="<?= htmlspecialchars((string)($question['id'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                <input type="submit" name="delete" value="削除">
              </form>
            <?php endif; ?>
          </div>
          <?php
          $questionId = $question['id'];
          $answers = getAnswersByQuestionId($questionId);
          if ($answers != false && count($answers) > 0) {
            echo '回答数：' . count($answers) . '件';
          }
          ?>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>

</body>

</html>