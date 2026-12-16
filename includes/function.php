<?php
function Connect()
{
  // PDOインスタンスを生成する
  $dsn = 'mysql:host=localhost;dbname=ideastock;charset=utf8';
  $user = 'root';
  $password = 'pass';
  try {
    //PDOインスタンスの作成　（ＤＢへの接続）
    $db = new PDO($dsn, $user, $password);
    //DB操作するうえでの設定　 setAttribute機能（メソッド）を実行
    $db->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
    return $db;
  } catch (PDOException) {
    exit('DBエラー：' . 'データベース接続に失敗しました');
  }
}

function isUser($userId, $UserPw)
{
  // DB接続
  $db = Connect();
  // DBに登録されているユーザーか確認する。
  try {
    $stmt = $db->prepare("SELECT * FROM user WHERE loginId=:userId");
    // パラメータ割り当て
    $stmt->bindParam(':userId', $userId, PDO::PARAM_STR);
    // クエリ実行
    $stmt->execute();
    // 読み込んだ内容を二次元連想配列にセット
    $users = $stmt->fetchAll();
  } catch (PDOException $e) {
    exit('DBエラー：' . 'ユーザー情報の登録確認に失敗しました');
  }
  // パスワードが一致すれば true、一致しなければ falseを返す
   if (count($users) === 0) {
    return false;          // ユーザーが存在しなければ falseを返す
  } else {
    foreach ($users as $user) {
      $hash_pass = $user['password'];
      if (password_verify($UserPw, $hash_pass)) {
        return true;
      }
    }
    return false;
  }
}

function getUser($userId, $UserPw)
{
  // DB接続
  $db = Connect();
  // ログインID、userテーブルに登録されているユーザー情報を取得する。
  try {
    $stmt = $db->prepare("SELECT * FROM user WHERE loginId=:userId");
    // パラメータ割り当て
    $stmt->bindParam(':userId', $userId, PDO::PARAM_STR);
    // クエリ実行
    $stmt->execute();
    // 読み込んだ内容を二次元連想配列にセット
    $users = $stmt->fetchAll();
  } catch (PDOException) {
    exit('DBエラー：' . 'ユーザー情報の取得に失敗しました');
  }
  // パスワードが一致すれば true、一致しなければ falseを返す
  if (count($users) === 0) {
    return false;          // ユーザーが存在しなければ falseを返す
  } else {
    foreach ($users as $user) {
      $hash_pass = $user['password'];
      if (password_verify($UserPw, $hash_pass)) {
        return $user;      //連想配列を返す
      }
    }
    return false;
  }
}

function getUserById($Id)
{
  // DB接続
  $db = Connect();
  // IDでuserテーブルに登録されているユーザー情報を取得する。
  try {
    $stmt = $db->prepare("SELECT * FROM user WHERE Id=:Id");
    // パラメータ割り当て
    $stmt->bindParam(':Id', $Id, PDO::PARAM_INT);
    // クエリ実行
    $stmt->execute();
    // 読み込んだ内容を二次元連想配列にセット
    return $users = $stmt->fetch();
  } catch (PDOException) {
    exit('DBエラー：' . 'ユーザー情報の取得に失敗しました');
  }
}

function addUser($viewName, $userId, $UserPw)
{
  // DB接続
  $db = Connect();
  // 引数を基に利用者情報をDBに登録する。
  try {
    $insertsql = 'INSERT INTO user (loginId, password, name) VALUES (:userId, :UserPw, :viewName)';
    $stmt = $db->prepare($insertsql);

    $stmt->bindParam(':viewName', $viewName, PDO::PARAM_STR);
    $stmt->bindParam(':userId', $userId, PDO::PARAM_STR);
    $stmt->bindValue(':UserPw', password_hash($UserPw, PASSWORD_DEFAULT), PDO::PARAM_STR);
    return $stmt->execute();
  } catch (PDOException) {
    echo ('DBエラー：'.'ユーザー情報の追加に失敗しました');
    //登録できなかったため false を返す
    return false;
  }
}

