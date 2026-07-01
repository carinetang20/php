-- Community Connect — full schema (paste into phpMyAdmin SQL tab or mysql CLI)
-- Safe for fresh install: drops and recreates all tables in dependency order.
--
-- ┌─────────────────────────────────────────────────────────────────────┐
-- │ ADMIN ACCOUNT                                                       │
-- │   Email:    carinetang20@gmail.com                                  │
-- │   Password: admin123                                                │
-- │   Role:     admin                                                   │
-- │   Name:     Carine Tang                                             │
-- ├─────────────────────────────────────────────────────────────────────┤
-- │ system_settings.admin_email = carinetang20@gmail.com                │
-- │ (used for verification codes and system notifications)              │
-- ├─────────────────────────────────────────────────────────────────────┤
-- │ DEMO USER ACCOUNT (sample volunteer)                                │
-- │   Email:    sdg3goodhealth0@gmail.com                               │
-- │   Password: user123                                                 │
-- │   Role:     user                                                    │
-- │   Name:     SDG Health                                              │
-- ├─────────────────────────────────────────────────────────────────────┤
-- │ Seeded: 3 service requests, 2 feedback items, notifications         │
-- └─────────────────────────────────────────────────────────────────────┘
--
-- After import: log in at /auth/login.php, then log out and back in if
-- you had an old session from a previous database version.
--
-- Demo user sdg3goodhealth0@gmail.com is seeded with sample requests,
-- feedback, and notifications. Other users register through the app.
-- Deleted services are archived in deleted_services and can be restored by admin.
-- User notifications include feedback replies when an admin responds to feedback.

CREATE DATABASE IF NOT EXISTS communityconnect
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE communityconnect;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `service_reminder_log`;
DROP TABLE IF EXISTS `user_notifications`;
DROP TABLE IF EXISTS `password_change_verifications`;
DROP TABLE IF EXISTS `registration_verifications`;
DROP TABLE IF EXISTS `password_resets`;
DROP TABLE IF EXISTS `user_settings`;
DROP TABLE IF EXISTS `user_avatars`;
DROP TABLE IF EXISTS `feedback`;
DROP TABLE IF EXISTS `requests`;
DROP TABLE IF EXISTS `admin_notifications`;
DROP TABLE IF EXISTS `announcements`;
DROP TABLE IF EXISTS `deleted_services`;
DROP TABLE IF EXISTS `system_settings`;
DROP TABLE IF EXISTS `services`;
DROP TABLE IF EXISTS `users`;


CREATE TABLE `admin_notifications` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `type` enum('info','success','warning','danger') DEFAULT 'info',
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



