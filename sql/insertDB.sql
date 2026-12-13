USE ideastock;

-- テーブル内のデータを全件削除
DELETE FROM answer;
DELETE FROM question;
DELETE FROM user;

-- AUTO_INCREMENTを1に戻す
ALTER TABLE answer AUTO_INCREMENT = 1;
ALTER TABLE question AUTO_INCREMENT = 1;
ALTER TABLE user AUTO_INCREMENT = 1;

/* ユーザーテーブル追加 */
INSERT INTO user(loginId, password, name) VALUES
('kawanami', '$2y$10$tm5R41KK4TmmjGnYOAT6Re/BZDJ4CITi2Gw0N5nfF7gdC5Ek1pS.u', '川波'),    /* pw = 12abcd */
('mamichi0', '$2y$10$b6XsqSh2IqW3RfHljUcj6uqevxR18WwQ5tfq7p17TXo2ZLxxVE022', '間道'),    /* pw = 34efgh */
('kita0000', '$2y$10$7CYlNMHeDXUfJCi/TBCcb.pPg62O6R.GCoYrbZq7bq5exaMUYxxwG', '北'),      /* pw = 56ijkl */
('hashimoto', '$2y$10$ZsO.2Ya1irCC25MYfMPZB.3feXpxGKikMoSRqm4NrLmFMRQsGwNxy', '橋本'),   /* pw = 78mnop */
('sasaki00', '$2y$10$HRcqGRhtGWWNF8Cmwm2r2ep9gTVWTixOmMmoNF./VYutbEfjIvkAa', '佐々木');  /* pw = 90qrst */