function updateUser($Id, $viewNameN, $userIdN, $UserPwN)
{
  // DB接続
  $db = Connect();
  // 引数を基に利用者情報をDBに登録する。
  try {
    $updatesql = 'UPDATE user SET loginId = :userIdN, password = :UserPwN, name = :viewNameN WHERE id = :Id';
    $stmt = $db->prepare($updatesql);

    $stmt->bindParam(':Id', $Id, PDO::PARAM_STR);
    $stmt->bindParam(':viewNameN', $viewNameN, PDO::PARAM_STR);
    $stmt->bindParam(':userIdN', $userIdN, PDO::PARAM_STR);
    $stmt->bindValue(':UserPwN', password_hash($UserPwN, PASSWORD_DEFAULT), PDO::PARAM_STR);
    return $stmt->execute();
  } catch (PDOException) {
    echo ('DBエラー：'.'ユーザー情報の更新に失敗しました');
    //登録できなかったため false を返す
    return false;
  }
}

function getQuestion()
{
  // DB接続
  $db = Connect();
  // 質問表示に必要な情報を日付の新しい順、質問番号順に取得する。
  try {
    $stmt = $db->prepare("SELECT question.id, question.userId, user.name, question.question, question.date FROM question 
    INNER JOIN user ON question.userId = user.id 
    WHERE question.deleteFlg = 0 ORDER BY question.date DESC, question.id ASC");
    // クエリ実行
    $stmt->execute();
    // 行があれば二次元連想配列、無ければ fetch() がfalseを返す (FETCH_ASSOCは連想配列を明示)
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  } catch (PDOException) {
    exit('DBエラー：' . '質問情報の取得に失敗しました');
  }
}

function addQuestion(int $userId, string $question): bool
{
  $db = Connect();

  $sql = "INSERT INTO question (userId, question, date)
            VALUES (:userId, :question, NOW())";

  try {
    $stmt = $db->prepare($sql);

    return $stmt->execute([
      ':userId' => $userId,
      ':question' => $question
    ]);
  } catch (PDOException) {
    echo ('DBエラー：' . '質問情報の登録に失敗しました');
    return false;
  }
}

function deleteQuestion($questionId)
{
  // DB接続
  $db = Connect();
  // 質問IDに紐つく回答もDBから論理削除する
  try {
    $db->beginTransaction();   // ここから2つの更新を1まとまりにする（排他制御）

    // 質問テーブルの論理削除(deleteFlg ← 1)
    $stmt = $db->prepare("UPDATE question SET deleteFlg = 1 WHERE id = :questionId");
    $stmt->bindParam(':questionId', $questionId, PDO::PARAM_INT);
    $stmt->execute();

    // 紐づく回答全件論理削除(deleteFlg ← 1)（0件でもエラーにならない）
    $stmt = $db->prepare("UPDATE answer SET deleteFlg = 1 WHERE questionId = :questionId");
    $stmt->bindParam(':questionId', $questionId, PDO::PARAM_INT);
    $stmt->execute();

    $db->commit();    // 更新の反映（排他制御の終了）
    return true;
  } catch (PDOException) {
    echo ('DBエラー：'.'質問情報の削除に失敗しました');
    $db->rollBack();          // 途中失敗なら全部取り消し（ロールバック処理）
    return false;
  }
}

function getQuestionById($questionId)
{
  // DB接続
  $db = Connect();
  // 質問IDに紐づく質問情報を取得する。
  try {
    $stmt = $db->prepare("SELECT question.id, question.userId, user.name, question.question, question.date FROM question 
        INNER JOIN user ON question.userId = user.id WHERE question.id = :Qid");
    $stmt->bindParam(':Qid', $questionId, PDO::PARAM_INT);
    $stmt->execute();

    // 存在すれば連想配列を返す。無ければ fetch() が false を返す
    return $stmt->fetch(PDO::FETCH_ASSOC);
  } catch (PDOException) {
    exit('DBエラー：' . '質問情報の取得に失敗しました');
  }
}

function getAnswersByQuestionId($questionId) {
    // ★川波担当
    // DB接続
    $db = Connect();
    // 質問IDに紐つく回答情報を取得する。
    // 表示項目に留意する
    // 日付の新しい順、回答番号順を意識する
    try {
        // 必要なカラムだけを取得し、テーブル名を明記する
        $sql = "SELECT 
                    answer.id, 
                    answer.userId, 
                    answer.answer, 
                    answer.date 
                FROM answer 
                INNER JOIN question ON answer.questionId = question.id 
                WHERE answer.questionId = :Qid 
                  AND answer.deleteFlg = 0 
                ORDER BY answer.date DESC, answer.id ASC";

        $stmt = $db->prepare($sql);
        $stmt->bindParam(':Qid', $questionId, PDO::PARAM_INT);
        $stmt->execute();

        // 存在すれば配列の中に連想配列の形で返す。無ければ false を返す
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: false;

    } catch (PDOException $e) {
        // 開発中はエラー詳細を出すと原因がすぐ分かります
        // exit('DBエラー：' . $e->getMessage());
        exit('DBエラー：質問に対する回答情報の取得に失敗しました');
    }
}


function addAnswer($userId, $questionid, $answer)
{
  // DB接続
  $db = Connect();
  // 登録時点の日時を取得し、回答をDBに登録する
  try {
    $stmt = $db->prepare("INSERT INTO answer(questionId, userId, answer, date) VALUES (:questionid, :userId, :answerStr, NOW())");
    $stmt->bindParam(':questionid', $questionid, PDO::PARAM_INT);
    $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
    $stmt->bindParam(':answerStr', $answer, PDO::PARAM_STR);
    $stmt->execute();

    return true;
  } catch (PDOException) {
    exit('DBエラー：' . '回答情報の登録に失敗しました');
  }
}


function updateQuestion($questionId, $question)
{
  // DB接続
  $db = Connect();

    // 質問内容と日時を更新
    try {
        $stmt = $db->prepare("UPDATE question
                              SET question = :question, date = NOW()
                              WHERE id = :questionId");

        // パラメータ割り当て
        $stmt->bindParam(':question', $question, PDO::PARAM_STR);
        $stmt->bindParam(':questionId', $questionId, PDO::PARAM_INT);

        // SQL実行
        $stmt->execute();

        return true;

    } catch (PDOException) {
        exit('DBエラー：' . '質問情報の更新に失敗しました');
    }
}


function getAnswers($questionId)
{
  // ★川波担当
  // DB接続
  $db = Connect();
  // 質問IDに紐づく回答一覧をDBから取得する
  try {
    $stmt = $db->prepare("SELECT answer.id, answer.userId, user.name, answer.answer, answer.date FROM answer 
    INNER JOIN user ON answer.userId = user.id WHERE answer.deleteFlg = 0 AND questionId = :Qid ORDER BY date DESC");
    $stmt->bindParam(':Qid', $questionId, PDO::PARAM_INT);
    $stmt->execute();

    // 取得した回答データの連想配列（該当なし・エラー時は空配列）
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  } catch (PDOException) {
    echo ('DBエラー：'.'回答情報の取得に失敗しました');
    return [];
  }
}

function deleteAnswer($answerId)
{
  // ★川波担当
  // DB接続
  $db = Connect();
  // 回答IDに紐つく回答をDBから論理削除する
  try {
    $stmt = $db->prepare("UPDATE answer SET deleteFlg = 1 WHERE id = :answerId");
    $stmt->bindParam(':answerId', $answerId, PDO::PARAM_INT);
    $stmt->execute();

    // true:削除成功
    return true;
  } catch (PDOException) {
    exit('DBエラー：' . '回答情報の削除に失敗しました');
  }
}
