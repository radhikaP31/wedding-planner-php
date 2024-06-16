-- phpMyAdmin SQL Dump
-- version 4.5.1
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1
-- Generation Time: Apr 05, 2018 at 11:20 AM
-- Server version: 10.1.13-MariaDB
-- PHP Version: 5.6.23

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `wedding`
--

-- --------------------------------------------------------

--
-- Table structure for table `city`
--

CREATE TABLE `city` (
  `city_id` int(4) NOT NULL,
  `state_id` int(4) NOT NULL,
  `city_name` varchar(40) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `city`
--

INSERT INTO `city` (`city_id`, `state_id`, `city_name`) VALUES
(1, 1, 'Ahmedabad'),
(2, 1, 'Baroda'),
(3, 1, 'Surat'),
(4, 1, 'Rajkot'),
(5, 1, 'Jamnagar'),
(6, 1, 'Junagadh'),
(7, 2, 'Kolkata'),
(8, 7, 'Hyderabad'),
(9, 7, 'Visakhapatnam'),
(10, 7, 'Vijayawada'),
(11, 10, 'Karol bagh'),
(12, 6, 'Jammu'),
(13, 6, 'Srinagar'),
(14, 10, 'Gurgaon'),
(15, 10, 'New Delhi'),
(16, 5, 'Bhopal'),
(17, 5, 'Indor'),
(18, 5, 'Ujjain'),
(19, 5, 'Ratlam'),
(20, 3, 'Mumbai'),
(21, 3, 'Pune'),
(22, 3, 'Nagpur'),
(23, 3, 'Aurangabad'),
(24, 3, 'Nashik'),
(25, 8, 'Ludhiana'),
(26, 8, 'Amritsar'),
(27, 8, 'Patiala'),
(28, 4, 'Ajmer'),
(29, 4, 'Jaipur'),
(30, 4, 'Jesalmer'),
(31, 4, 'Jodhpur'),
(32, 4, 'Udaipur'),
(33, 9, 'Kanpur'),
(34, 9, 'Lucknow'),
(35, 9, 'Agra'),
(36, 9, 'Varanasi'),
(37, 9, 'Allahabad'),
(38, 9, 'Noida'),
(39, 1, 'valsad');

-- --------------------------------------------------------

--
-- Table structure for table `enquiry`
--

CREATE TABLE `enquiry` (
  `enquiry_id` int(4) NOT NULL,
  `name` varchar(40) DEFAULT NULL,
  `email_id` varchar(40) DEFAULT NULL,
  `phone_no` bigint(20) DEFAULT NULL,
  `enquiry` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `enquiry`
--

INSERT INTO `enquiry` (`enquiry_id`, `name`, `email_id`, `phone_no`, `enquiry`) VALUES
(1, 'divya', 'divya22@gmail.com', 9865321475, 'What is your payment schedule (what do you require for a deposit, when is the full payment due)? Are there any service fees that apply?  '),
(2, 'divya', 'divya22@gmail.com', 9865321475, 'Do you allow us to provide some decorations to fit our color scheme and tastes?  '),
(3, 'nirali', 'nirali@gmail.com', 8989786756, 'Do you have a facility director? If so, will he be there on my wedding day?'),
(4, 'neha', 'neha@yahoo.com', 9878675645, ' Is there a service charge on top of the bill? If so, how much?'),
(5, 'nitu', 'nitu@gmail.com', 9865324010, 'Do you have an onsite coordinator we would be working with? Is this included in your rental fee or is this an additional fee?  '),
(6, 'nita', 'nita@yahoo.com', 9865321475, 'How much to tastings cost and what is the average price of a plated meal? Can you provide me with a menu? Would we be able to make minor changes to any menu item to fit our tastes?  '),
(7, 'Esha', 'esha@gmail.com', 9865321520, 'Do you allow an onsite ceremony? Is there an additional fee for this? Do you have a place for the wedding parties to get ready?\r\n\r\n'),
(8, 'Rahul Gayakvad', 'rahul92@gmail.com', 9865323232, 'Can you outline any costs and fees that would be a part of renting your facility for our wedding reception? What is included in your rental fee? Do you provide chairs, chair covers, decorations, linens, plates/silverware?\r\n'),
(9, 'nikita', 'nikita09@gmail.com', 9687752329, 'for all plan details');

-- --------------------------------------------------------

--
-- Table structure for table `food_detail`
--

CREATE TABLE `food_detail` (
  `user_name` varchar(20) DEFAULT NULL,
  `subfood_name` varchar(40) DEFAULT NULL,
  `no_of_persons` bigint(20) DEFAULT NULL,
  `price` bigint(20) DEFAULT NULL,
  `date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `food_master`
--

CREATE TABLE `food_master` (
  `food_id` int(4) NOT NULL,
  `food_name` varchar(40) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `food_master`
--

INSERT INTO `food_master` (`food_id`, `food_name`) VALUES
(1, 'Gujarati'),
(3, 'Rajsthani'),
(4, 'Punjabi'),
(5, 'Chinees'),
(7, 'South Indian'),
(9, 'Italian'),
(10, 'Maxican'),
(11, 'Chinese');

-- --------------------------------------------------------

--
-- Table structure for table `food_transaction`
--

CREATE TABLE `food_transaction` (
  `foodtrans_id` int(4) NOT NULL,
  `regi_id` int(4) DEFAULT NULL,
  `sess_id` varchar(40) DEFAULT NULL,
  `subfood_id` int(4) DEFAULT NULL,
  `no_of_persons` bigint(20) DEFAULT NULL,
  `price` bigint(20) DEFAULT NULL,
  `date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `food_transaction`
--

INSERT INTO `food_transaction` (`foodtrans_id`, `regi_id`, `sess_id`, `subfood_id`, `no_of_persons`, `price`, `date`) VALUES
(1, 16, '2noenl7gv2f9iootc428k9l3a5', 9, 150, 40500, '2014-06-10'),
(2, 16, '801qn1hhhpupi9ucuas4dkcqq7', 10, 100, 27900, '2014-07-15'),
(4, 13, 'vb8d7hsqa123fde1ma3mcr8370', 9, 200, 54000, '2014-08-10'),
(5, 14, 'vb8d7hsqa123fde1ma3mcr8370', 15, 100, 36900, '2014-07-20'),
(6, 10, 'vb8d7hsqa123fde1ma3mcr8370', 4, 50, 14250, '2014-08-17'),
(7, 18, 'vb8d7hsqa123fde1ma3mcr8370', 16, 65, 18200, '2014-09-20'),
(8, 15, 'aabddgqulnbmofobsqdkcno9d4', 19, 100, 32000, '2014-11-08'),
(9, 17, 'aabddgqulnbmofobsqdkcno9d4', 18, 150, 42000, '2014-09-12'),
(10, 11, 'aabddgqulnbmofobsqdkcno9d4', 15, 10, 3690, '2014-08-15'),
(11, 16, 'aabddgqulnbmofobsqdkcno9d4', 8, 10, 2990, '2014-12-30'),
(12, 14, 'aabddgqulnbmofobsqdkcno9d4', 16, 150, 42000, '2014-10-25'),
(13, 9, 'ojuna7dbgftugb71k3vcpkb2v1', 10, 100, 27900, '2014-08-11'),
(14, 9, 'nm4n0cerlpv8q9j3p72ma404e5', 19, 5, 1600, '2018-04-01'),
(15, 9, '3n13p2tubv32fs681qg9iuugr7', 17, 20, 5400, '2018-04-04'),
(16, 22, '768pqd6mgd1tghhrh6s52hjnu4', 12, 50, 17500, '2018-04-04');

-- --------------------------------------------------------

--
-- Table structure for table `hall_detail`
--

CREATE TABLE `hall_detail` (
  `user_name` varchar(20) DEFAULT NULL,
  `hall_name` varchar(40) DEFAULT NULL,
  `hall_address` varchar(300) DEFAULT NULL,
  `city_name` varchar(40) DEFAULT NULL,
  `state_name` varchar(40) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `charge` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `hall_master`
--

CREATE TABLE `hall_master` (
  `hall_id` int(4) NOT NULL,
  `hall_name` varchar(40) DEFAULT NULL,
  `hall_address` varchar(300) DEFAULT NULL,
  `rooms` int(4) DEFAULT NULL,
  `capacity` bigint(20) DEFAULT NULL,
  `type` varchar(40) DEFAULT NULL,
  `charge` bigint(20) DEFAULT NULL,
  `image` varchar(40) DEFAULT NULL,
  `city_id` int(4) DEFAULT NULL,
  `state_id` int(4) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `hall_master`
--

INSERT INTO `hall_master` (`hall_id`, `hall_name`, `hall_address`, `rooms`, `capacity`, `type`, `charge`, `image`, `city_id`, `state_id`) VALUES
(1, 'Citi Pride Gaden', 'Near Mazar, Pushkar Road, Ajmer Ho', 5, 1500, 'Non A/C', 35000, 'hall2.jpg', 28, 4),
(2, 'MANUHAR SAMAROH STHAL', '7 PIPALI, BIHARIGUNJ, , NEAR RELIANCE FRESH, NASIRABAD ROAD, Ajmer HO', 6, 2000, 'Non A/C', 36000, 'ch6.jpg', 28, 4),
(3, 'Padmini Heritage Resort', 'Hatundi Road, Makhupura, Ajmer ', 5, 2000, 'A/C', 50000, 'ar3.jpg', 28, 4),
(4, 'Sundram Marriage Garden', 'Balaji Nagar, Choursiyawas Road, Vaishali Nagar', 4, 1800, 'A/C', 35000, 'ar4.jpg', 28, 4),
(5, 'Radhakunj Marriage Garden', 'Delwara Road, Chitrakoot Colony, Beawar', 7, 3000, 'A/C', 30000, 'ar1.jpg', 28, 4),
(6, 'Manglam Palace', 'In Front Of Vijay Path, Iskon Road, Muhna Mandi', 5, 2500, 'Non A/C', 48000, 'ch4.jpg', 29, 4),
(7, ' Janki Paradise', 'Vaishali Nagar, Gandhi Marg, Queens Road', 6, 2000, 'Non A/C', 40000, 'hall3.jpg', 29, 4),
(8, ' Ram Niwas Palace', 'Durgapur, Railway Station (Shopping Center), Dalda Factory Road, Durgapura, Near Shyam Medical', 6, 3500, 'Non A/C', 60000, 'ch2.jpg', 29, 4),
(9, '  Bageechi Party Lawan', 'S L Marg, Lotus Street, Durgapur, Near Jaipur Dairy', 5, 2500, 'Non A/C', 50000, 'image4.jpg', 29, 4),
(10, '   Kanchan Deep Vivah Sthal', 'Kanta Chauraha, Jhotwara Marg, Kata Chora, Near M K Departmental Store', 6, 3000, 'Non A/C', 35000, 'ar2.jpg', 29, 4),
(11, 'Suhana Garden Marrige Hall', 'Murlipura R N - 1, No 7 Muralipura Road, Vki Area, Near Navin Stationary', 5, 3500, 'A/C', 60000, 'hall2.jpg', 29, 4),
(12, 'Shivam Garden', 'Jacob Road, Civil Line, Civil Lines, Near Hari Mahal Palace', 7, 4000, 'A/C', 100000, 'hall3.jpg', 29, 4),
(13, 'Shree Ram Marriage Garden', 'Tulsi Nagar, Shiv Nagar, Near Giriraj Kirana Store', 6, 3500, 'Non A/C', 50000, 'mandop.JPG', 29, 4),
(14, '   Ratan Marriage Garden', 'Road No 1, Murlipura, Kedia Palace Road, Near Shree Ram Krupa News Pepar', 7, 4000, 'Non A/C', 65000, 'hall3.jpg', 29, 4),
(15, ' Jan Udyogi Bhawan Santhan', 'Police Academy,Shastri Nagar', 5, 2500, 'A/C', 65000, 'hall3.jpg', 29, 4),
(16, '  Gorbandh Palace Hotel', 'Gorbandh Palace, Jaisalmer 1, Tourist Complex, Sam Road', 6, 3500, 'A/C', 40000, 'hall2.jpg', 30, 4),
(17, 'Narayan Niwas Palace Hotel', 'Narayan Niwas Palace \r\nMalka Pol\r\n', 5, 3000, 'A/C', 40000, 'image4.jpg', 30, 4),
(18, 'Jawahar Niwas Palace Hotel', 'Jawahar Niwas Palace\r\nNo.1, Bada Bagh Road\r\n', 5, 3500, 'A/C', 45000, 'hall3.jpg', 30, 4),
(19, 'The Royal Courts Hotel', 'The Royal Courts\r\nNew Civil Airport Road\r\n', 6, 3000, 'A/C', 50000, 'image7.JPG', 30, 4),
(20, 'Hotel Ranga Mahal', '5, hotel complex, Sam Road, \r\nPost Box No. 50\r\n', 5, 4000, 'Non A/C', 45000, 'image5.jpg', 30, 4),
(21, 'Anand Bhawan', 'Anand Bhawan, Opposite Filter House, Chopasni Road, Chopasni Road', 4, 3000, 'A/C', 45000, 'image6.jpg', 31, 4),
(22, 'Kasturi Orchid', 'Pal By Pass Road, Near DPS Circle, Pal Road', 6, 3500, 'Non A/C', 42000, 'image4.jpg', 31, 4),
(23, 'Parshva Paradise Marriage Garden', 'B-1, 33-34, Heavy IndustrialArea, Near Krishna Maruti Showroom', 4, 2500, 'A/C', 35000, 'hall3.jpg', 31, 4),
(24, 'Hotel Ratanada Polo Palace', 'Central School Road, Residency Road, Opposite Sardar Club,Near Polo Ground, Panch Batti Choraha, Ratanada Jodhpur', 6, 3700, 'A/C', 55000, 'mandop.JPG', 31, 4),
(25, 'Dau Ri Dhani', '1, Extn. Kamla Nehru Nagar, Kamla Nehru Nagar', 6, 4500, 'Non A/C', 60000, 'hall3.jpg', 31, 4),
(26, 'Raghukul Heritage Home', 'Behind Bhati Circle, Opposite Vishnoi Dharamshala,Near Shiv Mandir, Near Mangal Tower, Shiv Road, Ratanada Jodhpur', 8, 4200, 'Non A/C', 50000, 'hall2.jpg', 31, 4),
(27, 'Ajanta Vatika', 'F-2, Ajanta Hotel St, Udaipur HO', 3, 3800, 'A/C', 46000, 'image4.jpg', 32, 4),
(28, 'Udai Kothi', 'O/S Chand Pole, Hanuman Ghat Marg, On Pichola Lake', 4, 2600, 'Non A/C', 40000, 'image6.jpg', 32, 4),
(29, 'Shiv Niwas Palace', 'City Palace Complex, Udaipur', 6, 3700, 'Non A/C', 35000, 'image7.JPG', 32, 4),
(30, 'The Lalit Laxmi Vilas Palace', 'Fateh Sagar Lake, Udaipur', 3, 2900, 'A/C', 55000, 'mandop.JPG', 32, 4),
(31, 'Hilltop Hotel Palace', '5, Ambavgarh, Fatehsagar, Udaipur', 4, 3600, 'A/C', 54000, 'image4.jpg', 32, 4),
(32, 'Frozen Apple Events', 'Rkay Mall, Madhuban, Udaipur', 3, 3200, 'A/C', 44000, 'image6.jpg', 32, 4),
(33, 'The Leela Palace', 'Lake Pichola, Udaipur', 4, 3800, 'Non A/C', 45000, 'image5.jpg', 32, 4),
(34, 'Asha Bhawan', 'Block B, Lane-2, Roop Nagar Enclave', 2, 3500, 'Non A/C', 36000, 'hall2.jpg', 12, 6),
(35, 'Baby Caterers', '188,ShoppingComplex,Rehari Colony', 3, 2800, 'A/C', 40000, 'hall3.jpg', 12, 6),
(36, 'Ashirwad Vatika', 'Opp. Toph Sherkhania Bridge', 3, 3000, 'Non A/C', 35000, 'image7.JPG', 12, 6),
(37, 'Brahmin Sabha', 'Prade Ground,Jammu', 3, 3700, 'Non A/C', 38000, 'image4.jpg', 12, 6),
(38, 'Eden Garden', 'AG Office Road, Akhnoor Road', 3, 3000, 'A/C', 41000, 'image6.jpg', 12, 6),
(39, 'Four Seasons Banquet Hall', 'Chashmashahi, Post Box No 221, G P O, Srinagar Gpo', 5, 4000, 'Non A/C', 36000, 'image5.jpg', 13, 6),
(40, ' Milchaar', '11, Maulana Azad Link Road', 4, 3200, 'Non A/C', 35000, 'image4.jpg', 13, 6),
(41, 'Tagore Hall', 'Wazir Bagh, Gogji Bagh, Gogji Bagh', 3, 3000, 'A/C', 45000, 'hall2.jpg', 13, 6),
(42, 'Madhur Milan Banquet', '29, Rail Head Comp, Jammu Kashmir', 4, 4000, 'Non A/C', 25000, 'image7.JPG', 13, 6),
(43, 'Mangal Dham', 'Near Netaji Bhawan Metro Station,\r\nBhowanipore', 3, 3000, 'Non A/C', 35000, 'image6.jpg', 7, 2),
(44, 'Aaayojan Banquet Hall ', '2nd Cross Road, DD Block, Bidhan Nagar,\r\nSalt Lake City', 2, 1500, 'A/C', 35000, 'image4.jpg', 7, 2),
(45, 'Maple Court Banquet ', 'Opposite Birla High School,Shakespeare Sarani', 4, 2000, 'Non A/C', 28000, 'hall2.jpg', 7, 2),
(46, 'Neelmahal Banquet ', 'Near Stadium and Survey Park Thana,Santoshpur', 3, 3600, 'Non A/C', 43000, 'hall3.jpg', 7, 2),
(47, 'Jamuna Banquets ', 'Near Hotel Shams International,Machuabazar', 3, 1500, 'Non A/C', 46000, 'image4.jpg', 7, 2),
(48, 'Haldiram Banquet ', 'Opposite to Birla Mandir,Ballygunge,', 3, 3200, 'A/C', 30000, 'image7.JPG', 7, 2),
(49, 'Noma Kalyanavedika', 'Noma Kalyana Vedika, Near Nfc Bridge, Mallapur, Nacharam,Hyderabad', 6, 1500, 'A/C', 50000, 'hall3.jpg', 8, 7),
(50, ' The Park', '22, Raj Bhawan Road, \r\nHyderabad', 3, 2000, 'Non A/C', 36000, 'hall2.jpg', 8, 7),
(51, 'Marriott Hotel and Convention Centre', 'Tank Bund Road, Opposite Hussain Sagar Lake', 5, 3500, 'A/C', 65000, 'image7.JPG', 8, 7),
(52, 'Classic and dreamland gardens', '152, balamrai, sapperlines,near paradise, secunderabad', 4, 3000, 'Non A/C', 45000, 'image6.jpg', 8, 7),
(53, 'Sama Yadi Reddy Gardens', 'RCI Road Jillelaguda,Sarror Nagar Mdl.,R.R.Dist Opp.Road KarmanghatHanuman Temple, Hyderabad', 4, 2000, 'Non A/C', 35000, 'image5.jpg', 8, 7),
(54, 'Hitex', 'Hitex Rd, Izzat Nagar, Kothaguda, Hyderabad', 3, 1500, 'A/C', 40000, 'image4.jpg', 8, 7),
(55, 'ITC Kakatiya', '6-3-1187, Begumpet,Hyderabad', 3, 2500, 'A/C', 50000, 'mandop.JPG', 8, 7),
(56, ' Swarna Vedika', 'Opp Old Bus Stand M G Rd', 3, 2000, 'Non A/C', 36000, 'image4.jpg', 10, 7),
(57, 'I V Palace', 'C V R Cmplx Prakasam Rd', 2, 1500, 'Non A/C', 38000, 'image7.JPG', 10, 7),
(58, 'Film Chamber Hall', 'Andhra Ratna Rd 26-2-21 Gandhi Ngr', 5, 3000, 'Non A/C', 45000, 'hall3.jpg', 10, 7),
(59, ' Kameswari Kalyana Madapam', '31-32-40, Dabagardens, Near Jyothi Theatre Dolphin Area, Daba Gardens, 104 Area Visakhapatnam', 3, 2000, 'A/C', 42000, 'image7.JPG', 9, 7),
(60, 'vudacolony community hall', 'Vuda Layout, Madhavadhara\r\nVisakhapatnam\r\n', 2, 2000, 'Non A/C', 36000, 'image6.jpg', 9, 7),
(61, ' Aruna Kalyana Mandapam Lodge', '7-156, Parahaladapuram, Simhachalam Road\r\nSimhachalam Rd, Prahaladapuram, Simhachalam\r\n', 2, 2600, 'A/C', 45000, 'image4.jpg', 9, 7),
(62, 'Aahvanam Function Hall', 'Nad X Road, Visakhapatnam', 2, 2000, 'Non A/C', 35000, 'image7.JPG', 9, 7),
(63, ' Brindaavanamm', 'M.V.P. Colony, Visakhapatnam', 3, 1500, 'Non A/C', 38000, 'image5.jpg', 9, 7),
(64, 'Grace Function Halls', 'C.B.M. Compound, Visakhapatnam', 2, 2000, 'Non A/C', 42000, 'image6.jpg', 9, 7),
(65, 'Sveda ', 'Sagar Tech Plaza Complex Andheri Kurla Road', 2, 1500, 'A/C', 40000, 'mandop.JPG', 20, 3),
(66, 'Golden Leaf Banquet ', 'Link House Building, 5th Floor', 3, 1200, 'A/C', 30000, 'image6.jpg', 20, 3),
(67, 'Mauli Hall', 'Citi Mall, MIDC ', 3, 1800, 'Non A/C', 35000, 'image7.JPG', 20, 3),
(68, ' Poushmaal', '17, Mayfair, Oberoi Complex', 3, 1600, 'A/C', 36000, 'image4.jpg', 20, 3),
(69, 'Shubhamangal Hall ', 'Everest Shopping Centre ', 2, 2500, 'Non A/C', 45000, 'hall3.jpg', 20, 3),
(70, 'Hotel Highway Inn ', 'Vishal Hall, Andheri Kurla Road  ', 3, 1500, 'A/C', 36000, 'hall2.jpg', 20, 3),
(71, 'Sunville ', 'No9, Dr.Annie Besant Road\r\n', 2, 2000, 'Non A/C', 40000, 'mandop.JPG', 20, 3),
(72, 'Agrasen Bhavan ', 'Agrasen Chowk, C A Road\r\nGandhi Baug, Nagpur\r\n', 3, 3000, 'Non A/C', 38000, 'image7.JPG', 22, 3),
(73, ' Amrut Bhavan', 'Ambazari, road, Dharampeth', 3, 2000, 'A/C', 45000, 'image4.jpg', 22, 3),
(74, ' Asha Mangal Karyalaya', 'Khare Town ,Dharampeth', 2, 2500, 'Non A/C', 28000, 'image4.jpg', 22, 3),
(75, 'Bhagwati Lawn', 'Trimurti Nagar,\r\nNagpur \r\n', 3, 3000, 'Non A/C', 45000, 'image7.JPG', 22, 3),
(76, 'Chaitanya Sabhagruha', 'Surendra Nagar,\r\nNagpur\r\n', 3, 2000, 'A/C', 40000, 'hall3.jpg', 22, 3),
(77, ' Chandramani Bhavan', 'Hindustan Colony Wardha Road', 2, 2000, 'Non A/C', 42000, 'hall2.jpg', 22, 3),
(78, 'Daffodil Banquet', 'Sadar, Nagpur', 3, 1800, 'A/C', 39000, 'image7.JPG', 22, 3),
(79, 'Jai Durga Mangal Karyalaya', 'Nandanvan Main Road,', 2, 1000, 'Non A/C', 26000, 'image4.jpg', 22, 3),
(80, 'Joshi Mangal Karyalaya ', 'Laxmi Bhavan Square Dharampeth', 3, 1600, 'Non A/C', 38000, 'image6.jpg', 22, 3),
(81, 'Vrindavan Lawns ', 'Vrindavan Lawns, Near Navsaha Ganpati Anand Valli, Gangapur Road, Gangapur Road', 3, 2100, 'Non A/C', 35000, 'image4.jpg', 24, 3),
(82, 'Shubheccha Lawns', 'Near Hotel Rana Dindori Road, Masrool, Panchavati', 2, 2400, 'Non A/C', 38000, 'image6.jpg', 24, 3),
(83, 'Icchamani Lawns', 'Near Upnagar Bus Stop, Nashik Road', 5, 2000, 'Non A/C', 40000, 'mandop.JPG', 24, 3),
(84, ' Shree Satyam Marriage hall', 'JAI Plaza Vyapari Sankool, Opposite SAI Palace, Ambad Police Station Road, Cidco', 3, 2500, 'Non A/C', 41000, 'image7.JPG', 24, 3),
(85, 'Mangal Karyalay', 'Santha Nagar Near Ganapathi Mandir, Old Agra Road', 3, 2600, 'A/C', 50000, 'image4.jpg', 24, 3),
(86, 'Indraprastha Multipurpose Hall', '106 A/2 A/12, Opp Chattushringi Temple, Senapati Bapat RD, Chaturshringi', 4, 3200, 'Non A/C', 42000, 'hall3.jpg', 21, 3),
(87, 'Raskar Palace', '645, Raskar Campus, Bibwewadi Main Road, Bibvewadi', 3, 3000, 'Non A/C', 43000, 'image4.jpg', 21, 3),
(88, 'Rajyog Halls', '11 B Wakadewadi, Near WakadewadiPetrol Pump, Shivaji Nagar', 2, 2000, 'A/C', 35000, 'hall2.jpg', 21, 3),
(89, 'Zaika Garden', '77/2/A Zaika Garden, NR Chandani Chowk, NR VED Vihar ,Shinde Nagar, Paud Road', 3, 1500, 'Non A/C', 40000, 'image7.JPG', 21, 3),
(90, 'Dhanshree Lawns', 'Kunjirwadi , TAL - Haveli, Near Swami Samarth Mandir, Pune Solapur Road, Kunjirwadi', 4, 3200, 'A/C', 65000, 'image7.JPG', 21, 3),
(91, 'Harshal Hall', '153 Kasat Chemical Compund, Opp MC Donalds, Karve RD, Kothrud', 3, 3200, 'Non A/C', 40000, 'mandop.JPG', 21, 3),
(92, 'Rohi Villa Palace', 'Rohi Villa Palace, Lane No 7 North Main Road, Koregaon Park', 3, 1500, 'A/C', 43000, 'image4.jpg', 23, 3),
(93, 'Utsav Sabhagruh', 'Plot No 18 Survey No 89/90, Opp Wanas Near Sahyadri Corner Lokmanya Colony, Paud RD, Kothrud', 3, 2000, 'A/C', 44000, 'image7.JPG', 23, 3),
(94, 'Moonlight Celebrations Garden', 'Halalpura Lalghati, Opposite City Walk Mall, Bairagarh Road, Lalghati', 2, 1500, 'Non A/C', 45000, 'image7.JPG', 16, 5),
(95, 'Vrindavan Garden', 'Hotel Hoshangabad Road, Hoshangabad Road', 6, 300, 'Non A/C', 30000, 'image4.jpg', 16, 5),
(96, ' Akansha Marriage Garden', 'Near Patel Nagar, Raisen Road', 4, 500, 'Non A/C', 50000, 'hall3.jpg', 16, 5),
(97, 'Fida Shadi Hall', 'In Front Of Cyber Cafe, In Front Of Cyber Cafe Tolwadi Masjid Road, Tolwali Masjid Road, Sultania Road', 3, 3000, 'A/C', 40000, 'mandop.JPG', 16, 5),
(98, 'Lakeview Marriage Garden', 'Plot No 319, Near Rajiv Gandhi Circle, Boat Club Road, Ring Road', 4, 1000, 'A/C', 10000, 'image7.JPG', 17, 5),
(99, 'Shri Madan Mahal', 'Prime City, Near ITI, Oppopsite Electronic Complex, M R 9 Road, Khatipura Road, Sukhliya', 5, 400, 'Non A/C', 10000, 'image6.jpg', 17, 5),
(100, 'Omni Banquet Hall', 'C/O Hotel Omin Palace, 16 C, Geeta Bhavan Square, Ratlam Kothi Main Road, Indore Gpo', 2, 100, 'A/C', 25000, 'hall3.jpg', 17, 5),
(101, 'Imperial Hall', 'C/O, South Avenue Hotel, Near HDFC Bank, Near Jaal Auditorium, South Tukoganj', 5, 500, 'A/C', 25000, 'hall2.jpg', 17, 5),
(102, 'Rajwada Banquet Hall', 'Kasturbagram, Tejaji Nagar, Next To BSNL Telephone Exchange, Morad Machal Road, Khandwa Road', 3, 3000, 'Non A/C', 30000, 'image4.jpg', 17, 5),
(103, 'Narsinha Vatika ', 'Ratlam Ho, Ratlam', 3, 300, 'Non A/C', 20000, 'image7.JPG', 19, 5),
(104, 'Sumangal Garden', 'Kasturba Nagar Main Road', 4, 800, 'Non A/C', 50000, 'hall2.jpg', 19, 5),
(105, 'Rangoli Marriage Garden', 'Geeta Mandir Rd, Gulmohar Colony, Samta Nagar \r\n', 2, 2000, 'A/C', 30000, 'image4.jpg', 19, 5),
(106, 'Surana Palace Hotel', '23, Dashera Maidan, Gdc Road, Ujjain HO', 3, 2200, 'Non A/C', 30000, 'image4.jpg', 18, 5),
(107, 'Sagar Banquet Hall', 'C/O Hotel Raj Palace, Near Patidar Hospital, Freeganj Ujjain', 2, 2500, 'Non A/C', 36000, 'image4.jpg', 18, 5),
(108, 'Kurukshetra Banquet', 'C/O, Hotel Vikramaditya, HariphatakRing Road, Indore Road, Nanakheda', 3, 2100, 'A/C', 43000, 'image7.JPG', 18, 5),
(109, ' Hotel Grand Tower', '1, Near Clock Tower, Vikram Marg, Freeganj Ujjain', 4, 2400, 'A/C', 68000, 'hall3.jpg', 18, 5),
(110, 'Karan Farms', 'Patiala Rajpura Bypass, Rajpura', 4, 800, 'A/C', 43000, 'image6.jpg', 27, 8),
(111, '  Amar Banquet', 'Sirhind Road, Patiyala', 3, 3200, 'A/C', 30000, 'image5.jpg', 27, 8),
(112, '  Mehfil Resorts', 'Mukat School,Rajpura-Patiala By Pass,  Nr Rly ', 2, 2000, 'A/C', 29000, 'image4.jpg', 27, 8),
(113, 'Downtownsuites', '32, Khurana jwellery house, The mall, Amritsar', 3, 2100, 'Non A/C', 32000, 'image4.jpg', 26, 8),
(114, 'Hotel Haweli', 'New Cantt, Opp Army House, Wagha Border Road, Amritsar Gpo', 4, 2200, 'A/C', 36000, 'image4.jpg', 26, 8),
(115, 'B R Resorts', 'Wagha Border Road, Near Gateway Of India, Chheharta Bye Pass', 3, 2100, 'Non A/C', 45000, 'image7.JPG', 26, 8),
(116, 'Kanwar Farms', 'Opp I T B P, G T Road, Amritsar Gpo, Amritsar ', 4, 2300, 'A/C', 38000, 'hall2.jpg', 26, 8),
(117, 'Bobby  Marriage Palace', 'Samrala Chowk Road, Ganda Nala, Dharampura, Ludhiana, Punjab', 3, 1200, 'Non A/C', 32000, 'hall3.jpg', 25, 8),
(118, ' Channa Marriage Hall ', 'Vardhman Sabzi Mandi, Karma Hospital, Vardhman Road, Ludhiana, Punjab', 2, 1300, 'Non A/C', 33000, 'image4.jpg', 25, 8),
(119, 'Ganga Ram Aggarwal Dharamshala ', 'Chaura Bazar, S.D Girls sen sec school, Gokul Road, Ludhiana, Punjab', 3, 2600, 'A/C', 55000, 'image6.jpg', 25, 8),
(120, 'Gardenia Marriage Hall', 'Model Town, Near Money Gram Courier, Bharat Nagar, Ludhiana, Punjab', 4, 2500, 'A/C', 75000, 'hall3.jpg', 25, 8),
(121, '  Janj Ghar ', 'Main Road, Shadi Ghar, Janak Puri, Ludhiana, Punjab', 4, 2500, 'Non A/C', 46000, 'hall2.jpg', 25, 8),
(122, 'Shakuntala Marriage Home', 'Ater Road Sabji Mandi, Jaitpur Kala, Tehsil-Bah, District-Agra, Jaitpur', 3, 900, 'A/C', 35000, 'image4.jpg', 35, 9),
(123, 'Panjabi Sabha Seva Sadan', '1/91, Near GIC Field Pachkuiya Agra, Agra Ho', 3, 2700, 'Non A/C', 46000, 'image7.JPG', 35, 9),
(124, 'Shanti Vatika', 'Maruti Estate, 100 Ft Road, Albatiya Road, Agra Ho', 3, 2200, 'A/C', 38000, 'image6.jpg', 35, 9),
(125, 'Shyam Vatika', '60 Weast Arjun Nagar, Near Airforce Main Gate, Shah Ganj', 4, 2600, 'A/C', 45000, 'image4.jpg', 35, 9),
(126, 'Vasnawi vatika', 'H.no36/34 k, Near kokil temple, Kamal vihar colony Deori road Agra ', 4, 1500, 'Non A/C', 44000, 'hall2.jpg', 35, 9),
(127, 'Annapurna marrige hall', '234/2, rambagh, Near yamuna tranc coloney, Highway, Yamuna Kinara', 3, 1800, 'Non A/C', 39000, 'image7.JPG', 35, 9),
(128, 'Feast Marriage Hall ', 'Civil Lines, Allahabad ', 4, 2100, 'A/C', 43000, 'image4.jpg', 37, 9),
(129, 'Indian Banquet Hall ', '388, Chak Raghunath, Naini, Allahabad ', 4, 2500, 'Non A/C', 36000, 'image6.jpg', 37, 9),
(130, 'Marrage House ', 'Shree Ram Market 68, Bahadurganj', 2, 700, 'A/C', 22000, 'image4.jpg', 37, 9),
(131, 'Palki Marriage Hall ', '134b - 1, Noorullah Road, Allahabad ', 3, 2100, 'Non A/C', 44000, 'image7.JPG', 37, 9),
(132, 'Presidency Hotel ', '19 - D, Sarojini Naidu Mg, Civil Lines, Allahabad ', 4, 2100, 'A/C', 38000, 'image5.jpg', 37, 9),
(133, 'Sudha Vatika ', '31, Nh - 02, Nr Dhoonanganj Police Stn, Dhoonan Ganj', 4, 1800, 'Non A/C', 40000, 'image7.JPG', 37, 9),
(134, 'Suhagan Palace ', '248/9, Bhawapur, Near Kali Temple', 3, 1300, 'Non A/C', 43000, 'hall3.jpg', 37, 9),
(135, ' Sidhi Vinayak Palace', '122/626, Near PNB, Near Kali Mathiya Chauraha, Shastri Nagar', 3, 700, 'A/C', 36000, 'hall2.jpg', 33, 9),
(136, 'Gopal Banquet Hall', 'Blk-B, Govind Nagar, Kanpur ', 3, 3000, 'A/C', 90000, 'mandop.JPG', 33, 9),
(137, 'Garden Lodge', '37/19-A, Opp Reserve Bank Of India, Kanpur', 4, 2500, 'Non A/C', 75000, 'hall3.jpg', 33, 9),
(138, 'Shri Balaji Marriage House', 'G T Road, Chaubepur', 3, 2100, 'Non A/C', 36000, 'image4.jpg', 33, 9),
(139, 'Ghunghat marrige lawn', '127/3-2a, Near bank of India, Lal Banglow road, Kanpur', 3, 2200, 'Non A/C', 43000, 'image7.JPG', 33, 9),
(140, 'Pitambara Palace', '1/171, Vikas Nagar, Near Lohiya Chauraha, Kursi Road, Lucknow ', 3, 2000, 'Non A/C', 35000, 'image4.jpg', 34, 9),
(141, 'Gold Marriage Lawn', 'A Block, Near Rani Laxmi Bai Hospital, Alambagh Road, Rajaji Puram', 4, 2600, 'Non A/C', 22000, 'image6.jpg', 34, 9),
(142, 'Tulsi Ganga Mandap', '959-B Sec A, Mahangar, Mahanagar, Lucknow ', 5, 1300, 'A/C', 44000, 'image5.jpg', 34, 9),
(143, 'Shivam Inn', '2/282,Virat Khand, Near Sahara Hospital  Haniman Crossing, Gomti Nagar', 4, 800, 'A/C', 32000, 'image6.jpg', 34, 9),
(144, 'Dreamz Planner', '56, South City, Opposite Shaheed Path, RAI Bareli Road, RAI Bareli Rd', 4, 1400, 'Non A/C', 30000, 'image7.JPG', 34, 9),
(145, ' Threes Pyramid', 'N 97, Near Axis Bank ATM,Behind Fortis Hospital, Noida', 4, 1500, 'A/C', 36000, 'image6.jpg', 38, 9),
(146, 'Batra Banquet ', 'Indira Tower, Second Floor, Durgakund Road, Lanka', 3, 2000, 'A/C', 25000, 'image4.jpg', 36, 9),
(147, 'Amar Banquets ', 'C 27/143 - 1, Ramkatora Rd, Ramkatota, Varanasi ', 3, 800, 'Non A/C', 26000, 'image6.jpg', 36, 9),
(148, 'Balaji Upwan ', 'Nr Raghunath Ngr, 1st Petrol Pump, Mahmoorganj, Varanasi ', 2, 500, 'A/C', 25000, 'image5.jpg', 36, 9),
(149, 'Green Land ', 'Dig Clny, Varanasi H O, Varanasi ', 3, 900, 'Non A/C', 29000, 'image4.jpg', 36, 9),
(150, 'Mahavira Band', 'More Bhim Nagar Road', 3, 800, 'A/C', 36000, 'image7.JPG', 14, 10),
(151, 'Ryans Garden', 'Plot No-12/12,\r\nNear-Fun Food Village\r\n', 4, 1500, 'Non A/C', 38000, 'hall3.jpg', 14, 10),
(152, 'Krishna Mangalam Garden', 'Sector 13\r\nAtul Kataria Marg\r\n', 3, 700, 'Non A/C', 37000, 'image4.jpg', 14, 10),
(153, 'Utsav Greens Banquet', 'Atul Kataria Chowk\r\nSector 5\r\n', 4, 800, 'A/C', 39000, 'image6.jpg', 14, 10),
(154, 'Hotel Royal Highness', 'Lal Darwaza ,Nr Rupali Cinema', 3, 1500, 'Non A/C', 28000, 'image4.jpg', 1, 1),
(155, 'Shubham Hall', 'Astodia Road, Astodia, In Between Astodia Chakla And Darwaja', 4, 1200, 'Non A/C', 39000, 'image6.jpg', 1, 1),
(156, '  Gandhi Hall', 'Bage Firdosh Complex, Near Iqra Hospital, Juhapura, Sarkhej Road', 3, 2600, 'Non A/C', 50000, 'image7.JPG', 1, 1),
(157, ' Ratilal Patel Hall', 'Shop 22, Radhapur Bus Stop, Bhairavnath Road, Kankaria, ManiNagar', 4, 600, 'A/C', 38000, 'image7.JPG', 1, 1),
(158, 'Swagat Party Plot', 'Ahmedabad-Gandhinagar Highway,Koba', 3, 1200, 'Non A/C', 36000, 'image6.jpg', 1, 1),
(159, 'Tirupati Hall', 'Vishwakunj Char Rasta Naryan Nagar Road,Paldi, Ahmedabad', 3, 1200, 'A/C', 36000, 'image5.jpg', 1, 1),
(160, 'Atithi Dinning Hall', 'Mohini Tower,Opp Sardha Petrol Pump, Judges Bunglow Road', 3, 500, 'Non A/C', 38000, 'image4.jpg', 1, 1),
(161, '   Ramaba Prashang Hall', 'Ramesh Corporation, Next To Electronics Show Room, Near Paldi Cross Road', 4, 2100, 'A/C', 48000, 'image7.JPG', 1, 1),
(162, ' Asopalav Party Plot', '\r\nShyamal Char Rasta,100 Feet Ring Road,Satellite,Opp Petrol Pump,Near Kautilye Flat', 3, 300, 'Non A/C', 30000, 'hall2.jpg', 1, 1),
(163, 'Tulsi Party Plot', 'Behind Rashmi Flats, Near Godavari Tenament, Ahmedabad-380007', 4, 400, 'Non A/C', 40000, 'image4.jpg', 1, 1),
(164, ' Dandhav Brahmbhatt Mandal', '53/54,Azad Society,NearSahjanand College, Ambavadi', 3, 1500, 'A/C', 38000, 'image4.jpg', 1, 1),
(165, ' Revival Lords Inn', 'Kala Ghoda Chowk, UniversityRoad, Sayajigunj,Nr Sayaji Gardens', 5, 1500, 'A/C', 50000, 'hall3.jpg', 2, 1),
(166, 'Riddhi Siddhi Hall', 'Amantran, Opp Chhani Jakat Naka, B/H Keya Motors', 3, 2000, 'Non A/C', 39000, 'hall2.jpg', 2, 1),
(167, 'Gangotri Party Plot  Marriage Hall', 'Sama Savli Road,Opp Urmi School', 3, 1600, 'A/C', 45000, 'image4.jpg', 2, 1),
(168, 'Hotel Express Residency', 'Express Hotel Bldg R C Dutt Road Alkapuri Vadodara', 2, 1200, 'A/C', 33000, 'image7.JPG', 2, 1),
(169, 'Ahir Suvrankar Mandal', 'Jubelibaug Suverna Bhavan Building,Hujarat Paga Road, Vadodara', 3, 1500, 'Non A/C', 38000, 'image6.jpg', 2, 1),
(170, 'Satyam Shivam Sunderam Ac Hall', 'Shop No Ag - 2, Block A, Rbg Complex, Bahucharaji Road, Kareli Baug', 3, 800, 'A/C', 38000, 'image5.jpg', 2, 1),
(171, 'Birju Hall', 'Opposite Old Airport Gate, Harni Road, Harni, Vadodara', 3, 900, 'Non A/C', 35000, 'image6.jpg', 2, 1),
(172, 'Prof Revati Party Plot', 'Nr M S Hostel,Opp-M S Hostel,Sama Savli Road,Nr-Sama Jakat Naka', 3, 1100, 'Non A/C', 36000, 'mandop.JPG', 2, 1),
(173, ' Shree Maheshwari Bhavan Samiti', 'City Light Society Parle Point,Opp Alishan Apartment Himson Bunglow, ', 2, 2500, 'Non A/C', 45000, 'hall2.jpg', 3, 1),
(174, ' Patel Pragati Mandal', 'Plot 158,Rander Road,B/H Navyug College', 2, 1200, 'Non A/C', 38000, 'image7.JPG', 3, 1),
(175, 'Pakiza Hall', 'Central Plaza, Behind GovernmentHospital, Kosamba Road, Kosamba', 2, 800, 'Non A/C', 35000, 'image4.jpg', 3, 1),
(176, '  Shri Surat Prajapati Samaj', 'Ward No-7 2587 To 2590,Saiyadpura Khari Mohllo,Vishwa Karma Bhavan Manor Bava Tekro', 3, 600, 'A/C', 30000, 'image5.jpg', 3, 1),
(177, '  Gurjar Kadiya Kumbhar Gnyati Samaj', '202 P No 202 Kuber Nagar,Surat,Vivekanand Nagar Society, L H Road,Choriyasi', 3, 1400, 'Non A/C', 39000, 'hall2.jpg', 3, 1),
(178, ' Landmark A C Hall', '02-Floor Rupali Naher,Bhatar Road,Shivshakti-Shopping-Centere,Nr-Alpha- Hotel', 3, 1300, 'Non A/C', 38000, 'hall3.jpg', 3, 1),
(179, 'Rajeshree Hall', 'Kshetrapal Mandir, Road, Navsari Bazar, Surat', 3, 1200, 'A/C', 36000, 'image7.JPG', 3, 1),
(180, 'Shiv Shakti Marriage Hall', '564 A, Sir Pattani Rd, Bhavnagar Road', 2, 1000, 'A/C', 29000, 'image4.jpg', 4, 1),
(181, 'Paradise Hall', 'Raiya Circle, Near Ganesh Vidhyalaya Opp Maamaapir Temple, 150 Feet Ring Road', 2, 2400, 'Non A/C', 44000, 'hall3.jpg', 4, 1),
(182, 'K K V Hall', '150 Feet Ring Road, Kalawad Road', 3, 2000, 'Non A/C', 48000, 'image6.jpg', 4, 1),
(183, 'Lohana Mahajan Vadi', 'Nr Pancheswar Tower, Pancheshwar Tower Chowk', 2, 2100, 'A/C', 38000, 'image5.jpg', 5, 1),
(184, 'Friends Marriage Hall', 'Near Digjam Circle, Opposite Water Tank, Khambhaliya Highway, Jamnagar Ho', 4, 2200, 'Non A/C', 47000, 'hall2.jpg', 5, 1),
(185, 'Oswal Centre', 'Jamnagar Khodiyar Colony', 3, 1100, 'A/C', 48000, 'image4.jpg', 5, 1),
(186, 'Dosa Kingdom', 'Reliance Auto Mart, Family Entertainment Centre, Khambalia Dwarka, Moti Khavdi', 3, 1500, 'A/C', 29000, 'mandop.JPG', 5, 1),
(187, 'Horizon  Banquet Hall', 'C/O Fortune Palace Hotel, Near Digjam Circle, Airport Road', 3, 1000, 'A/C', 39000, 'image4.jpg', 6, 1),
(188, 'Kutchi Bhanushali Mahajan Sarovar Trust ', '58 Digvijay Plot, Nr Pani Ni Tanki, Digvijaygram', 3, 1200, 'Non A/C', 42000, 'image7.JPG', 6, 1),
(189, 'Vatika Banquet', 'Plot No 63 A Najafgarh Road New Delhi', 3, 800, 'A/C', 43000, 'image5.jpg', 15, 10),
(190, 'Shalimar Palace', 'Plot No 532 Main Road Delhi', 3, 1200, 'A/C', 44000, 'image6.jpg', 15, 10),
(191, 'Rajmahal Regency', 'Plot No 46 B P Neelam Bata Road Faridabad', 3, 1100, 'A/C', 48000, 'image7.JPG', 15, 10),
(192, 'Jhankar Banquet', 'Plot No G 87 Main Road Vikas Marg Delhi', 5, 1900, 'Non A/C', 50000, 'mandop.JPG', 15, 10),
(193, 'Romanzza Inn', '8C/9W.E.A, \r\nKarolBagh\r\n', 3, 900, 'A/C', 46000, 'image4.jpg', 11, 10),
(194, 'Hotel La Vista', 'No.938/3,Naiwala,\r\nKarolBagh\r\n', 5, 2000, 'A/C', 55000, 'image6.jpg', 11, 10),
(195, 'Hotel Yug Villa', 'No.7A/14WEA,\r\nChanna Market,\r\nKarol Bagh  \r\n', 3, 2100, 'Non A/C', 56000, 'mandop.JPG', 11, 10),
(196, 'Hotel Sunstar Grand', 'No.7A/17, WEAChannaMarket, Karol Bagh  ', 2, 2200, 'A/C', 42000, 'image4.jpg', 11, 10),
(197, 'Hotel La Vista', 'No.938/3,Naiwala,\r\nKarolBagh\r\n', 4, 1400, 'A/C', 55000, 'image6.jpg', 11, 10);

-- --------------------------------------------------------

--
-- Table structure for table `hall_transaction`
--

CREATE TABLE `hall_transaction` (
  `halltrans_id` int(4) NOT NULL,
  `regi_id` int(4) DEFAULT NULL,
  `sess_id` varchar(40) DEFAULT NULL,
  `hall_id` int(4) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `charge` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `hall_transaction`
--

INSERT INTO `hall_transaction` (`halltrans_id`, `regi_id`, `sess_id`, `hall_id`, `date`, `charge`) VALUES
(1, 16, '2noenl7gv2f9iootc428k9l3a5', 155, '2014-06-10', 39000),
(2, 16, '801qn1hhhpupi9ucuas4dkcqq7', 157, '2014-07-15', 38000),
(5, 13, 'vb8d7hsqa123fde1ma3mcr8370', 155, '2014-08-10', 39000),
(6, 14, 'vb8d7hsqa123fde1ma3mcr8370', 189, '2014-07-20', 43000),
(7, 10, 'vb8d7hsqa123fde1ma3mcr8370', 22, '2014-08-17', 42000),
(8, 18, 'vb8d7hsqa123fde1ma3mcr8370', 175, '2014-09-20', 35000),
(9, 15, 'aabddgqulnbmofobsqdkcno9d4', 61, '2014-11-08', 45000),
(10, 17, 'aabddgqulnbmofobsqdkcno9d4', 145, '2014-09-12', 36000),
(11, 11, 'aabddgqulnbmofobsqdkcno9d4', 47, '2014-08-15', 46000),
(12, 16, 'aabddgqulnbmofobsqdkcno9d4', 69, '2014-12-30', 45000),
(13, 14, 'aabddgqulnbmofobsqdkcno9d4', 88, '2014-10-30', 35000),
(14, 9, 'ojuna7dbgftugb71k3vcpkb2v1', 180, '2014-08-11', 29000),
(15, 9, 'sntkdv0qtoubhr6ql3n74g5tb0', 160, '2018-03-30', 38000),
(16, 21, '3n13p2tubv32fs681qg9iuugr7', 162, '2018-04-30', 30000),
(17, 22, '768pqd6mgd1tghhrh6s52hjnu4', 155, '2018-04-04', 39000);

-- --------------------------------------------------------

--
-- Table structure for table `hotel_detail`
--

CREATE TABLE `hotel_detail` (
  `user_name` varchar(20) DEFAULT NULL,
  `hotel_name` varchar(40) DEFAULT NULL,
  `hotel_address` varchar(300) DEFAULT NULL,
  `city_name` varchar(40) DEFAULT NULL,
  `state_name` varchar(40) DEFAULT NULL,
  `charge` bigint(20) DEFAULT NULL,
  `rooms` int(4) DEFAULT NULL,
  `checkin_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `hotel_master`
--

CREATE TABLE `hotel_master` (
  `hotel_id` int(4) NOT NULL,
  `hotel_name` varchar(40) DEFAULT NULL,
  `hotel_address` varchar(300) DEFAULT NULL,
  `rooms` int(4) DEFAULT NULL,
  `charge` bigint(20) DEFAULT NULL,
  `image` varchar(40) DEFAULT NULL,
  `city_id` int(4) DEFAULT NULL,
  `state_id` int(4) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `hotel_master`
--

INSERT INTO `hotel_master` (`hotel_id`, `hotel_name`, `hotel_address`, `rooms`, `charge`, `image`, `city_id`, `state_id`) VALUES
(1, 'Gulf Hotel', 'Kamal Mansion, Near Radio Club, Colaba', 81, 1800, 'image2.jpg', 20, 3),
(2, 'Hotel Atithi', '77A-B, Nehru Road, Vile Parle East', 70, 4000, 'image13.jpg', 20, 3),
(3, 'Hotel Balwas International', '265/E, Opposite Best Bus Depot, Bellasis Road, Mumbai Central', 84, 3500, 'images8.jpg', 20, 3),
(4, 'Hotel Gulistan', '196, Lamington Road, Next to Minerva Cinema', 48, 1500, 'images10.jpg', 20, 3),
(5, 'Astoria Hotel', 'Jamshedji Tata Road, Churchgate', 72, 5800, 'images5.jpg', 20, 3),
(6, 'Citizen Hotel', '960, Juhu Tara Road, Juhu Beach', 45, 7000, 'images13.jpg', 20, 3),
(7, 'Hotel Airport International', 'Nehru Road, Ville Parle East', 49, 4700, 'images15.jpg', 20, 3),
(8, 'Hotel Ajanta', '8, Juhu Tara Road', 65, 7000, 'images4.jpg', 20, 3),
(9, 'Hotel Celebrations', 'Plot L 1, Sector 19, Vashi', 64, 3500, 'images14.jpg', 20, 3),
(10, 'Hotel Hiltop', '43, Sir PochkhanwalaRoad, Near Worli Sea-Link, Worli', 75, 5000, 'images16.jpg', 20, 3),
(11, 'Savoy Suites', 'Saki Vihar Complex, Off Saki Vihar Road, Saki Naka, Andheri East', 50, 4500, 'images5.jpg', 20, 3),
(12, 'Fariyas Hotel', '25, Off Arthur Bunder Road, Colaba', 87, 5500, 'images11.jpg', 20, 3),
(13, 'Kohinoor Continental', 'Andheri Kurla Road, Andheri East', 137, 6000, 'images6.jpg', 20, 3),
(14, 'Ritz Hotel', '5, Jamshedji Tata Road, Churchgate', 60, 5000, 'images13.jpg', 20, 3),
(15, 'The Shalimar Hotel', 'August Kranti Marg', 64, 5000, 'IMAGE1.jpg', 20, 3),
(16, 'Grand Hyatt Mumbai', 'Western Express Highway, Santacruz East', 547, 8500, 'image2.jpg', 20, 3),
(17, 'Jw Marriott Hotel', 'Juhu Tara Road', 355, 14500, 'images8.jpg', 20, 3),
(18, 'Taj President', '90, Cuffe Parade', 292, 8000, 'image13.jpg', 20, 3),
(19, 'The Oberoi', 'Nariman Point', 327, 25000, 'images10.jpg', 20, 3),
(20, 'The Retreat', 'Madh - Marve Rd, Madh ', 147, 7700, 'images5.jpg', 20, 3),
(21, 'Hotel Woodlands', '51, Central Avenue, Opposite Gitanjali Cinema', 28, 1500, 'images15.jpg', 22, 3),
(22, 'Airport Centre Point', '131/1, Wardha Road, Adjacent to Airport', 46, 3400, 'images4.jpg', 22, 3),
(23, 'Hotel Hardeo', 'Dr. Munje Marg, Sitabuldi', 45, 3500, 'images14.jpg', 22, 3),
(24, 'Tuli International', 'Residency Road, Sadar', 105, 5000, 'images11.jpg', 22, 3),
(25, 'The Pride Hotel', 'Opposite Airport Wardha Road', 93, 4000, 'images13.jpg', 22, 3),
(26, 'Hotel Samrat', 'Old Agra Road, Opposite State Bank of India, Near Central Bus Stand', 21, 1000, 'images6.jpg', 24, 3),
(27, 'Hotel Panchavati', '430, Chandakvadi', 41, 1500, 'images5.jpg', 24, 3),
(28, 'Hotel Emerald Park', 'MI-1363, Trimbak Road, Sharanpur Road', 31, 3000, 'images15.jpg', 24, 3),
(29, 'Quality Inn Regency', 'Pune Road, Shivaji Nagar', 55, 4000, 'images10.jpg', 24, 3),
(30, ' The Gateway Hotel', 'P-17, MIDC Ambad, Mumbai Agra Road', 70, 5000, 'image13.jpg', 24, 3),
(31, 'Panchavati Elite Inn', 'Trimbak Road', 30, 2200, 'image13.jpg', 24, 3),
(32, 'Hotel Dreamland', '2/14, Cannaught Road, Pune Railway Station', 42, 1000, 'images8.jpg', 21, 3),
(33, 'Hotel Ketan', 'Fergusson College Road', 28, 1500, 'images10.jpg', 21, 3),
(34, 'Hotel Meru', 'Dhole Patil Road, Club Road', 45, 1200, 'images5.jpg', 21, 3),
(35, 'Hotel Shreyas', '1242 B, Apte Road, Deccan Gymkhana', 46, 1600, 'images13.jpg', 21, 3),
(36, 'Hotel Ashirwad', '16, Sadhu Vaswani Road, Near Pune Station', 44, 3200, 'images15.jpg', 21, 3),
(37, 'Hotel Le Royce', '261, Bundgarden Road', 30, 3000, 'images4.jpg', 21, 3),
(38, 'Hotel Park Ornate', 'Near TCS And Siddharth Complex, 1 Km Ahead of Bund Garden Bridge, Nagar Road', 48, 3000, 'images14.jpg 	', 21, 3),
(39, 'Hotel Woodland', '5, B J Road, Sadhu Vaswani Circle, Near Poona Club', 87, 2500, 'images16.jpg', 21, 3),
(40, 'Ibis Pune', 'Survey No. 32, Viman Nagar Road', 162, 3500, 'images5.jpg', 21, 3),
(41, 'The Oakwood', 'Good Luck Square, Bhandarkar Road, Deccan Gymkhana', 44, 5000, 'images11.jpg', 21, 3),
(42, 'The President Hotel', '34/11, Erandwane,Behind Kohinoor Mangal Karyalaya,Prabhat Road', 46, 5000, 'images6.jpg', 21, 3),
(43, 'The Pride Hotel', '5, University Road, Shivajinagar', 112, 10000, 'images13.jpg', 21, 3),
(44, 'Taj Blue Diamond', '11, Koregaon Road', 110, 5400, 'image2.jpg', 21, 3),
(45, 'The O Hotel', 'North Main Road, Koregaon Park', 112, 5000, 'images8.jpg', 21, 3),
(46, 'Sun N Sand Pune', '262, Bund Garden Road', 139, 4400, 'image13.jpg', 21, 3),
(47, 'Amarpreet Hotel', 'Amarpreet Chowk,JalnaRoad', 30, 2000, 'images10.jpg', 23, 3),
(48, 'LemonTree Hotel ', 'R7/2,Chikalthana,AirportRoad', 102, 4000, 'images15.jpg', 23, 3),
(49, 'Hotel Vits', 'RailwayStationRoad', 92, 6500, 'images14.jpg', 23, 3),
(50, ' Ambassador Ajanta', 'JalnaRoad,CIDCO', 92, 5000, 'images13.jpg', 23, 3),
(51, 'TajResidency', '8-N-12CIDCO,RauzaBagh', 66, 4500, 'images6.jpg', 23, 3),
(52, 'The Meadows', 'GatNo.135,VillageMitmita', 48, 5000, 'images15.jpg', 23, 3),
(53, 'Jehan Numa Palace Hotel', '157, Shamala Hills', 100, 8000, 'images5.jpg', 16, 5),
(54, 'Ranjeet', '3, Near Alpana Talkies, Hamidia Road', 29, 1200, 'images4.jpg', 16, 5),
(55, 'Hotel Amer Palace', '209, Zone-I, MP Nagar', 57, 3000, 'image13.jpg', 16, 5),
(56, 'Hotel Palash Residency', '45, Bungalows, T T Nagar', 33, 2500, 'images11.jpg', 16, 5),
(57, 'The Residency Hotel', '208, Maharana Pratap Nagar, Zone-I', 58, 3500, 'images10.jpg', 16, 5),
(58, 'Hotel Infiniti', '1C/CA, Scheme No. 94, Ring Road', 48, 2400, 'images5.jpg', 17, 5),
(59, 'Hotel President', '163, R N T Marg', 56, 3000, 'image13.jpg', 17, 5),
(60, 'Hotel Shreemaya', '12, R N T Marg', 64, 2500, 'images8.jpg', 17, 5),
(61, 'Hotel Surya', 'Surya Circle, 5/5, Nath Mandir', 51, 1600, 'IMAGE1.jpg', 17, 5),
(62, 'Lemon Tree Hotel', '3, R N T Road', 100, 3800, 'images5.jpg', 17, 5),
(63, 'Sayaji Hotel', 'H/1, Scheme No. 54, Vijay Nagar', 213, 4000, 'images15.jpg', 17, 5),
(64, 'Fortune Landmark ', 'Adjoining Meghdoot Gardens', 84, 4000, 'images14.jpg', 17, 5),
(65, 'Hotel Ashray', '77, Dewas Road', 19, 800, 'images13.jpg', 18, 5),
(66, 'Hotel Shipra Residency', 'Near Madhav Club', 28, 2300, 'images6.jpg', 18, 5),
(67, 'Hotel Decent', 'New Bank Colony Rd, Shastri Nagar', 50, 5000, 'images10.jpg', 19, 5),
(68, 'Golden Tower Hotel', 'Near Royal Collage, Parisarmhow Road\r\nAjanta Palace Rd, Jawahar Nagar', 40, 4500, 'images6.jpg', 19, 5),
(69, 'Ajanta Palace', 'Ajanta Palace Rd, Jawahar Nagar', 45, 6000, 'image2.jpg', 19, 5),
(70, 'The Plaza Solitaire', 'Delhi-Gurgaon Road, Sector-14', 20, 1500, 'image13.jpg', 14, 10),
(71, 'Airport Motel', ' 43rd Milestone, Delhi Jaipur Expressway ', 42, 2000, 'images15.jpg', 14, 10),
(72, 'Best Western Resort Country Club', 'Pachgaon - Mohammadpur Road, Near Manesar', 120, 6000, 'image13.jpg', 14, 10),
(73, 'Hotel Ibis Gurgaon', 'Block 1, Golf Course Road, Sector 53', 217, 4000, 'images8.jpg', 14, 10),
(74, 'Kshitij Hotel Royale', '8-10, Near Leisure Valley, Sector-29', 56, 5000, 'images13.jpg', 14, 10),
(75, 'Fortune Select Global', 'Global Arcade, Mehrauli-Gurgaon Road', 107, 7000, 'images15.jpg', 14, 10),
(76, 'Park Plaza Hotel', 'B Block, Sushant Lok-1', 45, 9000, 'image13.jpg', 14, 10),
(77, 'Courtyard By Marriott', 'Plot No. 27 B, Sector Road, B Block, Sushant Lok - 1, Sector 27', 192, 8800, 'IMAGE1.jpg', 14, 10),
(78, 'Crowne Plaza Today Gurgaon', 'Site 2, Opposite Signature Tower, Sector 29', 234, 11000, 'image2.jpg', 14, 10),
(79, 'The Bristol Hotel', 'DLF Phase-1', 84, 5000, 'images4.jpg', 14, 10),
(80, 'The Westin Sohna Gurgaon Resort And Spa', 'Vatika Complex, P O Box Dhaula, Karanki Road, Sohna', 97, 10000, 'images5.jpg', 14, 10),
(81, 'Hotel Metro Heights', '8/35, W. E. A.,\r\nPadam Singh Road', 35, 3500, 'image13.jpg', 11, 10),
(82, 'Hotel Ashok Palace', '50B Chanakyapuri ', 26, 3000, 'images15.jpg', 15, 10),
(83, 'Hotel Mohan Sheraton', '4/41, W.E.A., Saraswati Marg', 30, 3600, 'images8.jpg', 11, 10),
(84, 'Airport Hotel Mayank Residency', 'A-230 Road 2 A-Block Mahipalpur', 30, 3000, 'images11.jpg', 15, 10),
(85, 'Hotel Surya International', '4/33 W E A Saraswati Marg', 60, 4500, 'images8.jpg', 15, 10),
(86, 'Hotel Metro View', '17 A / 3, W.E.A., Karol Bagh', 35, 3500, 'image2.jpg', 11, 10),
(87, 'Hotel Sunstar Height', '8A/41, WEA Channa market', 35, 6000, 'images13.jpg', 11, 10),
(88, 'The Olive Inn', '7A/10,W.E.A,Channa Market', 50, 5000, 'images15.jpg', 15, 10),
(89, 'Cambay Sapphire', 'Cambay Sapphire, 132 Feet Ring Road, Vejalpur Cross Road', 52, 2500, 'images14.jpg', 1, 1),
(90, 'Comfort Inn President', 'Off. C.G.Road,OppositeMunicipalMarket', 59, 2500, 'images15.jpg', 1, 1),
(91, 'Hotel Nalanda', 'MithakhaliSixRoads,EllisBridge', 43, 3000, 'IMAGE1.jpg', 1, 1),
(92, 'Hotel Kanak', 'Opposite\r\nGujaratCollege,\r\nEllisBridge', 24, 1800, 'IMAGE1.jpg', 1, 1),
(93, 'Hotel Nest', 'CGRoad,Navrangpura', 48, 2500, 'images13.jpg', 1, 1),
(94, 'Hotel Royal Highness', 'Near Roopali Cinema, Nehru Bridge', 41, 2500, 'images15.jpg', 1, 1),
(95, 'The Westend ', 'GujaratCollegeRoad,\r\nEllisBridge', 38, 1800, 'images10.jpg', 1, 1),
(96, 'The Grand Bhagwati', 'SGRoad', 37, 3500, 'images14.jpg', 1, 1),
(97, 'Cama Hotels Ltd', 'Khanpur Road', 50, 5000, 'images11.jpg', 1, 1),
(98, 'The Metropole Hotel', 'Near R.T.O.Circle,Subhash BridgeCorner', 70, 3500, 'IMAGE1.jpg', 1, 1),
(99, 'Fortune Landmark', 'AshramRoad', 95, 4000, 'images8.jpg', 1, 1),
(100, 'Inder Residency', 'Opposite\r\nGujarat Collge,\r\nEllisBridge', 79, 3500, 'IMAGE1.jpg', 1, 1),
(101, 'Le Meridien', '147/1, Opposite Bhagwat VidhyaPeeth,SGRoad,Sola', 63, 5500, 'images10.jpg', 1, 1),
(102, 'Cafe Treat', 'Judges Bungalow Road, OffS.G.Road', 164, 10000, 'images14.jpg', 1, 1),
(103, 'Hotel Surya', 'Near 	Railway	Station,\r\nSayajigunj', 80, 2500, 'images16.jpg', 2, 1),
(104, 'Hotel Yuvraj', 'NearCentral BusDepot, StationRoad', 45, 1300, 'images13.jpg', 2, 1),
(105, 'Sayaji Hotel', 'KalaGhoda, Opposite Rajshree Cinema, Sayajiganj', 53, 2000, 'images8.jpg', 2, 1),
(106, 'Tansha Comfort Residency', 'Opposite Circuithouse,RCDuttRoad', 48, 2500, 'IMAGE1.jpg', 2, 1),
(107, 'The Hotel Airport', 'Opposite Airport, HarniRoad', 41, 1800, 'IMAGE1.jpg', 2, 1),
(108, 'Hotel ExpressTowers', 'RCDuttRoad', 65, 4200, 'image13.jpg', 2, 1),
(109, 'Welcom hotel Vadodara', 'RCDuttRoad', 133, 8000, 'images14.jpg', 2, 1),
(110, 'Hotel Express Residency', 'Jamnagar Dwarka Highway, Motikhavdi', 120, 3500, 'images8.jpg', 5, 1),
(111, 'Hotel President', 'TeenBatti', 48, 800, 'images16.jpg', 5, 1),
(112, 'Hotel Vishal International', 'AirportRoad', 48, 2100, 'images16.jpg', 5, 1),
(113, 'Maneland Jungle Lodge', 'Gir Lion SanctuaryandNationalPark,Sasan', 15, 4200, 'images8.jpg', 6, 1),
(114, 'Hotel Harmony', 'Opposite Shastri Maidan, Near LimdaChowk', 28, 1600, 'images5.jpg', 4, 1),
(115, 'Hotel Kk International', 'The KK  Circle, Kalawad MainRoad', 36, 1400, 'images6.jpg', 4, 1),
(116, 'Hotel Kavery', 'NearGEB, KanakRoad', 36, 2700, 'image13.jpg', 4, 1),
(117, 'Hotel The Grand Regency', 'DhebarRoad', 48, 2800, 'images8.jpg', 4, 1),
(118, 'Pradhyuman LordsInn', 'Everest Park, Near LoveMandir, KalawadRoad', 68, 3000, 'images14.jpg', 4, 1),
(119, 'Hotel The Grand Regency', 'DhebarRoad', 48, 2800, 'images13.jpg', 4, 1),
(120, 'The Imperial Palace', 'Dr. Yagnik Road', 80, 4400, 'images15.jpg', 4, 1),
(121, 'Hotel Sheetal Plaza', 'Gulambaba Compound, Near  Jain  Dharamshala, Opposite Railway Station', 28, 700, 'images14.jpg', 3, 1),
(122, 'Best Western Yuvraj', 'Gulambaba Mill Compound', 54, 3100, 'images13.jpg', 3, 1),
(123, 'Hotel Golden Star', 'Club One Circle, Adajan Road', 26, 2500, 'image13.jpg', 3, 1),
(124, 'Lords Plaza', 'Delhi Gate, Ring Road', 110, 3000, 'images8.jpg', 3, 1),
(125, 'The Gateway Hotel', 'Ambika Niketan, Surat DumasRoad', 204, 7000, 'images8.jpg', 3, 1),
(126, 'Astoria Hotel', '6/2/3,SudderStreet', 58, 4800, 'image13.jpg', 7, 2),
(127, 'Hotel Lindsay', '8A, Lindsay Street', 70, 3500, 'images5.jpg', 7, 2),
(128, 'Lytton Hotel', '14/1,Sudder Street', 72, 5500, 'image13.jpg', 7, 2),
(129, 'The Pearl Hotel', '35 Z, Radha Madhav Dutta Garden Lane, Opposite Hyattt Regency  Salt Lake Stadium On EM Bypass Road', 34, 4400, 'images5.jpg', 7, 2),
(130, 'Chrome Hotel', '226,AJCBose Road', 63, 5500, 'image2.jpg', 7, 2),
(131, 'Indismart Hotel', 'X-1,8/3, Block-EP, SectorV, SaltLake Electronics Complex', 76, 3500, 'images11.jpg', 7, 2),
(132, 'The Sonnet', 'BlockDD, PlotNo.08, Sector-01,SaltLake', 64, 7000, 'images10.jpg', 7, 2),
(133, 'Hotel Hindusthan International', '235/1, AJCBoseRoad', 184, 6000, 'images13.jpg', 7, 2),
(134, 'Hyatt Regency Kolkata', 'JA-1, SectorIII, SaltLakeCity', 233, 8500, 'images8.jpg', 7, 2),
(135, 'ITCSonar', 'JBSHaldaneAvenue, Opposite ScienceCity', 238, 15000, 'images15.jpg', 7, 2),
(136, 'Taj Bengal', '34B, Belvedere Road, Alipore', 229, 8500, 'images16.jpg', 7, 2),
(137, 'The Astor', '15,ShakespeareSarani', 35, 7000, 'images14.jpg', 7, 2),
(138, 'The Park', '17, Park Street', 149, 8800, 'images11.jpg', 7, 2),
(139, 'Hotel C J International', 'Opposite Golden Temple Langar Hall Building, Near Golden Temple', 35, 1500, 'images5.jpg', 26, 8),
(140, 'Hotel P R Residency', '101, District Shopping Center, Ranjit Avenue', 27, 2500, 'images5.jpg', 26, 8),
(141, 'Hotel Ritz Plaza', '45, The Mall', 41, 3500, 'images5.jpg', 26, 8),
(142, 'Hotel Royal Castle', '309, Albert Road', 28, 2000, 'images15.jpg', 26, 8),
(143, 'Hotel Grand Legacy', '8, G T Road, Model Town', 52, 3000, 'images4.jpg', 26, 8),
(144, 'Hotel Mohan International', 'Albert Road', 75, 3000, 'images11.jpg', 26, 8),
(145, 'Hotel Nanda', '15, Bhadaur House', 32, 1000, 'images13.jpg', 25, 8),
(146, 'A Hotel', '148, Feroze Gandhi Market', 40, 3500, 'images10.jpg', 25, 8),
(147, 'Hotel Maharaja Regency', 'Aarti Chowk, Ferozepur Road', 45, 3700, 'images15.jpg', 25, 8),
(148, 'Hotel Friends Regency ', 'Opposite Mini Secretariat,Ferozepur ', 37, 2500, 'images15.jpg', 25, 8),
(149, 'Fortune Park Klassik', 'Link Road, Opposite Model Town', 75, 5000, 'image2.jpg', 25, 8),
(150, 'Park Plaza', 'P O Box 333, Bhai Bala Chowk, Ferozepur Road', 113, 9000, 'image13.jpg', 25, 8),
(151, 'Drive In ', '36th K M Stone, Chandigarh-Ambala Highway', 27, 2500, 'images13.jpg', 27, 8),
(152, 'Hotel Kanha Shyam', 'Civil Lines \r\nAllahabad\r\n', 27, 5000, 'image13.jpg', 37, 9),
(153, 'Grand Continental ', 'Sardar Patel Marg, Civil Lines', 30, 4500, 'images16.jpg', 37, 9),
(154, 'Hotel Milan Palace', '4/2, Strachy Road, Civil Lines ', 60, 6000, 'images15.jpg', 37, 9),
(155, 'Tourist Bungalow ', '35, M.G. Marg, Civil \r\nLines\r\n', 25, 1500, 'images13.jpg', 37, 9),
(156, 'Hotel Allahabad Regency', '16, Tashkent \r\nMarg, Civil Lines\r\n', 15, 2600, 'images15.jpg', 37, 9),
(157, 'Nirulas Hotel', 'C-135, Sector-2', 40, 5500, 'images14.jpg', 38, 9),
(158, 'The Olive', 'B-35, 2nd Street, Gamma-1,Greater Noida', 11, 3000, 'images11.jpg', 38, 9),
(159, 'Mosaic Hotels', 'C-1, Sector-18', 48, 6600, 'images10.jpg', 38, 9),
(160, 'Park Plaza ', 'C Vlock, Sector-55', 88, 2500, 'images13.jpg', 38, 9),
(161, 'Savoy Suites', 'A-79A, Sector 16', 44, 6500, 'images5.jpg', 38, 9),
(162, 'Radisson Mbd Hotel', 'L-2, Sector 18', 127, 7000, 'image13.jpg', 38, 9),
(163, ' Hari Niwas Palace The Heritage Hotel', 'The Palace Road Jammu ', 50, 3500, 'image13.jpg', 12, 6),
(164, 'Hotel  Miles', 'Jammu-Pathankot Highway NH-A1 Vijaypur Jammu ', 20, 2500, 'images11.jpg', 12, 6),
(165, 'Hotel Asia Jammu Tawi', 'Residency Road Extn. Shahidi Chowk Jammu', 30, 4500, 'images11.jpg', 12, 6),
(166, ' Hotel Jammu International', 'Gurudwara Sunder Singh Road, Near Raghunath Ji Temple, Jammu ', 45, 5500, 'images14.jpg', 12, 6),
(167, 'Hotel Jammu Premier', 'Residency road Jammu ', 55, 2600, 'images10.jpg', 12, 6),
(168, 'Hotel Jewels', 'Jewels Cinema complex, Jammu ', 55, 6000, 'images15.jpg', 12, 6),
(169, 'Hotel KC Residency', 'Residency Road Jammu ', 45, 2600, 'image2.jpg', 12, 6),
(170, ' Ahdoos Hotel', 'Residency Road Srinagar ', 30, 1500, 'images4.jpg', 13, 6),
(171, 'Aman Palace', 'Brein, Nishat, Gori Mohalla, Pahloo. Srinagar, Kashmir', 28, 3500, 'IMAGE1.jpg', 13, 6),
(172, 'Batra Hotel', 'Durganag Srinagar', 55, 5500, 'images14.jpg', 13, 6),
(173, 'Brookland', 'Rajbagh Srinagar Srinagar ', 30, 2700, 'images4.jpg', 13, 6),
(174, ' Hotel Regency', '6/435, Outside Delhi Gate', 23, 3300, 'IMAGE1.jpg', 28, 4),
(175, 'Mansingh Palace', 'Vaishali Nagar', 60, 4600, 'images13.jpg', 28, 4),
(176, 'GoldenTulip Jaipur', 'NirwanMarg, BaniPark', 108, 4800, 'images14.jpg', 29, 4),
(177, 'Holiday Inn Jaipur', 'AmerRoad', 72, 5500, 'images11.jpg', 29, 4),
(178, 'Ramada Jaipur', 'GovindMarg, RajaPark', 60, 4000, 'images8.jpg', 29, 4),
(179, 'Hotel Paradise', 'A-2, MetalColony,SikarRoad', 112, 3000, 'images16.jpg', 29, 4),
(180, 'KK Royal Hotel And Convention Centre', 'DelhiRoad, Amer', 66, 7500, 'image13.jpg', 29, 4),
(181, 'Fortune Select Metropolitan', 'NearNehruSahkarBhawan,\r\nC-Scheme,\r\nBais Godam Circle', 90, 4000, 'images6.jpg', 29, 4),
(182, 'Hotel Mansingh', 'Sansar ChandraRoad', 106, 7500, 'images14.jpg', 29, 4),
(183, 'Park Prime', 'C-59, Prithviraj Road, C-Scheme', 83, 8500, 'images16.jpg', 29, 4),
(184, 'Le Meridien Jaipur', 'Number1, RIICO,Kukas', 126, 6000, 'images10.jpg', 29, 4),
(185, 'Palms Jaisal Vilas', 'Plot No.14, Hotel Complex, Barmer Road Jaisalmer ', 30, 3600, 'images11.jpg', 30, 4),
(186, 'BRYS Fort Jaisalmer', 'Hotel Complex, Plot7,\r\nJodhpur Jaisalmer Road Jaisalmer', 26, 3100, 'images15.jpg', 30, 4),
(187, 'Chandra Niwas', 'Opp Nagarpalika Bera Road Jaisalmer ', 75, 5800, 'images16.jpg', 30, 4),
(188, 'Chokhi Dhani The Palace Hotel', '275, K.L. Anchalvansi Colony, Dedansar Road. Jaisalmer', 32, 3500, 'image13.jpg', 30, 4),
(189, 'Hotel Niky International', 'Paanch BattiCircle,Residency Road', 36, 3200, 'image13.jpg', 31, 4),
(190, 'Kalinga Hotel', 'NearRailway Station, Infrontof SahkarBhawan', 37, 4000, 'images8.jpg', 31, 4),
(191, 'Mapple Abhay', 'PaotaCircle,Paota', 72, 4000, 'images15.jpg', 31, 4),
(192, 'Park Plaza Jodhpur', 'Jhalamand House, AirportRoad', 65, 5500, 'images8.jpg', 31, 4),
(193, 'Taj Hari Mahal', '5,  Residency Road', 93, 10500, 'images11.jpg', 31, 4),
(194, 'The Gateway Hotel', 'Banar Road', 88, 7500, 'image13.jpg', 31, 4),
(195, 'Amantra Comfort Hotel', '5-B New Fatehpura,\r\nOpp Sahelion Ki Badi Udaipur', 33, 3500, 'images13.jpg', 32, 4),
(196, 'Ambavgarh Retreat', '46, Ambavgarh Retreat , Near Fateh Sagar Lake Udaipur', 62, 3800, 'images10.jpg', 32, 4),
(197, 'Ardency Inn', '3-4-5 Tekri Chouraha. Udaipur', 22, 3200, 'images4.jpg', 32, 4),
(198, 'Cambay Resort', 'Plot No  439-442, RICCO, Bhamasa IndustrialArea, Kaladwas Udaipur', 20, 2700, 'image13.jpg', 32, 4),
(199, 'Devendra Garh Palace', '88, Rani Road, Fateh SagarUdaipur ', 30, 3400, 'images11.jpg', 32, 4),
(200, ' Hotel Kinza', 'Mastan Baba Colony Nr. Sanjay Garden, Behind St. Matthew', 20, 3500, 'image2.jpg', 32, 4),
(201, 'Hotel Marina Agra', '16/2/8, Commercial Complex, Sanjay Place, M.G.Road', 145, 3500, 'image13.jpg', 35, 9),
(202, 'Hotel Clarks Shiraz', '54,TajRoad', 237, 6500, 'images13.jpg', 35, 9),
(203, 'The Gateway Hotel', 'Fatehabad Road, Tajganj', 100, 7000, 'images14.jpg', 35, 9),
(204, 'Trident Agra', 'Fatehabad Road', 137, 11000, 'images15.jpg', 35, 9),
(205, 'Mansingh Palace', 'Fatehabad Road', 100, 5000, 'images10.jpg', 35, 9),
(206, 'Grand Hotel', '137, StationRoad', 71, 3500, 'images11.jpg', 35, 9),
(207, 'Hotel Gaurav Pvt Ltd', '18/56, The Mall', 32, 750, 'images10.jpg', 35, 9),
(208, ' Kanha Continental', 'GTRoad, NearCoca-ColaCrossing', 26, 3500, 'images13.jpg', 35, 9),
(209, 'Kanha International', '111A/22, AshokNagar', 24, 3000, 'images16.jpg', 33, 9),
(210, 'The Landmark', '10,MallRoad', 125, 7000, 'images4.jpg', 33, 9),
(211, 'Comfort Inn Lucknow', 'TC-75V, Vibhuti Khand, Gomtinagar', 64, 6500, 'images15.jpg', 34, 9),
(212, 'Gemini Continental', '10, Rani LaxmiBaiMarg', 60, 4200, 'images14.jpg', 34, 9),
(213, 'Hotel Deep Avadh', 'Near Naka Hindola Chauraha, Aminabad Road', 80, 1200, 'images10.jpg', 34, 9),
(214, 'La Place Sarovar Portico', '6,  Shahnajaf Road', 50, 3500, 'images11.jpg', 34, 9),
(215, 'Presidency Inn', '3, UttamPalace,SapruMarg, NearJawahar Bhawan, Hazratganj', 16, 3000, 'images11.jpg', 34, 9),
(216, 'Taj Residency', 'VipinKhand, GomtiNagar', 110, 11000, 'images5.jpg', 34, 9),
(217, 'Hotel De Paris', '15, The Mall Road, Cantt', 42, 1800, 'images8.jpg', 36, 9),
(218, 'Hotel India', '59,Patel Nagar, Cantt', 64, 4200, 'image2.jpg', 36, 9),
(219, 'Hotel Meraden Grand', '57, Patel Nagar, Cantt', 41, 5000, 'IMAGE1.jpg', 36, 9),
(220, 'Hotel Clarks Varanasi', 'The Mall, Cantt', 104, 7000, 'images13.jpg', 36, 9),
(221, 'Radisson Hotel Varanasi', 'The Mall, Cantt', 116, 12000, 'IMAGE1.jpg', 36, 9),
(222, 'Pragati Resorts', 'Chilukuru Balaji Temple Road, Proddutur Village, Shankarpally Mandal. Ranga Reddy District', 82, 3000, 'image2.jpg', 8, 7),
(223, 'Quality Inn Residency', 'Public Garden Road', 95, 3300, 'IMAGE1.jpg', 8, 7),
(224, 'The Central Court', '6-1-71, Beside HDFC Bank, Lakdi Ka Pul', 76, 4200, 'images13.jpg', 8, 7),
(225, 'Golkonda Resorts And Spa', 'Sagar Mahal Complex, Gandipet', 44, 7000, 'images10.jpg', 8, 7),
(226, 'Green Park', 'Greenlands, Begumpet', 147, 6000, 'images11.jpg', 8, 7),
(227, 'Hotel Novotel Hyderabad', 'Novotel  HICC Complex, Adjacent to Hitec City, P O Bag 1101, Cyberabad Post Office', 287, 4000, 'images15.jpg', 8, 7),
(228, 'Taj Banjara', 'Road No. 13, Banjara Hills', 122, 5500, 'images10.jpg', 8, 7),
(229, 'STaj Krishna', 'Road No. 1, Banjara Hills', 200, 8500, 'images8.jpg', 8, 7),
(230, 'Hotel Raj Towers ', 'Congress Office Road, Governorpet', 48, 500, 'image13.jpg', 10, 7),
(231, 'Krishna Residency', 'Rajagopalachari Street, Governorpet', 39, 600, 'images10.jpg', 10, 7),
(232, ' Vuma Resorts India Ltd', 'Donabanda Sivaru, Paritala, VJA-HYD NH-9, Krishna District', 39, 900, 'IMAGE1.jpg', 10, 7),
(233, 'Fortune Murali Park By Welcom Group', '40-1-28, MG Road, Labbipet', 94, 4000, 'images13.jpg', 10, 7),
(234, 'Hotel Manorama', 'Door No. 27-38-61, Near Old Bus Stand,     M G Road', 80, 2000, 'images16.jpg', 10, 7),
(235, 'The Gateway Hotel', '39-1-63,   M G Road', 108, 4000, 'image2.jpg', 10, 7),
(236, 'Daspalla Executive Court', 'Near Raghavendra Swamy Temple, Waltair Main Road', 46, 2800, 'images15.jpg', 9, 7),
(237, 'Fortune Inn Sreekanya', '47-10-34, Dwaraknagar, Diamond Park, Sree Kanya Road', 68, 3500, 'images8.jpg', 9, 7),
(238, ' Hotel Meghalaya', 'Door No. 10-4-15, Ramnagar, Asilmetta Junction', 107, 2000, 'images10.jpg', 9, 7),
(239, 'Palm Beach Hotel', 'Beach Road, Waltair Uplands', 44, 4500, 'images11.jpg', 9, 7),
(240, 'Hotel Green Park', 'Waltair Main Road', 100, 1300, 'images13.jpg', 9, 7),
(241, 'The Gateway Hotel', 'Beach Road', 95, 2000, 'images16.jpg', 9, 7),
(242, ' Welcomhotel Grand Bay', 'Beach Road', 50, 500, 'images15.jpg', 9, 7);

-- --------------------------------------------------------

--
-- Table structure for table `hotel_transaction`
--

CREATE TABLE `hotel_transaction` (
  `hoteltrans_id` int(4) NOT NULL,
  `regi_id` int(4) DEFAULT NULL,
  `sess_id` varchar(40) DEFAULT NULL,
  `hotel_id` int(4) DEFAULT NULL,
  `checkin_date` date DEFAULT NULL,
  `rooms` int(4) DEFAULT NULL,
  `charge` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `hotel_transaction`
--

INSERT INTO `hotel_transaction` (`hoteltrans_id`, `regi_id`, `sess_id`, `hotel_id`, `checkin_date`, `rooms`, `charge`) VALUES
(1, 16, '2noenl7gv2f9iootc428k9l3a5', 91, '2014-06-09', 5, 15000),
(2, 16, '801qn1hhhpupi9ucuas4dkcqq7', 92, '2014-07-14', 6, 10800),
(4, 13, 'vb8d7hsqa123fde1ma3mcr8370', 100, '2014-08-09', 15, 52500),
(5, 14, 'vb8d7hsqa123fde1ma3mcr8370', 82, '2014-07-19', 10, 30000),
(6, 10, 'vb8d7hsqa123fde1ma3mcr8370', 191, '2014-08-16', 5, 20000),
(7, 18, 'vb8d7hsqa123fde1ma3mcr8370', 122, '2014-09-19', 12, 37200),
(8, 15, 'aabddgqulnbmofobsqdkcno9d4', 239, '2014-11-07', 10, 45000),
(9, 17, 'aabddgqulnbmofobsqdkcno9d4', 160, '2014-09-11', 15, 37500),
(10, 11, 'aabddgqulnbmofobsqdkcno9d4', 134, '2014-08-14', 10, 85000),
(11, 16, 'aabddgqulnbmofobsqdkcno9d4', 8, '2014-12-29', 15, 105000),
(12, 14, 'aabddgqulnbmofobsqdkcno9d4', 37, '2014-10-24', 10, 30000),
(13, 9, 'ojuna7dbgftugb71k3vcpkb2v1', 114, '2014-08-10', 10, 16000),
(14, 9, 'sntkdv0qtoubhr6ql3n74g5tb0', 89, '2018-03-31', 9, 22500),
(15, 22, '768pqd6mgd1tghhrh6s52hjnu4', 91, '2018-04-04', 5, 15000),
(16, 22, 'fv1sj8vn4bjdllrg0jk4jsk5q2', 89, '2018-04-19', 9, 22500);

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE `login` (
  `login_id` int(4) NOT NULL,
  `regi_id` int(4) DEFAULT NULL,
  `user_name` varchar(20) DEFAULT NULL,
  `password` varchar(10) DEFAULT NULL,
  `security_id` int(4) DEFAULT NULL,
  `answer` varchar(50) DEFAULT NULL,
  `type` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`login_id`, `regi_id`, `user_name`, `password`, `security_id`, `answer`, `type`) VALUES
(3, 6, 'admin', 'admin123', 1, 'blue', 'admin'),
(6, 9, 'esha', 'eshaesha', 1, 'pink', 'user'),
(7, 10, 'kinjal', 'kinjalkinj', 2, 'kinju', 'user'),
(10, 11, 'komal', 'komalkomal', 1, 'pink', 'user'),
(18, 13, 'divya', 'divyadivya', 1, 'orange', 'user'),
(19, 14, 'chaitasi', 'chaitasi', 2, 'chaku', 'user'),
(21, 15, 'jalpa', 'jalpajalpa', 1, 'yellow', 'user'),
(22, 16, 'zeel', 'zeelzeel', 2, 'zeel', 'user'),
(23, 17, 'aditya', 'adityaadit', 2, 'adi', 'user'),
(24, 18, 'bhavin', 'bhavinpate', 3, 'muktjivan', 'user'),
(25, 19, 'mukta', 'muktamukta', 4, '3 idiots', 'user'),
(26, 20, 'nitu', '12345678', 2, '3333', 'user'),
(27, 21, 'kamini', 'kamini118', 9, 'govt job', 'user'),
(28, 22, 'nikita', 'nikita123', 1, 'black', 'user');

-- --------------------------------------------------------

--
-- Table structure for table `mehndi_master`
--

CREATE TABLE `mehndi_master` (
  `mehndi_id` int(4) NOT NULL,
  `type` varchar(40) DEFAULT NULL,
  `charge` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mehndi_master`
--

INSERT INTO `mehndi_master` (`mehndi_id`, `type`, `charge`) VALUES
(1, 'Bridal Mehndi', 1800),
(2, 'Arabic Mehndi', 1200),
(3, 'Jardoshi Mehndi', 2400),
(4, 'Pakistani Mehndi', 1500),
(5, 'Indian Mehndi', 1600),
(6, 'Tattoo Mehndi', 250),
(7, 'Glitter', 500);

-- --------------------------------------------------------

--
-- Table structure for table `mehndi_transaction`
--

CREATE TABLE `mehndi_transaction` (
  `mehnditrans_id` int(4) NOT NULL,
  `regi_id` int(4) DEFAULT NULL,
  `sess_id` varchar(40) DEFAULT NULL,
  `mehndi_id` int(4) DEFAULT NULL,
  `no_of_persons` int(4) DEFAULT NULL,
  `charge` bigint(20) DEFAULT NULL,
  `date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mehndi_transaction`
--

INSERT INTO `mehndi_transaction` (`mehnditrans_id`, `regi_id`, `sess_id`, `mehndi_id`, `no_of_persons`, `charge`, `date`) VALUES
(1, 16, '2noenl7gv2f9iootc428k9l3a5', 2, 5, 6000, '2014-06-08'),
(2, 16, '801qn1hhhpupi9ucuas4dkcqq7', 1, 2, 3600, '2014-07-13'),
(4, 13, 'vb8d7hsqa123fde1ma3mcr8370', 1, 2, 3600, '2014-08-08'),
(5, 14, 'vb8d7hsqa123fde1ma3mcr8370', 2, 5, 6000, '2014-07-18'),
(6, 10, 'vb8d7hsqa123fde1ma3mcr8370', 1, 2, 3600, '2014-08-14'),
(7, 18, 'vb8d7hsqa123fde1ma3mcr8370', 3, 5, 12000, '2014-09-18'),
(8, 15, 'aabddgqulnbmofobsqdkcno9d4', 4, 10, 15000, '2014-11-06'),
(9, 17, 'aabddgqulnbmofobsqdkcno9d4', 2, 12, 14400, '2014-09-10'),
(10, 11, 'aabddgqulnbmofobsqdkcno9d4', 2, 10, 12000, '2014-08-13'),
(11, 16, 'aabddgqulnbmofobsqdkcno9d4', 5, 8, 12800, '2014-12-28'),
(12, 14, 'aabddgqulnbmofobsqdkcno9d4', 2, 10, 12000, '2014-10-26'),
(13, 9, 'ojuna7dbgftugb71k3vcpkb2v1', 3, 15, 36000, '2014-08-08'),
(14, 9, 'sntkdv0qtoubhr6ql3n74g5tb0', 1, 5, 9000, '2018-03-30'),
(15, 21, '3n13p2tubv32fs681qg9iuugr7', 5, 1, 1600, '2018-04-30'),
(16, 22, '768pqd6mgd1tghhrh6s52hjnu4', 1, 2, 3600, '2018-04-02'),
(17, 22, 'fv1sj8vn4bjdllrg0jk4jsk5q2', 1, 89, 160200, '2018-04-12');

-- --------------------------------------------------------

--
-- Table structure for table `payment`
--

CREATE TABLE `payment` (
  `payment_id` int(4) NOT NULL,
  `regi_id` int(4) DEFAULT NULL,
  `sess_id` varchar(40) DEFAULT NULL,
  `foodtrans_id` int(4) DEFAULT NULL,
  `vidhitrans_id` int(4) DEFAULT NULL,
  `hoteltrans_id` int(4) DEFAULT NULL,
  `halltrans_id` int(4) DEFAULT NULL,
  `mehnditrans_id` int(4) DEFAULT NULL,
  `photographytrans_id` int(4) DEFAULT NULL,
  `servicetrans_id` int(4) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `total` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `payment`
--

INSERT INTO `payment` (`payment_id`, `regi_id`, `sess_id`, `foodtrans_id`, `vidhitrans_id`, `hoteltrans_id`, `halltrans_id`, `mehnditrans_id`, `photographytrans_id`, `servicetrans_id`, `date`, `total`) VALUES
(1, 16, '2noenl7gv2f9iootc428k9l3a5', 1, 1, 1, 1, 1, 2, 4, '2014-04-21', 129500),
(2, 16, '801qn1hhhpupi9ucuas4dkcqq7', 2, 2, 2, 2, 2, 3, 5, '2014-04-21', 120300),
(4, 13, 'vb8d7hsqa123fde1ma3mcr8370', 4, 4, 4, 5, 4, 5, 7, '2014-04-23', 184100),
(6, 10, 'vb8d7hsqa123fde1ma3mcr8370', 6, 6, 6, 7, 6, 7, 9, '2014-04-23', 129650),
(7, 18, 'vb8d7hsqa123fde1ma3mcr8370', 7, 7, 7, 8, 7, 8, 10, '2014-04-23', 139400),
(8, 15, 'aabddgqulnbmofobsqdkcno9d4', 8, 8, 8, 9, 8, 9, 11, '2014-04-28', 171800),
(9, 17, 'aabddgqulnbmofobsqdkcno9d4', 9, 9, 9, 10, 9, 10, 12, '2014-04-28', 166900),
(10, 11, 'aabddgqulnbmofobsqdkcno9d4', 10, 10, 10, 11, 10, 11, 13, '2014-04-28', 191490),
(11, 16, 'aabddgqulnbmofobsqdkcno9d4', 11, 11, 11, 12, 11, 12, 14, '2014-04-28', 216290),
(12, 14, 'aabddgqulnbmofobsqdkcno9d4', 12, 12, 12, 13, 12, 13, 15, '2014-04-28', 146000),
(13, 9, 'ojuna7dbgftugb71k3vcpkb2v1', 13, 13, 13, 14, 13, 14, 17, '2014-05-01', 153900),
(14, 9, 'sntkdv0qtoubhr6ql3n74g5tb0', 0, 0, 14, 0, 0, 15, 0, '2018-03-30', 37500),
(15, 9, '3n13p2tubv32fs681qg9iuugr7', 0, 0, 0, 0, 0, 0, 0, '2018-04-01', 0),
(16, 21, '3n13p2tubv32fs681qg9iuugr7', 0, 0, 0, 16, 15, 0, 0, '2018-04-01', 31600),
(17, 21, '3n13p2tubv32fs681qg9iuugr7', 0, 0, 0, 16, 15, 0, 0, '2018-04-01', 31600),
(18, 9, '3n13p2tubv32fs681qg9iuugr7', 15, 0, 0, 0, 0, 0, 0, '2018-04-01', 5400),
(19, 22, '768pqd6mgd1tghhrh6s52hjnu4', 16, 15, 15, 17, 16, 16, 21, '2018-04-02', 102100),
(21, 22, '768pqd6mgd1tghhrh6s52hjnu4', 16, 0, 0, 0, 0, 0, 0, '2018-04-02', 17500),
(22, 22, '34dgot803uplnk65qeiq3p3ss7', 0, 0, 0, 0, 0, 17, 0, '2018-04-03', 16000),
(23, 22, '34dgot803uplnk65qeiq3p3ss7', 0, 0, 0, 0, 0, 0, 0, '2018-04-03', 0);

-- --------------------------------------------------------

--
-- Table structure for table `payment_details`
--

CREATE TABLE `payment_details` (
  `payment_id` int(4) DEFAULT NULL,
  `user_name` varchar(20) DEFAULT NULL,
  `subfood_name` varchar(40) DEFAULT NULL,
  `vidhi_name` varchar(40) DEFAULT NULL,
  `hotel_name` varchar(40) DEFAULT NULL,
  `hall_name` varchar(40) DEFAULT NULL,
  `type` varchar(40) DEFAULT NULL,
  `photographer_name` varchar(40) DEFAULT NULL,
  `service_name` varchar(50) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `total` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `photo`
--

CREATE TABLE `photo` (
  `photo_id` int(4) NOT NULL,
  `photography_id` int(4) DEFAULT NULL,
  `image` varchar(40) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `photo`
--

INSERT INTO `photo` (`photo_id`, `photography_id`, `image`) VALUES
(1, 1, 'wed6.jpg'),
(3, 2, 'wed1.jpg'),
(4, 1, 'wed4.jpg'),
(5, 1, 'wed5.jpg'),
(6, 3, 'wed7.jpg'),
(7, 1, 'wed8.jpg'),
(8, 1, 'wed9.jpg'),
(9, 3, 'wed10.jpg'),
(10, 2, 'wed11.jpg'),
(11, 2, 'wed13.jpg'),
(12, 3, 'wed15.jpg'),
(13, 4, 'wed16.jpg'),
(14, 4, 'wed17.jpg'),
(15, 4, 'wed18.png'),
(16, 5, 'wed19.png'),
(17, 5, 'wed20.jpg'),
(18, 5, 'wed21.jpg'),
(19, 5, 'wed22.jpg'),
(20, 6, 'wed23.jpg'),
(21, 6, 'wed24.png'),
(22, 6, 'wed25.jpg'),
(23, 6, 'wed33.png'),
(24, 6, 'wed28.jpg'),
(25, 7, 'wed30.jpeg'),
(26, 7, 'wed31.jpg'),
(27, 7, 'wed29.jpg'),
(28, 7, 'wed27.jpg'),
(29, 8, 'wed2.jpg'),
(30, 8, 'wed3.jpg'),
(31, 8, 'wed10.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `photography_master`
--

CREATE TABLE `photography_master` (
  `photography_id` int(4) NOT NULL,
  `photographer_name` varchar(40) DEFAULT NULL,
  `charge` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `photography_master`
--

INSERT INTO `photography_master` (`photography_id`, `photographer_name`, `charge`) VALUES
(1, 'Pritesh Patel', 15000),
(2, 'Rakesh Patel', 12000),
(3, 'Mayank Khatri', 10000),
(4, 'Pankaj Shah', 11000),
(5, 'Dhaval Modi', 16000),
(6, 'Harish Gayakvad', 20000),
(7, 'Alkesh Nainvani', 13000),
(8, 'Shidharth Gohil', 15000);

-- --------------------------------------------------------

--
-- Table structure for table `photography_transaction`
--

CREATE TABLE `photography_transaction` (
  `photographytrans_id` int(4) NOT NULL,
  `regi_id` int(4) DEFAULT NULL,
  `sess_id` varchar(40) DEFAULT NULL,
  `photography_id` int(4) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `charge` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `photography_transaction`
--

INSERT INTO `photography_transaction` (`photographytrans_id`, `regi_id`, `sess_id`, `photography_id`, `date`, `charge`) VALUES
(1, 13, 's6j8927pms2e9o8rbphpivlph2', 1, '2014-04-30', 26000),
(2, 16, '2noenl7gv2f9iootc428k9l3a5', 2, '2014-06-10', 12000),
(5, 13, 'vb8d7hsqa123fde1ma3mcr8370', 2, '2014-08-10', 12000),
(6, 14, 'vb8d7hsqa123fde1ma3mcr8370', 4, '2014-07-20', 11000),
(7, 10, 'vb8d7hsqa123fde1ma3mcr8370', 5, '2014-08-17', 16000),
(8, 18, 'vb8d7hsqa123fde1ma3mcr8370', 7, '2014-09-20', 13000),
(9, 15, 'aabddgqulnbmofobsqdkcno9d4', 4, '2014-11-08', 11000),
(10, 17, 'aabddgqulnbmofobsqdkcno9d4', 7, '2014-09-12', 13000),
(11, 11, 'aabddgqulnbmofobsqdkcno9d4', 6, '2014-08-15', 20000),
(12, 16, 'aabddgqulnbmofobsqdkcno9d4', 6, '2014-12-30', 20000),
(13, 14, 'aabddgqulnbmofobsqdkcno9d4', 3, '2014-10-30', 10000),
(14, 9, 'ojuna7dbgftugb71k3vcpkb2v1', 1, '2014-08-11', 15000),
(15, 9, 'sntkdv0qtoubhr6ql3n74g5tb0', 1, '2018-03-31', 15000),
(16, 22, '768pqd6mgd1tghhrh6s52hjnu4', 7, '2018-04-04', 13000),
(17, 22, '34dgot803uplnk65qeiq3p3ss7', 5, '2018-04-29', 16000);

-- --------------------------------------------------------

--
-- Table structure for table `registration`
--

CREATE TABLE `registration` (
  `regi_id` int(4) NOT NULL,
  `first_name` varchar(20) DEFAULT NULL,
  `last_name` varchar(20) DEFAULT NULL,
  `address` varchar(150) DEFAULT NULL,
  `city_id` int(4) DEFAULT NULL,
  `pincode` bigint(12) DEFAULT NULL,
  `state_id` int(4) DEFAULT NULL,
  `phone_no` bigint(12) DEFAULT NULL,
  `email_id` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `registration`
--

INSERT INTO `registration` (`regi_id`, `first_name`, `last_name`, `address`, `city_id`, `pincode`, `state_id`, `phone_no`, `email_id`) VALUES
(6, 'Meha', 'Mehta', 'A/4,Prathma society,Maninagar', 3, 382443, 1, 7383977811, 'meha92@gmail.com'),
(9, 'Esha', 'Shah', '16/190,Anand nagar,navavadaj', 2, 382425, 1, 7383977811, 'esha@gmail.com'),
(10, 'Kinjal', 'Parekh', 'G/8,Narayan Park,Near Reliance Fresh', 21, 326599, 3, 8485960513, 'mm@gmail.com'),
(11, 'Komal', 'Patel', 'H/10,Shakti Apartment,Opp Vijay Park,Near Vishal nagar', 3, 382425, 1, 8460812681, 'komal@gmail.com'),
(13, 'Divya', 'Zaveri', 'A/19,Arvind Park,Opp. Asha Society,\r\nBhaduatnagar', 1, 382424, 1, 9865740123, 'divya88@yahoo.com'),
(14, 'Chaitasi', 'Pandya', 'B/49,\r\nIshavarnagar Society,\r\nJavaharlalchok', 21, 389652, 3, 8888662222, 'chaitasi90@yahoo.com'),
(15, 'Jalpa', 'Khatri', 'E-4,Ishan Society,Kalvada', 5, 389623, 1, 9865321240, 'jalpa88@yahoo.com'),
(16, 'Zeel', 'Mehta', 'A-5,Mukesh Society,Near Krishna Banglows', 16, 389623, 5, 9865740123, 'zeel92@gmail.com'),
(17, 'Aditya', 'Sonagara', 'A/18,Nikunj Society,Near Vishal nagar,Isanpur', 1, 382443, 1, 8141263214, 'adi1234@yahoo.com'),
(18, 'Bhavin', 'Patel', 'B/20,Prathama Society,Opp. Ambika Society,\r\nVadaj', 1, 380013, 1, 9632514201, 'bhavin25@gmail.com'),
(19, 'Mukta', 'Goswami', 'E-8,Ashirvad Apartment,\r\nBhimjipura,\r\nNava vadaj', 1, 380013, 1, 8855632140, 'mukta90@gmail.com'),
(20, 'wewewew', 'kkkkk', 'sddsdsdsd\r\nsds\r\ndsd\r\ns\r\nd', 10, 333333, 7, 8000897250, 'niyati.vnurture@gmai'),
(21, 'kamini', 'patel', 'mograwadi,valsad', 3, 396001, 1, 7567739191, 'kaminipatel118@gmail'),
(22, 'nikita', 'patel', 'abrama, valsad ', 39, 396001, 1, 9687752329, 'nikita0907@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `security`
--

CREATE TABLE `security` (
  `security_id` int(4) NOT NULL,
  `security_que` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `security`
--

INSERT INTO `security` (`security_id`, `security_que`) VALUES
(1, 'what is your favourite color?'),
(2, 'what is your childhood name?'),
(3, 'what is your school name?'),
(4, 'What is your favorite movie?'),
(5, 'What is your phone number?'),
(6, 'What is the name of your favorite childhood name?'),
(7, 'What was your favorite place to visit as a child?'),
(8, 'What is the country of your ultimate dream vacation?'),
(9, 'What was your dream job as a child? '),
(10, 'Where did you vacation last year?'),
(11, 'What was the make and model of your first car?'),
(12, 'any suggestion ?');

-- --------------------------------------------------------

--
-- Table structure for table `service_image`
--

CREATE TABLE `service_image` (
  `service_image_id` int(4) NOT NULL,
  `service_id` int(4) DEFAULT NULL,
  `image` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `service_image`
--

INSERT INTO `service_image` (`service_image_id`, `service_id`, `image`) VALUES
(1, 1, 'ar1.jpg'),
(2, 1, 'ar2.jpg'),
(3, 1, 'ar3.jpg'),
(4, 1, 'ar5.jpg'),
(5, 1, 'ar4.jpg'),
(6, 2, 'ch1.jpg'),
(7, 2, 'ch2.jpg'),
(8, 2, 'ch3.jpg'),
(9, 2, 'ch4.jpg'),
(10, 2, 'ch5.jpg'),
(11, 2, 'ch6.jpg'),
(12, 3, 'pnk1.jpg'),
(13, 3, 'pnk2.jpg'),
(14, 3, 'pnk3.jpg'),
(15, 3, 'pnk4.jpg'),
(16, 3, 'pnk5.jpg'),
(17, 3, 'pnk6.jpg'),
(18, 3, 'pnk7.jpg'),
(19, 3, 'pnk8.jpg'),
(20, 4, 'pr3.jpg'),
(21, 4, 'pr4.jpg'),
(22, 4, 'pr5.jpg'),
(23, 4, 'pr6.jpg'),
(24, 4, 'prl1.jpg'),
(25, 4, 'prl2.jpg'),
(26, 5, 'pk1.jpg'),
(27, 5, 'pk2.jpg'),
(28, 6, 'or1.jpg'),
(29, 6, 'or2.jpg'),
(30, 6, 'or3.jpg'),
(31, 6, 'or4.jpg'),
(32, 6, 'or5.jpg'),
(33, 7, 'ywl1.jpg'),
(34, 7, 'ywl2.jpg'),
(35, 7, 'ywl3.jpg'),
(36, 8, 'mk1.jpg'),
(37, 8, 'mk2.jpg'),
(38, 8, 'lk1.jpg'),
(39, 8, 'lk2.jpeg'),
(40, 8, 'lk3.jpg'),
(41, 8, 'lk5.jpg'),
(42, 9, 'tj1.jpg'),
(43, 9, 'tj2.JPG'),
(44, 9, 'tj4.JPG'),
(45, 10, 'wb1.jpg'),
(46, 10, 'wb2.jpg'),
(47, 10, 'wb3.png'),
(48, 10, 'wb4.jpg'),
(49, 10, 'wb5.jpg'),
(50, 11, 'doli-2.jpg'),
(51, 11, 'doli3.jpg'),
(52, 11, 'doli5.jpg'),
(53, 11, 'doli12.jpg'),
(54, 11, 'doli14s.JPG'),
(55, 12, 'horse3.jpeg'),
(56, 12, 'horse4.jpeg'),
(57, 12, 'horse5s.jpg'),
(58, 12, 'horse7.jpg'),
(59, 13, 'dj1.jpg'),
(60, 13, 'dj2.jpg'),
(61, 13, 'dj3.jpg'),
(62, 13, 'dj4.jpg'),
(63, 14, 'bb1.jpg'),
(64, 14, 'bb2.jpg'),
(65, 14, 'bb3.jpg'),
(66, 15, 'b1.png'),
(67, 15, 'b2.jpg'),
(68, 16, 'sg1.jpg'),
(69, 16, 'sg2.png');

-- --------------------------------------------------------

--
-- Table structure for table `service_master`
--

CREATE TABLE `service_master` (
  `service_id` int(4) NOT NULL,
  `service_name` varchar(50) DEFAULT NULL,
  `service_description` varchar(300) DEFAULT NULL,
  `charge` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `service_master`
--

INSERT INTO `service_master` (`service_id`, `service_name`, `service_description`, `charge`) VALUES
(1, 'Hall Decoration Arebic Theme', 'Arebic Style', 9000),
(2, 'Hall Decoration Chocolate Theme', 'Chocolate Style', 8000),
(3, 'Hall Decoration PinkTheme', 'Pink Flower Style', 15000),
(4, 'Hall Decoration White Purple Theme', 'White Purple Theme', 15000),
(5, 'Hall Decoration Peacock Theme', 'Peacock Theme', 20000),
(6, 'Hall Decoration Orange Theme', 'Orange Theme', 16000),
(7, 'Hall Decoration Yellow Theme', 'Yellow Theme', 18000),
(8, 'Hall Decoratio Mayur Kundan Theme', 'Mayur Kundan Theme', 14000),
(9, 'Hall Decoration Taaj Mahal Theme', 'Taaj Mahal Theme', 25000),
(10, 'Hall Decoration White and Blue Theme', 'White and Blue Theme', 18000),
(11, 'Dulhan Entry', 'Doli', 4000),
(12, 'Special Entry for Groome', 'Horse and Horse Cart', 6000),
(13, 'DJ', 'One Dj Operator and two top speaker', 8000),
(14, 'Band Baja', 'Fifteen Persons for one hour', 13000),
(15, 'Bouncer', 'Door Attendant/I.D. Checker,\r\nCrowd Monitor\r\nDeterrent for unwanted social behavior,\r\nBarrier for unwanted guests, party crashers.one bouncer is provided.', 13000),
(16, 'Security Guard', 'One Security guard for four hour', 4000);

-- --------------------------------------------------------

--
-- Table structure for table `service_transaction`
--

CREATE TABLE `service_transaction` (
  `servicetrans_id` int(4) NOT NULL,
  `regi_id` int(4) DEFAULT NULL,
  `sess_id` varchar(40) DEFAULT NULL,
  `service_id` int(4) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `charge` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `service_transaction`
--

INSERT INTO `service_transaction` (`servicetrans_id`, `regi_id`, `sess_id`, `service_id`, `date`, `charge`) VALUES
(1, 9, 'hhicl4bnhf776sm0uk7pdc3ma3', 2, '2014-04-30', 8000),
(2, 13, 'hhicl4bnhf776sm0uk7pdc3ma3', 2, '2014-04-29', 8000),
(5, 16, '801qn1hhhpupi9ucuas4dkcqq7', 3, '2014-07-15', 15000),
(7, 13, 'vb8d7hsqa123fde1ma3mcr8370', 3, '2014-08-10', 15000),
(8, 14, 'vb8d7hsqa123fde1ma3mcr8370', 5, '2014-07-20', 20000),
(9, 10, 'vb8d7hsqa123fde1ma3mcr8370', 9, '2014-08-17', 25000),
(10, 18, 'vb8d7hsqa123fde1ma3mcr8370', 6, '2014-09-20', 16000),
(11, 15, 'aabddgqulnbmofobsqdkcno9d4', 8, '2014-11-08', 14000),
(12, 17, 'aabddgqulnbmofobsqdkcno9d4', 6, '2014-09-12', 16000),
(13, 11, 'aabddgqulnbmofobsqdkcno9d4', 10, '2014-08-15', 18000),
(14, 16, 'aabddgqulnbmofobsqdkcno9d4', 5, '2014-12-30', 20000),
(15, 14, 'aabddgqulnbmofobsqdkcno9d4', 2, '2014-10-25', 8000),
(16, 9, 'ojuna7dbgftugb71k3vcpkb2v1', 8, '2014-08-11', 14000),
(17, 9, 'ojuna7dbgftugb71k3vcpkb2v1', 13, '2014-08-11', 8000),
(18, 9, 'sntkdv0qtoubhr6ql3n74g5tb0', 13, '2018-03-30', 8000),
(19, 9, 'nm4n0cerlpv8q9j3p72ma404e5', 7, '2018-03-31', 18000),
(20, 9, '3n13p2tubv32fs681qg9iuugr7', 5, '2018-04-02', 20000),
(21, 22, '768pqd6mgd1tghhrh6s52hjnu4', 12, '2018-04-04', 6000);

-- --------------------------------------------------------

--
-- Table structure for table `state`
--

CREATE TABLE `state` (
  `state_id` int(4) NOT NULL,
  `state_name` varchar(40) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `state`
--

INSERT INTO `state` (`state_id`, `state_name`) VALUES
(1, 'Gujarat'),
(2, 'West Bengal'),
(3, 'Maharastra'),
(4, 'Rajasthan'),
(5, 'Madhya Pradesh'),
(6, 'Jammu Kashmir'),
(7, 'Andhra Pradesh'),
(8, 'Punjab'),
(9, 'Utter Pradesh'),
(10, 'Delhi'),
(11, 'Asam'),
(12, 'Kerala');

-- --------------------------------------------------------

--
-- Table structure for table `subfood_master`
--

CREATE TABLE `subfood_master` (
  `subfood_id` int(4) NOT NULL,
  `food_id` int(4) DEFAULT NULL,
  `subfood_name` varchar(40) DEFAULT NULL,
  `description` varchar(1000) DEFAULT NULL,
  `price` bigint(20) DEFAULT NULL,
  `image` varchar(40) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `subfood_master`
--

INSERT INTO `subfood_master` (`subfood_id`, `food_id`, `subfood_name`, `description`, `price`, `image`) VALUES
(3, 3, 'Rajsthani Package One', 'One Soup(Tomato/Hot and Sour/Sweet Corn/Manchow),Green Salad,One Farsan(Lilwa ni Kachori/Mix Bhajiya/Veg.Cutlets),One Sweet(Gulab Jamun/Mung Dal Ka Halwa/Gajar ka Halwa),One Punjabi Veg.(Shahi Korma/Khoya Kaju/Bhindi/Chana Masala),One Dal/Kadhi,One Rice/ Pulav/Biriyani,Two Types Roti/Puri/Naan,One Chhas/Raita,One Dessert(Plain Ice Cream),Papad,Pickle,Chutney ', 275, 'f5.jpg'),
(4, 3, 'Rajasthani Package Two', 'One Soup(Minestron/Hot and Sour/French Onion/Chilli Beans),Green Salad,One Farsan(Khandwi/Paatra/Dal Bati),One Sweet(Kala Jamun/Mung Dal Ka Halwa/Gajar ka Halwa),One Punjabi Veg.(Veg.Nawabi/Veg. Kadai /Baigan Bhartha/Mix. Veg),One Dal/Kadhi,One Rice/ Pulav/Biriyani,Two Types Roti/Puri/Naan,One Chhas/Raita,One Dessert(Plain Ice Cream),Papad,Pickle,Chutney ', 285, 'f1.jpg'),
(8, 3, 'Rajasthani Package Three', 'One Welcome Drink(Pina Colada/Strawberry Punch)One Soup(Tomato/Hot and Sour/Sweet Corn/Manchow),One Starter(Veg.Lollipop/Corn Tikki/Crispy Veg.)One Salad,One Farsan(Lilwa ni Kachori/Mix Bhajiya/Veg.Cutlets),One Baked Dish(Macaroni with Pineapple),One Paneer(Kadai/Bhurjee/Butter Masala/Tikka Masala),One Sweet(Gulab Jamun/Mung Dal Ka Halwa/Gajar ka Halwa),One Veg.(Shahi Korma/Khoya Kaju/Bhindi/Chana Masala),One Dal/Kadhi,One Rice/ Pulav/Biriyani,Two Types Roti/Puri/Naan,One Chhas/Raita,One Ice Cream(Pineapple/Chocolate/Strawberry),Papad,Pickle,Chutney ', 299, 'f2.jpg'),
(9, 1, 'Gujarati Package One', 'One Soup(Tomato Corn Cheese/Broccoliand Almond/Sweet Corn/Wonton),Green Salad,One Farsan(Lilwa ni Kachori/Mix Bhajiya/Veg.Cutlets),One Sweet(Gulab Jamun/Mung Dal Ka Halwa/Gajar ka Halwa),One Punjabi Veg.(Shahi Korma/Khoya Kaju/Bhindi/Chana Masala),One Dal/Kadhi,One Rice/ Pulav/Biriyani,Two Types Roti/Puri/Naan,One Chhas/Raita,One Dessert(Plain Ice Cream),Papad,Pickle,Chutney ', 270, 'f3.jpg'),
(10, 1, 'Gujarati Package Two', 'One Baked Dish(Macaroni with Pineapple),One Soup(Tomato/Hot and Sour/Sweet Corn/Manchow),Green Salad,One Farsan(Dhokala/Khandvi/Banana Cutlets),One Sweet(Fruit Salad/Mango Ras/Angoori Basudi),One Punjabi Veg.(Shahi Korma/Khoya Kaju/Chana Masala),One Gujarati Veg.(Bharela Bhinda/Kela Nu Shaak/Sev Tomato)One Dal/Kadhi,One Rice/ Pulav/Biriyani,Two Types Roti/Puri/Naan,One Chhas/Raita,One Dessert(Plain Ice Cream),Papad,Pickle,Chutney ', 279, 'f7.jpg'),
(11, 1, 'Gujarati Package Three', 'One Welcome Drink(Fruit Punch/Pink Lady) One Soup(French Onion/Hot and Sour/Sweet Corn/Lemon Coriander), One Starter(Potato Chilli Dry/Hara Bhara Kebab/Corn Roll) One Salad, One Farsan(Lilwa ni Kachori/Mix Bhajiya/Veg.Cutlets), One Baked Dish(Macaroni with Pineapple), One Paneer(Kadai/Bhurjee/Butter Masala/Tikka Masala), One Sweet(Gulab Jamun/Mung Dal Ka Halwa/Gajar ka Halwa), One Veg.(Shahi Korma/Khoya Kaju/Bhindi/Chana Masala), One Dal/Kadhi, One Rice/ Pulav/Biriyani, Two Types Roti/Puri/Naan, One Chhas/Raita,One South Indian(Idli/Dosa),One Chinees(Noodels/Manchurian), One Ice Cream(Pineapple/Chocolate/Strawberry), Papad,Pickle, Chutney ', 399, 'f6.jpg'),
(12, 1, 'Gujarati Package Four', 'One Welcome Drink(Blue Paris/Pink Lady) One Soup(French Onion/Hot and Sour/Sweet Corn/Manchow), One Starter(Potato Chilli Dry/Hara Bhara Kebab/Chinees Bhel) One Salad, One Farsan(Lilwa ni Kachori/Mix Bhajiya/Veg.Cutlets), One Baked Dish(Macaroni with Pineapple), One Paneer(Kadai/Bhurjee/Butter Masala/Tikka Masala), One Sweet(Gulab Jamun/Mung Dal Ka Halwa/Gajar ka Halwa), One Veg.(Shahi Korma/Khoya Kaju/Bhindi/Chana Masala), One Dal/Kadhi, One Rice/ Pulav/Biriyani, Two Types Roti/Puri/Naan, One Chhas/Raita, One South Indian(Idli/Dosa), One Chinees(Noodels/Manchurian), One Ice Cream(Pineapple/Chocolate/Strawberry), Masala Papad,Pickle, Chutney ', 350, 'f8.jpeg'),
(13, 4, 'Punjabi Package One', 'One Welcome Drink(Strawberry Punch/Blue Lagoon) One Soup(French Onion/Hot and Sour/Sweet Corn/Lemon Coriander), One Starter(Potato Chilli Dry/Hara Bhara Kebab/Corn Roll) One Salad, One Farsan(Khaman/Paatra/Banana Cutlets), One Baked Dish(Macaroni without Pineapple), One Paneer(Palak/Bhurjee/Bhurji/Tikka Lababdar), One Sweet(Gulab Jamun/Mung Dal Ka Halwa/Gajar ka Halwa), One Veg.(Hyderabadi/Palak Corn Masala/Bhindi/Chana Masala), One Dal/Kadhi, One Rice/ Pulav/Biriyani, Two Types Roti/Puri/Naan, One Chhas/Raita, One South Indian(Idli/Dosa), One Chinees(Noodels/Manchurian), One Ice Cream(Pineapple/Chocolate/Strawberry), Papad,Pickle, Chutney ', 290, 'f4.jpg'),
(14, 4, 'Punjabi Package Two', 'One Welcome Drink(Fruit Punch/Pink Lady) One Soup(French Onion/Hot and Sour/Sweet Corn/Lemon Coriander), One Starter(Potato Chilli Dry/Hara Bhara Kebab/Corn Roll) One Salad, One Farsan(Lilwa ni Kachori/Mix Bhajiya/Veg.Cutlets), One Baked Dish(Baked Spaghetti), One Paneer(Kadai/Bhurjee/Butter Masala/Tikka Masala), One Sweet(Gulab Jamun/Mung Dal Ka Halwa/Gajar ka Halwa), One Veg.(Shahi Korma/Khoya Kaju/Bhindi/Chana Masala), One Dal/Kadhi, One Rice/ Pulav/Biriyani, Two Types Roti/Puri/Naan, One Chhas/Raita, One South Indian(Idli/Dosa), One Chinees(Noodels/Manchurian), One Ice Cream(Pineapple/Chocolate/Strawberry), Papad,Pickle, Chutney ', 375, 'f5.jpg'),
(15, 4, 'Punjabi Package Three', '  One Welcome Drink(Blue Paris/Pink Lady) One Soup(French Onion/Hot and Sour/Sweet Corn/Manchow), One Starter(Potato Chilli Dry/Hara Bhara Kebab/Chinees Bhel) One Salad, One Farsan(Lilwa ni Kachori/Mix Bhajiya/Veg.Cutlets), One Baked Dish(Macaroni with Pineapple), One Paneer(Kadai/Bhurjee/Butter Masala/Tikka Masala), One Sweet(Gulab Jamun/Mung Dal Ka Halwa/Gajar ka Halwa), One Veg.(Shahi Korma/Khoya Kaju/Bhindi/Chana Masala), One Dal/Kadhi, One Rice/ Pulav/Biriyani, Two Types Roti/Puri/Naan, One Chhas/Raita, One South Indian(Idli/Dosa), One Chinees(Noodels/Manchurian), One Ice Cream(Pineapple/Chocolate/Strawberry), Masala Papad,Pickle, Chutney ', 369, 'f12.jpeg'),
(16, 4, 'Punjabi Package Four', 'One Soup(Tomato Corn Cheese/Broccoliand Almond/Sweet Corn/Wonton), Green Salad,One South Indian(Idli/Dosa/Mendu Vada), One Farsan(Lilwa ni Kachori/Mix Bhajiya/Veg.Cutlets), One Sweet(Gulab Jamun/Mung Dal Ka Halwa/Gajar ka Halwa), One Punjabi Veg.(Shahi Korma/Khoya Kaju/Bhindi/Chana Masala), One Dal/Kadhi, One Rice/ Pulav/Biriyani, Two Types Roti/Puri/Naan, One Chhas/Raita, One Dessert(Plain Ice Cream), Papad Roasted,Pickle, Chutney ', 280, 'f9.JPG'),
(17, 5, 'Chinees Package One', 'One Welcome Drink(Fruit Punch/Pink Lady), One Soup(French Onion/Hot and Sour/Sweet Corn/Lemon Coriander), One Starter(Potato Chilli Dry/Hara Bhara Kebab/Corn Roll) One Salad, One Farsan(Lilwa ni Kachori/Mix Bhajiya/Veg.Cutlets), One Baked Dish(Macaroni with Pineapple), One Paneer(Kadai/Bhurjee/Butter Masala/Tikka Masala), One Sweet(Gulab Jamun/Mung Dal Ka Halwa/Gajar ka Halwa), One Veg.(Shahi Korma/Khoya Kaju/Bhindi/Chana Masala), One Dal/Kadhi, One Rice/ Pulav/Biriyani, Two Types Roti/Puri/Naan, One Chhas/Raita, One South Indian(Idli/Dosa), Two Chinees(Noodels/Manchurian/Chinees Pulav), One Ice Cream(Pineapple/Chocolate/Strawberry), Papad,Pickle, Chutney ', 270, 'f8.jpeg'),
(18, 5, 'Chinees Package Two', 'One Welcome Drink(Strawberry Punch/Blue Lagoon) One Soup(French Onion/Hot and Sour/Sweet Corn/Lemon Coriander), One Starter(Potato Chilli Dry/Hara Bhara Kebab/Corn Roll) One Salad, One Farsan(Khaman/Paatra/Banana Cutlets), One Baked Dish(Macaroni without Pineapple), One Paneer(Palak/Bhurjee/Bhurji/Tikka Lababdar), One Sweet(Gulab Jamun/Mung Dal Ka Halwa/Gajar ka Halwa), One Veg.(Hyderabadi/Palak Corn Masala/Bhindi/Chana Masala), One Dal/Kadhi, One Rice/ Pulav/Biriyani, Two Types Roti/Puri/Naan, One Chhas/Raita, One South Indian(Idli/Dosa), One Chinees(Noodels/Manchurian), One Ice Cream(Pineapple/Chocolate/Strawberry), Papad,Pickle, Chutney ', 280, 'f7.jpg'),
(19, 7, 'South Indian Package One', ' One Welcome Drink(Fruit Punch/Pink Lady) One Soup(French Onion/Hot and Sour/Sweet Corn/Lemon Coriander), One Starter(Potato Chilli Dry/Hara Bhara Kebab/Corn Roll) One Salad, One Farsan(Lilwa ni Kachori/Mix Bhajiya/Veg.Cutlets), One Baked Dish(Baked Spaghetti), One Paneer(Kadai/Bhurjee/Butter Masala/Tikka Masala), One Sweet(Gulab Jamun/Mung Dal Ka Halwa/Gajar ka Halwa), One Veg.(Shahi Korma/Khoya Kaju/Bhindi/Chana Masala), One Dal/Kadhi, One Rice/ Pulav/Biriyani, Two Types Roti/Puri/Naan, One Chhas/Raita, One South Indian(Idli/Dosa/Lemon Rice/Rava Dosa/Mendu Vada), One Ice Cream(Pineapple/Chocolate/Strawberry), Papad,Pickle, Chutney ', 320, 'f11.jpg'),
(20, 7, 'South Indian Package Two', 'One Welcome Drink(Blue Lagoon) One Soup(French Onion/Hot and Sour/Sweet Corn/Lemon Coriander), One Starter(Potato Chilli Dry/Hara Bhara Kebab/Corn Roll) One Salad, One Farsan(Khaman/Paatra/Banana Cutlets), One Baked Dish(Macaroni without Pineapple), One Paneer(Palak/Bhurjee/Bhurji/Tikka Lababdar), One Sweet(Gulab Jamun/Mung Dal Ka Halwa/Gajar ka Halwa), One Veg.(Hyderabadi/Palak Corn Masala/Bhindi/Chana Masala), One Dal/Kadhi, One Rice/ Pulav/Biriyani, Two Types Roti/Puri/Naan, One Chhas/Raita, Two South Indian(Idli/Dosa/Rava Idli/), One Ice Cream(Pineapple/Chocolate/Strawberry), Papad,Pickle, Chutney ', 220, 'f12.jpeg'),
(21, 9, 'Italian Package One', ' One Welcome Drink(Blue Paris/Pink Lady) One Soup(French Onion/Hot and Sour/Sweet Corn/Manchow), One Starter(Potato Chilli Dry/Hara Bhara Kebab/Chinees Bhel) One Salad, One Farsan(Lilwa ni Kachori/Mix Bhajiya/Veg.Cutlets), One Baked Dish(Macaroni with Pineapple), One Paneer(Kadai/Bhurjee/Butter Masala/Tikka Masala), One Sweet(Gulab Jamun/Mung Dal Ka Halwa/Gajar ka Halwa), One Veg.(Shahi Korma/Khoya Kaju/Bhindi/Chana Masala), One Dal/Kadhi, One Rice/ Pulav/Biriyani, Two Types Roti/Puri/Naan, One Chhas/Raita, Two Italian(Pasta Mista/Spaghetti NapoLetin/Penne Pasta),  One Ice Cream(Pineapple/Chocolate/Strawberry), Masala Papad,Pickle, Chutney ', 290, 'f6.jpg'),
(22, 9, 'Italian Package Two', ' One Baked Dish(Macaroni with Pineapple), One Soup(Tomato/Hot and Sour/Sweet Corn/Manchow), Green Salad, One Farsan(Dhokala/Khandvi/Banana Cutlets), One Sweet(Fruit Salad/Mango Ras/Angoori Basudi), One Punjabi Veg.(Shahi Korma/Khoya Kaju/Chana Masala), One Gujarati Veg.(Bharela Bhinda/Kela Nu Shaak/Sev Tomato) One Dal/Kadhi, One Rice/ Pulav/Biriyani, Two Types Roti/Puri/Naan,Two Italian(Fussilli Ala Capeleno/Fussilli Al Freso/Pasta Mista), One Chhas/Raita, One Dessert(Plain Ice Cream), Papad,Pickle, Chutney ', 375, 'f12.jpeg'),
(23, 10, 'Maxican Package One', ' One Welcome Drink(Fruit Punch/Pink Lady) One Soup(French Onion/Hot and Sour/Sweet Corn/Lemon Coriander), One Starter(Potato Chilli Dry/Hara Bhara Kebab/Corn Roll) One Salad, One Farsan(Lilwa ni Kachori/Mix Bhajiya/Veg.Cutlets), One Baked Dish(Baked Spaghetti), One Paneer(Kadai/Bhurjee/Butter Masala/Tikka Masala), One Sweet(Gulab Jamun/Mung Dal Ka Halwa/Gajar ka Halwa), One Veg.(Shahi Korma/Khoya Kaju/Bhindi/Chana Masala), One Dal/Kadhi, One Rice/ Pulav/Biriyani, Two Types Roti/Puri/Naan, One Chhas/Raita, One South Indian(Idli/Dosa), Two Maxican(MexicanTrio/Nachos/Taccos/Cheese Sauce), One Ice Cream(Pineapple/Chocolate/Strawberry), Papad,Pickle, Chutney ', 290, 'f13.jpg'),
(24, 10, 'Maxican Package Two', ' One Welcome Drink(Blue Paris/Pink Lady) One Soup(French Onion/Hot and Sour/Sweet Corn/Manchow), One Starter(Potato Chilli Dry/Hara Bhara Kebab/Chinees Bhel) One Salad, One Farsan(Lilwa ni Kachori/Mix Bhajiya/Veg.Cutlets), One Baked Dish(Macaroni with Pineapple), One Paneer(Kadai/Bhurjee/Butter Masala/Tikka Masala), One Sweet(Gulab Jamun/Mung Dal Ka Halwa/Gajar ka Halwa), One Veg.(Shahi Korma/Khoya Kaju/Bhindi/Chana Masala), One Dal/Kadhi, One Rice/ Pulav/Biriyani, Two Types Roti/Puri/Naan, One Chhas/Raita, Two Maxican(Tostadas/Cheese Sauce/Taccos/Nachos), One Ice Cream(Pineapple/Chocolate/Strawberry), Masala Papad,Pickle, Chutney ', 285, 'f4.jpg'),
(25, 11, 'Nudals', 'famous chinese food and with different types', 300, 'f13.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `user_details`
--

CREATE TABLE `user_details` (
  `first_name` varchar(20) DEFAULT NULL,
  `last_name` varchar(20) DEFAULT NULL,
  `address` varchar(150) DEFAULT NULL,
  `city_name` varchar(40) DEFAULT NULL,
  `state_name` varchar(40) DEFAULT NULL,
  `phone_no` bigint(12) DEFAULT NULL,
  `email_id` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `vidhi_master`
--

CREATE TABLE `vidhi_master` (
  `vidhi_id` int(4) NOT NULL,
  `vidhi_name` varchar(40) DEFAULT NULL,
  `charge` bigint(20) DEFAULT NULL,
  `image` varchar(40) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `vidhi_master`
--

INSERT INTO `vidhi_master` (`vidhi_id`, `vidhi_name`, `charge`, `image`) VALUES
(1, 'Hindu Wedding', 8000, 'hinduvidhi.jpg'),
(2, 'Maharashtrian Wedding', 9000, 'marathividhi.jpg'),
(3, 'Kashmiri Wedding', 6000, 'kashmirividhi.jpg'),
(4, 'Christian Wedding', 7000, 'christianvidhi.jpg'),
(5, 'Bengali Wedding', 6800, 'bengalividhi.jpg'),
(6, 'Punjabi Wedding', 8500, 'punjabividhi.jpg'),
(7, 'Muslim Wedding', 11000, 'muslimvidhi.jpg'),
(8, 'Parsi Wedding', 10500, 'parsividhi.jpg'),
(9, 'Marwari Wedding', 8800, 'marvadividhi.jpg'),
(10, 'Tamil Wedding', 11000, 'tamilvidhi.jpg'),
(11, 'Telugu Wedding', 9800, 'teluguvidhi.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `vidhi_transaction`
--

CREATE TABLE `vidhi_transaction` (
  `vidhitrans_id` int(4) NOT NULL,
  `regi_id` int(4) DEFAULT NULL,
  `sess_id` varchar(40) DEFAULT NULL,
  `vidhi_id` int(4) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `charge` bigint(20) DEFAULT NULL,
  `description` varchar(300) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `vidhi_transaction`
--

INSERT INTO `vidhi_transaction` (`vidhitrans_id`, `regi_id`, `sess_id`, `vidhi_id`, `date`, `charge`, `description`) VALUES
(1, 16, '2noenl7gv2f9iootc428k9l3a5', 1, '2014-06-10', 8000, ''),
(2, 16, '801qn1hhhpupi9ucuas4dkcqq7', 2, '2014-07-15', 9000, ''),
(4, 13, 'vb8d7hsqa123fde1ma3mcr8370', 1, '2014-08-10', 8000, ''),
(5, 14, 'vb8d7hsqa123fde1ma3mcr8370', 6, '2014-07-20', 8500, ''),
(6, 10, 'vb8d7hsqa123fde1ma3mcr8370', 9, '2014-08-17', 8800, ''),
(7, 18, 'vb8d7hsqa123fde1ma3mcr8370', 1, '2014-09-20', 8000, ''),
(8, 15, 'aabddgqulnbmofobsqdkcno9d4', 11, '2014-11-08', 9800, ''),
(9, 17, 'aabddgqulnbmofobsqdkcno9d4', 1, '2014-09-12', 8000, ''),
(10, 11, 'aabddgqulnbmofobsqdkcno9d4', 5, '2014-08-15', 6800, ''),
(11, 16, 'aabddgqulnbmofobsqdkcno9d4', 8, '2014-12-30', 10500, ''),
(12, 14, 'aabddgqulnbmofobsqdkcno9d4', 2, '2014-10-25', 9000, ''),
(13, 9, 'ojuna7dbgftugb71k3vcpkb2v1', 1, '2014-08-11', 8000, ''),
(14, 9, 'sntkdv0qtoubhr6ql3n74g5tb0', 4, '2018-03-31', 7000, ''),
(15, 22, '768pqd6mgd1tghhrh6s52hjnu4', 1, '2018-04-04', 8000, '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `city`
--
ALTER TABLE `city`
  ADD PRIMARY KEY (`city_id`);

--
-- Indexes for table `enquiry`
--
ALTER TABLE `enquiry`
  ADD PRIMARY KEY (`enquiry_id`);

--
-- Indexes for table `food_master`
--
ALTER TABLE `food_master`
  ADD PRIMARY KEY (`food_id`);

--
-- Indexes for table `food_transaction`
--
ALTER TABLE `food_transaction`
  ADD PRIMARY KEY (`foodtrans_id`);

--
-- Indexes for table `hall_master`
--
ALTER TABLE `hall_master`
  ADD PRIMARY KEY (`hall_id`);

--
-- Indexes for table `hall_transaction`
--
ALTER TABLE `hall_transaction`
  ADD PRIMARY KEY (`halltrans_id`);

--
-- Indexes for table `hotel_master`
--
ALTER TABLE `hotel_master`
  ADD PRIMARY KEY (`hotel_id`);

--
-- Indexes for table `hotel_transaction`
--
ALTER TABLE `hotel_transaction`
  ADD PRIMARY KEY (`hoteltrans_id`);

--
-- Indexes for table `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`login_id`);

--
-- Indexes for table `mehndi_master`
--
ALTER TABLE `mehndi_master`
  ADD PRIMARY KEY (`mehndi_id`);

--
-- Indexes for table `mehndi_transaction`
--
ALTER TABLE `mehndi_transaction`
  ADD PRIMARY KEY (`mehnditrans_id`);

--
-- Indexes for table `payment`
--
ALTER TABLE `payment`
  ADD PRIMARY KEY (`payment_id`);

--
-- Indexes for table `photo`
--
ALTER TABLE `photo`
  ADD PRIMARY KEY (`photo_id`);

--
-- Indexes for table `photography_master`
--
ALTER TABLE `photography_master`
  ADD PRIMARY KEY (`photography_id`);

--
-- Indexes for table `photography_transaction`
--
ALTER TABLE `photography_transaction`
  ADD PRIMARY KEY (`photographytrans_id`);

--
-- Indexes for table `registration`
--
ALTER TABLE `registration`
  ADD PRIMARY KEY (`regi_id`);

--
-- Indexes for table `security`
--
ALTER TABLE `security`
  ADD PRIMARY KEY (`security_id`);

--
-- Indexes for table `service_image`
--
ALTER TABLE `service_image`
  ADD PRIMARY KEY (`service_image_id`);

--
-- Indexes for table `service_master`
--
ALTER TABLE `service_master`
  ADD PRIMARY KEY (`service_id`);

--
-- Indexes for table `service_transaction`
--
ALTER TABLE `service_transaction`
  ADD PRIMARY KEY (`servicetrans_id`);

--
-- Indexes for table `state`
--
ALTER TABLE `state`
  ADD PRIMARY KEY (`state_id`);

--
-- Indexes for table `subfood_master`
--
ALTER TABLE `subfood_master`
  ADD PRIMARY KEY (`subfood_id`);

--
-- Indexes for table `vidhi_master`
--
ALTER TABLE `vidhi_master`
  ADD PRIMARY KEY (`vidhi_id`);

--
-- Indexes for table `vidhi_transaction`
--
ALTER TABLE `vidhi_transaction`
  ADD PRIMARY KEY (`vidhitrans_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `city`
--
ALTER TABLE `city`
  MODIFY `city_id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;
--
-- AUTO_INCREMENT for table `enquiry`
--
ALTER TABLE `enquiry`
  MODIFY `enquiry_id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
--
-- AUTO_INCREMENT for table `food_master`
--
ALTER TABLE `food_master`
  MODIFY `food_id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
--
-- AUTO_INCREMENT for table `food_transaction`
--
ALTER TABLE `food_transaction`
  MODIFY `foodtrans_id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;
--
-- AUTO_INCREMENT for table `hall_master`
--
ALTER TABLE `hall_master`
  MODIFY `hall_id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=198;
--
-- AUTO_INCREMENT for table `hall_transaction`
--
ALTER TABLE `hall_transaction`
  MODIFY `halltrans_id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;
--
-- AUTO_INCREMENT for table `hotel_master`
--
ALTER TABLE `hotel_master`
  MODIFY `hotel_id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=243;
--
-- AUTO_INCREMENT for table `hotel_transaction`
--
ALTER TABLE `hotel_transaction`
  MODIFY `hoteltrans_id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;
--
-- AUTO_INCREMENT for table `login`
--
ALTER TABLE `login`
  MODIFY `login_id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;
--
-- AUTO_INCREMENT for table `mehndi_master`
--
ALTER TABLE `mehndi_master`
  MODIFY `mehndi_id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
--
-- AUTO_INCREMENT for table `mehndi_transaction`
--
ALTER TABLE `mehndi_transaction`
  MODIFY `mehnditrans_id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;
--
-- AUTO_INCREMENT for table `payment`
--
ALTER TABLE `payment`
  MODIFY `payment_id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;
--
-- AUTO_INCREMENT for table `photo`
--
ALTER TABLE `photo`
  MODIFY `photo_id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;
--
-- AUTO_INCREMENT for table `photography_master`
--
ALTER TABLE `photography_master`
  MODIFY `photography_id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
--
-- AUTO_INCREMENT for table `photography_transaction`
--
ALTER TABLE `photography_transaction`
  MODIFY `photographytrans_id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;
--
-- AUTO_INCREMENT for table `registration`
--
ALTER TABLE `registration`
  MODIFY `regi_id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;
--
-- AUTO_INCREMENT for table `security`
--
ALTER TABLE `security`
  MODIFY `security_id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
--
-- AUTO_INCREMENT for table `service_image`
--
ALTER TABLE `service_image`
  MODIFY `service_image_id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=70;
--
-- AUTO_INCREMENT for table `service_master`
--
ALTER TABLE `service_master`
  MODIFY `service_id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;
--
-- AUTO_INCREMENT for table `service_transaction`
--
ALTER TABLE `service_transaction`
  MODIFY `servicetrans_id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;
--
-- AUTO_INCREMENT for table `state`
--
ALTER TABLE `state`
  MODIFY `state_id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
--
-- AUTO_INCREMENT for table `subfood_master`
--
ALTER TABLE `subfood_master`
  MODIFY `subfood_id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;
--
-- AUTO_INCREMENT for table `vidhi_master`
--
ALTER TABLE `vidhi_master`
  MODIFY `vidhi_id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
--
-- AUTO_INCREMENT for table `vidhi_transaction`
--
ALTER TABLE `vidhi_transaction`
  MODIFY `vidhitrans_id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
