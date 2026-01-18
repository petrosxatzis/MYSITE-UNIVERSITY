-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Εξυπηρετητής: 127.0.0.1
-- Χρόνος δημιουργίας: 18 Ιαν 2026 στις 18:22:24
-- Έκδοση διακομιστή: 10.4.32-MariaDB
-- Έκδοση PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Βάση δεδομένων: `uni_portal`
--

-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `assignments`
--

CREATE TABLE `assignments` (
  `id` int(10) UNSIGNED NOT NULL,
  `course_id` int(10) UNSIGNED NOT NULL,
  `title` varchar(140) NOT NULL,
  `details` text DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Άδειασμα δεδομένων του πίνακα `assignments`
--

INSERT INTO `assignments` (`id`, `course_id`, `title`, `details`, `due_date`, `created_at`) VALUES
(1, 1, 'dad', '', '2026-01-06', '2026-01-18 13:41:26');

-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `courses`
--

CREATE TABLE `courses` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(120) NOT NULL,
  `description` text DEFAULT NULL,
  `teacher_id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Άδειασμα δεδομένων του πίνακα `courses`
--

INSERT INTO `courses` (`id`, `title`, `description`, `teacher_id`, `created_at`) VALUES
(1, 'test1', '', 11, '2026-01-18 13:09:30');

-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `enrollments`
--

CREATE TABLE `enrollments` (
  `id` int(10) UNSIGNED NOT NULL,
  `course_id` int(10) UNSIGNED NOT NULL,
  `student_id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `grades`
--

CREATE TABLE `grades` (
  `id` int(10) UNSIGNED NOT NULL,
  `submission_id` int(10) UNSIGNED NOT NULL,
  `teacher_id` int(10) UNSIGNED NOT NULL,
  `grade` decimal(5,2) NOT NULL,
  `feedback` text DEFAULT NULL,
  `graded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `submissions`
--

CREATE TABLE `submissions` (
  `id` int(10) UNSIGNED NOT NULL,
  `assignment_id` int(10) UNSIGNED NOT NULL,
  `student_id` int(10) UNSIGNED NOT NULL,
  `content` text NOT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('student','teacher') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Άδειασμα δεδομένων του πίνακα `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password_hash`, `role`, `created_at`) VALUES
(1, 'PETROS', 'petrosgr72@gmail.com', '$2y$10$V4nPbNN/Omc3IQllKqLn0eDNR9qgdyrbl5vdbUYcxXW3vadi9Oo7W', 'student', '2025-12-07 20:08:14'),
(2, 'petrann', 'petrosxatz2006@gmail.com', '$2y$10$1DlHuAZmp69GfXn4sXOr5OBtoeJ4M.4R47GZIYlW0hCF0z6ZdYuf2', 'student', '2025-12-07 20:29:16'),
(3, 'kostas', 'php@gmail.com', '$2y$10$eEHjyU2PwIc6HlhPXTjbiuzo9vJno8u2d6JvSirGvr90guF15SXEq', 'student', '2026-01-09 21:03:44'),
(4, 'marinos', 'mar@gmail.com', '$2y$10$59H9mvBQ1R8yuj28pv46yOZjduBiXWbnSVTH8t8NlyHdTwWhm76JS', 'teacher', '2026-01-09 21:27:03'),
(5, 'danah', 'profe@gmail.com', '$2y$10$ujOHXvwP2tm/VaWdHet56OYZUUYFh7nQ6DI/kcUjc3rvfs/5z4WI2', 'teacher', '2026-01-10 21:45:48'),
(6, 'thomas', 'thomas@gmail.com', '$2y$10$HIRnq.ANZWzdsLu48Zfj3uOWDeSBpQFKD/kvqnF9WxOZzdzRnJ5WC', 'student', '2026-01-14 21:45:24'),
(7, 'dadada', 'df@gmail.com', '$2y$10$AipAH3A3xPw7ky6PDhL75OVZlm7ExzPuMbRoWyXADgx3BPBro0M/K', 'teacher', '2026-01-14 21:47:13'),
(8, 'giannhs', 'gn@gmail.com', '$2y$10$Y.8xZgHC2gcyHwHRG0vy3uIu7xvnyDIcceIWFoSclMj3XBeX..zmu', 'teacher', '2026-01-18 12:36:12'),
(9, 'dadaw', 'l@gmail.com', '$2y$10$OEp.JD6IeQrqx3AOg/DuyOxxiWidYlhbI0w3rU13mnwb0KXN9HvFa', 'student', '2026-01-18 12:37:42'),
(10, 'wdad', 'll@gmail.com', '$2y$10$wJI1X37Lg8KbqG7WxKiHv.pJHlZKOSOjmDu.cUjpWtbmb8hNCKNMS', 'student', '2026-01-18 12:38:06'),
(11, 'dadawd', 'ww@gmail.com', '$2y$10$GmEkqWzZSd15SZEdnnznEOVOHL8PsC0Von1DbJ2sW/SnHD6Py.ZV2', 'teacher', '2026-01-18 13:06:26');

--
-- Ευρετήρια για άχρηστους πίνακες
--

--
-- Ευρετήρια για πίνακα `assignments`
--
ALTER TABLE `assignments`
  ADD PRIMARY KEY (`id`);

--
-- Ευρετήρια για πίνακα `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`);

--
-- Ευρετήρια για πίνακα `enrollments`
--
ALTER TABLE `enrollments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_enroll` (`course_id`,`student_id`);

--
-- Ευρετήρια για πίνακα `grades`
--
ALTER TABLE `grades`
  ADD PRIMARY KEY (`id`);

--
-- Ευρετήρια για πίνακα `submissions`
--
ALTER TABLE `submissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_submit` (`assignment_id`,`student_id`);

--
-- Ευρετήρια για πίνακα `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT για άχρηστους πίνακες
--

--
-- AUTO_INCREMENT για πίνακα `assignments`
--
ALTER TABLE `assignments`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT για πίνακα `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT για πίνακα `enrollments`
--
ALTER TABLE `enrollments`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT για πίνακα `grades`
--
ALTER TABLE `grades`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT για πίνακα `submissions`
--
ALTER TABLE `submissions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT για πίνακα `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
