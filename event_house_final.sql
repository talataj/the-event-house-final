-- MariaDB dump 10.19  Distrib 10.4.28-MariaDB, for osx10.10 (x86_64)
--
-- Host: localhost    Database: event_house
-- ------------------------------------------------------
-- Server version	10.4.28-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `bookings`
--

DROP TABLE IF EXISTS `bookings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `bookings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `client_id` int(11) NOT NULL,
  `service_id` int(11) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `event_date` date NOT NULL,
  `location` varchar(255) NOT NULL,
  `details` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `status` enum('pending','accepted','rejected','completed','cancelled') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `client_id` (`client_id`),
  KEY `service_id` (`service_id`),
  CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bookings`
--

LOCK TABLES `bookings` WRITE;
/*!40000 ALTER TABLE `bookings` DISABLE KEYS */;
INSERT INTO `bookings` VALUES (1,1,3,'0590000000','2026-12-20','nabluus','',4500.00,'cancelled','2026-12-02 18:06:12'),(2,1,3,'0590000000','2026-12-25','nablus','Wedding photography for 200 guests.',4500.00,'cancelled','2026-12-03 07:55:03'),(3,1,3,'0590000000','2026-12-04','nablus','',4500.00,'cancelled','2026-12-03 07:58:53'),(4,1,3,'0590000000','2026-12-24','Nablus','',4500.00,'rejected','2026-12-03 07:59:17'),(5,1,3,'0590000000','2026-12-03','nablus','',4500.00,'completed','2026-12-03 08:02:14'),(6,1,2,'0590000000','2026-12-25','Nablus – Updated Test Venue','Booking conflict test',3000.00,'cancelled','2026-12-03 17:09:11'),(7,1,3,'0590000000','2026-12-25','Nablus','Second booking conflict test',4500.00,'accepted','2026-12-03 17:14:02'),(8,7,11,'059999999','2027-02-03','نابلس . حياة نابلس','زواج ,عدد الحضور 200 شخص',1500.00,'accepted','2026-12-07 21:39:59'),(9,7,7,'05999999','2027-02-03','نابلس . حياة نابلس','ثصبصشثلبلث',3000.00,'pending','2026-12-07 21:41:16'),(10,1,11,'0590000000','2026-12-25','Nablus – Test Venue','Wedding photography for 100 guests.',1500.00,'accepted','2026-12-17 19:23:36');
/*!40000 ALTER TABLE `bookings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contact_messages`
--

DROP TABLE IF EXISTS `contact_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `contact_messages` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `email` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `status` enum('unread','read') NOT NULL DEFAULT 'unread',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contact_messages`
--

LOCK TABLES `contact_messages` WRITE;
/*!40000 ALTER TABLE `contact_messages` DISABLE KEYS */;
INSERT INTO `contact_messages` VALUES (1,'Test Customer','test@example.com','Hello, I would like to know more about your event services.\r\nSend Message','unread','2026-12-03 20:50:35'),(2,'Test Customer','test@example.com','I would like to know more about your event services.','unread','2026-12-03 21:05:26'),(3,'Fatina Masri','masrifatina693@gmail.com','test messge','unread','2026-12-05 21:50:02'),(4,'Fatina Masri','masrifatina693@gmail.com','هاي  مرحبا بدي اعمل تيست اجرب فيها الكونتاكت هاي','read','2026-12-09 22:53:53'),(5,'فاتنه مهدي ذيب مصري','s12323771@stu.najah.edu','asklaSLKMSAMKLDSMVMDS','read','2026-12-11 20:40:27'),(6,'Test Client','client@example.com','Hello, I would like to know more about your photography services.','read','2026-12-15 09:34:24'),(7,'Test Client','client@example.com','This is a final test of the messaging system after the latest project update.','read','2026-12-17 19:37:47');
/*!40000 ALTER TABLE `contact_messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contact_replies`
--

DROP TABLE IF EXISTS `contact_replies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `contact_replies` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `message_id` int(10) unsigned NOT NULL,
  `admin_id` int(11) NOT NULL,
  `reply` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_contact_replies_message` (`message_id`),
  KEY `idx_contact_replies_admin` (`admin_id`),
  CONSTRAINT `fk_contact_replies_admin` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_contact_replies_message` FOREIGN KEY (`message_id`) REFERENCES `contact_messages` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contact_replies`
--

LOCK TABLES `contact_replies` WRITE;
/*!40000 ALTER TABLE `contact_replies` DISABLE KEYS */;
INSERT INTO `contact_replies` VALUES (1,4,3,'اهلا','2026-12-11 20:47:19'),(2,5,3,'Thank you for contacting The Event House. We are happy to assist you.','2026-12-15 09:31:19'),(3,6,3,'Thank you for your inquiry. You can explore our photography services and book your preferred photographer through our website.','2026-12-15 09:35:44'),(4,7,3,'Thank you for contacting The Event House. Your message has been received successfully. We are always happy to assist you.','2026-12-17 19:39:00');
/*!40000 ALTER TABLE `contact_replies` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reviews`
--

