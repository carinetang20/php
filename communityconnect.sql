CREATE DATABASE IF NOT EXISTS communityconnect;
USE communityconnect;



SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";

SET time_zone = "+00:00";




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
(1, 'Community Cleanup Day', 'Join us this Saturday to help clean and beautify our neighbourhood.', 'event', 'normal', 'Admin', '2026-06-08 16:20:48', '2026-06-08 16:20:48'),
(2, 'System Maintenance', 'The Community Connect platform will undergo maintenance from 12 AM to 3 AM.', 'update', 'high', 'System Administrator', '2026-06-08 16:20:48', '2026-06-08 16:20:48'),
(3, 'Volunteer Recruitment', 'We are looking for volunteers for the upcoming health awareness campaign.', 'general', 'normal', 'Community Team', '2026-06-08 16:20:48', '2026-06-08 16:20:48'),
(4, 'Urgent Weather Alert', 'Heavy rainfall is expected this weekend. Please stay updated and follow safety guidelines.', 'urgent', 'high', 'Emergency Committee', '2026-06-08 16:20:48', '2026-06-08 16:20:48');



CREATE TABLE `deleted_services` (
  `id` int(11) NOT NULL,
  `service_name` varchar(255) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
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



INSERT INTO `feedback` (`id`, `user_id`, `message`, `created_at`, `type`, `rating`, `admin_reply`, `replied_at`) VALUES
(7, 20, 'hi', '2026-05-23 11:51:37', 'Suggestion', 3.8, NULL, NULL);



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



INSERT INTO `requests` (`id`, `user_id`, `service_id`, `status`, `firstName`, `lastName`, `email`, `phone`, `pax`, `gender`, `age`, `address`, `emergency_contact`, `occupation`, `approved_at`, `rejected_at`, `service_title`, `created_at`) VALUES
(5, 19, 1, 'approved', 'Bryan', 'Tang', 'bryan@gmail.com', '0129329239', 4, 'Female', 18, '90 jalan skdjskdj', '012929382', 'student', NULL, NULL, NULL, '2026-05-28 08:45:07'),
(7, 19, 1, 'approved', 'bryan', 'tang', 'bryan@gmail.com', '0192929382', 18, 'Female', 19, '122', 'q23', 'student', NULL, NULL, NULL, '2026-05-28 08:45:07'),
(10, 19, 1, 'approved', 'bryan', 'hee', 'bryan@gmail.com', '0129121212', 4, 'Male', 18, '80 address', '0121322323', 'student', NULL, NULL, NULL, '2026-05-28 08:45:07'),
(11, 19, 1, 'approved', 'hi', 'hi', 'hi@gmail.com', '0192121921', 18, 'Male', 18, '12123', '0121323232', 'student', NULL, NULL, NULL, '2026-05-28 08:45:07'),
(12, 19, 1, 'rejected', 'bryan', 't', 'bryan@gmail.com', '0112232332', 18, 'Male', 18, 'ewew', '-0932039203', 'student', NULL, NULL, NULL, '2026-06-01 14:28:54'),
(13, 18, 1, 'rejected', 'carine', 'tang', 'carine@gmail.com', '012232323232', 1, 'Male', 18, '2232', '012232', 'nurse', NULL, NULL, NULL, '2026-06-02 04:05:18'),
(14, 18, 4, 'rejected', 'carine', 'e', 'carine@gmail.com', '0123232323', 4, 'Female', 18, '2121', '012232323', 'student', NULL, NULL, NULL, '2026-06-02 04:11:28'),
(15, 18, 8, 'approved', 'hi', 'lol', 'l@gmail.com', '089898', 1, 'Female', 98, 'l', '090', 'o', NULL, NULL, NULL, '2026-06-03 16:29:14');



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
(1, 'Beach Cleanup', 'Join volunteers to clean up the beach and protect marine life.', '2026-06-10', 'Klang, Selangor', 0, '09:00:00', '16:00:00', 20, 'Cleaning', 'uploads/beachcleanup.jpg'),
(2, 'Food Aid Distribution', 'Help distribute food packages to low-income families.', '2026-06-15', 'Shah Alam, Selangor', 0, '09:00:00', '12:00:00', 6, 'Donation', 'uploads/foodaid.jpg'),
(3, 'Tree Planting Campaign', 'Plant trees to improve green spaces and reduce pollution.', '2026-06-20', 'Petaling Jaya, Selangor', 0, '08:00:00', '12:00:00', 10, 'Health', 'uploads/treeplanting.jpg'),
(4, 'Blood Donation', 'Donate blood and help save lives in the community hospital.', '2026-06-25', 'Kuala Lumpur', 0, '08:00:00', '09:00:00', 5, 'Donation', 'uploads/blooddonation.jpg'),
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
(1, 'general', 'admin_email', 'admin@gmail.com');



CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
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



INSERT INTO `users` (`id`, `email`, `dateOfBirth`, `password`, `role`, `profile_picture`, `firstName`, `lastName`, `phone`, `gender`, `address`, `occupation`, `theme`) VALUES
(17, 'admin@gmail.com', '1990-01-01', '$2y$10$NNA8B6cjmRXa8WLAPXRfxe020RCTKr7LZSy7qe0s/bk6i7gRysUfG', 'admin', NULL, 'admin', '1', '012-3452323', NULL, '78, Jalan Bunga 24/5,Taman Pink', NULL, 'light'),
(18, 'cynthia@gmail.com', '2026-05-06', '$2y$10$3DHiL6cAFV2OH0eMq7JngefvLWXHllPov6rhyNbr0uRID7YUIOnji', 'user', 'data:image/jpeg;base64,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', 'cs', 'dsd', '0192019210', 'Female', '21212', 'student', 'light'),
(19, 'bryan@gmail.com', '2026-05-12', '$2y$10$IJbQ/AxOfS6jQOJlEwaage3HQlQWfM1SYtPHi.k05SKJh5CCRqkgO', 'user', NULL, 'bryan', 'hee', '0123332232', 'Female', '92', 'student', 'light'),
(20, 'carinetang20@gmail.com', '2000-01-01', '$2y$10$c75O0CQRQn5KcEeL5aYeC.yvpRKyk1hSkM1bhjFw.anw.bipEy4gO', 'user', NULL, 'Carine', 'Tang', NULL, NULL, NULL, NULL, 'light');



CREATE TABLE `user_avatars` (
  `user_id` int(11) NOT NULL,
  `avatar` longtext NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



INSERT INTO `user_avatars` (`user_id`, `avatar`, `updated_at`) VALUES
(18, 'data:image/jpeg;base64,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', '2026-06-08 11:09:25');



CREATE TABLE `user_settings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `setting_group` varchar(50) NOT NULL,
  `setting_key` varchar(50) NOT NULL,
  `setting_value` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



INSERT INTO `user_settings` (`id`, `user_id`, `setting_group`, `setting_key`, `setting_value`) VALUES
(1, 20, 'appearance', 'theme', 'dark'),
(201, 20, 'notifications', 'service_updates', '1'),
(204, 20, 'notifications', 'new_events', '0'),
(222, 17, 'appearance', 'theme', 'dark'),
(243, 19, 'notifications', 'service_updates', '1'),
(244, 18, 'notifications', 'service_updates', '1'),
(247, 18, 'notifications', 'new_events', '1');


ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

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
  ADD KEY `idx_requests_service_id` (`service_id`),
  ADD CONSTRAINT `fk_requests_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_requests_service` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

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

ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

ALTER TABLE `requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

ALTER TABLE `admin_notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `announcements`
  MODIFY `announcement_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

ALTER TABLE `deleted_services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `system_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

ALTER TABLE `user_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=248;

INSERT INTO `system_settings` (`id`, `setting_group`, `setting_key`, `setting_value`) VALUES
(2, 'notifications', 'notify_new_user', '1'),
(3, 'notifications', 'notify_service_join', '1')
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value);
