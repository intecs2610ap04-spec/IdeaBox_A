<?php
include 'includes/function.php';
session_start(); //セッションスタート
$page = "questions.php"; //初期値
// $page = $_GET['page'] ?? $page; //
$err = "";

//$_GET['page']を受信したか確認
//trueならば$_GET['page']（questions.php）をセット
//questions.phpの情報を保持しながら遷移する
//1セッションの開始から終了までの情報保持
if (isset($_GET['page'])) {     
    $_SESSION['page'] = $_GET['page'];
}
//遷移先
//直接→questions.php
//questions.php→questionInput.php
//detail.php→answer.php
//ログインしているときログイン画面は表示されずに各ページに遷移
if (isset($_SESSION['userId'])) {     
    header("Location:".$page);
    exit();
}


//GETで受け取ったpassをセッションに保存する。


//未ログインのとき　ID,PWを入力　
//POSTリクエストが送信された場合の処理　変数定義の確認
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['userId'], $_POST['userPw'])) {
    $userId = $_POST['userId'];
    $userPw = $_POST['userPw'];
    if (isUser($userId, $userPw)) { //ID,PWの登録の有無を確認
        $user = getUser($userId, $userPw); //ユーザー情報の取得
        $_SESSION['userId'] = $user['id']; //取得したID番号（$user['id']）を$_SESSION['userId']に代入
        $_SESSION['name'] = $user['name']; //取得した名前代入
        $_SESSION['pass'] = $userPw;       //入力されたパスワードをセット
        if(isset($_SESSION['page'])){    
            //セッションにページが存在しているかチェック（ログインは成功）
            if($page = $_SESSION['page']){ //上書き処理（$page = "questions.php"を上書き）
                header("Location:".$page);
                exit();
            }else{
                header("Location:" . $page); //セッションにpageが存在しないとき$pageに初期値の質問一覧へ遷移
                exit();
            }
        }
    } else { //エラーメッセージ
        $err = "ユーザーIDまたはパスワードが違います。";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>アイデア倉庫｜ログイン</title>
    <link rel="stylesheet" href="./css/style.css">
    <link rel="stylesheet" href="./css/index.css">
</head>
<body>
    <?php include('includes/header.php'); ?>
    <main role="main" class="container" style="padding:60px 15px 0">
        <div>
            <?php
            // エラーメッセージ
                if ($err) {
                    echo '<p class="error-message">' . $err . '</p>';
                }
            ?>  
            
            <!-- ログインフォーム -->
            <form action="index.php" method="post">
                <div class="form-row">
                    <label for="name">ユーザーID</label>
                    <input type="text" id="name" name="userId" class="form-control">  
                </div>
                
                <div class="form-row">
                    <label for="password">パスワード</label>
                    <input type="password" id="password" name="userPw" class="form-control">                    
                    <div class="button-area">
                        <input type="submit" class="btn btn-primary" value="ログイン">
                    </div>
                </div>
            </form>
            
            <!-- 新規登録ボタン -->
             <!-- linkをsubmitに変更 -->
            <div class="button-area">
                <form action="userAdd.php" method="GET" class="register-form">
                    <input type="submit" name="page" value="新規登録">
                    <!-- <a href="userAdd.php?page=<php
                    // echo $page; 
                    ?>" class="btn btn-primary"></a> -->
            </div>
            </form>
        </div>
    </main>
</body>
</html>