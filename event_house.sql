-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: 04 ديسمبر 2026 الساعة 10:21
-- إصدار الخادم: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `event_house`
--

-- --------------------------------------------------------

--
-- بنية الجدول `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `service_id` int(11) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `event_date` date NOT NULL,
  `location` varchar(255) NOT NULL,
  `details` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `status` enum('pending','accepted','rejected','completed','cancelled') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ;

--
-- RELATIONSHIPS FOR TABLE `bookings`:
--   `client_id`
--       `users` -> `id`
--   `service_id`
--       `services` -> `id`
--

--
-- إرجاع أو استيراد بيانات الجدول `bookings`
--

INSERT INTO `bookings` (`id`, `client_id`, `service_id`, `phone`, `event_date`, `location`, `details`, `price`, `status`, `created_at`) VALUES
(1, 1, 3, '0590000000', '2026-12-20', 'nabluus', '', 4500.00, 'accepted', '2026-12-02 18:06:12'),
(2, 1, 3, '0590000000', '2026-12-25', 'nablus', 'Wedding photography for 200 guests.', 4500.00, 'cancelled', '2026-12-03 07:55:03'),
(3, 1, 3, '0590000000', '2026-12-04', 'nablus', '', 4500.00, 'cancelled', '2026-12-03 07:58:53'),
(4, 1, 3, '0590000000', '2026-12-24', 'Nablus', '', 4500.00, 'rejected', '2026-12-03 07:59:17'),
(5, 1, 3, '0590000000', '2026-12-03', 'nablus', '', 4500.00, 'completed', '2026-12-03 08:02:14'),
(6, 1, 2, '0590000000', '2026-12-25', 'Nablus', 'Booking conflict test', 3000.00, 'pending', '2026-12-03 17:09:11'),
(7, 1, 3, '0590000000', '2026-12-25', 'Nablus', 'Second booking conflict test', 4500.00, 'accepted', '2026-12-03 17:14:02');

-- --------------------------------------------------------

--
-- بنية الجدول `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `email` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `status` enum('unread','read') NOT NULL DEFAULT 'unread',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- RELATIONSHIPS FOR TABLE `contact_messages`:
--

--
-- إرجاع أو استيراد بيانات الجدول `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `message`, `status`, `created_at`) VALUES
(1, 'Test Customer', 'test@example.com', 'Hello, I would like to know more about your event services.\r\nSend Message', 'unread', '2026-12-03 20:50:35'),
(2, 'Test Customer', 'test@example.com', 'I would like to know more about your event services.', 'unread', '2026-12-03 21:05:26');

-- --------------------------------------------------------

--
-- بنية الجدول `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `rating` tinyint(4) NOT NULL,
  `comment` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ;

--
-- RELATIONSHIPS FOR TABLE `reviews`:
--   `booking_id`
--       `bookings` -> `id`
--

-- --------------------------------------------------------

--
-- بنية الجدول `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `provider_id` int(11) NOT NULL,
  `service_name` varchar(150) NOT NULL,
  `service_type` enum('photography','music','decoration','catering','planning') NOT NULL,
  `description` text NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `service_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ;

--
-- RELATIONSHIPS FOR TABLE `services`:
--   `provider_id`
--       `users` -> `id`
--

--
-- إرجاع أو استيراد بيانات الجدول `services`
--

INSERT INTO `services` (`id`, `provider_id`, `service_name`, `service_type`, `description`, `price`, `service_image`, `created_at`) VALUES
(2, 2, 'Wedding Photography', 'photography', 'Professional wedding photography', 3000.00, 'uploads/services/784e1abbcd3f0294dac1a4257ac47664.jpg', '2026-12-02 17:56:13'),
(3, 2, 'Wedding Decorationnn', 'decoration', 'Elegant wedding decorations', 4500.00, 'uploads/services/9cb1c10f5802556d34cd278b205ec918.jpg', '2026-12-02 17:57:28');

-- --------------------------------------------------------

--
-- بنية الجدول `site_content`
--

