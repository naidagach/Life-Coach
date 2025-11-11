-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Хост: localhost
-- Время создания: Ноя 08 2025 г., 11:33
-- Версия сервера: 10.4.28-MariaDB
-- Версия PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `LifeCoach`
--

-- --------------------------------------------------------

--
-- Структура таблицы `blog_single`
--

CREATE TABLE `blog_single` (
  `id` int(11) NOT NULL,
  `image_1` int(11) NOT NULL,
  `title_1` varchar(128) NOT NULL,
  `text_1` text NOT NULL,
  `image_2` int(11) NOT NULL,
  `title_2` varchar(128) NOT NULL,
  `text_2` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `blog_single`
--

INSERT INTO `blog_single` (`id`, `image_1`, `title_1`, `text_1`, `image_2`, `title_2`, `text_2`) VALUES
(1, 5, 'It is a long established fact a reader be distracted', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Reiciendis, eius mollitia suscipit, quisquam doloremque distinctio perferendis et doloribus unde architecto optio laboriosam porro adipisci sapiente officiis nemo accusamus ad praesentium? Esse minima nisi et. Dolore perferendis, enim praesentium omnis, iste doloremque quia officia optio deserunt molestiae voluptates soluta architecto tempora.\r\n\r\nMolestiae cupiditate inventore animi, maxime sapiente optio, illo est nemo veritatis repellat sunt doloribus nesciunt! Minima laborum magni reiciendis qui voluptate quisquam voluptatem soluta illo eum ullam incidunt rem assumenda eveniet eaque sequi deleniti tenetur dolore amet fugit perspiciatis ipsa, odit. Nesciunt dolor minima esse vero ut ea, repudiandae suscipit!\r\n\r\n', 6, '#2. Creative WordPress Themes\r\n', 'Temporibus ad error suscipit exercitationem hic molestiae totam obcaecati rerum, eius aut, in. Exercitationem atque quidem tempora maiores ex architecto voluptatum aut officia doloremque. Error dolore voluptas, omnis molestias odio dignissimos culpa ex earum nisi consequatur quos odit quasi repellat qui officiis reiciendis incidunt hic non? Debitis commodi aut, adipisci.\r\nQuisquam esse aliquam fuga distinctio, quidem delectus veritatis reiciendis. Nihil explicabo quod, est eos ipsum. Unde aut non tenetur tempore, nisi culpa voluptate maiores officiis quis vel ab consectetur suscipit veritatis nulla quos quia aspernatur perferendis, libero sint. Error, velit, porro. Deserunt minus, quibusdam iste enim veniam, modi rem maiores.\r\n\r\nOdit voluptatibus, eveniet vel nihil cum ullam dolores laborum, quo velit commodi rerum eum quidem pariatur! Quia fuga iste tenetur, ipsa vel nisi in dolorum consequatur, veritatis porro explicabo soluta commodi libero voluptatem similique id quidem? Blanditiis voluptates aperiam non magni. Reprehenderit nobis odit inventore, quia laboriosam harum excepturi ea.\r\n\r\nAdipisci vero culpa, eius nobis soluta. Dolore, maxime ullam ipsam quidem, dolor distinctio similique asperiores voluptas enim, exercitationem ratione aut adipisci modi quod quibusdam iusto, voluptates beatae iure nemo itaque laborum. Consequuntur et pariatur totam fuga eligendi vero dolorum provident. Voluptatibus, veritatis. Beatae numquam nam ab voluptatibus culpa, tenetur recusandae!\r\n\r\nVoluptas dolores dignissimos dolorum temporibus, autem aliquam ducimus at officia adipisci quasi nemo a perspiciatis provident magni laboriosam repudiandae iure iusto commodi debitis est blanditiis alias laborum sint dolore. Dolores, iure, reprehenderit. Error provident, pariatur cupiditate soluta doloremque aut ratione. Harum voluptates mollitia illo minus praesentium, rerum ipsa debitis, inventore?');

-- --------------------------------------------------------

--
-- Структура таблицы `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(32) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `categories`
--

INSERT INTO `categories` (`id`, `name`) VALUES
(1, 'Career & Business'),
(2, 'Mental & Physical Care'),
(3, 'People & Relationships'),
(4, 'Life Coaching');

-- --------------------------------------------------------

--
-- Структура таблицы `counter`
--

CREATE TABLE `counter` (
  `id` int(11) NOT NULL,
  `count` int(11) NOT NULL,
  `title` varchar(32) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `counter`
--

INSERT INTO `counter` (`id`, `count`, `title`) VALUES
(1, 50, 'Years of Experienced'),
(2, 8500, 'Successful Entrepreneurs'),
(3, 378, 'Companies Founded'),
(4, 1200, 'Book, DVD\'s and Podcasts');

-- --------------------------------------------------------

--
-- Структура таблицы `images`
--

CREATE TABLE `images` (
  `id` int(11) NOT NULL,
  `path` varchar(32) NOT NULL,
  `descr` varchar(128) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `images`
--

INSERT INTO `images` (`id`, `path`, `descr`) VALUES
(1, 'person_1.jpg', 'testimonial person 1'),
(2, 'person_2.jpg', 'testimonial person 2'),
(3, 'person_3.jpg', 'testimonial person 3'),
(4, 'person_4.jpg', 'testimonial person 4'),
(5, 'image_1.jpg', 'blog image 1'),
(6, 'image_2.jpg', 'blog image 2'),
(7, 'image_3.jpg', 'blog image 3'),
(8, 'image_4.jpg', 'blog image 4'),
(9, 'image_5.jpg', 'blog image 5'),
(10, 'image_6.jpg', 'blog image 6'),
(11, 'staff-1.jpg', 'Team member 1'),
(12, 'staff-2.jpg', 'Team member 2'),
(13, 'staff-3.jpg', 'Team member 3'),
(14, 'staff-4.jpg', 'Team member 4'),
(15, 'staff-5.jpg', 'Team member 5'),
(16, 'staff-6.jpg', 'Team member 6'),
(17, 'staff-7.jpg', 'Team member 7'),
(18, 'staff-8.jpg', 'Team member 8'),
(19, 'bg_1.jpg', 'Slider bg 1'),
(20, 'bg_2.jpg', 'Slider bg 2'),
(21, 'bg_3.jpg', 'Slider bg 3'),
(26, '1762593463_IMG_8430.jpeg', ''),
(27, '1762593463_IMG_8430.jpeg', ''),
(28, '1762593847_IMG_8430.jpeg', ''),
(29, '1762593847_IMG_8430.jpeg', ''),
(30, '1762594062_IMG_8430.jpeg', ''),
(31, '1762594062_IMG_8430.jpeg', ''),
(32, '1762594202_IMG_8430.jpeg', ''),
(33, '1762594202_IMG_8430.jpeg', ''),
(34, '1762594448_IMG_8430.jpeg', ''),
(35, '1762594448_IMG_8430.jpeg', ''),
(36, '1762594483_IMG_8430.jpeg', ''),
(37, '1762594483_IMG_8430.jpeg', ''),
(38, '1762594509_IMG_8430.jpeg', ''),
(39, '1762594509_IMG_8430.jpeg', ''),
(40, '1762594568_IMG_8430.jpeg', ''),
(41, '1762594568_IMG_8430.jpeg', ''),
(42, '1762594628_IMG_8430.jpeg', ''),
(43, '1762594628_IMG_8430.jpeg', ''),
(44, '1762594751_IMG_8430.jpeg', ''),
(45, '1762594751_IMG_8430.jpeg', ''),
(46, '1762594812_IMG_8430.jpeg', ''),
(47, '1762594812_IMG_8430.jpeg', ''),
(48, '1762594880_IMG_8430.jpeg', ''),
(49, '1762594880_IMG_8430.jpeg', ''),
(50, '1762595023_IMG_8430.jpeg', ''),
(51, '1762595023_IMG_8430.jpeg', ''),
(52, '1762595094_IMG_8430.jpeg', ''),
(53, '1762595094_IMG_8430.jpeg', ''),
(54, '1762595133_IMG_8430.jpeg', ''),
(55, '1762595133_IMG_8430.jpeg', ''),
(56, '1762595148_IMG_8430.jpeg', ''),
(57, '1762595148_IMG_8430.jpeg', ''),
(58, '1762595163_IMG_8430.jpeg', ''),
(59, '1762595163_IMG_8430.jpeg', ''),
(60, '1762597235_IMG_8430.jpeg', ''),
(61, '1762597245_IMG_8430.jpeg', ''),
(62, '1762597566_IMG_8430.jpeg', ''),
(63, '1762597636_IMG_8430.jpeg', '');

-- --------------------------------------------------------

--
-- Структура таблицы `menu`
--

CREATE TABLE `menu` (
  `id` int(11) NOT NULL,
  `name` varchar(32) NOT NULL,
  `order` int(11) NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `menu`
--

INSERT INTO `menu` (`id`, `name`, `order`, `status`) VALUES
(1, 'Home', 1, 2),
(2, 'About', 2, 2),
(3, 'Services', 3, 2),
(4, 'Stories', 4, 2),
(5, 'Blog', 5, 2),
(6, 'Contact', 6, 2);

-- --------------------------------------------------------

--
-- Структура таблицы `news`
--

CREATE TABLE `news` (
  `id` int(11) NOT NULL,
  `title` varchar(256) NOT NULL,
  `image` int(11) NOT NULL,
  `date` datetime NOT NULL DEFAULT current_timestamp(),
  `author` varchar(64) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `news`
--

INSERT INTO `news` (`id`, `title`, `image`, `date`, `author`) VALUES
(1, 'Even the all-powerful Pointing has no control about the blind texts', 5, '2025-11-08 14:22:32', 'Admin'),
(2, 'Even the all-powerful Pointing has no control about the blind texts', 6, '2025-11-08 14:22:32', 'Admin'),
(3, 'Even the all-powerful Pointing has no control about the blind texts', 7, '2025-11-08 14:22:32', 'Admin'),
(5, 'Even the all-powerful Pointing has no control about the blind texts', 5, '2025-11-08 14:22:32', 'Admin'),
(6, 'Even the all-powerful Pointing has no control about the blind texts', 6, '2025-11-08 14:22:32', 'Admin'),
(7, 'Even the all-powerful Pointing has no control about the blind texts', 7, '2025-11-08 14:22:32', 'Admin'),
(8, '111', 62, '2025-11-08 11:26:06', '222'),
(9, '111', 63, '2025-11-08 11:27:16', '222');

-- --------------------------------------------------------

--
-- Структура таблицы `packages`
--

CREATE TABLE `packages` (
  `id` int(11) NOT NULL,
  `price` int(11) NOT NULL,
  `plan` varchar(32) NOT NULL,
  `upgrades` varchar(256) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `packages`
--

INSERT INTO `packages` (`id`, `price`, `plan`, `upgrades`) VALUES
(1, 49, 'Single Session', '1 month dedicated training\r\n24/7 in touch on the phone\r\nConsultation hours\r\nPersonal visit\r\nmeet & greet'),
(2, 79, 'Personal Session', '1 month dedicated training\r\n24/7 in touch on the phone\r\nConsultation hours\r\nPersonal visit\r\nmeet & greet'),
(3, 109, 'Single Coaching', '1 month dedicated training\r\n24/7 in touch on the phone\r\nConsultation hours\r\nPersonal visit\r\nmeet & greet'),
(4, 149, 'Life Coaching', '1 month dedicated training\r\n24/7 in touch on the phone\r\nConsultation hours\r\nPersonal visit\r\nmeet & greet');

-- --------------------------------------------------------

--
-- Структура таблицы `recents_blog`
--

CREATE TABLE `recents_blog` (
  `id` int(11) NOT NULL,
  `title` varchar(128) NOT NULL,
  `date` varchar(32) NOT NULL,
  `author` varchar(32) NOT NULL,
  `comments` int(11) NOT NULL,
  `image` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `recents_blog`
--

INSERT INTO `recents_blog` (`id`, `title`, `date`, `author`, `comments`, `image`) VALUES
(1, 'Even the all-powerful Pointing has no control about the blind texts', 'Jan. 30, 2020', 'Admin', 15, 5),
(2, 'Even the all-powerful Pointing has no control about the blind texts', 'Jan. 30, 2020', 'Admin', 14, 6),
(3, 'Even the all-powerful Pointing has no control about the blind texts', 'Jan. 30, 2020', 'Admin', 19, 7);

-- --------------------------------------------------------

--
-- Структура таблицы `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `name` varchar(32) NOT NULL,
  `text` varchar(128) NOT NULL,
  `icon` varchar(32) NOT NULL,
  `img` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `services`
--

INSERT INTO `services` (`id`, `name`, `text`, `icon`, `img`) VALUES
(1, 'Accountability', 'Far far away, behind the word mountains, far from the countries Vokalia and Consonantia', 'flaticon-account', 2),
(6, 'Expertise', 'Far far away, behind the word mountains, far from the countries Vokalia and Consonantia', 'flaticon-skills', 2),
(7, 'Speed', 'Far far away, behind the word mountains, far from the countries Vokalia and Consonantia', 'flaticon-performance', 2),
(8, 'Delivery', 'Far far away, behind the word mountains, far from the countries Vokalia and Consonantia', 'flaticon-event', 2);

-- --------------------------------------------------------

--
-- Структура таблицы `situations`
--

CREATE TABLE `situations` (
  `id` int(11) NOT NULL,
  `name` varchar(64) NOT NULL,
  `text` varchar(256) NOT NULL,
  `icon` varchar(128) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `situations`
--

INSERT INTO `situations` (`id`, `name`, `text`, `icon`) VALUES
(1, 'Career & Business', 'Even the all-powerful Pointing has no control about the blind texts it is an almost unorthographic.', 'flaticon-goal'),
(2, 'Mental & Physical Care', 'Even the all-powerful Pointing has no control about the blind texts it is an almost unorthographic.', 'flaticon-stress'),
(3, 'People & Relationships', 'Even the all-powerful Pointing has no control about the blind texts it is an almost unorthographic.', 'flaticon-crm'),
(4, 'Life coaching', 'Even the all-powerful Pointing has no control about the blind texts it is an almost unorthographic.', 'flaticon-marriage');

-- --------------------------------------------------------

--
-- Структура таблицы `slider`
--

CREATE TABLE `slider` (
  `id` int(11) NOT NULL,
  `name` varchar(256) NOT NULL,
  `title` varchar(256) NOT NULL,
  `image` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `slider`
--

INSERT INTO `slider` (`id`, `name`, `title`, `image`) VALUES
(1, 'We are your personal life coach', 'Discover the secrets of life', 19),
(2, 'Improving the world', 'Restart your career to be successful', 20),
(3, 'Welcome to lifecoach', 'We help to reach your goals', 21);

-- --------------------------------------------------------

--
-- Структура таблицы `staff`
--

CREATE TABLE `staff` (
  `id` int(11) NOT NULL,
  `name` varchar(64) NOT NULL,
  `position` varchar(128) NOT NULL,
  `title` varchar(256) NOT NULL,
  `image` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `staff`
--

INSERT INTO `staff` (`id`, `name`, `position`, `title`, `image`) VALUES
(1, 'Lloyd Wilson', 'Life Coach', 'I am an ambitious workaholic, but apart from that, pretty simple person.', 11),
(2, 'Rachel Parker', 'Life & Business Coach', 'I am an ambitious workaholic, but apart from that, pretty simple person.', 12),
(3, 'Ian Smith', 'Executive Coach', 'I am an ambitious workaholic, but apart from that, pretty simple person.', 13),
(4, 'Alicia Henderson', 'Health Coach', 'I am an ambitious workaholic, but apart from that, pretty simple person.', 14),
(5, 'Lloyd Wilson', 'Executive Coach', 'I am an ambitious workaholic, but apart from that, pretty simple person.', 15),
(6, 'Rachel Parker', 'Life Coach', 'I am an ambitious workaholic, but apart from that, pretty simple person.', 16),
(7, 'Ian Smith', 'Health Coach', 'I am an ambitious workaholic, but apart from that, pretty simple person.', 17),
(8, 'Alicia Henderson', 'Executive Coach', 'I am an ambitious workaholic, but apart from that, pretty simple person.', 18),
(10, 'naida', 'flfllf', 'flflfl', 61);

-- --------------------------------------------------------

--
-- Структура таблицы `status`
--

CREATE TABLE `status` (
  `id` int(11) NOT NULL,
  `name` varchar(16) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `status`
--

INSERT INTO `status` (`id`, `name`) VALUES
(1, 'unactive'),
(2, 'active');

-- --------------------------------------------------------

--
-- Структура таблицы `stories`
--

CREATE TABLE `stories` (
  `id` int(11) NOT NULL,
  `name` varchar(32) NOT NULL,
  `title` varchar(256) NOT NULL,
  `image` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `stories`
--

INSERT INTO `stories` (`id`, `name`, `title`, `image`) VALUES
(1, 'John Doe', 'A small river named Duden flows by their place and supplies it with the necessary regelialia. It is a paradisematic country, in which roasted parts of sentences fly into your mouth.', 5),
(2, 'John Doe', 'A small river named Duden flows by their place and supplies it with the necessary regelialia. It is a paradisematic country, in which roasted parts of sentences fly into your mouth.', 6),
(3, 'John Doe', 'A small river named Duden flows by their place and supplies it with the necessary regelialia. It is a paradisematic country, in which roasted parts of sentences fly into your mouth.', 7),
(4, 'John Doe', 'A small river named Duden flows by their place and supplies it with the necessary regelialia. It is a paradisematic country, in which roasted parts of sentences fly into your mouth.', 8);

-- --------------------------------------------------------

--
-- Структура таблицы `tag_cloud`
--

CREATE TABLE `tag_cloud` (
  `id` int(11) NOT NULL,
  `name` varchar(32) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `tag_cloud`
--

INSERT INTO `tag_cloud` (`id`, `name`) VALUES
(1, 'home'),
(2, 'builder'),
(3, 'build'),
(4, 'create'),
(5, 'make'),
(6, 'construction'),
(7, 'house'),
(8, 'architect');

-- --------------------------------------------------------

--
-- Структура таблицы `testimonials`
--

CREATE TABLE `testimonials` (
  `id` int(11) NOT NULL,
  `name` varchar(32) NOT NULL,
  `title` varchar(128) NOT NULL,
  `position` varchar(32) NOT NULL,
  `image` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `testimonials`
--

INSERT INTO `testimonials` (`id`, `name`, `title`, `position`, `image`) VALUES
(1, 'Roger Scott', 'Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts.', 'Marketing Manager', 1),
(2, 'Roger Scott', 'Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts.', 'Marketing Manager', 2),
(3, 'Roger Scott', 'Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts.', 'Marketing Manager', 3),
(4, 'Roger Scott', 'Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts.', 'Marketing Manager', 4),
(5, 'Roger Scott', 'Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts.', 'Marketing Manager', 1);

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(64) NOT NULL,
  `email` varchar(32) NOT NULL,
  `pass` varchar(32) NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `pass`, `status`) VALUES
(1, 'Naida Gachabayova', 'naishka24@gmail.com', '5c7bbc98bdc1f1745fd577241488c4df', 2),
(2, 'Nurlan', 'nurlan04@mail.ru', '32b942598608918d9c0c255a0f7a4113', 2);

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `blog_single`
--
ALTER TABLE `blog_single`
  ADD PRIMARY KEY (`id`),
  ADD KEY `image_1` (`image_1`,`image_2`),
  ADD KEY `image_2` (`image_2`);

--
-- Индексы таблицы `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `counter`
--
ALTER TABLE `counter`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `images`
--
ALTER TABLE `images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `path` (`path`);

--
-- Индексы таблицы `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`id`),
  ADD KEY `status` (`status`);

--
-- Индексы таблицы `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`),
  ADD KEY `image` (`image`);

--
-- Индексы таблицы `packages`
--
ALTER TABLE `packages`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `recents_blog`
--
ALTER TABLE `recents_blog`
  ADD PRIMARY KEY (`id`),
  ADD KEY `image` (`image`);

--
-- Индексы таблицы `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `situations`
--
ALTER TABLE `situations`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `slider`
--
ALTER TABLE `slider`
  ADD PRIMARY KEY (`id`),
  ADD KEY `image` (`image`);

--
-- Индексы таблицы `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`id`),
  ADD KEY `image` (`image`);

--
-- Индексы таблицы `status`
--
ALTER TABLE `status`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `stories`
--
ALTER TABLE `stories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `image` (`image`);

--
-- Индексы таблицы `tag_cloud`
--
ALTER TABLE `tag_cloud`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`),
  ADD KEY `image` (`image`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `status` (`status`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `blog_single`
--
ALTER TABLE `blog_single`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT для таблицы `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `counter`
--
ALTER TABLE `counter`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT для таблицы `images`
--
ALTER TABLE `images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT для таблицы `menu`
--
ALTER TABLE `menu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT для таблицы `news`
--
ALTER TABLE `news`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT для таблицы `packages`
--
ALTER TABLE `packages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `recents_blog`
--
ALTER TABLE `recents_blog`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT для таблицы `situations`
--
ALTER TABLE `situations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT для таблицы `slider`
--
ALTER TABLE `slider`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `staff`
--
ALTER TABLE `staff`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT для таблицы `status`
--
ALTER TABLE `status`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `stories`
--
ALTER TABLE `stories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `blog_single`
--
ALTER TABLE `blog_single`
  ADD CONSTRAINT `blog_single_ibfk_1` FOREIGN KEY (`image_1`) REFERENCES `images` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `blog_single_ibfk_2` FOREIGN KEY (`image_2`) REFERENCES `images` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Ограничения внешнего ключа таблицы `news`
--
ALTER TABLE `news`
  ADD CONSTRAINT `news_ibfk_1` FOREIGN KEY (`image`) REFERENCES `images` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Ограничения внешнего ключа таблицы `recents_blog`
--
ALTER TABLE `recents_blog`
  ADD CONSTRAINT `recents_blog_ibfk_1` FOREIGN KEY (`image`) REFERENCES `images` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Ограничения внешнего ключа таблицы `slider`
--
ALTER TABLE `slider`
  ADD CONSTRAINT `slider_ibfk_1` FOREIGN KEY (`image`) REFERENCES `images` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Ограничения внешнего ключа таблицы `staff`
--
ALTER TABLE `staff`
  ADD CONSTRAINT `staff_ibfk_1` FOREIGN KEY (`image`) REFERENCES `images` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Ограничения внешнего ключа таблицы `stories`
--
ALTER TABLE `stories`
  ADD CONSTRAINT `stories_ibfk_1` FOREIGN KEY (`image`) REFERENCES `images` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Ограничения внешнего ключа таблицы `testimonials`
--
ALTER TABLE `testimonials`
  ADD CONSTRAINT `testimonials_ibfk_1` FOREIGN KEY (`image`) REFERENCES `images` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Ограничения внешнего ключа таблицы `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`status`) REFERENCES `status` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
