-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 31, 2023 at 01:22 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.1.17

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `fit3047`
--

-- --------------------------------------------------------

--
-- Table structure for table `aboutpage`
--

CREATE TABLE `aboutpage` (
                             `id` int(11) NOT NULL,
                             `title` varchar(255) NOT NULL,
                             `titlesup` varchar(255) NOT NULL,
                             `intro` varchar(1000) NOT NULL,
                             `number` varchar(255) NOT NULL,
                             `email` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `aboutpage`
--

INSERT INTO `aboutpage` (`id`, `title`, `titlesup`, `intro`, `number`, `email`) VALUES
    (1, 'RestoreMyspirit', 'MYSPIRIT2222', 'Hi, I\'m Steve. Hi, I\'mHi, I\'m Steve. Hi, I\'m Steve. I’m 100% dedicated to help you find your soul purpose, get you on the right life path. My spirit team guide me to give you the answers you need to hear, at your chosen time, in accordance with your highest well and good.  Alt Steve. I’m 100% dedicated to help you find your soul purpose, get you on the right life path. My spirit team guide me to give you the answers you need to hear, at your chosen time, in accordance with your highest well and good.  Alt', '1232132132', 'steve_MySpirit@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
                          `id` int(6) NOT NULL COMMENT 'ID for the staff member',
                          `name` varchar(700) NOT NULL COMMENT 'Name of the staff member',
                          `email` varchar(100) DEFAULT NULL COMMENT 'Staff''s email',
                          `phoneno` varchar(16) DEFAULT NULL COMMENT 'Staff''s phone number',
                          `created` datetime NOT NULL COMMENT 'Date of creation',
                          `modified` datetime NOT NULL COMMENT 'Date of modification',
                          `username` varchar(256) NOT NULL COMMENT 'username for staff account',
                          `password` varchar(256) NOT NULL COMMENT 'password for staff account '
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci COMMENT='Table for Staff Members';

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `phoneno`, `created`, `modified`, `username`, `password`) VALUES
    (1, 'Steve', 'Steve@example.com.au', '12345678910', '2023-04-02 11:18:04', '2023-04-02 11:18:04', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `admins_services`
--

CREATE TABLE `admins_services` (
                                   `id` int(6) NOT NULL COMMENT 'ID',
                                   `admin_id` int(6) NOT NULL COMMENT 'ID for admin',
                                   `service_id` int(11) NOT NULL COMMENT 'ID for service'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
                                `id` int(11) NOT NULL COMMENT 'ID for appointment',
                                `customer_admin` int(11) NOT NULL COMMENT 'admin in customers',
                                `start_time` datetime NOT NULL COMMENT 'starting time of appointment',
                                `end_time` datetime NOT NULL COMMENT 'end time of appointment',
                                `service_id` int(11) NOT NULL COMMENT 'The service type id for service which involved in appointment ',
                                `customer_id` int(50) NOT NULL COMMENT 'ID for customer',
                                `availability_id` int(11) NOT NULL COMMENT 'availability ID',
                                `note` text DEFAULT NULL COMMENT 'Appointment note',
                                `payment` tinyint(1) DEFAULT NULL COMMENT 'Indicator of appointment payment'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci COMMENT='Table of Appointment';

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `customer_admin`, `start_time`, `end_time`, `service_id`, `customer_id`, `availability_id`, `note`, `payment`) VALUES
                                                                                                                                                     (34, 4, '2023-05-01 09:45:00', '2023-05-01 10:30:00', 3, 19, 10, '', 0),
                                                                                                                                                     (36, 4, '2023-05-01 16:30:00', '2023-05-01 17:15:00', 3, 19, 10, '', 0),
                                                                                                                                                     (44, 4, '2023-05-01 13:00:00', '2023-05-01 14:00:00', 2, 38, 10, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `availabilities`
--

CREATE TABLE `availabilities` (
                                  `id` int(11) NOT NULL COMMENT 'id of availability',
                                  `customer_id` int(11) NOT NULL COMMENT 'Admin ID',
                                  `dayOfWeek` int(1) DEFAULT NULL COMMENT 'Day of week(0-6)',
                                  `start_time` datetime NOT NULL COMMENT 'start time of availability',
                                  `end_time` datetime NOT NULL COMMENT 'end time of availability',
                                  `duration` int(11) DEFAULT NULL COMMENT 'duration for appointments within this availability (in minutes)	',
                                  `bufferTime` int(11) DEFAULT NULL COMMENT 'buffer time between appointments within this availability (in minutes)'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `availabilities`
--

INSERT INTO `availabilities` (`id`, `customer_id`, `dayOfWeek`, `start_time`, `end_time`, `duration`, `bufferTime`) VALUES
                                                                                                                        (10, 4, NULL, '2023-05-01 09:00:00', '2023-05-05 17:00:00', NULL, NULL),
                                                                                                                        (19, 5, NULL, '2023-05-01 10:00:00', '2023-05-03 16:30:00', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
                         `id` int(11) NOT NULL COMMENT 'Blog ID',
                         `title` text NOT NULL COMMENT 'Blog Title',
                         `body` text NOT NULL COMMENT 'Blog Content',
                         `published` date NOT NULL COMMENT 'Date blog was published.'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci COMMENT='Table for blogs';

--
-- Dumping data for table `blogs`
--

INSERT INTO `blogs` (`id`, `title`, `body`, `published`) VALUES
                                                             (1, 'The first blog', 'Welcome to my very first blog post! Today, I would like to explore the concept of spiritual healing and its benefits for individuals seeking a more holistic approach to their overall well-being.\r\n\r\nAt its core, spiritual healing involves an understanding that we are not just physical beings, but that we also possess a spiritual component that is essential to our overall health and wellness. Spiritual healing recognizes the interconnectedness of mind, body, and spirit, and seeks to address imbalances and blockages within these aspects of ourselves.\r\n\r\nThere are a number of different techniques and practices that can be used to facilitate spiritual healing. Some individuals may turn to meditation, prayer, or energy healing practices such as Reiki or acupuncture. Others may seek guidance from a spiritual teacher or mentor, or engage in self-reflection and introspection through journaling or other creative outlets.\r\n\r\nOne of the key benefits of spiritual healing is that it can help to address not just physical symptoms of illness or discomfort, but also the underlying emotional and psychological factors that contribute to these issues. By addressing the root causes of these imbalances, individuals can experience a greater sense of peace, clarity, and purpose in their lives.\r\n\r\nAnother important aspect of spiritual healing is its emphasis on cultivating a deeper sense of connection to oneself, to others, and to the universe as a whole. By cultivating a sense of interconnectedness and interdependence, individuals can experience a greater sense of compassion, empathy, and love for all beings, which can help to foster more harmonious relationships and communities.\r\n\r\nOf course, spiritual healing is not a one-size-fits-all solution, and individuals may need to experiment with different techniques and practices to find what works best for them. However, the key is to approach spiritual healing with an open mind and a willingness to explore new possibilities and perspectives.\r\n\r\nIn conclusion, spiritual healing offers a powerful tool for individuals seeking to cultivate greater health, happiness, and fulfillment in their lives. By recognizing the interconnectedness of mind, body, and spirit, and by engaging in practices that support holistic wellness, individuals can experience a greater sense of purpose, meaning, and joy in their lives. I hope this post has been informative and inspiring, and I look forward to exploring more topics related to spiritual healing in the future!', '2023-04-17'),
                                                             (2, 'The second blog', 'Hola to my second blog post! Today, I would like to dive deeper into the topic of mindfulness and its role in promoting mental health and well-being.\r\n\r\nAt its core, mindfulness involves being fully present in the moment and paying attention to our thoughts, feelings, and sensations without judgment or distraction. By cultivating a non-judgmental awareness of our experiences, we can gain greater insight into our thoughts and emotions, and develop a more compassionate and accepting relationship with ourselves.\r\n\r\nResearch has shown that mindfulness can have a number of positive effects on mental health and well-being. For example, mindfulness-based interventions have been found to be effective in reducing symptoms of anxiety, depression, and stress, as well as improving overall mood and quality of life.\r\n\r\nOne of the key benefits of mindfulness is that it can help us to develop a greater sense of self-awareness and self-compassion. By learning to observe our thoughts and emotions without judgment, we can gain greater insight into our inner experiences and develop a more accepting and compassionate relationship with ourselves. This can help to reduce feelings of self-criticism and self-doubt, and promote greater self-confidence and self-esteem.\r\n\r\nIn addition to promoting mental health and well-being, mindfulness can also have a number of physical health benefits. For example, research has shown that mindfulness-based interventions can help to reduce blood pressure, improve immune function, and decrease inflammation in the body.\r\n\r\nOf course, mindfulness is not a panacea, and individuals may need to experiment with different techniques and practices to find what works best for them. However, the key is to approach mindfulness with an open mind and a willingness to cultivate a deeper sense of awareness and acceptance in our lives.\r\n\r\nIn conclusion, mindfulness offers a powerful tool for promoting mental health and well-being, as well as improving physical health outcomes. By cultivating a non-judgmental awareness of our thoughts and emotions, we can gain greater insight into our inner experiences and develop a more compassionate and accepting relationship with ourselves. I hope this post has been informative and inspiring, and I look forward to exploring more topics related to mindfulness in the future!', '2023-04-17'),
                                                             (3, 'The third blog', 'Thou art a wretched sinner, utterly unworthy of God’s love. A fountain of pollution is deep within thy nature, and thou livest as a winter tree; unprofitable, fit only to be hewn down and burned. Steep thy life in prayer, and pray that God sees fit to show mercy on thy corrupted soul.', '2023-04-17');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
                             `id` int(50) NOT NULL COMMENT 'ID for customer',
                             `first_name` varchar(100) NOT NULL COMMENT 'Customer first name',
                             `last_name` varchar(100) NOT NULL COMMENT 'Customer last name',
                             `email` varchar(100) DEFAULT NULL COMMENT 'Customer email',
                             `phone_no` varchar(10) NOT NULL COMMENT 'Customer phone number',
                             `description` text DEFAULT NULL COMMENT 'Customer description ',
                             `username` varchar(50) NOT NULL COMMENT 'Username for customers',
                             `password` varchar(300) NOT NULL COMMENT 'password for customers',
                             `correspondence` tinyint(1) NOT NULL COMMENT '''Whether the user wishes to receive correspondence.',
                             `role` varchar(10) DEFAULT NULL COMMENT 'Define the user role',
                             `nonce` char(128) DEFAULT NULL COMMENT 'For password reset',
                             `nonce_expiry` timestamp NULL DEFAULT NULL COMMENT 'For password reset'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `first_name`, `last_name`, `email`, `phone_no`, `description`, `username`, `password`, `correspondence`, `role`, `nonce`, `nonce_expiry`) VALUES
                                                                                                                                                                             (1, 'Steve', 'the Spiritualist', 'steve@restoremyspirit.com.au', '1234567890', '', 'SteveSuperAdmin', '$2y$10$RsrA2LpcshwTyGFUqkc53OxYtGuOJokVPtuZO6EacL.i8nSTWZLpG', 1, 'superadmin', '', '0000-00-00 00:00:00'),
                                                                                                                                                                             (4, 'Ezra', 'Isma', 'ioefmIO@feoiamf.com', '0931290312', '', 'mFEOFMI@039d309df3', '$2y$10$kUvI3FSbfLVOGe6oAWbbne.f5eaNKLvu5gfu5XHb3nexuM4eJtu0.', 0, 'admin', '', '0000-00-00 00:00:00'),
                                                                                                                                                                             (5, 'leo', 'chang', 'leo@gmail.com', '1234567899', '', 'leochang2001', '$2y$10$LrDpZ93Dy9V2nnv5LJDDY.DmvF4bWyTz30PVMKKjL4NNCO5fUsXfC', 1, 'superadmin', '', '0000-00-00 00:00:00'),
                                                                                                                                                                             (6, 'Rio', 'Chang', 'rio@gmail.com', '0987654321', '', 'riochang217', '$2y$10$DVoWCnKqm2KtTSMUx.D5e.nHm4OK3N6nLEwooqe2tsKzRHkGspxHS', 0, 'superadmin', '', '0000-00-00 00:00:00'),
                                                                                                                                                                             (12, 'Steve', 'SuperAdmin', 'stevesuperadmin@gmail.com', '1234567890', '', 'steve_superAdmin', '$2y$10$svSELyrfnLff9ZpwJ2JBLefgj0snlQQSwkLvwHcfWlDz2157U4E1W', 0, 'superadmin', '', '0000-00-00 00:00:00'),
                                                                                                                                                                             (13, 'Steve', 'Admin', 'steveadmin@gmail.com', '1234567890', '', 'steve_Admin', '$2y$10$Ejd1NNPFBDF0oy2Wn5qbjOHnmq9p.zHjsR3fM928wyg2Gigxrg7Ea', 0, 'admin', '', '0000-00-00 00:00:00'),
                                                                                                                                                                             (15, 'ezraek', 'eioe', 'fee@feoaim.com', '2313123213', '', '3f3fo3mI##33Fe', '$2y$10$BifpfxXlPhsgvJ0x5kfF8OnjFO.gllzgAXWK1ExpH5NPr.AtMKqNq', 1, 'customer', '', '0000-00-00 00:00:00'),
                                                                                                                                                                             (19, 'Customer', 'Test', NULL, '0123456789', NULL, 'customer', 'customer', 0, 'customer', '', '0000-00-00 00:00:00'),
                                                                                                                                                                             (20, 'Admin', 'Test', NULL, '0123445943', NULL, 'admin', 'admin', 0, 'admin', '', '0000-00-00 00:00:00'),
                                                                                                                                                                             (37, 'customer', 'test', '', '3082380400', '', 'testcustomer', '$2y$10$9IYnJNbMaPUmHSINM1PrGObJhRer5VevbnLgUqB6w5KQlZF5MlxPe', 0, 'customer', '', '0000-00-00 00:00:00'),
                                                                                                                                                                             (38, 'customer', 'customer', 'customer@mail.com', '1234567890', '', 'customercustomer', '$2y$10$YA/U88J4UTaYY04/X8pWxOkzzhNMVzVIBrwJVvFangVQ1M1C5SpmO', 0, 'customer', '', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `enquiries`
--

CREATE TABLE `enquiries` (
                             `id` int(11) NOT NULL COMMENT 'enquiry id',
                             `name` varchar(100) NOT NULL COMMENT 'customer name',
                             `question` text NOT NULL COMMENT 'enquiry question',
                             `email` varchar(100) NOT NULL COMMENT 'customer email adress'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='enquiry form';

-- --------------------------------------------------------

--
-- Table structure for table `faqs`
--

CREATE TABLE `faqs` (
                        `id` int(11) NOT NULL COMMENT 'id',
                        `question` text NOT NULL COMMENT 'question',
                        `answer` text NOT NULL COMMENT 'answer'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faqs`
--

INSERT INTO `faqs` (`id`, `question`, `answer`) VALUES
                                                    (1, 'Isn\'t this a scam?', 'No, RestoreMySpirit is not a scam. Steve, the owner of RestoreMySpirit, is a qualified spiritual healer who has been practicing for over 10 years. He has helped many clients through his services and has received positive feedback from them. Spiritual healing is a legitimate alternative therapy that has been used for centuries in many cultures and has been shown to have benefits for mental, emotional, and physical well-being.'),
(2, 'What services does RestoreMySpirit offer?', 'RestoreMySpirit offers a range of spiritual healing services to help clients with their mental, emotional, and physical health. These services include energy healing, chakra balancing, meditation, and more. Steve will work with each client to create a personalized treatment plan based on their individual needs and goals. He also offers remote healing sessions, allowing clients to receive the benefits of spiritual healing from the comfort of their own home or any other location they choose.'),
(3, 'How can spiritual healing benefit me?', 'Spiritual healing can benefit you in many ways, including reducing stress and anxiety, improving your mood, increasing your energy levels, and enhancing your overall sense of well-being. It can also help to alleviate physical symptoms such as pain and improve your immune system. Many clients report feeling more grounded, centered, and connected to their inner selves after receiving spiritual healing.'),
(4, 'What qualifications does Steve, the owner of RestoreMySpirit, have?', 'Steve is a qualified spiritual healer with certifications in energy healing and chakra balancing. He has also completed advanced training in various spiritual healing modalities and has been practicing for over 10 years. In addition, he continues to participate in ongoing education and training to stay up-to-date with the latest research and techniques in the field of spiritual healing.'),
(5, 'Can I receive spiritual healing remotely or do I need to be in person?', 'Yes, you can receive spiritual healing remotely. Steve offers remote healing sessions via phone or video call. This allows you to receive the benefits of spiritual healing from the comfort of your own home or any other location you choose. Remote sessions are just as effective as in-person sessions, as energy is not limited by physical space.'),
(6, 'Is spiritual healing a religious practice?', 'No, spiritual healing is not a religious practice. While it may incorporate aspects of various spiritual traditions, it is not affiliated with any particular religion or belief system. Spiritual healing is a holistic approach to healing that focuses on the mind, body, and spirit, and aims to restore balance and harmony to all aspects of the self.'),
(7, 'How long does a typical spiritual healing session last?', 'A typical spiritual healing session with Steve lasts around one hour. This allows enough time for you to relax, experience the healing techniques used, and fully benefit from the session. However, the length of the session may vary depending on your individual needs and preferences.'),
(8, 'What should I expect during a spiritual healing session?', 'During a spiritual healing session, you can expect to lie down or sit comfortably while Steve uses various techniques to help balance your energy and promote relaxation. These techniques may include energy healing, chakra balancing, guided meditation, or other methods depending on your specific needs. Steve will work with you to create a customized healing plan that addresses your unique concerns and goals.'),
(9, 'Will I feel any physical sensations during a spiritual healing session?', 'It is common to feel a sense of warmth or tingling during a spiritual healing session, but every person\'s experience is unique. Some people may experience emotions or memories coming to the surface, while others may simply feel relaxed and peaceful. Whatever your experience may be, it is important to trust the healing process and allow your body to fully relax and receive the benefits of the session.'),
                                                    (10, 'Is spiritual healing safe?', 'Yes, spiritual healing is generally safe for most people. However, if you have any concerns, you should speak to your healthcare provider before receiving any type of alternative therapy.'),
                                                    (11, 'How many sessions do I need to receive the full benefits of spiritual healing?', 'The number of sessions required to receive the full benefits of spiritual healing can vary depending on the individual and their specific needs. Steve will work with you to create a personalized treatment plan based on your goals.'),
                                                    (12, 'Can spiritual healing help with mental health issues such as anxiety or depression?', 'Yes, spiritual healing can be a helpful complement to traditional therapies for mental health issues. However, it should not be used as a substitute for professional medical advice or treatment.'),
                                                    (13, 'How much does a spiritual healing session cost?', 'The cost of a spiritual healing session with Steve varies depending on the service and duration of the session. Please contact RestoreMySpirit for more information on pricing.'),
                                                    (14, 'Is there any scientific evidence to support the effectiveness of spiritual healing?', 'While there is limited scientific evidence to support the effectiveness of spiritual healing, many people report positive benefits from this type of therapy. It is important to note that spiritual healing should not be used as a substitute for professional medical advice or treatment.');

-- --------------------------------------------------------

--
-- Table structure for table `homepage`
--

CREATE TABLE `homepage` (
                            `id` int(11) NOT NULL,
                            `page_title` varchar(255) NOT NULL,
                            `firstimg` varchar(255) NOT NULL,
                            `firsttext` varchar(255) NOT NULL,
                            `secondimg` varchar(255) NOT NULL,
                            `secondtext` varchar(255) NOT NULL,
                            `servicetitle` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `homepage`
--

INSERT INTO `homepage` (`id`, `page_title`, `firstimg`, `firsttext`, `secondimg`, `secondtext`, `servicetitle`) VALUES
    (1, 'RestoreMySpirit', 'masthead.jpg', 'Welcome, Steve!!!!', 'profile.jpg', 'Meet Steve, our resident psychic!', 'View all services');

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
                         `id` int(11) NOT NULL COMMENT 'id for items',
                         `name` varchar(100) DEFAULT NULL COMMENT 'item names',
                         `price` decimal(18,2) DEFAULT NULL COMMENT 'item price',
                         `imageSrc` varchar(255) DEFAULT NULL COMMENT 'Image of item',
                         `description` text DEFAULT NULL COMMENT 'description of image'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Table of items';

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`id`, `name`, `price`, `imageSrc`, `description`) VALUES
                                                                           (23, 'Lucky stone', 126.89, '/uploads/pexels-dids-2942849.jpg', NULL),
                                                                           (24, 'Lucky stone', 321.99, '/uploads/pexels-noelle-otto-906056.jpg', NULL),
                                                                           (25, 'Lucky stone', 53212.00, '/uploads/pexels-e-pro-1573247.jpg', NULL),
                                                                           (27, 'Lucky stone676767', 99999.00, '/uploads/pexels-pixabay-56030.jpg', NULL),
                                                                           (28, 'Lucky stone', 99819.00, '/uploads/pexels-dids-2942849.jpg', NULL),
                                                                           (29, 'Lucky stone', 998.00, '/uploads/pexels-dids-2942856.jpg', NULL),
                                                                           (30, 'Lucky stone', 112.00, '/uploads/pexels-e-pro-1573240.jpg', NULL),
                                                                           (31, 'Lucky stone', 312.99, '/uploads/pexels-jonny-lew-1121123.jpg', NULL),
                                                                           (32, 'Lucky stone', 12.00, '/uploads/pexels-karolina-grabowska-4040638.jpg', NULL),
                                                                           (33, 'Lucky stone', 32.99, '/uploads/pexels-pixabay-433108.jpg', NULL),
                                                                           (34, 'Lucky stone', 900.00, '/uploads/pexels-pixabay-433108.jpg', NULL),
                                                                           (35, 'Lucky stone', 12.00, '/uploads/pexels-tobias-bjørkli-1632242.jpg', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
                            `id` int(11) NOT NULL COMMENT 'ID for message',
                            `title` text NOT NULL COMMENT 'Title of message',
                            `body` text NOT NULL COMMENT 'Content of message',
                            `sent` datetime NOT NULL COMMENT 'Datetime message was sent',
                            `senderId` int(11) NOT NULL COMMENT 'ID of sender',
                            `recipientId` int(11) NOT NULL COMMENT 'ID of recipient',
                            `unread` tinyint(1) NOT NULL DEFAULT 1 COMMENT 'If the message has been read by the recipient.',
                            `threadnumber` int(11) NOT NULL COMMENT 'Thread Number',
                            `threadid` int(11) NOT NULL COMMENT 'Position within the thread'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `title`, `body`, `sent`, `senderId`, `recipientId`, `unread`, `threadnumber`, `threadid`) VALUES
                                                                                                                            (1, 'Magic', 'It appears I have magic powers. The question is, what are you going to do about it, Steve?', '2023-05-04 14:39:04', 37, 1, 1, 1, 1),
                                                                                                                            (2, 'Re: Magic', 'You have no magic. ', '2023-05-04 14:40:36', 1, 37, 1, 1, 2),
                                                                                                                            (3, 'Re: Magic', 'I have magic powers.', '2023-05-04 14:41:28', 37, 1, 0, 1, 3),
                                                                                                                            (4, 'Re: Magic', 'No, you don\'t.', '2023-05-04 14:42:18', 1, 37, 1, 1, 4),
(5, 'Re: Magic', 'Yes, I do.', '2023-05-04 14:42:40', 37, 1, 1, 1, 5),
(6, 'Outstanding debt', 'You owe us 750 dollars. Those Crystals aren\'t cheap.', '2023-05-04 15:09:43', 12, 15, 1, 2, 1),
                                                                                                                            (7, 'Re: Outstanding debt', 'I will never pay for your crystals. I have already harnessed their power by aligning them with the moon. Soon your time on earth will end. Beware.', '2023-05-04 15:10:06', 15, 12, 1, 2, 2),
                                                                                                                            (8, 'Skills', 'Mad programming skills, defragging my hard drive for thrills.', '2023-05-23 15:12:22', 1, 38, 1, 3, 1),
                                                                                                                            (9, 'Re: Outstanding debt', 'I put on my wizard hat and robe', '2023-05-23 15:35:48', 1, 15, 1, 2, 3);

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
                            `id` int(11) NOT NULL COMMENT 'ID for service types',
                            `name` varchar(100) NOT NULL COMMENT 'name of the service',
                            `cost` decimal(18,2) NOT NULL COMMENT 'cost of the services',
                            `duration` time NOT NULL COMMENT 'duration of a service in format hh:mm:ss',
                            `description` text NOT NULL COMMENT 'description of the service',
                            `image` varchar(255) NOT NULL COMMENT 'image for service'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Table of services';

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `name`, `cost`, `duration`, `description`, `image`) VALUES
                                                                                      (1, 'Spiritual healing', 200.00, '01:30:00', 'Spiritual healing is a systematic and purposeful intervention performed by one or more people to help another person, focused on improving their conditions.', 'assets/img/img1.jpg'),
                                                                                      (2, 'Reiki', 150.00, '01:00:00', 'Reiki is a Japanese form of energy healing, a type of alternative medicine.', 'assets/img/img3.jpg'),
                                                                                      (3, 'Mind Reading', 180.00, '00:45:00', 'Ability to discern the thoughts of others without the normal means of communication, especially by means of a preternatural power. ', 'assets/img/img2.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `aboutpage`
--
ALTER TABLE `aboutpage`
    ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
    ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admins_services`
--
ALTER TABLE `admins_services`
    ADD PRIMARY KEY (`id`),
  ADD KEY `foreignKey1` (`admin_id`),
  ADD KEY `foreignKey2` (`service_id`);

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
    ADD PRIMARY KEY (`id`),
  ADD KEY `service_id` (`service_id`) USING BTREE,
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `availability_id` (`availability_id`),
  ADD KEY `customer_admin_key` (`customer_admin`);

--
-- Indexes for table `availabilities`
--
ALTER TABLE `availabilities`
    ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id_key` (`customer_id`);

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
    ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
    ADD PRIMARY KEY (`id`);

--
-- Indexes for table `enquiries`
--
ALTER TABLE `enquiries`
    ADD PRIMARY KEY (`id`);

--
-- Indexes for table `faqs`
--
ALTER TABLE `faqs`
    ADD PRIMARY KEY (`id`);

--
-- Indexes for table `items`
--
ALTER TABLE `items`
    ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
    ADD PRIMARY KEY (`id`),
  ADD KEY `recipient_fk` (`recipientId`),
  ADD KEY `sender_fk` (`senderId`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
    ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `aboutpage`
--
ALTER TABLE `aboutpage`
    MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
    MODIFY `id` int(6) NOT NULL AUTO_INCREMENT COMMENT 'ID for the staff member', AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `admins_services`
--
ALTER TABLE `admins_services`
    MODIFY `id` int(6) NOT NULL AUTO_INCREMENT COMMENT 'ID';

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
    MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID for appointment', AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `availabilities`
--
ALTER TABLE `availabilities`
    MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'id of availability', AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
    MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'Blog ID', AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
    MODIFY `id` int(50) NOT NULL AUTO_INCREMENT COMMENT 'ID for customer', AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `enquiries`
--
ALTER TABLE `enquiries`
    MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'enquiry id';

--
-- AUTO_INCREMENT for table `faqs`
--
ALTER TABLE `faqs`
    MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'id', AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
    MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'id for items', AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
    MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID for message', AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
    MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'ID for service types', AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admins_services`
--
ALTER TABLE `admins_services`
    ADD CONSTRAINT `foreignKey1` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `foreignKey2` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
    ADD CONSTRAINT `availability_id` FOREIGN KEY (`availability_id`) REFERENCES `availabilities` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `customer_admin_key` FOREIGN KEY (`customer_admin`) REFERENCES `customers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `customer_id` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `service_types_id` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `availabilities`
--
ALTER TABLE `availabilities`
    ADD CONSTRAINT `customer_id_key` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
    ADD CONSTRAINT `recipient_fk` FOREIGN KEY (`recipientId`) REFERENCES `customers` (`id`),
  ADD CONSTRAINT `sender_fk` FOREIGN KEY (`senderId`) REFERENCES `customers` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