CREATE TABLE `site_content` (
  `id` int(10) UNSIGNED NOT NULL,
  `page_name` varchar(50) NOT NULL,
  `content_key` varchar(100) NOT NULL,
  `content_en` text NOT NULL,
  `content_ar` text NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- RELATIONSHIPS FOR TABLE `site_content`:
--

--
-- إرجاع أو استيراد بيانات الجدول `site_content`
--

INSERT INTO `site_content` (`id`, `page_name`, `content_key`, `content_en`, `content_ar`, `updated_at`) VALUES
(1, 'home', 'hero_eyebrow', 'LOCAL EXPERTS. EXTRAORDINARY EVENTS.', 'خبراء محليون. مناسبات استثنائية.', '2026-12-03 20:30:29'),
(2, 'home', 'hero_title', 'Planning Your<br>Perfect <em>Event</em>', 'خطّط<br>لمناسبتك <em>المثالية</em>', '2026-12-03 19:40:05'),
(3, 'home', 'hero_description', 'Find trusted professionals to help you plan your perfect event. From weddings to corporate events, we have the right experts for you.', 'اعثر على محترفين موثوقين يساعدونك في تخطيط مناسبتك المثالية. من حفلات الزفاف إلى فعاليات الشركات، لدينا الخبراء المناسبون لك.', '2026-12-03 19:40:05'),
(4, 'home', 'hero_button', 'Explore Services', 'استكشف الخدمات', '2026-12-03 19:40:05'),
(5, 'home', 'visual_caption', 'Every detail matters.<br>Make your celebration unforgettable.', 'كل تفصيل مهم.<br>اجعل احتفالك لا يُنسى.', '2026-12-03 19:40:05'),
(6, 'home', 'services_kicker', 'THE DETAILS MAKE THE DAY', 'التفاصيل تصنع اليوم', '2026-12-03 19:40:05'),
(7, 'home', 'services_title', 'Our <em>Services</em>', '<em>خدماتنا</em>', '2026-12-03 19:40:05'),
(8, 'home', 'services_description', 'From the first idea to the final dance. Find the people who bring it all together.', 'من الفكرة الأولى إلى الرقصة الأخيرة. اعثر على الأشخاص الذين يجمعون كل شيء معاً.', '2026-12-03 19:40:05'),
(9, 'home', 'professionals_kicker', 'THE PEOPLE BEHIND THE MOMENTS', 'الأشخاص وراء اللحظات', '2026-12-03 19:40:05'),
(10, 'home', 'professionals_title', 'Featured <em>Professionals</em>', 'المحترفون <em>المميزون</em>', '2026-12-03 19:40:05'),
(11, 'home', 'professionals_description', 'Meet the local talent who make every detail feel personal.', 'تعرّف على المواهب المحلية التي تجعل كل تفصيل شخصياً.', '2026-12-03 19:40:05'),
(12, 'home', 'how_kicker', 'A SIMPLE JOURNEY', 'رحلة بسيطة', '2026-12-03 19:40:05'),
(13, 'home', 'how_title', 'How It Works', 'كيف يعمل', '2026-12-03 19:40:05'),
(14, 'services', 'services_kicker', 'THE DETAILS MAKE THE DAY', 'التفاصيل تصنع اليوم', '2026-12-03 20:19:03'),
(15, 'services', 'services_title', 'Our <em>Services</em>', '<em>خدماتنا</em>', '2026-12-03 20:19:03'),
(16, 'services', 'services_description', 'EVERY DETAIL MATTERS', 'كل تفصيل يصنع الفارق', '2026-12-03 20:22:35'),
(17, 'services', 'explore_button', 'Explore', 'استكشف', '2026-12-03 20:19:03'),
(18, 'services', 'photography_title', 'Photography', 'التصوير', '2026-12-03 20:19:03'),
(19, 'services', 'music_title', 'DJ & Music', 'دي جي وموسيقى', '2026-12-03 20:19:03'),
(20, 'services', 'decoration_title', 'Decoration', 'الديكور', '2026-12-03 20:19:03'),
(21, 'services', 'catering_title', 'Catering', 'الضيافة', '2026-12-03 20:19:03'),
(22, 'services', 'planning_title', 'Event Planning', 'تنظيم الفعاليات', '2026-12-03 20:19:03'),
(23, 'about', 'intro_kicker', 'YOUR EVENT STARTS HERE', 'مناسبتك تبدأ من هنا', '2026-12-03 20:23:46'),
(24, 'about', 'intro_title', 'About <em>The Event House</em>', 'عن <em>بيت المناسبات</em>', '2026-12-03 20:19:03'),
(25, 'about', 'intro_description', 'Find local professionals for weddings, parties and other events in Palestine.', 'اعثر على محترفين محليين لحفلات الزفاف والمناسبات والفعاليات الأخرى في فلسطين.', '2026-12-03 20:19:03'),
(26, 'about', 'story_kicker', 'WHAT IS THE EVENT HOUSE?', 'ما هو بيت المناسبات؟', '2026-12-03 20:19:03'),
(27, 'about', 'story_title', 'Event services in one place', 'خدمات المناسبات في مكان واحد', '2026-12-03 20:19:03'),
(28, 'about', 'story_description', 'The Event House helps customers find event service providers in Palestine.', 'يساعد بيت المناسبات العملاء في العثور على مقدمي خدمات المناسبات في فلسطين.', '2026-12-03 20:19:03'),
(29, 'about', 'story_details', 'You can browse photographers, DJs, decorators, catering services and event planners. View their profiles to learn about their services and choose what you need for your event.', 'يمكنك تصفح المصورين وأخصائيي الموسيقى (DJ) ومصممي الديكور وخدمات الضيافة ومنظمي الفعاليات. اطّلع على ملفاتهم لتتعرف على خدماتهم واختر ما تحتاجه لمناسبتك.', '2026-12-03 20:19:03'),
(30, 'about', 'professionals_button', 'View Professionals →', 'عرض المحترفين ←', '2026-12-03 20:19:03'),
(31, 'about', 'values_title', 'What can you find here?', 'ماذا يمكنك أن تجد هنا؟', '2026-12-03 20:19:03'),
(32, 'about', 'local_title', 'Local Professionals', 'المحترفون المحليون', '2026-12-03 20:19:03'),
(33, 'about', 'local_description', 'Find professionals and businesses that offer event services in Palestine.', 'اعثر على محترفين وشركات تقدم خدمات المناسبات في فلسطين.', '2026-12-03 20:19:03'),
(34, 'about', 'events_title', 'Event Services', 'خدمات المناسبات', '2026-12-03 20:19:03'),
(35, 'about', 'events_description', 'Explore photography, music, decoration, catering and planning in one place.', 'استكشف التصوير والموسيقى والديكور والضيافة والتخطيط في مكان واحد.', '2026-12-03 20:19:03'),
(36, 'about', 'profiles_title', 'Professional Profiles', 'ملفات المحترفين', '2026-12-03 20:19:03'),
(37, 'about', 'profiles_description', 'Read about each professional and the services they offer.', 'تعرّف على كل محترف والخدمات التي يقدمها.', '2026-12-03 20:19:03'),
(38, 'about', 'invitation_title', 'Find services for your event', 'ابحث عن خدمات لمناسبتك', '2026-12-03 20:19:03'),
(39, 'about', 'services_button', 'Explore Our Services →', 'استكشف خدماتنا ←', '2026-12-03 20:19:03'),
(40, 'contact', 'intro_kicker', 'WE ARE HERE TO HELP', 'نحن هنا لمساعدتك', '2026-12-03 20:25:24'),
(41, 'contact', 'intro_title', 'Contact <em>Us</em>', 'اتصل <em>بنا</em>', '2026-12-03 20:19:03'),
(42, 'contact', 'intro_description', 'Have a question about The Event House? Write your message below.', 'عندك سؤال عن بيت المناسبات؟ اكتب رسالتك أدناه.', '2026-12-03 20:19:03'),
(43, 'contact', 'help_title', 'How can we help?', 'كيف نساعدك؟', '2026-12-03 20:19:03'),
(44, 'contact', 'help_description', 'Ask about the website, share a suggestion or tell us what you need help with.', 'اسأل عن الموقع، أو شاركنا اقتراحاً، أو أخبرنا بما تحتاج المساعدة فيه.', '2026-12-03 20:19:03'),
(45, 'contact', 'professionals_button', 'Looking for a professional? →', 'تبحث عن محترف؟ ←', '2026-12-03 20:19:03'),
(46, 'contact', 'form_title', 'Send us a message', 'أرسل لنا رسالة', '2026-12-03 20:19:03');

-- --------------------------------------------------------

--
-- بنية الجدول `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','client','provider') NOT NULL DEFAULT 'client',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- RELATIONSHIPS FOR TABLE `users`:
--

--
-- إرجاع أو استيراد بيانات الجدول `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'Test Client', 'client@example.com', '$2y$10$mPGkz6Hhl8D67y6xP036w.jT0iMlMG186ELtHIeXaanc1ggh8Vxby', 'client', '2026-12-02 16:24:54'),
(2, 'Test Provider Updated', 'provider@example.com', '$2y$10$8AtpteYmWhqqSOMsOLT1z./iWjASb6qxSVIHJllzhUam3xSnvQ2.K', 'provider', '2026-12-02 16:34:35'),
(3, 'Test Admin', 'admin@example.com', '$2y$10$KsSuEQ40CXqUOlI1DSxkwuXcNFLKHp9svycQPhOmVpkec5VfVZaFW', 'admin', '2026-12-03 08:51:43');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `client_id` (`client_id`),
  ADD KEY `service_id` (`service_id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `booking_id` (`booking_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`),
  ADD KEY `provider_id` (`provider_id`);

--
-- Indexes for table `site_content`
--
ALTER TABLE `site_content`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_content` (`page_name`,`content_key`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `site_content`
--
ALTER TABLE `site_content`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- قيود الجداول المُلقاة.
--

--
-- قيود الجداول `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON UPDATE CASCADE;

--
-- قيود الجداول `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON UPDATE CASCADE;

--
-- قيود الجداول `services`
--
ALTER TABLE `services`
  ADD CONSTRAINT `services_ibfk_1` FOREIGN KEY (`provider_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
