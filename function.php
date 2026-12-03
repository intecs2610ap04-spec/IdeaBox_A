<?php
function Connect()
{
    // PDOインスタンスを生成する
    $dsn = 'mysql:host=localhost;dbname=ideastok;charset=utf8';
    $user = 'root';
    $password = 'pass';
    try {
    //PDOインスタンスの作成　（ＤＢへの接続）
    $db = new PDO($dsn, $user, $password);
    //DB操作するうえでの設定　 setAttribute機能（メソッド）を実行
    $db->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
    return $db;
  } catch (PDOException $e) {
    exit('エラー：' . $e->getMessage());
}
}

function isUser($userId, $UserPw)
{
    // DB接続
    $db = Connect();
    // DBに登録されているユーザーか確認する。
    try {
    $stmt = $db->prepare("SELECT * FROM user WHERE loginId=:userId AND password=:UserPw");
      // パラメータ割り当て
      $stmt->bindParam(':userId', $userId, PDO::PARAM_STR);
      $stmt->bindValue(':UserPw', $UserPw, PDO::PARAM_STR);

      // クエリ実行
      $stmt->execute();

      if ($row = $stmt->fetch()){
        // ユーザが存在していたら、セッションにユーザIDをセット
        $_SESSION['id'] = $row['id'];
      } else {
        header('Location: index.php');
        exit();
      }
    } catch (PDOException $e) {
    exit('エラー：' . $e->getMessage());
    }
}

function getUser($userId, $UserPw)
{
    // DB接続
    $db = Connect();
    // ログインID、パスワードを基にDBに登録されているユーザー情報を取得し、連想配列で返却する。
try {
    $stmt = $db->prepare("SELECT * FROM user WHERE loginId=:userId AND password=:UserPw");
      // パラメータ割り当て
      $stmt->bindParam(':userId', $userId, PDO::PARAM_STR);
      $stmt->bindValue(':UserPw', $UserPw, PDO::PARAM_STR);

      // クエリ実行
      $stmt->execute();

      if ($row = $stmt->fetch()){
        // ユーザが存在していたら、セッションにユーザIDをセット
        return $row;
        exit();
      } else {
        return false;
        exit();
      }
    } catch (PDOException $e) {
    exit('エラー：' . $e->getMessage());
    }
}

function addUser($vewName, $userId, $UserPw)
{
    // DB接続
    $db = Connect();
    // 引数を基に利用者情報をDBに登録する。

}

function getQuestion()
{
    // DB接続
    $db = Connect();
    // 質問表示に必要な情報を日付の新しい順、質問番号順に取得する。
try {
    $stmt = $db->prepare("SELECT * FROM question WHERE deleteFlg = 0 ORDER BY date DESC, id ASC");

      // クエリ実行
      $stmt->execute();

      while($row = $stmt->fetch()): 
        // ユーザが存在していたら、セッションにユーザIDをセット
        $question = $row;
      endwhile; 

      if (count($question) != 0) {
        return $question;           //質問テーブルをreturn
      } else {
        return false;               //データが無い時はfalse
      }
      
    } catch (PDOException $e) {
    exit('エラー：' . $e->getMessage());
    }
}    

function addQuestion($userId, $question)
{
    // DB接続
    $db = Connect();
    // 質問登録時点の日時を取得し、質問をDBに登録する。

}    

function deleteQuestion($questionId)
{
    // DB接続
    $db = Connect();
    // 質問IDに紐つく回答もDBから論理削除する
try {
    $stmt = $db->prepare("SELECT * FROM question INNER JOIN answer ON question.id = answer.questionid WHERE answer.deleteFlg = 0");

      // クエリ実行
      $stmt->execute();

      while($row = $stmt->fetch()): 
        // ユーザが存在していたら、セッションにユーザIDをセット
        $question = $row;
      endwhile; 

      // 質問テーブルと回答テーブルの削除フラグを更新する
      
      if (count($question) != 0) {
        return $question;           //質問テーブルをreturn
      } else {
        return false;               //データが無い時はfalse
      }
      
    } catch (PDOException $e) {
    exit('エラー：' . $e->getMessage());
    }
}

function getQuestionById($questionId)
{
    // DB接続
    $db = Connect();
    // 質問IDに紐づく質問情報を取得する。

}    

function getAnswersByQuestionId($questionId)
{
    // DB接続
    $db = Connect();
    // 質問IDに紐つく回答情報を取得する。
    // 表示項目に留意する
    // 日付の新しい順、回答番号順を意識する

}

function addAnswer($userId, $questionid, $answer)
{
    // DB接続
    $db = Connect();
    // 登録時点の日時を取得し、回答をDBに登録する

}

function updateQuestion($questionId, $question)
{
    // DB接続
    $db = Connect();
    // 質問IDに紐づく質問内容をDBで更新する

}

function getAnswers($questionId)
{
    // DB接続
    $db = Connect();
    // 質問IDに紐づく回答一覧をDBから取得する

}

function deleteAnswer($answerId)
{
    // DB接続
    $db = Connect();
    // 回答IDに紐つく回答をDBから論理削除する

}