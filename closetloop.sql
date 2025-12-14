-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 06, 2025 at 10:45 PM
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
-- Database: `closetloop`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `Id` int(11) NOT NULL,
  `category_name` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`Id`, `category_name`, `created_at`, `updated_at`) VALUES
(2, 'Sarees', '2025-10-06 16:30:40', '2025-10-06 16:31:14'),
(3, 'Dresses', '2025-10-06 16:31:23', '2025-10-06 16:31:23'),
(4, 'Gowns', '2025-10-06 16:31:29', '2025-10-06 16:31:29'),
(5, 'Lehengas', '2025-10-06 16:31:37', '2025-10-06 16:31:37'),
(6, 'Tops', '2025-10-06 16:31:49', '2025-10-06 16:31:49'),
(7, 'Kurtis', '2025-10-06 16:31:56', '2025-10-06 16:31:56'),
(8, 'Ethnic Wear ', '2025-10-06 16:32:05', '2025-10-06 19:45:31'),
(10, 'Sherwanis', '2025-10-06 16:33:12', '2025-10-06 16:33:12'),
(11, 'Suits', '2025-10-06 16:33:17', '2025-10-06 16:33:17'),
(12, 'Blazers', '2025-10-06 16:33:28', '2025-10-06 16:33:28'),
(13, 'Kurtas', '2025-10-06 16:33:44', '2025-10-06 16:33:44');

-- --------------------------------------------------------

--
-- Table structure for table `feedbacks`
--

CREATE TABLE `feedbacks` (
  `Id` int(11) NOT NULL,
  `firstname` varchar(50) DEFAULT NULL,
  `lastname` varchar(50) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `contact_no` int(11) DEFAULT NULL,
  `message` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedbacks`
--

INSERT INTO `feedbacks` (`Id`, `firstname`, `lastname`, `email`, `contact_no`, `message`) VALUES
(6, 'Alisha', 'Rajput', 'alisha@gmail.com', 2147483647, 'I love the variety of styles Closet Loop offers. The quality of the clothes is amazing. Delivery was super fast. Highly recommended!'),
(7, 'Hala', 'Khan', 'haladawood2828@gmail.com', 2147483647, 'Affordable and trendy clothing, exactly what I needed. The customer service is very friendly. Easy rental process. I’ll definitely come back'),
(8, 'Hassan', 'Ali', 'hassan55@gmail.com', 2147483647, 'Closet Loop makes renting clothes so convenient. Everything arrives in perfect condition. The app/website is very user-friendly. A must-try service!'),
(10, 'Hania', 'Amir', 'hania@gmail.com', 2147483647, 'I’ve rented multiple times and never had an issue. Clothes are always clean and delivered on time. Pricing is fair. Closet Loop rocks!');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `order_date` datetime NOT NULL DEFAULT current_timestamp(),
  `rental_start_date` date NOT NULL,
  `rental_days` int(11) NOT NULL,
  `return_date` date NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_email` varchar(255) NOT NULL,
  `customer_phone` varchar(20) NOT NULL,
  `shipping_address` varchar(255) NOT NULL,
  `shipping_city` varchar(100) NOT NULL,
  `shipping_zip` varchar(20) NOT NULL,
  `original_price` decimal(10,2) NOT NULL,
  `security_deposit` decimal(10,2) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `order_items_json` text NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `order_status` varchar(50) NOT NULL DEFAULT 'Pending',
  `invoice_file` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `user_id`, `order_date`, `rental_start_date`, `rental_days`, `return_date`, `customer_name`, `customer_email`, `customer_phone`, `shipping_address`, `shipping_city`, `shipping_zip`, `original_price`, `security_deposit`, `total_amount`, `order_items_json`, `payment_method`, `order_status`, `invoice_file`) VALUES
(1, 3, '2025-10-03 17:16:00', '2025-10-24', 3, '2025-10-27', 'Yumna', 'yumna@gmail.com', '0321-3880737', 'Abc', 'Karachi', '75100', 12000.00, 24000.00, 36000.00, '[{\"id\":\"7\",\"name\":\"cat\",\"price\":\"12000.00\",\"quantity\":2,\"image\":\"uploads/1759350552_kitty.jpg\"}]', 'COD', 'Processing', NULL),
(2, 3, '2025-10-03 17:17:39', '2025-10-24', 7, '2025-10-31', 'Yumna', 'yumna@gmail.com', '0321-3880737', 'Abc', 'Karachi', '75100', 12000.00, 24000.00, 36000.00, '[{\"id\":\"7\",\"name\":\"cat\",\"price\":\"12000.00\",\"quantity\":2,\"image\":\"uploads/1759350552_kitty.jpg\"}]', 'COD', 'Processing', 'invoices/invoice-order-2.pdf'),
(3, 3, '2025-10-03 17:18:57', '2025-10-31', 10, '2025-11-10', 'ydeehfcuhd', 'dfcedhj@gmail.com', '5678-8765313', 'edfe', 'fdrgf', '45678', 1440.00, 2880.00, 4320.00, '[{\"id\":\"8\",\"name\":\"Nocturn Bliss - 3 Pc\",\"price\":\"1440.00\",\"quantity\":1,\"image\":\"uploads/1759397701_nocturn.webp\"}]', 'COD', 'Processing', NULL),
(4, 4, '2025-10-06 13:49:14', '2025-10-21', 7, '2025-10-28', 'Hala Haroon', 'halaharoon56@gmail.com', '03122497999', 'House NO 142E, E-Market Block No.6 PECHS Karachi', 'Karachi', '74000', 1440.00, 2880.00, 4320.00, '[{\"id\":\"8\",\"name\":\"Nocturn Bliss - 3 Pc\",\"price\":\"1440.00\",\"quantity\":2,\"image\":\"uploads/1759397701_nocturn.webp\"}]', 'COD', 'Rejected', 'invoices/invoice-order-4.pdf'),
(5, 4, '2025-10-06 18:14:40', '2025-10-10', 3, '2025-10-13', 'Hala Haroon', 'haladawood2828@gmail.com', '03122497999', 'House NO 142E, E-Market Block No.6 PECHS Karachi', 'Karachi', '74000', 1800.00, 3600.00, 5400.00, '[{\"id\":\"13\",\"name\":\"Kenue Care Vital Nutrition Shampoo (300ml)\",\"price\":\"1800.00\",\"quantity\":1,\"image\":\"uploads/1759745484_shelly.webp\"}]', 'COD', 'Processing', 'invoices/invoice-order-5.pdf');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `brand` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `category` varchar(100) NOT NULL,
  `image_url` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `occasion` varchar(100) DEFAULT NULL,
  `gender` enum('male','female','unisex') DEFAULT NULL,
  `owner_id` int(10) UNSIGNED DEFAULT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `brand`, `price`, `category`, `image_url`, `description`, `occasion`, `gender`, `owner_id`, `status`, `created_at`, `updated_at`) VALUES
