USE ideastock;

SET FOREIGN_KEY_CHECKS = 0;

TRUNCATE TABLE answer;
TRUNCATE TABLE question;
TRUNCATE TABLE user;

SET FOREIGN_KEY_CHECKS = 1;

INSERT INTO user(loginId, password, name) VALUES
('kawanami', '12abcd', '川波'),
('mamichi0', '34efgh', '間道'),
('kita0000', '56ijkl', '北'),
('hashimoto', '78mnop', '橋本'),
('sasaki00', '90qrst', '佐々木');

INSERT INTO question(userId, question, date) VALUES
(2, '質問テキスト', '2026-12-02 14:30:00');
INSERT INTO question(userId, question, date) VALUES
(3,'0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ01234567','2026-12-08 12:05:00');
INSERT INTO question(userId, question, date) VALUES
(4,'テストデータ作成用の全角半角混在文字列です1234567890テストデータ作成用の全角半角混在文字列です1234567890テストデータ作成用の全角半角混在文字列です1234567890テストデータ作成用の全1234','2026-12-08 13:30:00');
INSERT INTO answer(questionId, userId, answer, date) VALUES
(1, 3, '回答テキスト', '2026-12-03 16:00:00');
INSERT INTO answer(questionId, userId, answer, date) VALUES
(1, 3, '回答テキスト2', '2026-12-03 17:00:00');
INSERT INTO answer(questionId, userId, answer, date) VALUES
(1, 4, '回答テキスト3', '2026-12-03 16:30:00');
INSERT INTO answer(questionId, userId, answer, date) VALUES
(2, 2, '東京都千代田区千代田1-1-1 サンプルビル101号室 テスト太郎 TEL:03-1234-5678 東京都千代田区千代田1-1-1 サンプルビル101号室 テスト太郎 TEL:03-1234-5678 東京都千代田区千代田1-1-1 サンプルビル101号12', '2026-12-07 14:30:00');
INSERT INTO answer(questionId, userId, answer, date) VALUES
(3, 3, 'あいうえお12345かきくけこ67890さしすせそ12345たちつてと67890なにぬねの12345はひふへほ67890まみむめも12345やゆよ67890らりるれろ12345わをん67890あいうえお12345かきくけこ67890さしすせそ12345たち12', '2026-12-08 13:35:20');