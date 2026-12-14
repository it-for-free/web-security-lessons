<?php
// Подключение к учебной базе.
// Небольшой цикл повторов -- на случай, если контейнер базы
// ещё не успел подняться (соединение отклоняется, а не ждёт).

function dbConnect(): PDO
{
    $attempts = 15;
    while (true) {
        try {
            return new PDO(
                'mysql:host=db;dbname=security_lab;charset=utf8mb4',
                'lab',
                'labpass',
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );
        } catch (PDOException $e) {
            if (--$attempts <= 0) {
                http_response_code(500);
                exit('Не удалось подключиться к БД: '
                    . htmlspecialchars($e->getMessage()));
            }
            sleep(1);
        }
    }
}