/* 質問テーブル追加 */
INSERT INTO question(userId, question, date) VALUES
(2, '質問テキスト', '2026-12-02 14:30:00');
INSERT INTO question(userId, question, date) VALUES
(3,'0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ01234567','2026-12-07 12:05:00');
INSERT INTO question(userId, question, date) VALUES
(4,'テストデータ作成用の全角半角混在文字列です1234567890テストデータ作成用の全角半角混在文字列です1234567890テストデータ作成用の全角半角混在文字列です1234567890テストデータ作成用の全1234','2026-12-09 13:30:00');
/* 質問ID 4～8 */
INSERT INTO question(userId, question, date) VALUES
(1, '本番環境のECS(Fargate)で稼働中のNode.jsコンテナにおいて、24時間経過するとメモリ使用率が90%を超えOOM Killerで再起動してしまいます。heapdumpを取得して調査したいのですが、Fargate環境で安全にダンプを出力・回収するおすすめの手法はありますか？', '2026-12-09 11:10:20'),
(2, '約500万件の注文テーブル(orders)に対し、「ステータス(status)と作成日時(created_at)」で絞り込むクエリが遅延しています。複合インデックスを貼る場合、カーディナリティの低いstatusを先頭にするか、範囲検索のcreated_atを先頭にするかどちらが適切でしょうか？', '2026-12-08 17:25:35'),
(3, '現在、PR作成時に走るGitHub Actionsのテストワークフローに毎回12分ほどかかっており、開発体験が悪化しています。npm installのキャッシュ化は対応済みですが、他にCIの実行時間を半分程度まで短縮できる有効なアプローチがあれば教えてください。', '2026-12-07 14:45:21'),
(4, '新規で立ち上げるReact + TypeScriptの管理画面プロジェクトにおいて、状態管理ライブラリの選定で迷っています。サーバー状態はTanStack Queryを使う予定ですが、クライアント側のグローバル状態管理はRedux Toolkit、Zustand、Jotaiのどれが現在の社内標準に近いでしょうか？', '2026-12-04 14:45:21'),
(5, 'モノリスからマイクロサービスへの移行を進めており、API Gateway配下の各サービス間でユーザー認証情報をどう伝播させるか検討中です。GatewayでJWT検証後、内部通信用の軽量トークンに差し替える方式と、元のJWTをそのままヘッダで転送する方式、どちらのメリットが大きいでしょうか？', '2026-12-03 16:22:33');
/* 質問ID 9～11 */
INSERT INTO question(userId, question, date) VALUES
(3, '結合テストを行うために多量なデータを必要としています。どのように作成したら効率的でしょうか？', '2026-12-09 20:00:22'),
(3,'画面に更新メッセージ出力後、5秒待って初期画面に自動的に遷移するにはどうしたらよいですか', '2026-12-11 22:33:43'),
(3,' <HTML側>
<?php if (!empty($isUpdated)): ?>
<meta http-equiv="refresh" content="5;url=logout.php">
<?php endif; ?>　は
どのような処理をしていますか？', '2026-12-13 21:44:03');


/* 回答テーブル追加 */
INSERT INTO answer(questionId, userId, answer, date) VALUES
(1, 3, '回答テキスト', '2026-12-03 16:00:00');
INSERT INTO answer(questionId, userId, answer, date) VALUES
(2, 5, '回答テキスト2', '2026-12-03 17:00:00'),
(2, 3, '回答2-1', '2026-12-02 15:19:00'),
(2, 4, '回答2-2', '2026-12-03 12:18:30'),
(2, 1, '回答2-3', '2026-12-05 16:18:38');
INSERT INTO answer(questionId, userId, answer, date) VALUES
(3, 4, '回答テキスト3', '2026-12-03 16:30:00'),
(3, 3, '回答テキスト3-1', '2026-12-07 19:12:34');
INSERT INTO answer(questionId, userId, answer, date) VALUES
(1, 2, '東京都千代田区千代田1-1-1 サンプルビル101号室 テスト太郎 TEL:03-1234-5678 東京都千代田区千代田1-1-1 サンプルビル101号室 テスト太郎 TEL:03-1234-5678 東京都千代田区千代田1-1-1 サンプルビル101号12', '2026-12-07 14:30:00');
INSERT INTO answer(questionId, userId, answer, date) VALUES
(3, 3, 'あいうえお12345かきくけこ67890さしすせそ12345たちつてと67890なにぬねの12345はひふへほ67890まみむめも12345やゆよ67890らりるれろ12345わをん67890あいうえお12345かきくけこ67890さしすせそ12345たち12', '2026-12-08 13:35:20');
/* 質問ID 4～8の回答 (4に対する回答は無し) */
INSERT INTO answer(questionId, userId, answer, date) VALUES
(5, 1, '等号条件(=)のstatusを先頭、範囲条件(>=, <=)のcreated_atを2番目にした複合インデックス(status, created_at)がセオリーです。B-Treeの仕様上、範囲検索の列を先にすると後続列のインデックスが効かなくなるためです。まずはEXPLAIN ANALYZEで検証してみてください。', '2026-12-09 10:12:01'),
(6, 2, 'テストの並列実行(matrix strategy)の導入が一番効果的です。JestやPlaywrightであれば、テストファイルを4分割して並列ジョブで回すだけで実行時間が約1/3〜1/4になりますよ。', '2026-12-08 17:50:45'),
(6, 2, '補足ですが、Dockerビルドを含む場合は `docker/build-push-action` のキャッシュバックエンド(type=gha)を有効にするのもおすすめです。また、ドキュメント修正のみの場合は `paths-ignore` でCI自体をスキップする設定も入れておくと全体の待ち時間が減ります。', '2026-12-09 09:09:59'),
(7, 5, '最近の社内新規案件では「Zustand」を採用するチームが一番多いです。ボイラープレートが少なく学習コストが低いため、途中参画のメンバーでもすぐにキャッチアップできます。', '2026-12-04 15:15:15'),
(7, 3, '小〜中規模の管理画面で、API通信をTanStack Queryに任せる構成なら、グローバル状態はログインユーザー情報やモーダル開閉くらいになるはずです。その程度であればZustandか、あるいはReact標準のContext APIだけでも十分だと思います。', '2026-12-04 17:50:22'),
(7, 1, 'コンポーネント単位で細かくリアクティブな状態管理をしたい要件（複雑なフォームやリアルタイム編集など）がある場合はJotaiも選択肢に入りますが、通常の業務管理画面であればZustandを選んでおけばまず間違いありません。', '2026-12-07 12:35:47'),
(8, 3, '社内システムや中規模サービスであれば、元のJWTをそのままAuthorizationヘッダで転送する方式がシンプルで運用しやすいです。各サービスに公開鍵を配布しておけば、認証サーバーへの問い合わせなしでローカル検証できます。', '2026-12-03 18:23:43'),
(8, 2, 'セキュリティ要件が厳しい場合は、内部用トークン（あるいはサービス間専用の署名付きヘッダ）に差し替える方が安全です。外部から渡された生トークンを内部ネットワークに流さないことで、万が一のヘッダインジェクション等のリスクを低減できます。', '2026-12-04 10:15:13'),
(8, 4, 'トークンサイズの問題も考慮した方が良いです。権限情報(Claims)が増えてJWTが肥大化すると、内部のマイクロサービス通信すべてでヘッダサイズ上限に引っかかるケースがあります。最小限のユーザーIDとロールだけを詰めた内部トークンに変換する設計は後々効いてきます。', '2026-12-07 16:32:45'),
(8, 1, '現在うちの部署で運用している基盤では、AWS API Gateway + Lambda Authorizerで検証したあと、ユーザーIDやテナントIDをカスタムヘッダ(X-User-Id等)に展開してバックエンドへ渡しています。実装コストが一番低く済みました。', '2026-12-08 17:21:18'),
(8, 1, '回答④のカスタムヘッダ方式にする場合は、バックエンドサービスが外部から直接叩かれないよう、VPC内のSecurity GroupやmTLS(Istio等)で通信経路を厳格に制限することが必須条件になるのでご注意ください。', '2026-12-09 08:50:11');
/* 質問ID 10の回答 */
INSERT INTO answer(questionId, userId, answer, date) VALUES
(10, 1, '<PHP側>
$err = ''表示するメッセージ'';
$isUpdated = true;

<HTML側>
<head>に以下を追加
<?php if (!empty($isUpdated)): ?>
        <meta http-equiv="refresh" content="5;url=logout.php">
<?php endif; ?>', '2026-12-12 22:01:22');