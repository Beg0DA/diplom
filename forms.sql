-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Хост: MySQL-8.2
-- Время создания: Янв 12 2026 г., 16:42
-- Версия сервера: 8.2.0
-- Версия PHP: 8.3.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `forms`
--

-- --------------------------------------------------------

--
-- Структура таблицы `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `choices`
--

CREATE TABLE `choices` (
  `id` int NOT NULL,
  `choice` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_form` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `choices`
--

INSERT INTO `choices` (`id`, `choice`, `id_form`) VALUES
(6, '2', 3),
(7, '4', 3),
(8, '5', 3),
(9, '42', 3),
(19, 'Активный отдых (спорт, путешествия)', 6),
(20, 'Пассивный отдых (чтение, просмотр фильмов)', 6),
(21, 'Встреча с друзьями/семьей', 6),
(22, 'Работа/учеба', 6),
(34, 'Работаю', 10),
(35, 'Встречаюсь с друзьями', 10),
(36, 'Занимаюсь спортом или фитнесом', 10),
(37, 'Смотрю телевизор или фильмы', 10),
(38, 'Читаю книги', 10),
(39, 'Занимаюсь домашними делами', 10),
(40, 'Хожу по магазинам', 10),
(41, 'Путешествую или выезжаю за город', 10),
(42, 'Просто отдыхаю дома', 10);

-- --------------------------------------------------------

--
-- Структура таблицы `form`
--