(16, 'The Pastel Mint Ensemble', 'Zia-Ul-Haq Couture', 18500.00, 'Dresses', 'uploads/1759775287_dress1.jpg', 'This elegant three-piece suit features a soothing pastel mint canvas, heavily adorned with intricate gold and pink embroidery. The full-sleeved kameez is paired with a wide-leg gharara style trouser, both showcasing shimmering sequin work. It is perfectly completed with a soft pink chiffon dupatta that has elaborate embroidered borders, ideal for any festive or formal event.', 'Festive ', 'female', NULL, 'approved', '2025-10-06 18:28:07', '2025-10-06 18:28:07'),
(17, 'The Teal Bloom Gharara', 'Aura Mystique', 21990.00, 'Dresses', 'uploads/1759775403_dress2.jpg', 'This striking suit features a deep teal color adorned with elaborate gold embroidery across the short, straight shirt. It is paired with a matching gharara that boasts scattered floral motifs and heavy borders. A contrasting rose-pink organza dupatta with detailed gold work completes this majestic ensemble.', 'Festive ', 'female', NULL, 'approved', '2025-10-06 18:30:03', '2025-10-06 18:30:03'),
(18, 'The Emerald Grace Suit', 'Zia-Ul-Haq Couture', 14800.00, 'Dresses', 'uploads/1759776206_dress4.jpg', 'A sophisticated and refreshing emerald green cotton silk ensemble for a chic look. The relaxed-fit shirt and straight trousers are detailed with minimal yet intricate gold tilla and threadwork on the neckline and cuffs. A sheer dupatta with delicate scattered patterns and a scalloped border completes this polished outfit.', 'Engagement', 'female', NULL, 'approved', '2025-10-06 18:31:17', '2025-10-06 18:46:12'),
(19, 'The Lemon Zest Floral Set', 'Hayal by Zara', 11550.00, 'Dresses', 'uploads/1759775557_dress5.jpg', 'This bright and cheerful ensemble is crafted in a light lemon-yellow hue, perfect for day events. The long shirt features subtle tone-on-tone embroidery and is paired with flowy, straight trousers. The look is elevated by a sheer chiffon dupatta printed with a beautiful, vintage-style floral pattern in pinks and greens.\r\n', 'Casual', 'female', NULL, 'approved', '2025-10-06 18:32:37', '2025-10-06 18:32:37'),
(20, 'The Mint Petal Gharara', 'Divani Collection', 16300.00, 'Dresses', 'uploads/1759775603_dress3.jpg', 'A dreamy mint green outfit with a sleeveless, straight-cut shirt featuring delicate white floral embroidery. The shirt is beautifully contrasted by the flared, solid-colored gharara trousers for a traditional silhouette. The ensemble is finalized with a floral-printed chiffon dupatta featuring a bold teal silk border, adding a modern pop of color.\r\n', 'Engagement ', 'female', NULL, 'approved', '2025-10-06 18:33:23', '2025-10-06 18:47:06'),
(22, 'The Black Regal Suit', 'Haute Noir', 21800.00, 'Dresses', 'uploads/1759776502_dress7.jpg', 'A heavily embroidered black velvet ensemble that exudes timeless luxury and traditional charm. The short-length shirt is covered in dense gold tilla work, interspersed with rich red and green floral accents. It comes with plain wide-leg trousers that feature a matching thick embroidered border, perfect for an elaborate evening affair.\r\n', 'Wedding', 'female', NULL, 'approved', '2025-10-06 18:48:22', '2025-10-06 18:48:22'),
(23, 'The Serene Floral Lawn Set', 'Blossom & Lace', 15000.00, 'Dresses', 'uploads/1759776624_dress8.jpg', 'This light blue straight-cut suit features delicate pastel pink and green floral embroidery on the neckline and hem. The ensemble is enhanced by beautiful white cutwork lace detailing on the cuffs and trouser borders for a soft, airy feel. A flowy dupatta with a matching thick embroidered border completes this outfit, ideal for daytime elegance.\r\n', 'Engagement', 'female', NULL, 'approved', '2025-10-06 18:50:24', '2025-10-06 18:50:24'),
(24, 'The Ice Blue Threadwork Suit', 'Sapphire Elegance', 19000.00, 'Ethnic Wear ', 'uploads/1759777058_ethnic waer for womens 1.jpg', 'This exquisite three-piece suit is rendered in a soothing ice blue shade with intricate white and silver thread embroidery. The shirt features detailed lace and scalloped borders, and is paired with matching flared trousers for a graceful silhouette. The look is completed by a sheer organza dupatta with elaborate embroidered scalloping all around the edges.\r\n', 'Festive', 'female', NULL, 'approved', '2025-10-06 18:57:38', '2025-10-06 19:38:40'),
(25, 'The Pistachio Peplum Set', 'Greenery Garments', 17500.00, 'Ethnic Wear', 'uploads/1759777222_ethnic waer for womens 2.jpg', 'A modern, fashion-forward ensemble in a delicate pistachio green color, featuring a short peplum-style jacket over a sleeveless inner dress. The sheer jacket is adorned with subtle, tone-on-tone embroidery and striking 3D floral embellishments down the front. This unique outfit is paired with a very long, flared lehenga-style skirt, creating a dramatic and elegant look.\r\n', 'Engagement', 'female', NULL, 'approved', '2025-10-06 19:00:22', '2025-10-06 19:38:55'),
(26, 'The Deep Indigo Embroidered Dress', 'Sajal Aly Signature', 20000.00, 'Ethnic Wear', 'uploads/1759777291_ethnic waer for womens 3.jpg', 'This vibrant, deep indigo ensemble showcases heavy multi-colored threadwork embroidery in a grid pattern across the long shirt. The detailed floral motifs give it a lush, traditional feel, while the bell sleeves add a modern touch. It is completed with matching trousers and a richly embroidered dupatta with delicate tassels on the border.\r\n', 'Festive ', 'female', NULL, 'approved', '2025-10-06 19:01:31', '2025-10-06 19:39:12'),
(27, 'The Crystal Gray Embellished Jacket', 'Shimmer & Sheer', 18950.00, 'Gowns', 'uploads/1759777387_gowns1.jpg', 'This elegant three-piece outfit features a sophisticated, long net jacket with delicate gray and silver sequin and threadwork embellishments. The jacket is layered over a chic, straight-cut white silk inner shirt and matching trousers. This modern ensemble provides a graceful look, perfect for formal evening events.\r\n', 'Engagement', 'female', NULL, 'approved', '2025-10-06 19:03:07', '2025-10-06 19:03:07'),
(28, 'The Gold Brocade Overlay', 'Majestic Mesh', 25500.00, 'Gowns', 'uploads/1759777431_gowns2.jpg', 'A stunning and regal outfit featuring a long, flowing overcoat made of sheer net fabric with heavy antique gold floral embroidery. This dramatic overlay is worn over a smooth, champagne-colored silk inner suit with wide-leg trousers. The combination of textures creates a luxurious effect, making it suitable for grand celebrations.\r\n', 'Wedding', 'female', NULL, 'approved', '2025-10-06 19:03:51', '2025-10-06 19:03:51'),
(29, 'The Pale Silver Long Jacket Suit', 'The Luxe Wardrobe', 21200.00, 'Gowns', 'uploads/1759777604_gowns3.jpg', 'This contemporary and stylish ensemble features a long, high-slit silk jacket in a subtle champagne or pale silver color, fully embroidered with intricate white and silver threadwork. It is layered over a sleek, solid-colored crop top and high-waisted wide-leg trousers. The outfit merges traditional embellishment with a modern cut, ideal for formal parties.\r\n', 'Engagement', 'female', NULL, 'approved', '2025-10-06 19:06:44', '2025-10-06 19:06:44'),
(30, 'The Sequin Evening Gown', 'International Glam', 32000.00, 'Gowns', 'uploads/1759777643_gowns4.jpg', 'This breathtaking cap-sleeved gown features a figure-flattering silhouette and a soft nude tulle base. The entire dress is covered in an elaborate, geometric pattern of shimmering silver and gold sequins and beadwork. It is a true red-carpet piece, perfect for formal weddings or elegant corporate dinners.\r\n', 'Wedding', 'female', NULL, 'approved', '2025-10-06 19:07:23', '2025-10-06 19:07:23'),
(31, 'The Classic Pink Kurti', 'Minimal Mode ', 3500.00, 'Kurtis', 'uploads/1759777719_kurtis1.webp', 'This simple yet chic straight-cut kurti is made from a soft, solid pink fabric, making it extremely comfortable for daily wear. It features a subtle V-neckline and minor silver trim detailing on the cuffs and hem for a polished finish. The kurti is paired with crisp white trousers for a clean, effortless daytime look.\r\n', 'Casual', 'female', NULL, 'approved', '2025-10-06 19:08:39', '2025-10-06 19:08:39'),
(32, 'The Rust Wrap Kurti', 'Khadi Canvas', 3500.00, 'Kurtis', 'uploads/1759777757_kurtis2.webp', 'A flowing, long A-line kurti in a rich, warm rust color crafted from comfortable cotton. The unique design includes an overlapping wrap-style neckline secured by small buttons and delicate tuck detailing at the yoke. The hem and sleeve cuffs are finished with intricate brown lace, offering a beautiful, modest silhouette.\r\n', 'Casual', 'female', NULL, 'approved', '2025-10-06 19:09:17', '2025-10-06 19:09:17'),
(33, 'The Teal Embroidered Shirt', 'Pehchan Prints', 2500.00, 'Kurtis', 'uploads/1759777803_kurtis3.jpg', 'This eye-catching teal shirt features a bold, heavily embroidered neckline in vibrant multi-colors, contrasting beautifully with the all-over yellow polka-dot print. The wide bell sleeves have a detailed border, matching the print on the included dupatta. This three-piece suit is paired with simple white lace-trimmed trousers for a lively, festive feel.\r\n', 'Casual', 'female', NULL, 'approved', '2025-10-06 19:10:03', '2025-10-06 19:10:03'),
(34, 'The Traditional Pink Paisleys', 'Heritage Hues', 2500.00, 'Kurtis', 'uploads/1759778154_kurtis4.jpg', 'A traditional straight-cut lawn suit in a lovely dusty pink color with an all-over classic paisley print. The neckline features intricate embroidery and button detailing, providing a subtle focal point. This coordinated set includes printed trousers and a contrasting dupatta with a bold magenta border, perfect for stylish everyday wear.\r\n', 'Casual', 'female', NULL, 'approved', '2025-10-06 19:15:54', '2025-10-06 19:15:54'),
(35, 'The Ivory Floral Garden', 'Ehsan Threads', 3400.00, 'Kurtis', 'uploads/1759778198_kurtis5.jpg', 'This stunning ivory cotton silk shirt is brought to life with beautiful, oversized floral embroidery in shades of pink, green, and blue along the sleeves and hemline. The neck features a simple V-cut with colorful tassel accents for a bohemian touch. Paired with wide-leg trousers, this is an elegant and airy outfit suitable for daytime gatherings.\r\n', 'Festive ', 'female', NULL, 'approved', '2025-10-06 19:16:38', '2025-10-06 19:16:38'),
(36, 'The Ruby Red Flair Lehenga', 'Bridal Bazaar', 18700.00, 'Lehengas', 'uploads/1759778288_lehenga1.jpg', 'This vibrant, striking red lehenga set is perfect for a lively celebration, featuring a plain flared silk skirt with shimmering gold sequin embroidery on the tiered border. The matching short blouse has a detailed gold design on the neck and sleeves for a touch of sparkle. A sheer red dupatta with scattered sequins and gold lace border completes this traditional look.\r\n', 'Wedding', 'female', NULL, 'approved', '2025-10-06 19:18:08', '2025-10-06 19:18:08'),
(37, 'The Aqua Fairy Tale Lehenga', 'Sublime Silk', 35500.00, 'Lehengas', 'uploads/1759778347_lehenga2.jpg', 'A magnificent aqua blue lehenga, featuring heavy and colorful floral embroidery, including unique bird motifs, scattered across the entire flared skirt. The blouse has a flattering sweetheart neckline and delicate cap sleeves with beaded embellishments. A light, sheer dupatta is draped elegantly over the shoulder, completing this luxurious and romantic look.\r\n', 'Wedding', 'female', NULL, 'approved', '2025-10-06 19:19:07', '2025-10-06 19:19:07'),
(38, 'The Deep Blue Sequins Lehenga', 'Majestic Mesh', 29900.00, 'Lehengas', 'uploads/1759778417_lehenga5.jpg', 'This stunning, deep midnight blue lehenga is covered completely in shimmering sequins, creating a rich texture that sparkles beautifully. It features a fitted long-sleeved sheer blouse and a dramatically flared skirt. This outfit, perfect for evening wear, is completed with a matching fine-net dupatta.\r\n', 'Engagement', 'female', NULL, 'approved', '2025-10-06 19:20:17', '2025-10-06 19:20:17'),
(39, 'The Sage Green Bridal Gown', 'Sapphire Elegance', 49000.00, 'Lehengas', 'uploads/1759778464_lehenga7.jpg', 'An opulent full-sleeved floor-length gown in a soft, delicate sage green net fabric, heavily embellished with intricate silver and gold dabka and threadwork. The voluminous skirt has elaborate detailing and a subtle shimmer, while the high neckline adds a touch of royal grace. This is a grand outfit, often suitable for main wedding events.\r\n', 'Wedding', 'female', NULL, 'approved', '2025-10-06 19:21:04', '2025-10-06 19:21:04'),
(40, 'The Dusty Blue Jacket Lehenga', 'Shimmer & Sheer', 34000.00, 'Lehengas', 'uploads/1759778507_lehenga6.jpg', 'This contemporary lehenga set combines a rich, heavily embroidered floor-length jacket in a dusty blue-grey tone with a contrasting subtle gold inner skirt and blouse. The long jacket is adorned with gold and light turquoise embroidery, open at the front to reveal the shimmery satin fabric beneath. This unique styling makes it stand out at any formal gathering.\r\n', 'Wedding', 'female', NULL, 'approved', '2025-10-06 19:21:47', '2025-10-06 19:21:47'),
(41, 'The Plum Pishwas Gown', 'Sublime Silk', 38000.00, 'Lehengas', 'uploads/1759778573_lehenga3.jpg', 'A magnificent floor-sweeping Pishwas style gown in a deep magenta/plum color, featuring rich gold embroidery flowing down the voluminous skirt. The dress has a flattering deep V-neckline and intricate gold motifs scattered across the lower half. The ensemble is completed with a matching dupatta adorned with delicate beadwork along the borders, embodying traditional bridal elegance.\r\n', 'Wedding', 'female', NULL, 'approved', '2025-10-06 19:22:53', '2025-10-06 19:22:53'),
(42, 'The Ice Blue Mirror Lehenga', 'Shisha Sparkle', 40000.00, 'Lehengas', 'uploads/1759778607_lehenga4.jpg', 'A beautiful light ice-blue lehenga set distinguished by the heavy use of real glass mirror work (known as shisha) and silver thread embroidery. The short-sleeved blouse features mirror work around the neckline and waist, complementing the scattered mirror detailing on the full skirt. A delicate net dupatta with a simple mirror border completes this festive piece.\r\n', 'Wedding', 'female', NULL, 'approved', '2025-10-06 19:23:27', '2025-10-06 19:23:27'),
(43, 'The Blush Pink Floral Organza Saree', 'Garden Dreams', 29000.00, 'Sarees', 'uploads/1759778811_saree1.jpg', 'This light and ethereal saree features a sheer organza fabric base in a subtle nude or blush tone, draped elegantly over a simple sleeveless blouse. It is heavily adorned with large, embroidered pink and deep rose floral motifs throughout the body, giving it a soft yet festive appeal. The delicate, lightweight nature makes it perfect for outdoor or daytime events.\r\n', 'Festive ', 'female', NULL, 'approved', '2025-10-06 19:25:54', '2025-10-06 19:26:51'),
(44, 'The Hot Pink Botanical Saree', 'Vibrant Vows', 12000.00, 'Sarees', 'uploads/1759778982_saree2.jpg', 'A gorgeous chiffon saree in a striking hot pink shade, printed all over with lively yellow and green botanical patterns. The saree has a charming, ruffled edge detail that runs along the border, adding a playful and feminine touch. It is lightweight and bright, offering a festive yet comfortable choice for day or evening.\r\n', 'Festive ', 'female', NULL, 'approved', '2025-10-06 19:29:42', '2025-10-06 19:29:42'),
(45, 'The Ivory Pastel Embroidered Saree', 'Sheer Elegance', 17990.00, 'Sarees', 'uploads/1759779019_saree3.jpg', 'This exquisite saree is crafted from a sheer, delicate fabric in a subtle ivory or champagne hue with shimmering gold accents. It features intricate, sprawling floral embroidery in soft pastel shades of pink, blue, and yellow across the body. The scalloped, embroidered border and simple sleeveless blouse make this a chic and romantic outfit.\r\n', 'Engagement', 'female', NULL, 'approved', '2025-10-06 19:30:19', '2025-10-06 19:30:19'),
(46, 'The Blue Printed Tribal Saree', 'Azure Artisans', 13200.00, 'Sarees', 'uploads/1759779059_saree4.jpg', 'A modern saree featuring a bold, graphic white print in a unique tribal or abstract pattern set against a bright powder blue chiffon background. The entire edge is finished with an elaborate silver beaded and lace scalloped border, providing a rich contrast to the contemporary print. It is paired with a matching simple sleeveless blouse.\r\n', 'Festive ', 'female', NULL, 'approved', '2025-10-06 19:30:59', '2025-10-06 19:30:59'),
(47, 'The Deep Red Lace Saree', 'Veridian Threads', 23000.00, 'Sarees', 'uploads/1759779100_saree6.jpg', 'This alluring saree is made entirely from a rich burgundy or deep red lace fabric, creating an elegant, textured drape. The fabric flows beautifully, requiring minimal additional embellishment to make a sophisticated statement. Its monochromatic deep color and texture are perfect for an evening reception or party.\r\n', 'Wedding', 'female', NULL, 'approved', '2025-10-06 19:31:40', '2025-10-06 19:31:40'),
(48, 'The Blue & White Geometric Saree', 'Minimal Mode ', 30000.00, 'Sarees', 'uploads/1759779142_saree5.jpg', 'A chic and contemporary saree in blue and white with a dense, striking print that combines botanical and geometric elements. The borders and the sleeveless halter-style blouse are heavily embellished with blue and silver mirror work, adding a dazzling, reflective texture. This bold choice is ideal for stylish, high-energy events.\r\n', 'Wedding', 'female', NULL, 'approved', '2025-10-06 19:32:22', '2025-10-06 19:32:22'),
(49, 'The Scarlet Sequin Net Saree', 'Shisha Sparkle', 12000.00, 'Sarees', 'uploads/1759779174_saree7.jpg', 'A dramatic and glamorous saree in a bright scarlet red sheer net fabric, fully embellished from top to bottom with fine, shimmering sequins. The saree drapes beautifully and is paired with a simple matching satin blouse to let the heavy sequin work shine. This ensemble is guaranteed to be a head-turner at any grand evening event.\r\n', 'Wedding', 'female', NULL, 'approved', '2025-10-06 19:32:54', '2025-10-06 19:32:54'),
(50, 'The Pastel Mint Ensemble', 'Zia-Ul-Haq Couture', 18500.00, 'Tops', 'uploads/1759779243_top1.webp', 'This elegant three-piece suit features a soothing pastel mint canvas, heavily adorned with intricate gold and pink embroidery. The full-sleeved kameez is paired with a wide-leg gharara style trouser, both showcasing shimmering sequin work. It is perfectly completed with a soft pink chiffon dupatta that has elaborate embroidered borders, ideal for any festive or formal event.\r\n', 'Casual', 'female', NULL, 'approved', '2025-10-06 19:34:03', '2025-10-06 19:34:03'),
(51, 'The Bright Orange Silk Shirt', 'Urban Edge', 4500.00, 'Tops', 'uploads/1759779280_top2.webp', 'A bold, long-sleeved silk shirt in a vibrant burnt orange color, designed for a relaxed, oversized fit. It features a sharp collar and is styled open over a black inner top, perfectly paired with high-waisted black wide-leg trousers. This striking color combination is excellent for making a modern, stylish statement.\r\n', 'Casual', 'female', NULL, 'approved', '2025-10-06 19:34:40', '2025-10-06 19:34:40'),
(52, 'The Black Silk Resort Shirt', 'Simplicity Studio', 4000.00, 'Tops', 'uploads/1759779393_top6.webp', 'A sophisticated, loose-fitting button-down shirt made from soft, luxurious black satin or silk fabric. The design features a relaxed collar and long sleeves, with a longer hemline that drapes elegantly over the hips. Paired with cream trousers, this versatile top transitions seamlessly from day to a semi-formal evening out.\r\n', 'Casual', 'female', NULL, 'approved', '2025-10-06 19:35:15', '2025-10-06 19:36:33'),
(53, 'The Zebra Print Cowl-Neck Top', 'Animal Hub', 5000.00, 'Tops', 'uploads/1759779348_top3.webp', 'This eye-catching top is a silky, long-sleeved button-down shirt featuring a sharp black and white zebra print pattern. The fluid fabric and loose cut give it a comfortable yet polished feel, perfect for a striking contemporary look. It is styled with black flared trousers for a modern, fashion-forward silhouette.\r\n', 'Casual', 'female', NULL, 'approved', '2025-10-06 19:35:48', '2025-10-06 19:35:48'),
(54, 'The Yellow Dotted Poplin Top', 'Sheer Elegance', 3100.00, 'Tops', 'uploads/1759779378_top4.webp', 'A bright and cheerful long-sleeved shirt in a soft lemon yellow cotton poplin fabric with subtle self-dotted texture all over. It features a chic mandarin collar and a concealed front placket for a clean, streamlined appearance. This comfortable and vibrant top is perfect for adding color to your everyday denim look.\r\n', 'Casual', 'female', NULL, 'approved', '2025-10-06 19:36:18', '2025-10-06 19:36:18'),
(55, 'The Mint Collar Shirt', 'Veridian Threads', 3600.00, 'Tops', 'uploads/1759779431_top5.webp', 'A crisp, tailored long-sleeved shirt in a calming mint green hue, featuring a unique, slightly open V-neckline without a traditional full collar. Made from a breathable cotton blend, it has a polished, yet relaxed fit that is tucked into wide-leg denim trousers. This top is a perfect blend of comfort and neatness for daily wear.\r\n', 'Casual', 'female', NULL, 'approved', '2025-10-06 19:37:11', '2025-10-06 19:37:11'),
(56, 'The Ivory Sherwani Set', 'Shahab-e-Alam', 38000.00, 'Kurtas', 'uploads/1759781613_kurtas1.jpg', 'This elegant men\'s ensemble features an off-white kurta with fine sequin detailing, paired with a matching straight trouser. It is layered with a sophisticated short sherwani or jacket that is covered in intricate gold threadwork and bead embroidery. This rich, light-colored outfit is perfect for a groom\'s function or a high-end wedding guest.\r\n', 'Wedding', 'male', NULL, 'approved', '2025-10-06 20:13:33', '2025-10-06 20:13:33'),
(57, 'The Emerald Kurta Set', 'Groomsmen Gallery', 35500.00, 'Kurtas', 'uploads/1759781748_kurtas2.jpg', 'A regal men\'s ensemble in a deep emerald green featuring an embroidered kurta and matching trousers. The outfit is layered with a tone-on-tone short embroidered jacket that features subtle threadwork and shimmering sequins. This striking, deep-colored set offers a sophisticated and stylish look for a formal event.\r\n', 'Engagement', 'male', NULL, 'approved', '2025-10-06 20:15:48', '2025-10-06 20:15:48'),
(58, 'The White Sequin Sherwani', 'Platinum Prestige', 25000.00, 'Kurtas', 'uploads/1759781882_kurtas4.jpg', 'A crisp, modern three-piece suit in bright white with striking silver sequin and thread embroidery across the long kurta and short jacket. The long kurta features linear sequin detailing, while the jacket has an intricate wave pattern, offering texture and flair. This sharp, contemporary set is an excellent option for a standout reception or party look.\r\n', 'Wedding', 'male', NULL, 'approved', '2025-10-06 20:18:02', '2025-10-06 20:18:02'),
(59, 'The Teal Embroidered Shirt', 'Pehchan Prints', 9000.00, 'Kurtas', 'uploads/1759782021_kurtas3.jpg', 'This eye-catching teal shirt features a bold, heavily embroidered neckline in vibrant multi-colors, contrasting beautifully with the all-over yellow polka-dot print. The wide bell sleeves have a detailed border, matching the print on the included dupatta. This three-piece suit is paired with simple white lace-trimmed trousers for a lively, festive feel.\r\n', 'Festive ', 'male', NULL, 'approved', '2025-10-06 20:20:21', '2025-10-06 20:20:21'),
(60, 'The Midnight Blue Sherwani Set', 'Platinum Prestige', 32000.00, 'Kurtas', 'uploads/1759782223_kurtas5.jpg', 'A sophisticated men\'s ensemble in a rich, deep navy blue. It features a simple, straight-cut kurta and trousers, layered beneath a mid-length jacket/sherwani. The jacket is intricately embroidered all over with tone-on-tone blue threadwork and small floral/geometric motifs, giving it a luxurious, textured finish. This is an elegant choice for a formal reception.\r\n', 'Wedding', 'male', NULL, 'approved', '2025-10-06 20:23:43', '2025-10-06 20:23:43'),
(61, 'The Deep Navy Embroidered Kurta', 'Shimmer & Sheer', 15000.00, 'Kurtas', 'uploads/1759782280_kurtas6.jpg', 'A stylish, deep navy blue cotton kurta featuring long sleeves and intricate tone-on-tone embroidery across the chest, cuffs, and hemline. The embroidery is dense and complex, adding significant texture and richness to the dark fabric. Paired with matching trousers, this kurta set is a sophisticated choice for festive gatherings or semi-formal dinners.\r\n', 'Festive ', 'male', NULL, 'approved', '2025-10-06 20:24:40', '2025-10-06 20:24:40'),
(62, 'The Pale Blush Kurta Set', 'Heritage Luxe', 19000.00, 'Kurtas', 'uploads/1759782333_kurtas7.jpg', 'A serene and elegant three-piece men\'s ensemble in a soft pale blush/light beige cotton silk fabric. The long, straight-cut kurta features subtle tonal thread embroidery along the chest and placket. It is paired with matching straight trousers and completed with an embroidered shawl/dupatta, offering a sophisticated and calming look.\r\n', 'Festive ', 'male', NULL, 'approved', '2025-10-06 20:25:33', '2025-10-06 20:25:33'),
(63, 'The Ivory Minimalist Kurta Set', 'Simplicity Studio', 32000.00, 'Kurtas', 'uploads/1759782379_kurtas8.jpg', 'A clean, classic men\'s kurta ensemble in pure ivory/white cotton fabric. The long-sleeved kurta features a simple band collar and a neat front placket with subtle button detailing. It is styled with matching straight trousers and completed by a textured, fringed shawl draped around the neck, emphasizing a clean, sophisticated, and traditional look.\r\n', 'Casual', 'male', NULL, 'approved', '2025-10-06 20:26:19', '2025-10-06 20:26:19'),
(64, 'The Golden Brocade Sherwani Set', 'Heritage Brocades', 45000.00, 'Sherwanis', 'uploads/1759782480_sherwani1.jpg', 'A regal men\'s ensemble featuring a long, tailored sherwani in a rich, warm golden brown hue. The sherwani is made from an elegant brocade fabric with an intricate all-over geometric pattern. It is layered over a simple kurta and straight trousers in a matching solid color. The look is complete with a golden chain brooch, making it perfect for a formal wedding event.\r\n', 'Wedding', 'male', NULL, 'approved', '2025-10-06 20:28:00', '2025-10-06 20:28:00'),
(65, 'The Ivory Regal Sherwani', 'Zia-Ul-Haq Couture', 34000.00, 'Sherwanis', 'uploads/1759782555_sherwani2.jpg', 'A luxurious, long off-white/ivory sherwani crafted from richly textured brocade fabric. The entire garment is covered in intricate tone-on-tone embroidery, featuring detailed floral or paisley motifs in a repeating pattern. It is worn over a pristine white kurta and straight trousers, offering a traditional yet magnificent look, ideal for the main wedding event.\r\n', 'Wedding', 'male', NULL, 'approved', '2025-10-06 20:29:15', '2025-10-06 20:29:15'),
(66, 'The Pristine Ivory Brocade Sherwani', 'White Royale', 25600.00, 'Sherwanis', 'uploads/1759782609_sherwani3.jpg', 'A sophisticated, long-cut sherwani in a bright white/ivory tone, featuring a subtle, all-over damask or floral brocade pattern. The garment has a high band collar and is fastened with a long line of decorative, matching buttons. A decorative golden brooch/chain is attached near the pocket. It is paired with slim-fit white trousers for a clean, elegant, and timeless wedding look.\r\n', 'Wedding', 'male', NULL, 'approved', '2025-10-06 20:30:09', '2025-10-06 20:30:09'),
(67, 'The Black Embroidered Sherwani', 'Haute Noir', 58000.00, 'Sherwanis', 'uploads/1759782653_sherwani4.jpg', 'A powerful and sophisticated men\'s long sherwani in deep black. The entire piece is covered in dense, intricate tone-on-tone embroidery and subtle beading, giving it a rich texture and sheen. It features a classic band collar and is worn over matching straight black trousers, creating an imposing and elegant look perfect for a groom or a formal evening function.\r\n', 'Wedding', 'male', NULL, 'approved', '2025-10-06 20:30:53', '2025-10-06 20:30:53'),
(68, 'The Gold Baroque Sherwani Set', 'Majestic Threadworks', 34000.00, 'Sherwanis', 'uploads/1759782701_sherwani5.jpg', 'An opulent and magnificent sherwani ensemble in a creamy champagne/light gold hue. The long coat is richly embroidered with heavy, densely packed baroque-style motifs in matching gold thread. It is layered over a coordinating textured kurta and trousers. The complex embroidery and rich color make this a standout piece, perfect for a groom looking for a grand, traditional statement.\r\n', 'Wedding', 'male', NULL, 'approved', '2025-10-06 20:31:41', '2025-10-06 20:31:41'),
(69, 'The Midnight Floral Velvet Sherwani', 'White Royale', 43000.00, 'Sherwanis', 'uploads/1759782743_sherwani6.jpg', 'A luxurious and heavily embroidered long sherwani made from rich midnight blue velvet fabric. The sherwani is densely covered in multicolored floral embroidery (including gold, white, and subtle pink threads) creating a striking tapestry effect. It is paired with a matching inner kurta (possibly quilted velvet) and straight trousers, offering an unmatched rich and sophisticated look, perfect for a winter wedding or high-end formal event.\r\n', 'Festive ', 'male', NULL, 'approved', '2025-10-06 20:32:23', '2025-10-06 20:32:23'),
(70, 'The Embroidered Wine Tuxedo', 'Imperial Formalwear', 7800.00, 'suits', 'uploads/1759782873_Suits1.jpg', 'A striking, modern tuxedo featuring a rich wine-red velvet jacket with a contrasting black satin shawl lapel. The jacket shoulders and trim are adorned with intricate black sequin embroidery. It is styled with a black shirt and slim-fit black trousers, offering a contemporary, bold look perfect for a reception or cocktail party.\r\n', 'corporate', 'male', 4, 'approved', '2025-10-06 20:34:33', '2025-10-06 20:36:48'),
(71, 'The Maroon Velvet Tuxedo', 'Gentlemen\'s Elite', 7800.00, 'suits', 'uploads/1759782941_suits2.jpg', 'A sharp formal suit featuring a single-breasted jacket in a luxurious maroon/deep burgundy velvet fabric. It has a classic black satin shawl lapel. The jacket is paired with slim-fit black trousers and styled with a crisp white shirt and black bowtie. The ensemble offers a high-fashion, vintage-inspired look.\r\n', 'corporate', 'male', 4, 'approved', '2025-10-06 20:35:41', '2025-10-06 20:36:32'),
(72, 'The Classic All-Black Suit', 'White Royale', 34000.00, 'Suits', 'uploads/1759783135_suits3.jpg', 'A timeless and sleek ensemble featuring a double-breasted black suit jacket with peak lapels, paired with matching black trousers and a black dress shirt and tie. This monochromatic look is the epitome of classic formal wear, offering a sharp, powerful, and universally stylish appearance.\r\n', 'Festive ', 'male', NULL, 'approved', '2025-10-06 20:38:55', '2025-10-06 20:38:55'),
(73, 'The White Double-Breasted ', 'White Royale', 29000.00, 'Suits', 'uploads/1759783191_suits4.jpg', 'A statement piece featuring a striking, tailored white double-breasted jacket with wide peak lapels. The crisp white fabric is contrasted with dark buttons. The jacket is styled here with black trousers, offering a sophisticated, high-contrast formal look that is particularly well-suited for warm-weather events or cocktail parties.\r\n', 'Festive ', 'male', NULL, 'approved', '2025-10-06 20:39:51', '2025-10-06 20:39:51'),
(74, 'The Contemporary Grey Double-Breasted Suit', 'Urban Tailors', 33500.00, 'Suits', 'uploads/1759783235_suits5.jpg', 'A sophisticated two-piece suit in a mid-to-light grey fabric with a subtle texture. The jacket features a modern double-breasted cut with prominent patch pockets, blending classic tailoring with contemporary style. It is paired with perfectly matched slim-cut trousers and styled with a white shirt and black tie, ideal for business or formal dinners.\r\n', 'Wedding', 'male', NULL, 'approved', '2025-10-06 20:40:35', '2025-10-06 20:40:35'),
(75, 'The Navy Double-Breasted Suit', 'Shimmer & Sheer', 34000.00, 'Suits', 'uploads/1759783295_western1.jpg', 'A timeless and tailored two-piece suit in a dark, rich navy blue. The jacket is a contemporary double-breasted cut, featuring striking gold-toned buttons and broad peak lapels. It is styled traditionally with a white shirt and a patterned tie, lending a powerful, professional, and elegant look suitable for any high-level formal event.\r\n', 'Festive ', 'male', NULL, 'approved', '2025-10-06 20:41:35', '2025-10-06 20:41:35');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `full_name` varchar(200) NOT NULL,
  `email` varchar(200) NOT NULL,
  `contact_no` varchar(50) DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `contact_no`, `profile_image`, `password`, `role`, `created_at`) VALUES
(2, 'Alisha Rajput', 'alisha@gmail.com', '03122020222', NULL, '$2y$10$NPjZVZzZFidmKK1wQ2vXd.WOK.JgzZ5Dc75VIdNGmdv0P7Rla1zfG', 'user', '2025-10-02 09:31:55'),
(3, 'yumna', 'yumna@gmail.com', '0321-3880737', 'assets/profile_pics/68dfbe45e7ed6_1759493701.jpg', '$2y$10$JgUo5yUgP885pdWzSzmk1uCAxPiT3Tt3sL/8yBtL1rTCtKnIYsUN2', 'user', '2025-10-03 12:15:02'),
(4, 'Hala Haroon', 'halaharoon56@gmail.com', '03122020222', 'assets/profile_pics/68e37cb5824a3_1759739061.webp', '$2y$10$6rjKzQsMDtgXrlyLw7fwX.ZFPmpbQv3Amnz.k6EHAtgIyB.p7bgK.', 'user', '2025-10-06 08:24:21');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`Id`);

--
-- Indexes for table `feedbacks`
--
ALTER TABLE `feedbacks`
  ADD PRIMARY KEY (`Id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `owner_id` (`owner_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `feedbacks`
--
ALTER TABLE `feedbacks`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=76;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
