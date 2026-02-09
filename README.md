# Bike Community — Веб-сообщество для велосипедистов

Веб-платформа для объединения велосипедистов, организации совместных поездок и обмена маршрутами.

## Технологический стек

- **Backend:** Laravel 10 (PHP 8.1+)
- **База данных:** MySQL
- **Frontend:** Blade Templates, Tailwind CSS, Alpine.js

## Установка (OpenServerPanel)

1. Скопируйте проект в `domains/localhost/bike-community`
2. Создайте БД MySQL для проекта
3. Скопируйте `.env.example` в `.env` и настройте:
   ```
   DB_DATABASE=your_database
   DB_USERNAME=your_user
   DB_PASSWORD=your_password
   ```
4. Выполните:
   ```bash
   php artisan key:generate
   php artisan migrate --force
   php artisan db:seed --force
   php artisan storage:link
   npm install && npm run build
   ```

## Учётные данные администратора

- **Email:** admin@bike-community.test
- **Пароль:** password

## Функционал

- ✅ Регистрация и авторизация (Breeze)
- ✅ Профиль с данными о велосипеде, уровне подготовки
- ✅ Маршруты (создание, фильтрация, избранное, комментарии, оценки)
- ✅ Мероприятия (совместные поездки, соревнования, тренировки)
- ✅ Заявки на участие, управление организатором
- ✅ Локации (веломагазины, кафе, точки старта)
- ✅ Поиск по маршрутам, мероприятиям, пользователям
- ✅ Личный кабинет (заявки, маршруты, избранное)
- ✅ Админ-панель

## Структура

- `/` — главная
- `/routes` — маршруты
- `/events` — мероприятия
- `/locations` — локации
- `/search` — поиск
- `/dashboard` — личный кабинет
- `/admin` — админ-панель (только admin)