CREATE TABLE `form` (
  `id` int NOT NULL,
  `name` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `question_type` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'radio'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `form`
--

INSERT INTO `form` (`id`, `name`, `status`, `image`, `question_type`) VALUES
(3, 'Сколько будет 2+2?', 'finished', '', 'radio'),
(6, 'Как вы планируете провести ближайшие выходные?', 'finished', '', 'radio'),
(10, 'Какие из этих видов деятельности вы обычно делаете в выходные дни?', 'active', 'images/polls/QBNuG5JwMVfyrS67trljc47zXDdvGMMNPnHxWbYr.jpg', 'checkbox');

-- --------------------------------------------------------

--
-- Структура таблицы `levels`
--

CREATE TABLE `levels` (
  `id` int NOT NULL,
  `name` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `levels`
--

INSERT INTO `levels` (`id`, `name`) VALUES
(1, 'Базовый'),
(2, 'Расширенный'),
(3, 'Премиум');

-- --------------------------------------------------------

--
-- Структура таблицы `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1);

-- --------------------------------------------------------

--
-- Структура таблицы `open_answers`
--

CREATE TABLE `open_answers` (
  `id` int NOT NULL,
  `quest_id` int NOT NULL,
  `user_id` int NOT NULL,
  `answer` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `open_questions`
--

CREATE TABLE `open_questions` (
  `id` int NOT NULL,
  `question` varchar(1000) NOT NULL,
  `user_id` int NOT NULL,
  `form_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `open_questions`
--

INSERT INTO `open_questions` (`id`, `question`, `user_id`, `form_id`) VALUES
(1, 'как ваши дела?', 7, 11);

-- --------------------------------------------------------

--
-- Структура таблицы `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('bINZ8kywBktW1YiSBAjgSuN0JJbWm8lCulVd2unz', 7, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/133.0.0.0 Safari/537.36 OPR/118.0.0.0 (Edition Yx GX)', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoienJZZGhQZjVWTWNTNUFCc3pUc3l6WDM3a3JzV01QYXdqYjk5ZzZMdyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzc6Imh0dHBzOi8vZGlwbG9tL3B1YmxpYy9jbGllbnQvbmV3X2Zvcm0iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aTo3O30=', 1747752870),
('tg0E3id3e3ifHXFPGdx52zoAyMXQzO1r5RkLaA0x', 7, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/134.0.0.0 Safari/537.36 OPR/119.0.0.0 (Edition Yx GX)', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiNWVtT1R4dm5RRG12Z0hmMFl2NmNiMmNWNmJuZ1FrdzVHc29tTXN0ZiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzQ6Imh0dHBzOi8vZGlwbG9tL3B1YmxpYy9jbGllbnQvZm9ybXMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aTo3O30=', 1749389317),
('WPNOkT8VoOBt6E2SuwKbdncnrdr1GTDTT6jAwnfk', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36 OPR/125.0.0.0 (Edition Yx GX)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNHlZbVl5bGxPZG9MTXRDcDZXTDRaOEViRXk0ZVNXZTBIc0ZYSjRScCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjY6Imh0dHBzOi8vZGlwbG9tL3B1YmxpYy9tYWluIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1768222779);

-- --------------------------------------------------------

--
-- Структура таблицы `upgrade_requests`
--

CREATE TABLE `upgrade_requests` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `level_id` int NOT NULL,
  `status` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL DEFAULT 'pending',
  `why_no` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `upgrade_requests`
--

INSERT INTO `upgrade_requests` (`id`, `user_id`, `level_id`, `status`, `why_no`) VALUES
(1, 3, 2, 'approved', ''),
(2, 3, 3, 'rejected', 'не оплачено'),
(3, 7, 3, 'approved', ''),
(4, 8, 1, 'approved', '');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `name` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `login` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `avatar` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `level` tinyint NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `name`, `login`, `email`, `password`, `avatar`, `level`) VALUES
(2, 'Давид', 'bego', 'igralov_davidka@mail.ru', '$2y$10$iq0sfeQM2GgWaLbzSu/I3eoxHt9WAXoRDE0.OUXAE59163gewiQmC', '', 10),
(3, 'Иван', 'ivan', 'ivan@pk-8.ru', '$2y$10$JbWeTluiKAv/2hC6c0i3XOsKOioRwO4JdaAVqIEzU2f.HJsKajgYC', '', 2),
(4, 'Давид', 'user', 'dawfaw@mail.ru', '$2y$12$PNbdO1ak4xR6eQxbAMYNTue6648i1UYJ1P9h5NhLCxIwt6cUoQ6QW', 'avatars/B3tVxSYB3U8zILQJsRSdtbyezMzzkoHI2qbOYRDc.jpg', 0),
(5, 'Милая жабка', 'Кваква', 'jabkalove192938399@gmail.com', '$2y$12$eJTjYMmi4HVX/3mPVcOloO/w5IB6vje1Cx1WJ9kAM9BCH8CtrKXaO', 'avatars/UvTrHiVOaplbmtRT9SgJfVZ23OvTXCV2zqt7PLeg.jpg', 0),
(6, 'хз', 'hz', 'hz@mail', '$2y$12$vLPkWE2okH9poS7GuB9zI.GGmG9zAMEzZ9Of6erIOhe/WR6jB5q.a', 'avatars/8WkUPrzzwDRcCSOwG9DZ2vNwB89MW2dMAAQY20lt.jpg', 0),
(7, '[p', '[p', 'hp@mail.ru', '$2y$12$Z6gknnB1MnGT7/GjtHu3UeWr3DgYMDL9VQ2PzaUIh7pw56Srhez0y', 'avatars/oT0APPe3priQWXQCKolGPOfoOmVpOIB5eY72L5Jb.jpg', 3),
(8, 'base', 'base', 'base@mail.ru', '$2y$12$x7NU9oRD9nH9ebm5FqVoMOYLKIirqW02XJYVf/ysdyyO83Fi7pa8y', 'avatars/MgC2TpKWP9dqu4Nd4Qfd66WgpqbJPrZZ6TtnqO6f.jpg', 1);

-- --------------------------------------------------------

--
-- Структура таблицы `votes`
--

CREATE TABLE `votes` (
  `id` bigint UNSIGNED NOT NULL,
  `id_user` int NOT NULL,
  `id_form` int NOT NULL,
  `id_choice` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `votes`
--

INSERT INTO `votes` (`id`, `id_user`, `id_form`, `id_choice`) VALUES
(5, 2, 3, 9),
(6, 5, 3, 8),
(7, 6, 3, 6),
(10, 4, 6, 21),
(11, 2, 6, 21),
(14, 3, 10, 34),
(15, 3, 10, 35),
(16, 3, 10, 38),
(17, 8, 10, 34),
(18, 8, 10, 37),
(19, 8, 10, 38),
(20, 8, 10, 39),
(21, 2, 10, 34),
(22, 2, 10, 37),
(23, 2, 10, 38);

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Индексы таблицы `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Индексы таблицы `choices`
--
ALTER TABLE `choices`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_form` (`id_form`);

--
-- Индексы таблицы `form`
--
ALTER TABLE `form`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `levels`
--
ALTER TABLE `levels`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `open_answers`
--
ALTER TABLE `open_answers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `quest_id` (`quest_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Индексы таблицы `open_questions`
--
ALTER TABLE `open_questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `form_id` (`form_id`);

--
-- Индексы таблицы `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Индексы таблицы `upgrade_requests`
--
ALTER TABLE `upgrade_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `level_id` (`level_id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_login_unique` (`login`);

--
-- Индексы таблицы `votes`
--
ALTER TABLE `votes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`id_user`),
  ADD KEY `id_form` (`id_form`),
  ADD KEY `id_choice` (`id_choice`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `choices`
--
ALTER TABLE `choices`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT для таблицы `form`
--
ALTER TABLE `form`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT для таблицы `levels`
--
ALTER TABLE `levels`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `open_answers`
--
ALTER TABLE `open_answers`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `open_questions`
--
ALTER TABLE `open_questions`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `upgrade_requests`
--
ALTER TABLE `upgrade_requests`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT для таблицы `votes`
--
ALTER TABLE `votes`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
