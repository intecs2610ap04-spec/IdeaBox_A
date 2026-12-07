INSERT INTO user(loginId, password, name) VALUES
('kawanami', '12abcd', '川波'),
('mamichi0', '34efgh', '間道'),
('kita0000', '56ijkl', '北'),
('hashimoto', '78mnop', '橋本'),
('sasaki00', '90qrst', '佐々木');

INSERT INTO question(userId, question, date) VALUES
(2, '質問テキスト', '2026-12-02 14:30:00');

INSERT INTO answer(questionId, userId, answer, date) VALUES
(1, 3, '回答テキスト', '2026-12-03 16:00:00');
INSERT INTO answer(questionId, userId, answer, date) VALUES
(1, 3, '回答テキスト2', '2026-12-03 17:00:00');
INSERT INTO answer(questionId, userId, answer, date) VALUES
(1, 4, '回答テキスト3', '2026-12-03 16:30:00');