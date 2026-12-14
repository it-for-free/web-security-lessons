-- Учебный полигон урока 6 (экранирование HTML).
-- Гостевая книга: сообщения хранятся в базе "как есть"
-- (сырой текст), а вот выводить их можно по-разному --
-- см. index.php (без экранирования) и safe.php.

CREATE TABLE messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  author VARCHAR(100) NOT NULL,
  text TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO messages (author, text) VALUES
  ('Вася', 'Первый! Сайт уже выглядит как настоящий.'),
  ('Маша', 'Кто-нибудь ещё пользуется этой гостевой книгой?');
