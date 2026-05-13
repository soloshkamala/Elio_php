-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1
-- Час створення: Трв 13 2026 р., 22:00
-- Версія сервера: 10.4.32-MariaDB
-- Версія PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База даних: `elio_db`
--

-- --------------------------------------------------------

--
-- Структура таблиці `advice`
--

CREATE TABLE `advice` (
  `id` int(11) NOT NULL,
  `mood_level` int(11) DEFAULT NULL,
  `advice_text` text DEFAULT NULL,
  `is_daily` tinyint(1) DEFAULT 0,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп даних таблиці `advice`
--

INSERT INTO `advice` (`id`, `mood_level`, `advice_text`, `is_daily`, `description`) VALUES
(1, 1, 'Сьогодні важкий день', 1, 'Спробуй дихання 4-7-8: Вдих 4с, затримка 7с, видих 8с. Це заспокоїть серцебиття.'),
(2, 1, 'Знайди точку спокою', 1, 'Зроби паузу. Назви 5 речей, які бачиш, 4 звуки, які чуєш, 3 речі, до яких можеш торкнутися.'),
(3, 1, 'Пий більше води', 1, 'Зневоднення часто посилює тривожність. Випий склянку води маленькими ковтками.'),
(4, 3, 'Трохи відпочинь', 1, 'Зроби коротку перерву, відклади телефон на 15 хвилин.'),
(5, 3, 'Прогулянка допоможе', 1, 'Легка активність допоможе переключити фокус уваги.'),
(6, 3, 'Запиши свої думки', 1, 'Випиши все, що тебе турбує, на папір — це допоможе структурувати емоції.'),
(7, 5, 'Чудовий день!', 1, 'Твій стан в балансі. Це ідеальний час для нових починань.'),
(8, 5, 'Поділися радістю', 1, 'Сьогодні чудовий день, щоб сказати комусь щось приємне.'),
(9, 5, 'Закріпи успіх', 1, 'Ти молодець! Подумай, що саме сьогодні допомогло тобі почуватися так добре.'),
(10, 1, 'Ти не один', 0, 'Пам’ятай, що стан тривоги минає. Звернись до розділу психологів, якщо стає важко.'),
(11, 3, 'Ти на вірному шляху', 0, 'Маленькі кроки ведуть до великих змін. Продовжуй стежити за станом.'),
(12, 5, 'Ти сильна особистість', 0, 'Твоя здатність до саморефлексії — це ключ до стабільного спокою.');

-- --------------------------------------------------------

--
-- Структура таблиці `available_slots`
--

CREATE TABLE `available_slots` (
  `id` int(11) NOT NULL,
  `psychologist_id` int(11) NOT NULL,
  `slot_datetime` datetime NOT NULL,
  `is_booked` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп даних таблиці `available_slots`
--

INSERT INTO `available_slots` (`id`, `psychologist_id`, `slot_datetime`, `is_booked`) VALUES
(1, 10, '2026-05-13 10:00:00', 0),
(2, 10, '2026-05-13 11:00:00', 0),
(3, 10, '2026-05-13 12:00:00', 0),
(4, 10, '2026-05-13 13:00:00', 0),
(5, 10, '2026-05-13 14:00:00', 0),
(6, 10, '2026-05-13 15:00:00', 0),
(7, 10, '2026-05-13 16:00:00', 0),
(8, 10, '2026-05-13 17:00:00', 0),
(9, 10, '2026-05-13 18:00:00', 0),
(10, 10, '2026-05-13 19:00:00', 0),
(11, 10, '2026-05-15 17:20:00', 0),
(12, 10, '2026-05-15 18:20:00', 0),
(13, 10, '2026-05-15 19:20:00', 0),
(14, 10, '2026-05-14 08:00:00', 0),
(15, 10, '2026-05-14 09:00:00', 0),
(16, 10, '2026-05-14 10:00:00', 1),
(17, 10, '2026-05-14 11:00:00', 0);

-- --------------------------------------------------------

--
-- Структура таблиці `daily_logs`
--

CREATE TABLE `daily_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `mood_score` int(11) DEFAULT NULL,
  `sleep_quality` int(11) DEFAULT NULL,
  `note` text DEFAULT NULL,
  `is_panic_attack` tinyint(1) DEFAULT 0,
  `log_date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп даних таблиці `daily_logs`
--

INSERT INTO `daily_logs` (`id`, `user_id`, `mood_score`, `sleep_quality`, `note`, `is_panic_attack`, `log_date`) VALUES
(31, 7, 5, NULL, NULL, 0, '2026-05-13 16:49:53'),
(32, 7, 1, NULL, NULL, 0, '2026-05-13 16:52:47'),
(33, 7, 1, NULL, 'щрщгщршгіцвумсці', 0, '2026-05-13 16:58:59'),
(34, 7, 0, NULL, 'шрщшрщшр', 0, '2026-05-10 17:34:22'),
(35, 7, 0, NULL, 'іфвміфвс', 0, '2026-05-12 21:31:01');

-- --------------------------------------------------------

--
-- Структура таблиці `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_read` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп даних таблиці `messages`
--

INSERT INTO `messages` (`id`, `sender_id`, `receiver_id`, `message`, `created_at`, `is_read`) VALUES
(1, 10, 7, 'Привіт', '2026-05-13 17:15:24', 0),
(2, 10, 7, 'хай', '2026-05-13 17:23:19', 0),
(3, 7, 10, 'хуй', '2026-05-13 17:59:05', 0),
(4, 7, 10, 'тукмал', '2026-05-13 18:10:06', 0),
(5, 7, 10, 'іикіу', '2026-05-13 18:10:09', 0),
(6, 7, 10, 'івкамуіка', '2026-05-13 18:10:12', 0),
(7, 7, 10, 'іукиміу', '2026-05-13 18:10:13', 0),
(8, 7, 10, 'іукпмпиуім', '2026-05-13 18:10:15', 0),
(9, 7, 10, 'івамкувіфам', '2026-05-13 18:10:17', 0),
(10, 7, 10, 'фукму', '2026-05-13 18:10:19', 0),
(11, 7, 10, 'фуикмуім', '2026-05-13 18:10:21', 0),
(12, 7, 10, 'кмуфкмпук', '2026-05-13 18:10:23', 0),
(13, 7, 10, 'фукмуі', '2026-05-13 18:10:26', 0),
(14, 7, 10, 'фумцук', '2026-05-13 18:10:28', 0),
(15, 7, 10, 'ямкуфкфук', '2026-05-13 18:10:30', 0),
(16, 7, 10, 'мкуфку', '2026-05-13 18:10:32', 0),
(17, 7, 10, 'фукмукм', '2026-05-13 18:10:35', 0);

-- --------------------------------------------------------

--
-- Структура таблиці `panic_questions`
--

CREATE TABLE `panic_questions` (
  `id` int(11) NOT NULL,
  `question_text` text NOT NULL,
  `weight` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп даних таблиці `panic_questions`
--

INSERT INTO `panic_questions` (`id`, `question_text`, `weight`) VALUES
(1, 'Чи відчуваєте ви раптовий сильний страх без видимої причини?', 3),
(2, 'Чи є у вас відчуття, що ви втрачаєте контроль над собою?', 3),
(3, 'Чи відчуваєте ви оніміння або поколювання в руках/ногах?', 1),
(4, 'Чи здається вам, що оточуючі предмети стали нереальними?', 2),
(5, 'Чи відчуваєте ви біль або дискомфорт у грудях?', 2),
(6, 'Раптово прискорилося серцебиття?', 3),
(7, 'Важко зробити глибокий вдих?', 3),
(8, 'Є відчуття сильного страху?', 4),
(9, 'Тремтять руки або тіло?', 1),
(10, 'Відчуваєте оніміння в тілі?', 2),
(11, 'Світ здається нереальним?', 3),
(12, 'Боїтеся втратити контроль?', 4),
(13, 'Відчуваєте біль у грудях?', 2),
(14, 'Є раптове потовиділення?', 1),
(15, 'Чи є нудота або дискомфорт?', 1),
(16, 'Відчуваєте припливи жару або холоду?', 1),
(17, 'Чи є відчуття \"клубка\" в горлі?', 2);

-- --------------------------------------------------------

--
-- Структура таблиці `psychologist_schedule`
--

CREATE TABLE `psychologist_schedule` (
  `id` int(11) NOT NULL,
  `psychologist_id` int(11) NOT NULL,
  `day_of_week` int(11) NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Структура таблиці `psychologist_work_hours`
--

CREATE TABLE `psychologist_work_hours` (
  `id` int(11) NOT NULL,
  `psychologist_id` int(11) NOT NULL,
  `day_of_week` int(11) NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Структура таблиці `sessions`
--

CREATE TABLE `sessions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `psychologist_id` int(11) NOT NULL,
  `session_time` datetime NOT NULL,
  `status` enum('pending','approved','completed','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп даних таблиці `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `psychologist_id`, `session_time`, `status`, `created_at`) VALUES
(1, 10, 8, '2026-05-14 10:00:00', 'pending', '2026-05-13 16:05:35'),
(2, 7, 10, '2026-05-15 10:00:00', 'cancelled', '2026-05-13 16:05:35'),
(3, 7, 10, '2026-05-14 10:00:00', 'approved', '2026-05-13 16:05:35'),
(4, 7, 10, '2026-05-15 17:00:00', 'cancelled', '2026-05-13 18:21:05'),
(5, 7, 10, '2026-05-14 12:00:00', 'approved', '2026-05-13 18:23:10'),
(6, 7, 10, '2026-05-14 12:00:00', 'pending', '2026-05-13 18:23:22');

-- --------------------------------------------------------

--
-- Структура таблиці `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','psychologist','admin') DEFAULT 'user',
  `photo` varchar(255) DEFAULT 'default_avatar.png',
  `diploma` varchar(255) DEFAULT NULL,
  `is_approved` tinyint(1) DEFAULT 0,
  `is_verified` tinyint(1) DEFAULT 0,
  `verification_code` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `verification_attempts` int(11) DEFAULT 0,
  `specialization` varchar(255) DEFAULT NULL,
  `about` text DEFAULT NULL,
  `schedule` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `daily_reminder` tinyint(1) DEFAULT 1,
  `bio` text DEFAULT NULL,
  `notify_sessions` tinyint(1) DEFAULT 1,
  `diploma_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп даних таблиці `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password`, `role`, `photo`, `diploma`, `is_approved`, `is_verified`, `verification_code`, `created_at`, `verification_attempts`, `specialization`, `about`, `schedule`, `phone`, `daily_reminder`, `bio`, `notify_sessions`, `diploma_path`) VALUES
(7, 'ivaк', 'bohdan200631@gmail.com', '$2y$10$7/H5kt28ph1p0Y0tfYmuXuV5X7.PJX28D9mVsNXm/eWHg9HXkLDI6', 'user', 'assets/uploads/avatars/avatar_7_1778684007.jpg', NULL, 1, 1, NULL, '2026-05-13 11:15:29', 0, NULL, NULL, NULL, '', 1, NULL, 1, NULL),
(8, 'Олена Психолог', 'psychologist@test.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'psychologist', 'default_avatar.png', NULL, 1, 1, NULL, '2026-05-13 14:12:27', 0, 'Тривожні розлади, ПТСР', 'Досвід понад 10 років. Спеціалізуюся на когнітивно-поведінковій терапії.', 'Пн-Пт: 09:00-18:00', '+380991234567', 1, NULL, 1, NULL),
(9, 'Олена Психолог', 'psychologist@elio.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'psychologist', 'default_avatar.png', NULL, 0, 0, NULL, '2026-05-13 15:38:23', 0, 'Кризовий психолог, ПТСР', 'Допомагаю знайти спокій у складні часи. Працюю з тривожними станами.', NULL, '+380990000000', 1, NULL, 1, NULL),
(10, 'stdt', 'veniamin11@gmail.com', '$2y$10$MkAePO3IGaq3E8tXaQ7APOURMfrY8DI6bOhbv5w339VTjTQSDxSzC', 'psychologist', 'assets/uploads/avatars/avatar_10_1778693928.jpg', 'temp_1778686928_3267de20.jpg', 0, 1, NULL, '2026-05-13 15:42:49', 0, NULL, NULL, NULL, NULL, 0, 'tdyjt', 0, NULL),
(11, 'Головний Адмін', 'admin@elio.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'default_avatar.png', NULL, 0, 1, NULL, '2026-05-13 18:57:02', 0, NULL, NULL, NULL, NULL, 1, NULL, 1, NULL);

--
-- Індекси збережених таблиць
--

--
-- Індекси таблиці `advice`
--
ALTER TABLE `advice`
  ADD PRIMARY KEY (`id`);

--
-- Індекси таблиці `available_slots`
--
ALTER TABLE `available_slots`
  ADD PRIMARY KEY (`id`);

--
-- Індекси таблиці `daily_logs`
--
ALTER TABLE `daily_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Індекси таблиці `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Індекси таблиці `panic_questions`
--
ALTER TABLE `panic_questions`
  ADD PRIMARY KEY (`id`);

--
-- Індекси таблиці `psychologist_schedule`
--
ALTER TABLE `psychologist_schedule`
  ADD PRIMARY KEY (`id`);

--
-- Індекси таблиці `psychologist_work_hours`
--
ALTER TABLE `psychologist_work_hours`
  ADD PRIMARY KEY (`id`);

--
-- Індекси таблиці `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`);

--
-- Індекси таблиці `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT для збережених таблиць
--

--
-- AUTO_INCREMENT для таблиці `advice`
--
ALTER TABLE `advice`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT для таблиці `available_slots`
--
ALTER TABLE `available_slots`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT для таблиці `daily_logs`
--
ALTER TABLE `daily_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT для таблиці `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT для таблиці `panic_questions`
--
ALTER TABLE `panic_questions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT для таблиці `psychologist_schedule`
--
ALTER TABLE `psychologist_schedule`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблиці `psychologist_work_hours`
--
ALTER TABLE `psychologist_work_hours`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблиці `sessions`
--
ALTER TABLE `sessions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблиці `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Обмеження зовнішнього ключа збережених таблиць
--

--
-- Обмеження зовнішнього ключа таблиці `daily_logs`
--
ALTER TABLE `daily_logs`
  ADD CONSTRAINT `daily_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
