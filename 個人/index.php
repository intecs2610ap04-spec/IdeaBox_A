<?php

    session_start();  //セッション開始
    if (isset($_SESSION['id'])){
        //セッションにユーザーIDがある→ログインしている
        //ログイン済みなら質問入力画面(questionInput)に遷移する
        //→すでにログインされている状態
        header('Location: questionInput.php'); //1つ前のページに遷移する
        exit();
    }else if(isset($_POST['name'])&& isset($_POST['password'])){
        //ログインしていないがユーザー名とパスワードが送信されたときDBに接続する
        $dsn = 'mysql:host=localhost;dbname=ideastok;charset=utf8'; 
        //使用するDB:mysql、接続するDB名：ideastok
        //データソース名※DB接続のためのもの
        $userId = '';  //利用者ID：初期値空欄
        $userPw = '';  //パスワード：初期値空欄   

    try {
        //try{}catch{} 例外処理（エラーハンドリング）のための構文
        //{}の処理を試してみて(try)、途中で予期せぬエラー(接続失敗など)が起きたらプログラムを強制終了せずにcatchの処理へ逃がすという処置。
        $db = new PDO($dsn, $userId, $userPw); //DBに接続する
        //PDO:PHP DATA Object、$db:DBに接続できたときの操作窓口、
        //$dsn:DBの種類や場所(ホスト名やDB名)
        $db -> setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); //追加？？
        $db -> setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
        //エミュレートをオフfalseにする→SQL文の骨組みと値を分けたままDBサーバー側へ直接送り、DB側で安全に結合・実行する。catch
        //プリペアードステートメントを作成 SQL文の実行したいクエリのテンプレのようなもの。事前にコンパイルされ高速に実行できる。
        $stmt = $db->prepare("SELECT * FROM users WHERE name=: name AND password=:pass");
        //fetchメソッド:SQLクエリの実行結果から1行分のデータを取り出すためのメソッド

        //パラメータ割り当て
        $stmt->bindParam(':name', $_POST['name'], PDO::PARAM_STR);
        //DB操作を行う際にSQL文の中のプレスホルダーに実際の値（フォームから送信されたデータなど）を安全に紐づける処理
        //
        // $stmt->bindParam(':pass', hash("sha256", $_POST['password']), PDO::PARAM_STR);
        $stmt->bindValue(':pass', hash("sha256", $_POST['password']), PDO::PARAM_STR);

        $stmt->execute(); //クエリ実行

        if ($row = $stmt->fetch()){
            //ユーザーが存在していたら、セッションにユーザーIDをセット
            $_SESSION['id'] = $row['id'];
            header('Location: answer.php');
            exit();
        }else{
            //1レコードも取得できなかった時
            //ユーザー名・パスワードが間違っている可能性あり
            //もう一度ログインフォームを表示
            header('Location: index.php');
            exit();
        }
    }catch (PDOException $e){
        exit('エラー:' . $e->getMessage());
    }
}
    //ログインしていない場合は以降のログインフォームを表示する
?>
<!doctype html>
<html lang="ja">
    <head>
        <title>アイデア倉庫</title>
        <link rel="stylesheet" HREF="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
        <style type="text/css">
            form{
                width: 100%;
                max-width:330px;
                padding: 15px;
                margin: auto;
                text-align: center;
            }
            /* .title-link {
                position: fixed;
                top: 16px;
                left: 20px;
            }

            .title-link h1 {
                margin: 0; /* h1 既定の上下マージンをリセットして角に寄せやすくする */
            /* } */ */

            #name {
                margin-bottom: -1px;
                border-bottom-right-radius: 0;
                border-bottom-left-radius: 0;
            }
            #password {
                margin-bottom: -1px;
                border-top-right-radius: 0;
                border-top-left-radius: 0;
            }
    </style>        
    </head>
    <body>
        <main role="main" class="container" style="padding:60px 15px 0">
            <div>
            <form action="login.php" method="post">
                <!-- <a href="questions.php" class="title-link">
                <h1>アイデア倉庫</h1></a> -->
                <p>ユーザーID<label class="sr-only">ユーザーID</label></p>
                <input type="text" id="name" name="name" class="form-control" placeholder="ユーザーID">
                <p>パスワード<label class="sr-only">パスワード</label></p>
                <input type="password" id="password" name="password" class="form-control" placeholder="パスワード">
                <input type="submit" class="btn btn-primary btn-block" value="ログイン">
                <
            </form>

            </div>
        </main>

    
    </body>