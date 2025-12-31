-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: resort_booking_v2
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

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
  `user_id` int(11) NOT NULL,
  `resort_id` int(11) NOT NULL,
  `room_id` int(11) NOT NULL,
  `check_in` date NOT NULL,
  `check_out` date NOT NULL,
  `guests` int(11) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `special_requests` text DEFAULT NULL,
  `status` enum('pending','confirmed','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `resort_id` (`resort_id`),
  KEY `room_id` (`room_id`),
  CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`resort_id`) REFERENCES `resorts` (`id`),
  CONSTRAINT `bookings_ibfk_3` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bookings`
--

LOCK TABLES `bookings` WRITE;
/*!40000 ALTER TABLE `bookings` DISABLE KEYS */;
INSERT INTO `bookings` VALUES (1,2,2,4,'2025-11-30','2025-12-01',1,2800.00,'','confirmed','2025-11-29 04:22:15'),(2,2,4,15,'2025-11-29','2025-12-02',1,12600.00,'232','confirmed','2025-11-29 06:28:33'),(3,2,3,7,'2025-11-29','2025-12-02',1,9600.00,'','confirmed','2025-11-29 07:06:32'),(4,2,3,13,'2025-11-29','2025-12-02',1,6600.00,'','cancelled','2025-11-29 07:39:37'),(5,2,3,14,'2025-11-29','2025-12-01',2,6400.00,'','confirmed','2025-11-29 09:37:26'),(6,2,3,50,'2025-11-29','2025-12-02',1,6600.00,'','confirmed','2025-11-29 11:34:40'),(7,2,3,13,'2025-11-29','2025-12-02',1,6600.00,'','pending','2025-11-29 11:59:58'),(8,2,1,3,'2025-11-30','2025-12-02',1,13000.00,'','confirmed','2025-11-29 12:41:33'),(9,2,1,1,'2025-11-30','2025-12-03',1,10500.00,'','confirmed','2025-11-30 06:39:56'),(10,2,1,45,'2025-12-02','2025-12-11',1,31500.00,'wa','pending','2025-11-30 07:28:52');
/*!40000 ALTER TABLE `bookings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contact_messages`
--

DROP TABLE IF EXISTS `contact_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `resort_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `message` text NOT NULL,
  `status` enum('unread','read','replied') DEFAULT 'unread',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `resort_id` (`resort_id`),
  CONSTRAINT `contact_messages_ibfk_1` FOREIGN KEY (`resort_id`) REFERENCES `resorts` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contact_messages`
--

