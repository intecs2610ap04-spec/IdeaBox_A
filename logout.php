<?php 
session_start();

// ログアウトボタンが押されたときの処理
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['logout'])) {
    // セッション変数を空にする
    $_SESSION = [];

    // サーバー側のセッションを破棄する
    session_destroy();

    // 再読み込み時の二重送信を防ぐためリダイレクト
    header('Location: index.php');
    exit;
}
?>