DROP TABLE IF EXISTS `reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `reviews` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `booking_id` int(11) NOT NULL,
  `rating` tinyint(4) NOT NULL,
  `comment` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `booking_id` (`booking_id`),
  CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reviews`
--

LOCK TABLES `reviews` WRITE;
/*!40000 ALTER TABLE `reviews` DISABLE KEYS */;
INSERT INTO `reviews` VALUES (1,5,5,'Excellent service, professional and highly recommended.','2026-12-17 19:36:31');
/*!40000 ALTER TABLE `reviews` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `services`
--

DROP TABLE IF EXISTS `services`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `services` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `provider_id` int(11) NOT NULL,
  `service_name` varchar(150) NOT NULL,
  `service_type` enum('photography','music','decoration','catering','planning') NOT NULL,
  `description` text NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `service_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  PRIMARY KEY (`id`),
  KEY `provider_id` (`provider_id`),
  CONSTRAINT `services_ibfk_1` FOREIGN KEY (`provider_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `services`
--

LOCK TABLES `services` WRITE;
/*!40000 ALTER TABLE `services` DISABLE KEYS */;
INSERT INTO `services` VALUES (2,2,'Wedding Photography','photography','Professional wedding photography',3000.00,'uploads/services/784e1abbcd3f0294dac1a4257ac47664.jpg','2026-12-02 17:56:13','approved'),(3,2,'Wedding Decorationnn','decoration','Elegant wedding decorations',4500.00,'uploads/services/9cb1c10f5802556d34cd278b205ec918.jpg','2026-12-02 17:57:28','approved'),(4,10,'Wedding & Event Photography','photography','Capture your special moments at weddings, engagements and other celebrations. Professional photography with high-quality edited photos delivered on time.',2500.00,'uploads/services/c1c2da3fe44692133c6f8bc38af5270b.png','2026-12-05 09:46:35','approved'),(5,11,'Event Planning','planning','Get help planning and organizing your event from start to finish.',2500.00,'','2026-12-05 10:40:02','approved'),(6,12,'Wedding & Event Entertainment','music','Enjoy live music and entertainment for your special occasion.',2000.00,'','2026-12-05 10:40:02','approved'),(7,13,'Decoration & Floral Styling','decoration','Floral arrangements, tablescapes and event styling for weddings and celebrations.',3000.00,'','2026-12-05 10:40:02','approved'),(8,14,'Catering & Event Planning','catering','Catering and event planning services with offices in Bethlehem and Ramallah.',3500.00,'','2026-12-05 10:40:02','approved'),(9,17,'Wedding & Event Photography','photography','Professional wedding and event photography in Nablus. We capture every detail, from the bride\'s preparations to the final moments of your celebration.',2000.00,'images/providers/darwazeh.jpg','2026-12-05 22:19:56','approved'),(10,18,'Wedding Photography','photography','Professional wedding photography in Nablus, from couple portraits to full event coverage.',2000.00,'images/providers/studio97.jpg','2026-12-05 22:19:56','approved'),(11,19,'Portrait & Event Photography','photography','Professional portrait and event photography with an authentic Arabic style.',1500.00,'images/providers/arab-studio.jpg','2026-12-05 22:19:56','approved'),(12,19,'Test Photography Package','photography','Professional photography for special events.',3800.00,'uploads/services/8ac50e96367175d485e2338f87b7722c.jpg','2026-12-17 19:46:39','approved');
/*!40000 ALTER TABLE `services` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `site_content`
--

DROP TABLE IF EXISTS `site_content`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `site_content` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `page_name` varchar(50) NOT NULL,
  `content_key` varchar(100) NOT NULL,
  `content_en` text NOT NULL,
  `content_ar` text NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_content` (`page_name`,`content_key`)
) ENGINE=InnoDB AUTO_INCREMENT=47 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `site_content`
--

LOCK TABLES `site_content` WRITE;
/*!40000 ALTER TABLE `site_content` DISABLE KEYS */;
INSERT INTO `site_content` VALUES (1,'home','hero_eyebrow','LOCAL EXPERTS. EXTRAORDINARY EVENTS.','خبراء محليون. مناسبات استثنائية.','2026-12-03 20:30:29'),(2,'home','hero_title','Planning Your<br>Perfect <em>Event</em>','خطّط<br>لمناسبتك <em>المثالية</em>','2026-12-03 19:40:05'),(3,'home','hero_description','Find trusted professionals to help you plan your perfect event. From weddings to corporate events, we have the right experts for you.','اعثر على محترفين موثوقين يساعدونك في تخطيط مناسبتك المثالية. من حفلات الزفاف إلى فعاليات الشركات، لدينا الخبراء المناسبون لك.','2026-12-03 19:40:05'),(4,'home','hero_button','Explore Services','استكشف الخدمات','2026-12-03 19:40:05'),(5,'home','visual_caption','Every detail matters.<br>Make your celebration unforgettable.','كل تفصيل مهم.<br>اجعل احتفالك لا يُنسى.','2026-12-03 19:40:05'),(6,'home','services_kicker','THE DETAILS MAKE THE DAY','التفاصيل تصنع اليوم','2026-12-03 19:40:05'),(7,'home','services_title','Our <em>Services</em>','<em>خدماتنا</em>','2026-12-03 19:40:05'),(8,'home','services_description','From the first idea to the final dance. Find the people who bring it all together.','من الفكرة الأولى إلى الرقصة الأخيرة. اعثر على الأشخاص الذين يجمعون كل شيء معاً.','2026-12-03 19:40:05'),(9,'home','professionals_kicker','THE PEOPLE BEHIND THE MOMENTS','الأشخاص وراء اللحظات','2026-12-03 19:40:05'),(10,'home','professionals_title','Featured <em>Professionals</em>','المحترفون <em>المميزون</em>','2026-12-03 19:40:05'),(11,'home','professionals_description','Meet the local talent who make every detail feel personal.','تعرّف على المواهب المحلية التي تجعل كل تفصيل شخصياً.','2026-12-03 19:40:05'),(12,'home','how_kicker','A SIMPLE JOURNEY','رحلة بسيطة','2026-12-03 19:40:05'),(13,'home','how_title','How It Works','كيف يعمل','2026-12-03 19:40:05'),(14,'services','services_kicker','THE DETAILS MAKE THE DAY','التفاصيل تصنع اليوم','2026-12-03 20:19:03'),(15,'services','services_title','Our <em>Services</em>','<em>خدماتنا</em>','2026-12-03 20:19:03'),(16,'services','services_description','EVERY DETAIL MATTERS','كل تفصيل يصنع الفارق','2026-12-03 20:22:35'),(17,'services','explore_button','Explore','استكشف','2026-12-03 20:19:03'),(18,'services','photography_title','Photography','التصوير','2026-12-03 20:19:03'),(19,'services','music_title','DJ & Music','دي جي وموسيقى','2026-12-03 20:19:03'),(20,'services','decoration_title','Decoration','الديكور','2026-12-03 20:19:03'),(21,'services','catering_title','Catering','الضيافة','2026-12-03 20:19:03'),(22,'services','planning_title','Event Planning','تنظيم الفعاليات','2026-12-03 20:19:03'),(23,'about','intro_kicker','YOUR EVENT STARTS HERE','مناسبتك تبدأ من هنا','2026-12-03 20:23:46'),(24,'about','intro_title','About <em>The Event House</em>','عن <em>بيت المناسبات</em>','2026-12-03 20:19:03'),(25,'about','intro_description','Find local professionals for weddings, parties and other events in Palestine.','اعثر على محترفين محليين لحفلات الزفاف والمناسبات والفعاليات الأخرى في فلسطين.','2026-12-03 20:19:03'),(26,'about','story_kicker','WHAT IS THE EVENT HOUSE?','ما هو بيت المناسبات؟','2026-12-03 20:19:03'),(27,'about','story_title','Event services in one place','خدمات المناسبات في مكان واحد','2026-12-03 20:19:03'),(28,'about','story_description','The Event House helps customers find event service providers in Palestine.','يساعد بيت المناسبات العملاء في العثور على مقدمي خدمات المناسبات في فلسطين.','2026-12-03 20:19:03'),(29,'about','story_details','You can browse photographers, DJs, decorators, catering services and event planners. View their profiles to learn about their services and choose what you need for your event.','يمكنك تصفح المصورين وأخصائيي الموسيقى (DJ) ومصممي الديكور وخدمات الضيافة ومنظمي الفعاليات. اطّلع على ملفاتهم لتتعرف على خدماتهم واختر ما تحتاجه لمناسبتك.','2026-12-03 20:19:03'),(30,'about','professionals_button','View Professionals →','عرض المحترفين ←','2026-12-03 20:19:03'),(31,'about','values_title','What can you find here?','ماذا يمكنك أن تجد هنا؟','2026-12-03 20:19:03'),(32,'about','local_title','Local Professionals','المحترفون المحليون','2026-12-03 20:19:03'),(33,'about','local_description','Find professionals and businesses that offer event services in Palestine.','اعثر على محترفين وشركات تقدم خدمات المناسبات في فلسطين.','2026-12-03 20:19:03'),(34,'about','events_title','Event Services','خدمات المناسبات','2026-12-03 20:19:03'),(35,'about','events_description','Explore photography, music, decoration, catering and planning in one place.','استكشف التصوير والموسيقى والديكور والضيافة والتخطيط في مكان واحد.','2026-12-03 20:19:03'),(36,'about','profiles_title','Professional Profiles','ملفات المحترفين','2026-12-03 20:19:03'),(37,'about','profiles_description','Read about each professional and the services they offer.','تعرّف على كل محترف والخدمات التي يقدمها.','2026-12-03 20:19:03'),(38,'about','invitation_title','Find services for your event','ابحث عن خدمات لمناسبتك','2026-12-03 20:19:03'),(39,'about','services_button','Explore Our Services →','استكشف خدماتنا ←','2026-12-03 20:19:03'),(40,'contact','intro_kicker','WE ARE HERE TO HELP','نحن هنا لمساعدتك','2026-12-03 20:25:24'),(41,'contact','intro_title','Contact <em>Us</em>','اتصل <em>بنا</em>','2026-12-03 20:19:03'),(42,'contact','intro_description','Have a question about The Event House? Write your message below.','عندك سؤال عن بيت المناسبات؟ اكتب رسالتك أدناه.','2026-12-03 20:19:03'),(43,'contact','help_title','How can we help?','كيف نساعدك؟','2026-12-03 20:19:03'),(44,'contact','help_description','Ask about the website, share a suggestion or tell us what you need help with.','اسأل عن الموقع، أو شاركنا اقتراحاً، أو أخبرنا بما تحتاج المساعدة فيه.','2026-12-03 20:19:03'),(45,'contact','professionals_button','Looking for a professional? →','تبحث عن محترف؟ ←','2026-12-03 20:19:03'),(46,'contact','form_title','Send us a message','أرسل لنا رسالة','2026-12-03 20:19:03');
/*!40000 ALTER TABLE `site_content` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','client','provider') NOT NULL DEFAULT 'client',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Test Client Updated','client@example.com','$2y$10$BPS2EnzmEua7Xeq.ZX0Zr.u5UlOoxjeNvDjDLBi1mrdGuSCuzc5om','client','2026-12-02 16:24:54'),(2,'Test Provider Updated','provider@example.com','$2y$10$8AtpteYmWhqqSOMsOLT1z./iWjASb6qxSVIHJllzhUam3xSnvQ2.K','provider','2026-12-02 16:34:35'),(3,'Test Admin','admin@example.com','$2y$10$iFwadUYnC68.c28Nf.fQneA7tKd4iYqx6HWRJ25paeIhXK36nVz5m','admin','2026-12-03 08:51:43'),(7,'fatina masri','masrifatina693@gmail.com','$2y$10$pKLNQTp4g3CvaV8F8SeMxe7pE7g2bL2J/zz6e/IDv8oOxqXZOusbq','client','2026-12-04 20:36:15'),(8,'hala','hala@gmail.com','$2y$10$AohlPLfmHHEyp85V00hcYu1Pma/aY9Lsk3WQgZlqoI6j4JMjXGUaS','provider','2026-12-04 20:39:03'),(9,'hala','hala12@gmail.com','$2y$10$en5O3WL9u64kXzGzks/Lv.nhpg0i7TaZ0ETGdhC62RjiYxPOKCNHu','provider','2026-12-04 21:22:32'),(10,'Arkan Photography','arkan@example.com','$2y$10$Q8ZSOalBEzhV1dus/yGqY.S2NneBWHgpxakxhfadzMOUVrfE9z0om','provider','2026-12-05 09:33:54'),(11,'LOTUS Events','lotus@example.com','$2y$10$njj8NngPqwLLKzqHJYEhn.C7VtpD/ncfaZzC9PJZf7xl4l1l3viga','provider','2026-12-05 10:40:02'),(12,'Afandi Band Group','afandi@example.com','$2y$10$njj8NngPqwLLKzqHJYEhn.C7VtpD/ncfaZzC9PJZf7xl4l1l3viga','provider','2026-12-05 10:40:02'),(13,'Dina Events','dina@example.com','$2y$10$njj8NngPqwLLKzqHJYEhn.C7VtpD/ncfaZzC9PJZf7xl4l1l3viga','provider','2026-12-05 10:40:02'),(14,'OPAL Catering & Event','opal@example.com','$2y$10$njj8NngPqwLLKzqHJYEhn.C7VtpD/ncfaZzC9PJZf7xl4l1l3viga','provider','2026-12-05 10:40:02'),(17,'Darwazeh Studio','darwazeh@example.com','$2y$10$C2IUnUW82NQXSJLjhTvSBuV9YMIftg.DjAc/OizvdHTcjrg9xtP/6','provider','2026-12-05 22:19:56'),(18,'Studio 97','studio97@example.com','$2y$10$C2IUnUW82NQXSJLjhTvSBuV9YMIftg.DjAc/OizvdHTcjrg9xtP/6','provider','2026-12-05 22:19:56'),(19,'Arab Studio Updated','arabstudio@example.com','$2y$10$WvFnBSSqZLj3kVXFWJeTg.SE8XU186xJlw4J.AJ.yWPGenImbm5CO','provider','2026-12-05 22:19:56'),(20,'masa','masa@gmail.com','$2y$10$T.O7090GBgYj9iT3BWRW/eVxm3FvsUON8Js.y7/ckMnzUl4Q/2q6K','client','2026-12-09 23:08:29'),(21,'Fatina Masri','masrifatin@gmail.com','$2y$10$iPt5mm05HMPqbxqmarvPR.eLuD7BvZTxgjODpqcRCdWV8c4obwOom','client','2026-12-09 23:13:12');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-17 22:27:52
