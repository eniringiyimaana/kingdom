-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 24, 2025 at 03:37 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bugwere_blog`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `slug` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`) VALUES
(1, 'News', 'news'),
(2, 'Events', 'events'),
(3, 'Culture', 'culture'),
(4, 'History', 'history');

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `excerpt` varchar(500) DEFAULT NULL,
  `featured_image` varchar(255) DEFAULT NULL,
  `author_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`id`, `title`, `content`, `excerpt`, `featured_image`, `author_id`, `created_at`, `updated_at`) VALUES
(1, 'Celebrating Our Cultural Heritage', 'The annual Bugwere cultural festival held last weekend at the royal grounds was a vibrant celebration of our heritage. Over 5,000 attendees enjoyed:\r\n\r\nTraditional dances like the \"Ekyeganyira\" and \"Embaga\"\r\n\r\nDemonstrations of ancestral crafts including basket weaving and pottery\r\n\r\nStorytelling sessions by village elders\r\n\r\nA grand exhibition of royal regalia\r\n\r\nThe highlight was the appearance of His Royal Highness, who blessed the new harvest and emphasized the importance of preserving our traditions for future generations. Plans are already underway for next year\'s event, which promises to be even grander.', 'The annual Bugwere cultural festival was a tremendous success this year, with thousands gathering to celebrate our rich traditions.', 'uploads/687e9a1922844_4.jpg', 1, '2025-07-21 19:50:49', '2025-07-22 19:47:54'),
(2, 'Royal Council Announces Development Projects', 'In a historic meeting yesterday, the Royal Council announced:\r\n\r\nEducation Initiative\r\nConstruction of two new primary schools in rural areas\r\nScholarship program for outstanding students\r\n\r\nHealthcare Expansion\r\nMobile clinic program launching next month\r\nRenovation of the regional health center\r\n\r\nAgricultural Support\r\nDistribution of drought-resistant crop seeds\r\nTraining programs in modern farming techniques\r\n\r\n\"This marks our commitment to improving lives while maintaining our cultural values,\" stated Prime Minister Nabongo Wakhooli during the announcement ceremony.', 'The Bugwere Royal Council has unveiled three major community development initiatives for the coming year.', 'uploads/687fe32e80c0c_1.jpg', 1, '2025-07-22 19:14:54', '2025-07-22 19:14:54'),
(3, 'The History of Bugwere Royal Drums', 'The \"Engoma za Obwa Ikumbania\" (Drums of the Kingdom) hold deep spiritual significance:\r\n\r\nOrigins\r\n\r\nCrafted from special mvule wood in 1723\r\n\r\nCovered with hides from royal cattle\r\n\r\nBlessed by ancestral spirits\r\n\r\nCeremonial Use\r\n\r\nPlayed only during coronations\r\n\r\nSound signals important royal announcements\r\n\r\nMaintained by the \"Abagwere ba Engoma\" (Keepers of the Drums)\r\n\r\nCurrent drumkeeper Mzee Walusimbi explains: \"These drums are not instruments - they are the living voice of our ancestors.\"', 'Explore the sacred significance of the royal drums that have been part of coronation ceremonies for centuries.', 'uploads/687fec3921097_6.jpg', 1, '2025-07-22 19:53:29', '2025-07-22 19:53:29'),
(4, 'Youth Leadership Forum Results', 'The inaugural Bugwere Youth Leadership Forum concluded with a graduation ceremony at the royal palace. Highlights include:\r\n\r\nProgram Achievements\r\n\r\n300 hours of training in traditional and modern leadership\r\n\r\nCommunity projects launched by participants\r\n\r\nCultural exchange with neighboring kingdoms\r\n\r\nGraduate Nakato Mutesi shared: \"This program taught me how to blend our traditions with modern governance - the perfect balance for Bugwere\'s future.\"\r\n\r\nPlans are underway to make this an annual program with expanded capacity.', '50 young leaders completed the intensive 3-month leadership training program.', 'uploads/687feedd4c24a_2.jpg', 1, '2025-07-22 20:04:45', '2025-07-22 20:04:45'),
(5, 'Traditional Harvest Celebration Preview', 'Mark your calendars for the most important agricultural event of the year:\r\n\r\nDate: October 20, 2025\r\nLocation: Royal Palace Grounds\r\nSchedule:\r\n\r\n9AM: Blessing of the first harvest\r\n\r\n11AM: Traditional food exhibition\r\n\r\n2PM: Seed exchange program\r\n\r\n4PM: Royal address\r\n\r\nSpecial Features\r\n\r\nCooking demonstrations with ancient recipes\r\n\r\nDisplay of heirloom crops\r\n\r\nChildren\'s activities including scarecrow making\r\n\r\nAdmission is free for all Bugwere community members. Visitors from other regions are welcome but must register in advance.', 'Everything you need to know about next month\'s harvest celebration.', 'uploads/posts/post_1753214773.jpg', 1, '2025-07-22 20:05:52', '2025-07-22 20:06:13');

-- --------------------------------------------------------

--
-- Table structure for table `post_categories`
--

CREATE TABLE `post_categories` (
  `post_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `post_categories`
--

INSERT INTO `post_categories` (`post_id`, `category_id`) VALUES
(1, 2),
(1, 3),
(2, 1),
(3, 2),
(3, 4),
(4, 2),
(5, 2),
(5, 3);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_login` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `full_name`, `created_at`, `last_login`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', '2025-07-21 18:56:40', '2025-07-23 22:46:57');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `author_id` (`author_id`);

--
-- Indexes for table `post_categories`
--
ALTER TABLE `post_categories`
  ADD PRIMARY KEY (`post_id`,`category_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `posts_ibfk_1` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `post_categories`
--
ALTER TABLE `post_categories`
  ADD CONSTRAINT `post_categories_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `post_categories_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
