<?php 
session_start();

// ログアウトボタンが押されたときの処理
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['logout'])) {
    // セッション変数を空にする
    $_SESSION = [];

    // サーバー側のセッションを破棄する
    session_destroy();

    // 質問一覧画面へ遷移
    header('Location: questions.php');
    exit;
} else if ( $_SESSION['page'] === 'userUpdate.php' ) {
    // セッション変数を空にする
    $_SESSION = [];

    // サーバー側のセッションを破棄する
    session_destroy();

    // ログイン画面へ遷移
    header('Location: index.php');
    exit;
}

?>