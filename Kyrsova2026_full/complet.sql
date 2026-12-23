CREATE DATABASE  IF NOT EXISTS `complet` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;
USE `complet`;
-- MySQL dump 10.13  Distrib 8.0.46, for Win64 (x86_64)
--
-- Host: localhost    Database: complet
-- ------------------------------------------------------
-- Server version	5.5.5-10.11.19-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `about_us`
--

DROP TABLE IF EXISTS `about_us`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `about_us` (
  `section` varchar(30) NOT NULL,
  `title` varchar(200) NOT NULL,
  `content` text NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`section`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `about_us`
--

LOCK TABLES `about_us` WRITE;
/*!40000 ALTER TABLE `about_us` DISABLE KEYS */;
INSERT INTO `about_us` VALUES ('address','Адреса','м. Суми, вул. Петропавлівська, 15',11),('approach','Підхід','Пошук за назвою, фільтр за виробником і окрема сторінка з описом кожного товару',4),('email','Email','comp.letinformation@gmail.com',12),('hours','Графік роботи','Пн-Сб 9:00-19:00',13),('intro','Про нас','CompLet допомагає знайти комп\'ютерне обладнання: у каталозі зібрано відеокарти, процесори та інші комплектуючі з актуальними цінами та інформацією про наявність',1),('mission','Місія','Зробити вибір комплектуючих простим і зрозумілим для кожного покупця',2),('stat_brands','брендів-партнерів','5',6),('stat_products','унікальних товарів у каталозі','10+',5),('stat_years','років на ринку','8',7),('values','Цінності','Чесні характеристики, актуальні ціни та чітка інформація про наявність',3),('why_1','Чому обирають нас','Каталог з ексклюзивними товарами',8),('why_2','Чому обирають нас','Безкоштовне резервування товарів після додавання до кошика',9),('why_3','Чому обирають нас','Бонуси та спеціальні пропозиції для зареєстрованих користувачів',10);
/*!40000 ALTER TABLE `about_us` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(30) NOT NULL,
  `name` varchar(100) NOT NULL,
  `menu_name` varchar(100) NOT NULL,
  PRIMARY KEY (`category_id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'videoCard','Відеокарта','Відеокарти'),(2,'processor','Процесор','Процесори'),(3,'ssd','Накопичувач SSD','Накопичувачі SSD'),(4,'motherboard','Материнська плата','Материнські плати');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `partners`
--

DROP TABLE IF EXISTS `partners`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `partners` (
  `partner_id` int(11) NOT NULL AUTO_INCREMENT,
  `brand` varchar(50) NOT NULL,
  `coop_type` varchar(100) NOT NULL,
  `since_year` year(4) NOT NULL,
  PRIMARY KEY (`partner_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `partners`
--

LOCK TABLES `partners` WRITE;
/*!40000 ALTER TABLE `partners` DISABLE KEYS */;
INSERT INTO `partners` VALUES (1,'ASUS','Офіційний постачальник',2020),(2,'Intel','Дистриб\'ютор',2023),(3,'Palit','Постачальник відеокарт',2022),(4,'AMD','Дистриб\'ютор',2022),(5,'MSI','Дистриб\'ютор',2024);
/*!40000 ALTER TABLE `partners` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `partnership_applications`
--

DROP TABLE IF EXISTS `partnership_applications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `partnership_applications` (
  `application_id` int(11) NOT NULL AUTO_INCREMENT,
  `company` varchar(30) NOT NULL,
  `contact_name` varchar(30) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `cooperation_type` varchar(50) NOT NULL,
  `message` text DEFAULT NULL,
  PRIMARY KEY (`application_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `partnership_applications`
--

LOCK TABLES `partnership_applications` WRITE;
/*!40000 ALTER TABLE `partnership_applications` DISABLE KEYS */;
INSERT INTO `partnership_applications` VALUES (2,'Kingston','Andrian','kingston@gmail.com','+380664573821','Постачальник','We are interested in working with you!'),(3,'Gigabyte','Катерина','gigybyte@gmail.com','+380657382916','Дистриб\'ютор',NULL),(4,'PNY','Владислав','pny.vladuslav@gmail.com','+380506382701','Рекламний партнер',NULL);
/*!40000 ALTER TABLE `partnership_applications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `partnership_info`
--

DROP TABLE IF EXISTS `partnership_info`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `partnership_info` (
  `section` varchar(30) NOT NULL,
  `title` varchar(200) NOT NULL,
  `content` text NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`section`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `partnership_info`
--

LOCK TABLES `partnership_info` WRITE;
/*!40000 ALTER TABLE `partnership_info` DISABLE KEYS */;
INSERT INTO `partnership_info` VALUES ('intro','Партнерство','Ми запрошуємо до співпраці виробників, постачальників, дистриб\'юторів, рекламних партнерів комп\'ютерного обладнання',1),('network','Станьте частиною нашої партнерської мережі','Заповніть форму заявки на співпрацю',5),('step_1','Як стати партнером','Заповніть заявку нижче',2),('step_2','Як стати партнером','Ми зв\'яжемося з вами протягом п\'яти робочих днів',3),('step_3','Як стати партнером','Узгоджуємо умови й додаємо товари до каталогу',4);
/*!40000 ALTER TABLE `partnership_info` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_specs`
--

DROP TABLE IF EXISTS `product_specs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_specs` (
  `product_id` int(11) NOT NULL,
  `spec_name_id` int(11) NOT NULL,
  `value` varchar(255) NOT NULL,
  PRIMARY KEY (`product_id`,`spec_name_id`),
  KEY `spec_name_id` (`spec_name_id`),
  CONSTRAINT `product_specs_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE,
  CONSTRAINT `product_specs_ibfk_2` FOREIGN KEY (`spec_name_id`) REFERENCES `spec_names` (`spec_name_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_specs`
--

LOCK TABLES `product_specs` WRITE;
/*!40000 ALTER TABLE `product_specs` DISABLE KEYS */;
INSERT INTO `product_specs` VALUES (1,1,'GeForce RTX 5060 Ti'),(1,2,'8'),(1,3,'PCI Express 5.0'),(1,4,'GDDR7'),(1,5,'2407'),(1,6,'2632'),(1,7,'28'),(1,8,'128'),(2,4,'DDR5-4800/DDR4-3200'),(2,9,'2,5'),(2,10,'4,4'),(2,11,'6'),(2,12,'12'),(2,13,'128'),(2,14,'18'),(3,15,'AMD B550'),(3,16,'4xDDR4 4800 МГц, до 128 ГБ'),(3,17,'1x PCI Express 4.0 x16 (x16)'),(3,18,'2'),(3,19,'microATX, 244х244 мм'),(3,20,'2'),(3,21,'1x PCI-E 4.0 x4/SATA3, 1x PCI-E 3.0 x4/SATA3'),(4,4,'DDR4-3200'),(4,9,'3,7'),(4,10,'4,6'),(4,11,'6'),(4,12,'12'),(4,13,'128'),(4,14,'32'),(5,3,'M.2 (PCI-E 5.0 x4)'),(5,19,'M.2'),(5,22,'1000'),(5,23,'3D NAND'),(5,24,'10200'),(5,26,'8400'),(6,4,'DDR5-4800/DDR4-3200'),(6,9,'3,6'),(6,10,'5,0'),(6,11,'12'),(6,12,'20'),(6,13,'128'),(6,14,'25'),(7,1,'Radeon RX 9060 XT'),(7,2,'16'),(7,3,'PCI Express 5.0'),(7,4,'GDDR6'),(7,5,'2620'),(7,6,'3250'),(7,7,'20'),(7,8,'128'),(8,15,'AMD A520'),(8,16,'4xDDR4 4866 МГц, до 128 ГБ'),(8,17,'1x PCI Express 3.0 x16 (x16)'),(8,18,'2'),(8,19,'microATX, 244х244 мм'),(8,20,'1'),(8,21,'1x PCI-E 3.0 x4/SATA3'),(9,3,'SATA rev. 3.0'),(9,19,'2,5'),(9,22,'240'),(9,23,'3D TLC'),(9,24,'500'),(9,26,'400'),(10,1,'GeForce RTX 3060'),(10,2,'12'),(10,3,'PCI Express 4.0 x16'),(10,4,'GDDR6'),(10,5,'1320'),(10,6,'1807'),(10,7,'15'),(10,8,'192'),(11,3,'M.2 (PCI-E 4.0)'),(11,19,'M.2 2280'),(11,22,'500'),(11,23,'3D NAND'),(11,24,'3000'),(11,26,'2000'),(12,15,'AMD B550'),(12,16,'4xDDR4 4400+ МГц, до 128 ГБ'),(12,17,'1x PCI Express 4.0 x16 (x16)'),(12,18,'2'),(12,19,'Micro-ATX, 243,84x243,84 мм'),(12,20,'2'),(12,21,'1хPCI-E 3.0 x4, 1хPCI-E 4.0 x4/SATA');
/*!40000 ALTER TABLE `product_specs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `product_id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `category_id` int(11) NOT NULL,
  `maker` varchar(50) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `amount` int(11) NOT NULL DEFAULT 0,
  `discount` tinyint(4) NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `article` varchar(50) DEFAULT NULL,
  `description` text DEFAULT NULL,
  PRIMARY KEY (`product_id`),
  KEY `category_id` (`category_id`),
  CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (1,'Palit GeForce RTX 5060 Ti Dual OC 8GB',1,'Palit',32000.00,8,20,'images/products/Palit_RTX_5060Ti.jpg','NE7506TT19P1-GB2062D','Palit GeForce RTX 5060 Ti Dual OC 8GB (NE7506TT19P1-GB2062D) розрахована на Full HD і 1440p-геймінг у системах, де важливі сучасні функції RTX 50, але немає бажання встановлювати масивну тривентиляторну відеокарту. Два 95-мм вентилятори та компактний двослотовий корпус роблять цю версію зручною для корпусів середнього й малого формату, а міцна задня пластина додає конструкції жорсткості. GPU на архітектурі NVIDIA Blackwell підтримує DLSS нового покоління, AI-прискорення та сучасне трасування променів, тому у важких іграх карта може компенсувати частину навантаження технологіями масштабування й генерації кадрів.'),(2,'Intel Core™ i5 12400F',2,'Intel',7078.00,8,10,'images/products/Intel_i5.jpg','BX8071512400F','Intel Core i5-12400F (BX8071512400F) – процесор середнього рівня в лінійці 12-го покоління рішень компанії Intel, під кодовою назвою Alder Lake і на основі техпроцесу Intel 7. Він має роз\'єм Socket 1700 і добре підійде як основа для ігрового або робочого комп\'ютера. Індекс F у назві Intel Core i5-12400F (BX8071512400F) означає відсутність вбудованого графічного рішення, що дозволяє зменшити нагрівання при максимальному навантаженні, покращити тепловідведення, а також мати трохи більший потенціал для ручного розгону.'),(3,'Asus PRIME B550M-A',4,'ASUS',4339.00,8,0,'images/products/Asus_B550MA.jpg','90MB14I0-M0EAY0','ASUS PRIME B550M-A (90MB14I0-M0EAY0) — це microATX-плата на AMD B550 для сокета AM4, у якій зроблено ставку на збалансований набір функцій для Ryzen-системи без переходу в ігровий преміум-клас. У специфікації ASUS PRIME B550M-A (90MB14I0-M0EAY0) заявлено два M.2, підтримку PCIe 4.0, гігабітний Ethernet, SATA 6 Гбіт/с і USB 3.2 Gen 2 Type-A, тому плата придатна як для швидкого системного SSD, так і для подальшого розширення накопичувачами та периферією.'),(4,'AMD Ryzen 5 5600X',2,'AMD',7000.00,8,0,'images/products/AMD_Ryzen5.jpg','100-100000065BOX','AMD Ryzen 5 5600X (100-100000065BOX) - процесор з лінійки 2020 року компанії AMD. Він виконаний на основі архітектури Zen 3, яка отримала безліч змін і поліпшень, які дозволили збільшити продуктивність на такт в 19%, зменшити затримки в кеші і багато іншого. AMD Ryzen 5 5600X (100-100000065BOX) базується на 7 нм техпроцесі, тому має ще і досить збалансоване тепловиділення на рівні 65 Вт. Тактова частота процесора становить 3,7 ГГц в звичайному і 4,6 ГГц в турбо режимі.'),(5,'MSI SSD Spatium M560 1TB M.2 2280 NVMe PCIe 5.0',3,'MSI',12700.00,5,0,'images/products/MSI_Spatium_M560.jpg','S78-440L0F0-P83','MSI Spatium M560 — лінійка внутрішніх SSD для користувачів, які збирають або оновлюють швидкий ПК під ігри, монтаж, роботу з великими проєктами й сучасні платформи з підтримкою PCIe 5.0. Формат M.2 2280 робить ці накопичувачі сумісними з більшістю актуальних десктопів і частиною ноутбуків, але перед купівлею важливо перевірити не лише слот M.2, а й підтримку PCIe Gen5 x4 з боку материнської плати або ноутбука: у слоті PCIe 4.0 диск працюватиме, але без повного розкриття швидкості. Послідовне читання до 10 300 МБ/с і запис до 8 700 МБ/с мають сенс у сценаріях, де накопичувач регулярно обробляє великі файли, завантажує важкі ігри, переносить відеоматеріали або працює з кешем творчих застосунків; для звичайного браузера й офісних документів різниця з якісним PCIe 4.0 SSD буде менш помітною.'),(6,'INTEL Core™ i7 12700K',2,'Intel',15000.00,4,15,'images/products/Intel_i7.jpg','BX8071512700K','Intel Core i7-12700K (BX8071512700K) - гібридний процесор з нової лінійки компанії Intel, представленої в четвертому кварталі 2021 року, яка отримала кодову назву Alder Lake. Він виготовлений на основі техпроцесу Intel 7 і призначений для встановлення в материнські плати із сокетом FCLGA1700. Завдяки гібридній архітектурі в Intel Core i7-12700K (BX8071512700K) передбачено 8 стандартних ядер і 4 енергоефективних, а загальна кількість потоків дорівнює 20.'),(7,'ASUS Radeon RX 9060 XT 16Gb DUAL OC',1,'ASUS',44000.00,7,0,'images/products/Asus_Radeon_RX9060.jpg','90YV0LG2-M0NA00','ASUS DUAL-RX9060XT-16G - відеокарта на архітектурі AMD RDNA 4 з 16 ГБ GDDR6 і шиною 128 біт, розрахована на роботу в системах з PCIe 5.0 x16 і орієнтована на ігри в 1080p/1440p з використанням сучасних технологій рендерингу. У моделі ASUS DUAL-RX9060XT-16G застосовано двовентиляторний охолоджувальний блок із лопатями Axial-tech, зупинкою вентиляторів при низькому навантаженні (0 dB) і 2,5-слотовим виконанням для сумісності з компактними корпусами; посилена металева пластина запобігає вигину друкованої плати і захищає елементи.'),(8,'Asus TUF GAMING A520M-PLUS II DDR4',4,'ASUS',3600.00,4,10,'images/products/Asus_TUF_Gaming.jpg','90MB17G0-M0EAY0','Материнська плата ASUS TUF GAMING A520M-PLUS II (90MB17G0-M0EAY0) розроблена для процесорів з роз\'ємом Socket AM4 і побудована на базі чипсета AMD A520. Вона підтримує встановлення чотирьох модулів оперативної пам\'яті DDR4 з максимальною частотою до 4866 МГц і загальним об\'ємом до 128 ГБ. Для підключення відеокарт та інших пристроїв використовується один слот PCI Express 3.0 x16, посилений для додаткової надійності, а також два слоти PCI Express x1. Зберігання даних забезпечується наявністю чотирьох портів SATA Revision 3.0 і одного слота M.2, сумісного з інтерфейсами PCI-E 3.0 x4 і SATA3.'),(9,'MSI Spatium S270 240GB 2.5 SATAIII 3D TLC',3,'MSI',2300.00,2,0,'images/products/MSI_Spatium_S270.jpg','S78-440N070-P83','SSD накопичувач MSI Spatium S270 240 GB - це лінійка 2,5-дюймових SATA SSD для апгрейду ноутбуків, настільних ПК та систем, де потрібен простий перехід з HDD на твердотільний накопичувач без зміни платформи. Серія MSI Spatium S270 працює через інтерфейс SATA III 6 Гбіт/с, сумісна також із SATA II та SATA I, використовує 3D NAND і випускається у версіях 120 ГБ, 240 ГБ, 480 ГБ та 960 ГБ. Для всієї лінійки MSI Spatium S270 заявлена швидкість читання до 500 МБ/с, тоді як швидкість запису залежить від обсягу: до 360 МБ/с у 120 ГБ, до 400 МБ/с у 240 ГБ і до 450 МБ/с у 480 ГБ та 960 ГБ.'),(10,'MSI GeForce RTX3060 12Gb VENTUS 2X OC',1,'MSI',27000.00,7,10,'images/products/MSI_GF_PTX3060.jpg','4719072793814','MSI GeForce RTX 3060 VENTUS 2X 12G OC - представник універсальних відеокарт в лінійці представлених в 2020 році рішень. Вона відмінно підходить для зборки як досить просунутої ігрової, так і робочої системи. В MSI GeForce RTX 3060 VENTUS 2X 12G OC встановлюються графічні чипи NVIDIA Ampere, які отримали великий перелік оптимізацій і поліпшень. Крім цього вони доповнені другим поколінням ядер RT і третім поколінням тензорних ядер. Загальна кількість обчислювальних блоків CUDA в відеокарті становить 3584.'),(11,'MSI SSD G4 M.2 NVME 500GB',3,'MSI',5000.00,8,10,'images/products/MSI_SSD_G4.jpg','S78-440K380-P83','MSI Spatium M450 V1 — це лінійка NVMe SSD початково-середнього рівня для систем, яким потрібен перехід на PCIe 4.0 без переплати за флагманські моделі. Уся серія MSI Spatium M450 V1 виконана у форматі M.2 2280, використовує інтерфейс PCIe Gen4 x4 з NVMe 1.4, контролер Phison E19T і 3D NAND, тому добре підходить для робочих і домашніх ПК, де важлива краща швидкість системи, встановлення ігор і швидке копіювання великих файлів.'),(12,'MSI Pro B550M-P WiFi6E Socket AM4',4,'MSI',5320.00,7,0,'images/products/MSI_Pro_B550MP.png','4711377453547','Материнська плата MSI Pro B550M-P WiFi6E формату Micro-ATX на чипсеті AMD B550 з підтримкою процесорів Ryzen 5000 серії, інтерфейсом PCIe 4.0 M.2 та модулем Wi-Fi 6E.');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `spec_names`
--

DROP TABLE IF EXISTS `spec_names`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `spec_names` (
  `spec_name_id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  PRIMARY KEY (`spec_name_id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `spec_names`
--

LOCK TABLES `spec_names` WRITE;
/*!40000 ALTER TABLE `spec_names` DISABLE KEYS */;
INSERT INTO `spec_names` VALUES (16,'DIMM'),(1,'GPU'),(18,'PCI Express x1'),(17,'PCI Express x16'),(3,'Інтерфейс'),(9,'Базова частота продуктивних ядер, ГГц'),(5,'Базова частота роботи GPU, МГц'),(11,'Загальна кількість ядер'),(20,'Кількість М.2'),(12,'Кількість потоків'),(10,'Максимальна частота продуктивних ядер, ГГц'),(6,'Максимальна частота роботи GPU, МГц'),(26,'Максимальна швидкість запису, МБ/с'),(24,'Максимальна швидкість читання, МБ/с'),(13,'Максимальний обсяг пам\'яті, ГБ'),(14,'Об\'єм кеш-пам\'яті третього рівня, МБ'),(22,'Об\'єм, ГБ'),(2,'Обсяг пам\'яті, ГБ'),(21,'Тип М.2'),(4,'Тип пам\'яті'),(23,'Тип флеш-пам\'яті NAND'),(19,'Форм-фактор'),(15,'Чіпсет'),(7,'Швидкість пам\'яті, Gbps'),(8,'Шина пам\'яті, біт');
/*!40000 ALTER TABLE `spec_names` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `user_id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') NOT NULL DEFAULT 'user',
  `created_at` date NOT NULL,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Адміністратор Дар\'я','admin@complet.ua','$2y$10$zsBkwrDeKYCMDVheL7/H.eHqxAkkOTokxqJwENZn2UJnh2p8.PmF6','admin','2026-09-01'),(2,'Андрій','andrii463@gmail.com','$2y$10$84BzZO71BeNkm81JZsf1NONxPb4gZOy/CjmmdEvdXZY.ngcd0ryDC','user','2026-11-10'),(5,'Сергій','servii01@gmail.com','$2y$10$84BzZO71BeNkm81JZsf1NONxPb4gZOy/CjmmdEvdXZY.ngcd0ryDC','user','2026-12-03'),(6,'Владислава','vladyslava8@gmail.com','$2y$10$84BzZO71BeNkm81JZsf1NONxPb4gZOy/CjmmdEvdXZY.ngcd0ryDC','user','2026-12-04'),(8,'Петро','petro@gmail.com','$2y$12$H4BqgUsHxcV9u52N6RY/WeYQo/bVGYcSrlGYys0PX/U1s9jLm1A6K','user','2026-12-20'),(9,'Антон','anton@gmail.com','$2y$12$DaD63eUMSRlIYcq9ymSAxOMzKtdrgbYExkJlZiyL.DTcElY9G.L6S','user','2026-12-23');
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

-- Dump completed on 2026-12-23  9:44:27
