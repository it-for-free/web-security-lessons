# Урок 7. Куки и HttpOnly: демонстрация

Одна страница на PHP: ставит две куки — обычную и с флагом
`HttpOnly` — и показывает, кто их видит.

Запуск (нужен PHP, docker не требуется):

```bash
php -S localhost:8070
```

Откройте http://localhost:8070

## Что попробовать

1. Блок «Что видит JavaScript»: в `document.cookie`
   попадает только `visible_token`
2. Консоль DevTools (F12 → Console): введите
   `document.cookie` — `hidden_token` там нет
3. DevTools → Application → Cookies: видны ОБЕ куки —
   HttpOnly прячет от скриптов, но не от владельца браузера
4. Блок «Что видит сервер»: PHP получает обе — кука
   с HttpOnly по-прежнему отправляется с запросами

Ссылка «поставить куки заново» сбрасывает состояние.