LOCK TABLES `contact_messages` WRITE;
/*!40000 ALTER TABLE `contact_messages` DISABLE KEYS */;
INSERT INTO `contact_messages` VALUES (1,1,'Test User','test@example.com','+63 123 456 7890','This is a test message from the contact form.','unread','2025-11-29 08:23:31');
/*!40000 ALTER TABLE `contact_messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `notifications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `message` text NOT NULL,
  `type` varchar(50) DEFAULT 'info',
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
INSERT INTO `notifications` VALUES (1,1,'New booking request from user ID 2 for room ID 7','booking',1,'2025-11-29 07:06:32'),(2,2,'Your booking for Michael has been confirmed','success',1,'2025-11-29 07:07:16'),(3,1,'New booking request from user ID 2 for room ID 13','booking',1,'2025-11-29 07:39:37'),(4,2,'Your booking for Michael has been cancelled','warning',1,'2025-11-29 07:49:07'),(5,1,'New booking request from user ID 2 for room ID 14','booking',1,'2025-11-29 09:37:26'),(6,2,'Your booking for Michael has been confirmed','success',1,'2025-11-29 09:38:05'),(7,1,'New booking request from user ID 2 for room ID 50','booking',0,'2025-11-29 11:34:40'),(8,2,'Your booking for Michael has been confirmed','success',1,'2025-11-29 11:35:08'),(9,1,'New booking request from user ID 2 for room ID 13','booking',0,'2025-11-29 11:59:58'),(10,1,'New booking request from user ID 2 for room ID 3','booking',0,'2025-11-29 12:41:33'),(11,2,'Your booking for Michael has been confirmed','success',0,'2025-11-29 12:46:03'),(12,1,'New booking request from user ID 2 for room ID 1','booking',0,'2025-11-30 06:39:56'),(13,2,'Your booking for Michael has been confirmed','success',0,'2025-11-30 06:40:54'),(14,1,'New booking request from user ID 2 for room ID 45','booking',0,'2025-11-30 07:28:52');
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `payments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `reservation_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `transaction_reference` varchar(100) DEFAULT NULL,
  `status` enum('pending','completed','failed') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `transaction_reference` (`transaction_reference`),
  KEY `reservation_id` (`reservation_id`),
  CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`reservation_id`) REFERENCES `bookings` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
INSERT INTO `payments` VALUES (2,2,12600.00,'card',NULL,'pending','2025-11-29 06:28:33'),(3,3,9600.00,'cash',NULL,'pending','2025-11-29 07:06:32'),(4,4,6600.00,'card',NULL,'pending','2025-11-29 07:39:37'),(5,5,6400.00,'card',NULL,'completed','2025-11-29 09:37:26'),(6,6,6600.00,'cash',NULL,'completed','2025-11-29 11:34:40'),(7,7,6600.00,'gcash',NULL,'pending','2025-11-29 11:59:58'),(8,8,13000.00,'gcash',NULL,'completed','2025-11-29 12:41:33'),(9,9,10500.00,'gcash',NULL,'pending','2025-11-30 06:39:56'),(10,10,31500.00,'cash',NULL,'pending','2025-11-30 07:28:52');
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `resorts`
--

DROP TABLE IF EXISTS `resorts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `resorts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `location` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price_per_night` decimal(10,2) NOT NULL,
  `max_guests` int(11) DEFAULT 4,
  `image` varchar(255) DEFAULT NULL,
  `amenities` text DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `resorts`
--

LOCK TABLES `resorts` WRITE;
/*!40000 ALTER TABLE `resorts` DISABLE KEYS */;
INSERT INTO `resorts` VALUES (1,'Bahandi sa Baybayon Resort','Davao City','Beautiful beachfront resort with stunning ocean views',3500.00,6,'resort-1.jpg','WiFi, Pool, Beach Access, Restaurant',NULL,NULL,NULL,'active','2025-11-29 04:13:19'),(2,'Mountain View Resort','Davao City','Scenic mountain resort perfect for nature lovers',2800.00,4,'resort-2.jpg','WiFi, Hiking Trails, Restaurant, Spa',NULL,NULL,NULL,'active','2025-11-29 04:13:19'),(3,'City Center Hotel','Davao City','Convenient downtown location with modern amenities',2200.00,4,'resort-3.jpg','WiFi, Gym, Restaurant, Business Center',NULL,NULL,NULL,'active','2025-11-29 04:13:19'),(4,'Sunset Bay Resort','Cebu City','Luxurious beach resort with breathtaking sunset views and world-class amenities',4200.00,8,'resort-4.jpg','WiFi, Infinity Pool, Private Beach, Spa, Restaurant, Bar, Water Sports',NULL,NULL,NULL,'active','2025-11-29 06:12:02'),(5,'Dahican Surf Resort','Boracay','Iconic white sand beach resort with vibrant nightlife and water activities',3800.00,6,'resort-5.jpg','WiFi, Beach Access, Nightclub, Restaurant, Bar, Diving Center, Island Hopping',NULL,NULL,NULL,'active','2025-11-29 06:12:02'),(6,'Mountain Escape Resort','Baguio City','Cozy mountain retreat with pine-scented air and hiking trails',2500.00,4,'resort-6.jpg','WiFi, Fireplace, Hiking Trails, Restaurant, Coffee Shop, Garden',NULL,NULL,NULL,'active','2025-11-29 06:12:02'),(7,'Dahican Surf Resort','El Nido, Palawan','Stunning limestone cliffs and crystal-clear lagoons in a UNESCO site',4800.00,6,'resort-7.jpg','WiFi, Island Hopping, Zipline, Restaurant, Bar, Spa, Kayaking',NULL,NULL,NULL,'active','2025-11-29 06:12:02'),(8,'Metro Luxury Hotel','Makati City','Premium business hotel in the heart of Manila\'s financial district',3500.00,4,'resort-8.jpg','WiFi, Business Center, Gym, Restaurant, Rooftop Bar, Concierge, Valet Parking',NULL,NULL,NULL,'active','2025-11-29 06:12:02'),(9,'Siargao Wave Resort','Siargao Island','Surf paradise with world-class waves and laid-back island vibe',2900.00,4,'resort-9.jpg','WiFi, Surf School, Restaurant, Bar, Beach Access, Motorcycle Rental',NULL,NULL,NULL,'active','2025-11-29 06:12:02'),(10,'Chocolate Hills Resort','Bohol','Unique resort surrounded by the famous Chocolate Hills geological formation',3200.00,6,'resort-10.jpg','WiFi, Hills View, Restaurant, Bar, ATV Tours, Butterfly Garden, Tarzan Swing',NULL,NULL,NULL,'active','2025-11-29 06:12:02'),(11,'Subic Bay Resort','Subic Bay','Former naval base turned into a premier resort destination',3600.00,8,'resort-11.jpg','WiFi, Marina, Yacht Club, Golf Course, Casino, Spa, Multiple Restaurants',NULL,NULL,NULL,'active','2025-11-29 06:12:02'),(12,'Lake Resort Tagaytay','Tagaytay City','Cool climate retreat with stunning views of Taal Volcano and Lake',2800.00,4,'resort-12.jpg','WiFi, Volcano View, Restaurant, Coffee Shop, Garden, Picnic Areas',NULL,NULL,NULL,'active','2025-11-29 06:12:02'),(13,'Historic Intramuros Hotel','Intramuros, Manila','Historic Spanish-era hotel within the walls of Intramuros',4100.00,4,'resort-13.jpg','WiFi, Historic Tours, Restaurant, Bar, Museum, Cultural Shows, Carriage Rides',NULL,NULL,NULL,'active','2025-11-29 06:12:02');
/*!40000 ALTER TABLE `resorts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rooms`
--

DROP TABLE IF EXISTS `rooms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rooms` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `resort_id` int(11) NOT NULL,
  `room_type` varchar(50) NOT NULL,
  `capacity` int(11) NOT NULL,
  `price_per_night` decimal(10,2) NOT NULL,
  `status` enum('available','booked') DEFAULT 'available',
  `image` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `resort_id` (`resort_id`),
  CONSTRAINT `rooms_ibfk_1` FOREIGN KEY (`resort_id`) REFERENCES `resorts` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=52 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rooms`
--

LOCK TABLES `rooms` WRITE;
/*!40000 ALTER TABLE `rooms` DISABLE KEYS */;
INSERT INTO `rooms` VALUES (1,1,'Standard Room',2,3500.00,'available','https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=600&h=400&fit=crop&crop=center'),(2,1,'Deluxe Room',4,4500.00,'available','https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=600&h=400&fit=crop&crop=center'),(3,1,'Family Suite',6,6500.00,'available','https://images.unsplash.com/photo-1566073771259-6a8506099945?w=600&h=400&fit=crop&crop=center'),(4,2,'Mountain View Room',2,2800.00,'available','https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?w=600&h=400&fit=crop&crop=center'),(5,2,'Cabin',4,3800.00,'available','https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?w=600&h=400&fit=crop&crop=center'),(6,3,'Business Room',2,2200.00,'booked','https://images.unsplash.com/photo-1590490360182-c33d57733427?w=600&h=400&fit=crop&crop=center'),(7,3,'Executive Suite',4,3200.00,'available','https://images.unsplash.com/photo-1584132967334-10e028bd69f7?w=600&h=400&fit=crop&crop=center'),(8,1,'Standard Room',2,3500.00,'available',NULL),(9,1,'Deluxe Room',4,4500.00,'available',NULL),(10,1,'Family Suite',6,6500.00,'available',NULL),(11,2,'Mountain View Room',2,2800.00,'available',NULL),(12,2,'Cabin',4,3800.00,'available',NULL),(13,3,'Business Room',2,2200.00,'available',NULL),(14,3,'Executive Suite',4,3200.00,'available',NULL),(15,4,'Standard Room',2,2958.00,'available',NULL),(16,4,'Deluxe Room',4,5037.00,'available',NULL),(17,4,'Suite',6,6310.00,'available',NULL),(18,5,'Standard Room',2,3805.00,'available',NULL),(19,5,'Deluxe Room',4,4930.00,'available',NULL),(20,5,'Suite',6,8463.00,'available',NULL),(21,6,'Standard Room',2,2714.00,'available',NULL),(22,6,'Deluxe Room',4,5296.00,'available',NULL),(23,6,'Suite',6,7963.00,'available',NULL),(24,7,'Standard Room',2,4800.00,'available',NULL),(25,7,'Deluxe Room',4,5800.00,'available',NULL),(26,7,'Suite',6,7800.00,'available',NULL),(27,8,'Standard Room',2,3500.00,'available',NULL),(28,8,'Deluxe Room',4,4500.00,'available',NULL),(29,8,'Suite',6,6500.00,'available',NULL),(30,9,'Standard Room',2,3910.00,'available',NULL),(31,9,'Deluxe Room',4,4638.00,'available',NULL),(32,9,'Suite',6,6731.00,'available',NULL),(33,10,'Standard Room',2,3245.00,'available',NULL),(34,10,'Deluxe Room',4,10000.00,'available',NULL),(35,10,'Suite',6,7760.00,'available',NULL),(36,11,'Standard Room',2,3925.00,'available',NULL),(37,11,'Deluxe Room',4,5412.00,'available',NULL),(38,11,'Suite',6,8273.00,'available',NULL),(39,12,'Standard Room',2,2621.00,'available',NULL),(40,12,'Deluxe Room',4,4701.00,'available',NULL),(41,12,'Suite',6,6848.00,'available',NULL),(42,13,'Standard Room',2,3365.00,'available',NULL),(43,13,'Deluxe Room',4,4885.00,'available',NULL),(44,13,'Suite',6,6008.00,'available',NULL),(45,1,'Standard Room',2,3500.00,'available',NULL),(46,1,'Deluxe Room',4,4500.00,'available',NULL),(47,1,'Family Suite',6,6500.00,'available',NULL),(48,2,'Mountain View Room',2,2800.00,'available',NULL),(49,2,'Cabin',4,3800.00,'available',NULL),(50,3,'Business Room',2,2200.00,'available',NULL),(51,3,'Executive Suite',4,3200.00,'available',NULL);
/*!40000 ALTER TABLE `rooms` ENABLE KEYS */;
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
  `username` varchar(50) DEFAULT NULL,
  `first_name` varchar(50) DEFAULT NULL,
  `last_name` varchar(50) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `role` enum('user','admin') DEFAULT 'user',
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Admin',NULL,NULL,NULL,'admin@resort.com','09123456789','$2y$10$dOlO8PEVCFpJhhkrJbZQHOGuGjNn5NCIKZ3m6scsJVsL9GiVLJAyG','2025-11-29 04:13:19','2025-11-29 07:16:58','admin'),(2,'Michael',NULL,NULL,NULL,'michael@gmail.com','09461011477','$2y$10$9BshojjY8rss1/YnbyqNPOXFuORf1OLdBSlOfEfNyqA5ap7aQBvne','2025-11-29 04:16:44','2025-11-29 07:16:58','user'),(8,'Admin User',NULL,NULL,NULL,'admin1@resort.com','+1-555-0123','admin123','2025-11-29 04:41:55','2025-11-29 07:16:58','user'),(10,'chester',NULL,NULL,NULL,'chestergregplaza@gmail.com','09461011477','$2y$10$Mdi71csGPOQtfdxxI6iQMeIW.CbxAYu2FK.yo0sKba.MyvewjOOz.','2025-11-29 05:10:38','2025-11-29 07:16:58','user'),(11,'test1',NULL,NULL,NULL,'test1@gmail.com','09461011477','$2y$10$uA.rPVjrygfuYGWSuaevo.o3TvCXjVdveWjUGWkm14UqXvx/2iUUm','2025-12-06 12:55:20','2025-12-06 12:55:20','user');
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

-- Dump completed on 2025-12-06 21:35:55
