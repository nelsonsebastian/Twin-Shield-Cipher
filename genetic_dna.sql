-- phpMyAdmin SQL Dump
-- version 4.1.12
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1
-- Generation Time: Apr 18, 2024 at 08:10 AM
-- Server version: 5.6.16
-- PHP Version: 5.5.11

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `genetic_dna`
--

-- --------------------------------------------------------

--
-- Table structure for table `fileupload`
--

CREATE TABLE IF NOT EXISTS `fileupload` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `message` varchar(255) NOT NULL,
  `file` text NOT NULL,
  `receiver` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=28 ;

--
-- Dumping data for table `fileupload`
--

INSERT INTO `fileupload` (`id`, `user_id`, `message`, `file`, `receiver`) VALUES
(1, 2, 'good morning. im roshan', 'running.jpg', '1'),
(2, 2, 'good morning. im roshan', 'running.jpg', '1'),
(3, 1, 'hello jesbin. Im anandhu here', 'iso.png', '2'),
(4, 2, 'can you do me a favour', 'egac.png', '1'),
(5, 1, 'hello goodmorning...', 'safe.jpg', '2'),
(6, 2, '', 'CURBPARK.png', '1'),
(7, 2, '', 'CURBPARK.png', '1'),
(8, 2, '', '2023-05-08-07-57-24-2--341424.pdf', '1'),
(9, 1, '', 'videoplayback (1).mp4', '2'),
(10, 2, '', 'screen-capture.webm', '1'),
(11, 1, '', 'a.mp4', '2'),
(12, 1, '', 'python_brochure.pdf', '2'),
(13, 1, '', 'slideshare-downloader.html', '3'),
(14, 1, '', 'pexels-arthouse-studio-4413739.jpg', '3'),
(15, 2, '', '7ad795ea11b01effecaacb770c265710.png', '1'),
(16, 2, '', 'SMS Spam Detection using Machine Learning and Deep Learning Techniques.pdf', '3'),
(17, 2, '', 'coding questions.pdf', '3'),
(18, 2, '', 'members.csv', '1'),
(19, 2, '', 'Momskitchen update.pdf', '3'),
(20, 2, '', 'Momskitchen update.pdf', '3'),
(21, 2, '', 'Momskitchen update.pdf', '3'),
(22, 2, '', 'Momskitchen update.pdf', '3'),
(23, 1, '', 'file (1).php', '2'),
(24, 1, '', 'leya.pdf', '4'),
(25, 2, '', 'slide_1.jpg', '1'),
(26, 1, '', 'download.pdf', '2'),
(27, 1, '', 'a.mp4', '2');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE IF NOT EXISTS `user` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `password` int(30) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=5 ;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `name`, `email`, `phone`, `password`) VALUES
(1, 'Mike', 'mike@gmail.com', '7355612288', 123),
(2, 'Joel', 'joel@gmail.com', '7355612258', 123),
(3, 'laura', 'laura@gmail.com', '8745298724', 123),
(4, 'jerin', 'jerinjames707@gmail.com', '7554422189', 123);

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
