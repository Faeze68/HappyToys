-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 30, 2025 at 05:42 PM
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
-- Database: `happytoys`
--

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_id`, `admin_name`, `email`, `password`) VALUES
(1, 'Admin1', 'admin1@example.com', 'adminpass1'),
(2, 'Admin2', 'admin2@example.com', 'adminpass2'),
(3, 'Admin3', 'admin3@example.com', 'adminpass3'),
(4, 'Admin4', 'admin4@example.com', 'adminpass4'),
(5, 'Admin5', 'admin5@example.com', 'adminpass5');

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`customer_id`, `customer_name`, `email`, `password`, `address`) VALUES
(1, 'Julia Martin', 'user1@example.com', 'pass1', '121 Toy Street'),
(2, 'Ethan Brown', 'user2@example.com', 'pass2', '207 Toy Street'),
(3, 'Sophia Taylor', 'user3@example.com', 'pass3', '288 Toy Street'),
(4, 'Luna Martin', 'user4@example.com', 'pass4', '546 Toy Street'),
(5, 'Nina Lopez', 'user5@example.com', 'pass5', '576 Toy Street'),
(6, 'Bob Taylor', 'user6@example.com', 'pass6', '584 Toy Street'),
(7, 'Ian Anderson', 'user7@example.com', 'pass7', '971 Toy Street'),
(8, 'Ian Anderson', 'user8@example.com', 'pass8', '158 Toy Street'),
(9, 'Charlie Martin', 'user9@example.com', 'pass9', '127 Toy Street'),
(10, 'Quinn Martin', 'user10@example.com', 'pass10', '843 Toy Street'),
(11, 'Quinn Martin', 'user11@example.com', 'pass11', '392 Toy Street'),
(12, 'Julia Brown', 'user12@example.com', 'pass12', '356 Toy Street'),
(13, 'Fiona Anderson', 'user13@example.com', 'pass13', '744 Toy Street'),
(14, 'Bob Anderson', 'user14@example.com', 'pass14', '887 Toy Street'),
(15, 'Oliver Lopez', 'user15@example.com', 'pass15', '393 Toy Street'),
(16, 'Hannah Lee', 'user16@example.com', 'pass16', '633 Toy Street'),
(17, 'Fiona Brown', 'user17@example.com', 'pass17', '564 Toy Street'),
(18, 'Kevin Smith', 'user18@example.com', 'pass18', '770 Toy Street'),
(19, 'Luna Lee', 'user19@example.com', 'pass19', '550 Toy Street'),
(20, 'Bob Smith', 'user20@example.com', 'pass20', '601 Toy Street'),
(24, 'Julia Smith', 'juliaSmith@example.com', 'julias', '123 toys street'),
(35, 'Ali', 'newuser@example.com', '12356', '345 adderss'),
(36, 'Ali', 'ali@example.com', 'adminpass1', '234 street'),
(37, 'Ahmad', 'ahmad@example.com', 'adminpass1', '456 street');

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`product_id`, `product_name`, `category`, `price`, `image_url`, `description`) VALUES
(1, 'dinosaur', 'Animals', 15.00, 'images/product_img/toy1.jpg', 'Plastic Dinosaur Toys'),
(2, 'Sheep', 'Plush', 13.00, 'images/product_img/toy2.jpg', 'White Sheep Plush Toy'),
(3, 'car', 'Vehicles', 16.00, 'images/product_img/toy3.jpg', 'Assorted-color Car Toys'),
(4, 'Flamingo Ring', 'Outdoor', 10.00, 'images/product_img/toy4.jpg', 'Pink Flamingo Inflatable Ring and Green Inflatable Ring on Swimming Pool'),
(5, 'Duck Set', 'Bath Toys', 11.99, 'images/product_img/toy5.jpg', 'Yellow Duck Toy Beside Green Duck Toy'),
(6, 'Princess Set', 'Dolls', 29.00, 'images/product_img/toy6.jpg', 'Three Disney Princesses'),
(7, 'Ride-on Toy Car', 'Vehicles', 30.00, 'images/product_img/toy7.jpg', 'Red and Black Ride on Toy Car on Green Grass'),
(8, 'Playmobil Figures', 'Action Figures', 16.99, 'images/product_img/toy8.jpg', 'Playmobil Figures Forming a Line'),
(9, 'Photo Statue Toy', 'Figurines', 9.99, 'images/product_img/toy9.jpg', 'Man Taking Photo Of Man Standing Beside Him Holding Press Microphone Statu'),
(10, 'Toy Oven', 'Pretend Play', 22.50, 'images/product_img/toy10.jpg', 'White Oven in Brown Wooden Rack'),
(11, 'Ball Pit Set', 'Indoor Toys', 18.00, 'images/product_img/toy11.jpg', 'Photo of Ball Pit Balls'),
(12, 'Wall-E Toy', 'Robots', 24.99, 'images/product_img/toy12.jpg', 'Wall-e Die-cast Model'),
(13, 'Gray Bear Plush', 'Plush', 13.99, 'images/product_img/toy13.jpg', 'Gray Bear Plush Toy'),
(14, 'Mario & Yoshi', 'Gaming Toys', 21.50, 'images/product_img/toy14.jpg', 'Super Mario and Yoshi Plastic'),
(15, 'Tomica Cars', 'Vehicles', 18.25, 'images/product_img/toy15.jpg', 'Tomica Cars Collections'),
(16, 'Sheep 2', 'Plush', 12.49, 'images/product_img/toy16.jpg', 'Blue And Yellow Sheep Plastic Toy'),
(17, 'Fidget Spinner', 'Fidget Toys', 8.99, 'images/product_img/toy17.jpg', 'Yellow Tri-spinner Fidget Toy'),
(18, 'Animal Ball Pins', 'Sports', 14.25, 'images/product_img/toy18.jpg', 'Multicolored Animal Balling Ball Pins'),
(19, 'Wooden Blocks', 'Educational', 16.00, 'images/product_img/toy19.jpg', 'Wooden Learning Block'),
(20, 'Boy & Girl Bench', 'Figurines', 19.50, 'images/product_img/toy20.jpg', 'Boy and Girl Sitting on Bench Toy'),
(22, 'new toys', 'animal', 40.00, 'images/ toy21', 'plastic'),
(23, 'new toys1', 'animal', 10.00, 'images/ toy21', 'animal plastic');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