CREATE TABLE `announcements` (
  `announcement_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `body` text NOT NULL,
  `category` enum('general','event','update','urgent') DEFAULT 'general',
  `priority` enum('normal','high') DEFAULT 'normal',
  `author` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



INSERT INTO `announcements` (`announcement_id`, `title`, `body`, `category`, `priority`, `author`, `created_at`, `updated_at`) VALUES
(1, 'Community Cleanup Day', 'Join us this Saturday to help clean and beautify our neighbourhood.', 'event', 'normal', 'Admin', '2026-07-08 16:20:48', '2026-07-08 16:20:48'),
(2, 'System Maintenance', 'The Community Connect platform will undergo maintenance from 12 AM to 3 AM.', 'update', 'high', 'System Administrator', '2026-07-08 16:20:48', '2026-07-08 16:20:48'),
(3, 'Volunteer Recruitment', 'We are looking for volunteers for the upcoming health awareness campaign.', 'general', 'normal', 'Community Team', '2026-07-08 16:20:48', '2026-07-08 16:20:48'),
(4, 'Urgent Weather Alert', 'Heavy rainfall is expected this weekend. Please stay updated and follow safety guidelines.', 'urgent', 'high', 'Emergency Committee', '2026-07-08 16:20:48', '2026-07-08 16:20:48');



CREATE TABLE `deleted_services` (
  `id` int(11) NOT NULL,
  `original_service_id` int(11) DEFAULT NULL,
  `service_name` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `event_date` date DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `participants` int(11) DEFAULT 0,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `slots_available` int(11) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `deleted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `type` varchar(50) DEFAULT NULL,
  `rating` decimal(2,1) DEFAULT NULL,
  `admin_reply` text DEFAULT NULL,
  `replied_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `verification_code` varchar(64) DEFAULT NULL,
  `expires_at` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_password_resets_token` (`token`),
  KEY `idx_password_resets_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



CREATE TABLE `requests` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `service_id` int(11) DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `firstName` varchar(100) NOT NULL,
  `lastName` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `pax` int(11) NOT NULL DEFAULT 1,
  `gender` varchar(20) NOT NULL,
  `age` int(11) NOT NULL,
  `address` text NOT NULL,
  `emergency_contact` varchar(100) NOT NULL,
  `occupation` varchar(100) NOT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `rejected_at` timestamp NULL DEFAULT NULL,
  `service_title` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `event_date` date DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `participants` int(11) DEFAULT 0,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `slots_available` int(11) NOT NULL,
  `category` varchar(100) NOT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



INSERT INTO `services` (`id`, `title`, `description`, `event_date`, `location`, `participants`, `start_time`, `end_time`, `slots_available`, `category`, `image`) VALUES
(1, 'Beach Cleanup', 'Join volunteers to clean up the beach and protect marine life.', '2026-07-10', 'Klang, Selangor', 0, '09:00:00', '16:00:00', 20, 'Cleaning', 'uploads/beachcleanup.jpg'),
(2, 'Food Aid Distribution', 'Help distribute food packages to low-income families.', '2026-07-15', 'Shah Alam, Selangor', 0, '09:00:00', '12:00:00', 6, 'Donation', 'uploads/foodaid.jpg'),
(3, 'Tree Planting Campaign', 'Plant trees to improve green spaces and reduce pollution.', '2026-07-20', 'Petaling Jaya, Selangor', 0, '08:00:00', '12:00:00', 10, 'Health', 'uploads/treeplanting.jpg'),
(4, 'Blood Donation', 'Donate blood and help save lives in the community hospital.', '2026-07-25', 'Kuala Lumpur', 0, '08:00:00', '09:00:00', 5, 'Donation', 'uploads/blooddonation.jpg'),
(5, 'Elderly Care Visit', 'Spend time with elderly residents and support their daily needs.', '2026-07-01', 'Subang Jaya, Selangor', 0, '12:00:00', '17:00:00', 8, 'Health', 'uploads/elderlyvisit.jpg'),
(6, 'Free Tuition Program', 'Volunteer tutors help students improve in Maths and English.', '2026-07-05', 'Puchong, Selangor', 0, '12:00:00', '15:00:00', 5, 'Education', 'uploads/freetuition.jpg'),
(7, 'Recycling Awareness Workshop', 'Teach the community about recycling and waste reduction.', '2026-07-10', 'Ampang, Selangor', 0, '12:00:00', '17:00:00', 10, 'Workshop', 'uploads/recyclingworkshop.jpg'),
(8, 'Flood Relief Support', 'Assist in preparing and distributing aid to flood victims.', '2026-07-15', 'Hulu Langat, Selangor', 0, '10:00:00', '22:00:00', 35, 'Donation', 'uploads/floodsupport.jpg'),
(9, 'River Cleanup Mission', 'Help remove trash and plastic waste from local rivers to protect wildlife and water quality.', '2026-07-15', 'Kajang, Selangor', 0, '08:00:00', '14:00:00', 20, 'Cleaning', 'uploads/rivercleanup.png'),
(10, 'Community Recycling Drive', 'Assist residents in sorting recyclable materials and promoting sustainable living.', '2026-07-15', 'Cyberjaya, Selangor', 0, '10:00:00', '15:00:00', 15, 'Cleaning', 'uploads/communityrecycling.jpg'),
(11, 'Homeless Food Outreach', 'Prepare and distribute meals to homeless individuals around the city area.', '2026-07-20', 'Kuala Lumpur', 0, '10:00:00', '17:00:00', 20, 'Donation', 'uploads/homelessfood.jpg'),
(12, 'Animal Shelter Support', 'Volunteer at the local animal shelter by feeding, cleaning, and caring for rescued pets.', '2026-07-25', 'Ampang, Selangor', 0, '10:00:00', '17:00:00', 8, 'Cleaning', 'uploads/animalsupport.jpg'),
(13, 'Community Garden Project', 'Help build and maintain a shared community garden for local residents.', '2026-08-01', 'Cheras, Kuala Lumpur', 0, '09:00:00', '18:00:00', 10, 'Health', 'uploads/garden.jpg'),
(14, 'School Supply Donation', 'Pack and distribute school supplies for underprivileged students.', '2026-08-05', 'Setapak, Kuala Lumpur', 0, '12:00:00', '16:00:00', 10, 'Donation', 'uploads/schooldonation.jpg'),
(15, 'Flood Relief Assistance', 'Support flood victims by organizing supplies and helping affected families.', '2026-08-10', 'Kuantan, Pahang', 0, '10:00:00', '22:00:00', 30, 'Donation', 'uploads/floodassistance.jpg'),
(16, 'Health Screening Campaign', 'Assist healthcare workers during free community health checkups.', '2026-08-15', 'Putrajaya', 0, '09:00:00', '18:00:00', 7, 'Health', 'uploads/healthscreening.jpg'),
(17, 'Youth Sports Carnival', 'Help organize games and activities for children and teenagers.', '2026-08-20', 'Seri Kembangan, Selangor', 0, '10:00:00', '15:00:00', 10, 'Education', 'uploads/sportscarnival.jpg'),
(18, 'Library Volunteer Program', 'Organize books and assist visitors at the community library.', '2026-08-25', 'Ipoh, Perak', 0, '13:00:00', '17:00:00', 8, 'Education', 'uploads/libraryvolunteer.jpg'),
(19, 'Charity Clothing Drive', 'Collect and sort donated clothes for families in need.', '2026-09-01', 'Johor Bahru, Johor', 0, '09:00:00', '18:00:00', 20, 'Donation', 'uploads/clothing.jpg'),
(20, 'Mangrove Planting Activity', 'Plant mangrove trees to support coastal conservation efforts.', '2026-09-05', 'Kuala Selangor, Selangor', 0, '10:00:00', '15:00:00', 10, 'Health', 'uploads/mangroveplanting.jpg'),
(21, 'Senior Citizens Befriending', 'Spend quality time with elderly residents at the local care home. Activities include board games, storytelling, and a shared lunch. No experience needed.', '2026-08-03', 'Rumah Seri Kenangan, Cheras', 0, '10:00:00', '14:00:00', 30, 'Social Welfare', 'uploads/senior_befriending.jpg'),
(22, 'Food Bank Packing Volunteer', 'Help sort and pack food parcels for underprivileged families in the Klang Valley. Each session packs approximately 300 parcels for distribution.', '2026-08-10', 'DBKL Food Bank Centre, Jalan Ipoh', 0, '09:00:00', '12:00:00', 40, 'Food Aid', 'uploads/food_bank.jpg'),
(23, 'Youth Digital Literacy Workshop', 'Teach basic smartphone and internet skills to teens from low-income families. Trainers and materials are provided. Suitable for anyone patient and friendly.', '2026-08-17', 'SMK Taman Maluri, Cheras', 0, '14:00:00', '17:00:00', 25, 'Education', 'uploads/digital_literacy.jpg'),
(24, 'Neighbourhood Cleanup Campaign', 'Grab a pair of gloves and help keep our streets clean! Volunteers will clear litter, unclog drains, and repaint faded road markings around the Taman Jaya area.', '2026-08-24', 'Taman Jaya, Petaling Jaya', 0, '07:00:00', '10:30:00', 60, 'Environment', 'uploads/cleanup.jpg'),
(25, 'Mental Health Awareness Talk', 'An open community forum on recognising stress, anxiety, and depression. Licensed counsellors will share coping strategies and answer questions in a safe, judgment-free space.', '2026-09-12', 'Subang Jaya Public Library', 0, '14:00:00', '17:00:00', 60, 'Health', 'uploads/mental_health.jpg'),
(26, 'CPR & First Aid Training', 'Learn life-saving CPR and basic first aid techniques certified by the Malaysian Red Crescent. Participants receive a completion certificate. Open to all ages 15 and above.', '2026-09-20', 'Dewan Komuniti Damansara Utama', 0, '09:00:00', '13:00:00', 35, 'Health', 'uploads/first_aid.jpg'),
(27, 'Urban Composting Workshop', 'Learn how to turn kitchen waste into rich compost at home. Hands-on session covering indoor composting bins, worm farming, and bokashi methods. Free starter kit included.', '2026-10-04', 'Taman Botani Perdana, KL', 0, '09:30:00', '12:00:00', 40, 'Environment', 'uploads/composting.jpg'),
(28, 'STEM Holiday Camp Facilitator', 'Assist in running a 2-day STEM holiday camp for secondary school students. Activities include basic robotics, coding with Scratch, and science experiments. Training provided.', '2026-11-01', 'SMK Seri Ampang, Ampang', 0, '08:30:00', '17:00:00', 18, 'Education', 'uploads/stem_camp.jpg'),
(29, 'Ramadan Bubur Lambuk Cooking', 'Help prepare and distribute traditional Bubur Lambuk porridge to 500 families during Ramadan. Cooking starts at dawn. A meaningful tradition of sharing and community spirit.', '2026-11-08', 'Masjid Jamek Sultan Abdul Samad, KL', 0, '05:00:00', '09:00:00', 45, 'Food Aid', 'uploads/bubur_lambuk.jpg'),
(30, 'Community Soup Kitchen', 'Prepare and serve hot meals to homeless individuals and urban poor families at the city centre. Each session feeds approximately 150 people. Haircut volunteers also welcome.', '2026-11-15', 'Masjid India Street, KL', 0, '17:00:00', '20:00:00', 30, 'Food Aid', 'uploads/soup_kitchen.jpg'),
(31, 'Grocery Basket Distribution', 'Pack and deliver monthly grocery baskets to single-mother households and disabled individuals who cannot travel. Driving licence holders especially needed for delivery routes.', '2026-11-22', 'Pusat Kebajikan Wanita, Setapak', 0, '09:00:00', '13:00:00', 35, 'Food Aid', 'uploads/grocery_basket.jpg'),
(32, 'Orang Asli Village Visit', 'Visit an Orang Asli settlement in Pahang to distribute school supplies, clothing, and medical aid. Departs from KL at 6AM. A meaningful cultural exchange and welfare trip.', '2026-11-29', 'Kg. Orang Asli Sungai Lui, Pahang', 0, '06:00:00', '18:00:00', 25, 'Social Welfare', 'uploads/orang_asli.jpg'),
(33, 'Disability Awareness Sports Day', 'Organise and assist in an inclusive sports day for children and adults with physical and learning disabilities. Volunteer roles include buddy guides, referees, and cheer teams.', '2026-12-06', 'Stadium Mini Cheras, KL', 0, '08:00:00', '15:00:00', 40, 'Social Welfare', 'uploads/disability_sports.jpg'),
(34, 'Homeless Hygiene Kit Drive', 'Assemble and distribute hygiene kits containing soap, toothbrush, toothpaste, and a towel to homeless individuals living under bridges and in public spaces around KL.', '2026-12-13', 'Jalan Pudu, Kuala Lumpur', 0, '19:00:00', '22:00:00', 20, 'Social Welfare', 'uploads/hygiene_kit.png'),
(35, 'Stray Animal Feeding Round', 'Join our weekly stray cat and dog feeding rounds across Pandan Indah and Ampang. Bring your own gloves. Food and carriers provided. Report any injured animals to the team lead.', '2026-12-20', 'Pandan Indah, Ampang', 0, '07:30:00', '10:00:00', 15, 'Animal Welfare', 'uploads/stray_feeding.jpg'),
(36, 'Pet Adoption Drive', 'Help organise and manage a pet adoption fair for rescued cats and dogs from local shelters. Duties include registration, animal handling, photography, and public education.', '2026-12-27', 'Paradigm Mall, Petaling Jaya', 0, '10:00:00', '18:00:00', 30, 'Animal Welfare', 'uploads/pet_adoption.jpg'),
(37, 'Mural Painting for Underpasses', 'Transform dull grey underpasses into vibrant public art. No art degree needed — just enthusiasm! Templates are provided. All paints, brushes, and protective gear supplied.', '2026-01-10', 'LRT Underpass, Taman Melati', 0, '08:00:00', '17:00:00', 25, 'Arts & Culture', 'uploads/mural_painting.jpg'),
(38, 'Traditional Craft Workshop for Seniors', 'Conduct traditional Malaysian craft sessions such as batik painting, weaving, and dikir barat for elderly residents. Share cultural heritage and keep traditional arts alive.', '2026-01-17', 'Rumah Orang Tua Darul Ehsan, Klang', 0, '10:00:00', '13:00:00', 20, 'Arts & Culture', 'uploads/craft_workshop.jpg'),
(39, 'Cultural Festival Volunteer', 'Be part of the organising crew for the annual Colours of Malaysia community festival. Roles include stage management, booth coordination, crowd control, and photography.', '2026-01-24', 'Dataran Merdeka, Kuala Lumpur', 0, '07:00:00', '22:00:00', 75, 'Arts & Culture', 'uploads/cultural_festival.jpg');



CREATE TABLE `system_settings` (
  `id` int(11) NOT NULL,
  `setting_group` varchar(50) DEFAULT NULL,
  `setting_key` varchar(100) DEFAULT NULL,
  `setting_value` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



INSERT INTO `system_settings` (`id`, `setting_group`, `setting_key`, `setting_value`) VALUES
(1, 'general', 'admin_email', 'carinetang20@gmail.com'),
(2, 'notifications', 'notify_new_user', '1'),
(3, 'notifications', 'notify_service_join', '1');



CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `email_verified` tinyint(1) NOT NULL DEFAULT 0,
  `dateOfBirth` date NOT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `profile_picture` longtext DEFAULT NULL,
  `firstName` varchar(100) NOT NULL,
  `lastName` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `occupation` varchar(100) DEFAULT NULL,
  `theme` varchar(10) DEFAULT 'light'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



-- Admin + demo user accounts.
INSERT INTO `users` (`id`, `email`, `email_verified`, `dateOfBirth`, `password`, `role`, `profile_picture`, `firstName`, `lastName`, `phone`, `gender`, `address`, `occupation`, `theme`) VALUES
(1, 'carinetang20@gmail.com', 1, '1990-01-01', '$2y$10$T9SKe0/sGVoc70o/QpexHOi4sg4QtmEIk9Zu8x2J09YYFr4YKpaj2', 'admin', NULL, 'Carine', 'Tang', '012-3452323', NULL, '78, Jalan Bunga 24/5, Taman Pink', NULL, 'dark'),
(2, 'sdg3goodhealth0@gmail.com', 1, '1998-05-15', '$2y$10$WSqibHjPzXBbDDDiZxgRR.jCqCHZHht9RnHVkU231aajSewO4Qh66', 'user', NULL, 'SDG', 'Health', '012-9876543', 'Male', '12, Jalan Harmoni, Petaling Jaya', 'Student', 'light');



CREATE TABLE `user_avatars` (
  `user_id` int(11) NOT NULL,
  `avatar` longtext NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;





CREATE TABLE `user_settings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `setting_group` varchar(50) NOT NULL,
  `setting_key` varchar(50) NOT NULL,
  `setting_value` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



INSERT INTO `user_settings` (`id`, `user_id`, `setting_group`, `setting_key`, `setting_value`) VALUES
(1, 1, 'appearance', 'theme', 'dark'),
(2, 2, 'appearance', 'theme', 'light'),
(3, 2, 'notifications', 'service_updates', '1'),
(4, 2, 'notifications', 'request_updates', '1'),
(5, 2, 'notifications', 'service_reminders', '1'),
(6, 2, 'notifications', 'reminder_days', '3');



CREATE TABLE `registration_verifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `verification_code` varchar(64) NOT NULL,
  `expires_at` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



CREATE TABLE `password_change_verifications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `verification_code` varchar(64) NOT NULL,
  `expires_at` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_password_change_verifications_user` (`user_id`),
  KEY `idx_password_change_verifications_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



CREATE TABLE `user_notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `request_id` int(11) DEFAULT NULL,
  `service_id` int(11) DEFAULT NULL,
  `feedback_id` int(11) DEFAULT NULL,
  `type` enum('request_submitted','request_approved','request_rejected','service_reminder','feedback_reply') NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



CREATE TABLE `service_reminder_log` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `request_id` int(11) NOT NULL,
  `days_before` int(11) NOT NULL,
  `reminded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



INSERT INTO `requests` (`id`, `user_id`, `service_id`, `status`, `firstName`, `lastName`, `email`, `phone`, `pax`, `gender`, `age`, `address`, `emergency_contact`, `occupation`, `approved_at`, `rejected_at`, `service_title`, `created_at`) VALUES
(1, 2, 1, 'pending', 'SDG', 'Health', 'sdg3goodhealth0@gmail.com', '012-9876543', 1, 'Male', 22, '12, Jalan Harmoni, Petaling Jaya', 'Ahmad Ali', 'Student', NULL, NULL, 'Beach Cleanup', '2026-06-01 10:00:00'),
(2, 2, 3, 'approved', 'SDG', 'Health', 'sdg3goodhealth0@gmail.com', '012-9876543', 1, 'Male', 22, '12, Jalan Harmoni, Petaling Jaya', 'Ahmad Ali', 'Student', '2026-06-10 14:30:00', NULL, 'Tree Planting Campaign', '2026-06-05 09:30:00'),
(3, 2, 4, 'rejected', 'SDG', 'Health', 'sdg3goodhealth0@gmail.com', '012-9876543', 1, 'Male', 22, '12, Jalan Harmoni, Petaling Jaya', 'Ahmad Ali', 'Student', NULL, '2026-06-08 09:15:00', 'Blood Donation', '2026-06-03 11:20:00');



INSERT INTO `feedback` (`id`, `user_id`, `message`, `created_at`, `type`, `rating`, `admin_reply`, `replied_at`) VALUES
(1, 2, 'The join service form is very clear and easy to use. Thank you for making volunteering accessible!', '2026-06-12 11:00:00', 'Suggestion', 5.0, 'Thank you for your feedback! We are glad the experience was smooth.', '2026-06-13 10:00:00'),
(2, 2, 'Would love to see more health-related volunteer programmes in the Petaling Jaya area.', '2026-06-15 16:00:00', 'Suggestion', 4.0, NULL, NULL);



INSERT INTO `user_notifications` (`id`, `user_id`, `request_id`, `service_id`, `feedback_id`, `type`, `title`, `message`, `is_read`, `created_at`) VALUES
(1, 2, 1, 1, NULL, 'request_submitted', 'Application Submitted', 'Your application for "Beach Cleanup" was submitted and is pending review.', 0, '2026-06-01 10:00:00'),
(2, 2, 2, 3, NULL, 'request_approved', 'Application Approved', 'Your application for "Tree Planting Campaign" has been approved!', 0, '2026-06-10 14:30:00'),
(3, 2, 3, 4, NULL, 'request_rejected', 'Application Not Approved', 'Your application for "Blood Donation" was not approved this time.', 0, '2026-06-08 09:15:00'),
(4, 2, NULL, NULL, 1, 'feedback_reply', 'Admin has replied to your feedback', 'Admin has replied to your Suggestion feedback. "Thank you for your feedback! We are glad the experience was smooth."', 0, '2026-06-13 10:00:00');



ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_users_email` (`email`);

ALTER TABLE `user_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_user_setting` (`user_id`,`setting_group`,`setting_key`);

ALTER TABLE `user_avatars`
  ADD PRIMARY KEY (`user_id`);

ALTER TABLE `services`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_services_event_date` (`event_date`);

ALTER TABLE `requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_requests_status` (`status`),
  ADD KEY `idx_requests_user_id` (`user_id`),
  ADD KEY `idx_requests_service_id` (`service_id`);

ALTER TABLE `admin_notifications`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `announcements`
  ADD PRIMARY KEY (`announcement_id`);

ALTER TABLE `deleted_services`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_feedback_user_id` (`user_id`);

ALTER TABLE `system_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_system_setting` (`setting_group`,`setting_key`);

ALTER TABLE `registration_verifications`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_registration_verifications_user` (`user_id`),
  ADD KEY `idx_registration_verifications_email` (`email`);

ALTER TABLE `user_notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_notifications_user` (`user_id`),
  ADD KEY `idx_user_notifications_read` (`user_id`,`is_read`),
  ADD KEY `idx_user_notifications_type` (`user_id`,`type`),
  ADD KEY `idx_user_notifications_request` (`request_id`),
  ADD KEY `idx_user_notifications_service` (`service_id`),
  ADD KEY `idx_user_notifications_feedback` (`feedback_id`);

ALTER TABLE `service_reminder_log`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_service_reminder` (`user_id`,`request_id`,`days_before`),
  ADD KEY `idx_service_reminder_request` (`request_id`);

ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

ALTER TABLE `requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

ALTER TABLE `admin_notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `announcements`
  MODIFY `announcement_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

ALTER TABLE `deleted_services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `system_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

ALTER TABLE `user_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

ALTER TABLE `registration_verifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `password_change_verifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `user_notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

ALTER TABLE `service_reminder_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

-- Foreign keys: child rows cascade when a user is deleted; requests keep history with user_id set NULL.
ALTER TABLE `user_avatars`
  ADD CONSTRAINT `fk_user_avatars_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `user_settings`
  ADD CONSTRAINT `fk_user_settings_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `feedback`
  ADD CONSTRAINT `fk_feedback_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `registration_verifications`
  ADD CONSTRAINT `fk_registration_verifications_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `password_change_verifications`
  ADD CONSTRAINT `fk_password_change_verifications_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `user_notifications`
  ADD CONSTRAINT `fk_user_notifications_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_user_notifications_request` FOREIGN KEY (`request_id`) REFERENCES `requests` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_user_notifications_service` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_user_notifications_feedback` FOREIGN KEY (`feedback_id`) REFERENCES `feedback` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `service_reminder_log`
  ADD CONSTRAINT `fk_service_reminder_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_service_reminder_request` FOREIGN KEY (`request_id`) REFERENCES `requests` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `requests`
  ADD CONSTRAINT `fk_requests_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_requests_service` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

SET FOREIGN_KEY_CHECKS = 1;
