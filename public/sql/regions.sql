
--
-- Database: `rita`
--

-- --------------------------------------------------------

--
-- Table structure for table `regions`
--

CREATE TABLE IF NOT EXISTS `regions` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `regions`
--

INSERT INTO `regions` (`id`, `name`, `code`, `description`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'Arusha', '23', NULL, NULL, '2020-10-13 12:54:31', '2020-10-13 12:54:31'),
(2, 'Dar es Salaam', '11', NULL, NULL, '2020-10-13 12:54:31', '2020-10-13 12:54:31'),
(3, 'Dodoma', '41', NULL, NULL, '2020-10-13 12:54:31', '2020-10-13 12:54:31'),
(4, 'Geita', '30', NULL, NULL, '2020-10-13 12:54:31', '2020-10-13 12:54:31'),
(5, 'Iringa', '51', NULL, NULL, '2020-10-13 12:54:31', '2020-10-13 12:54:31'),
(6, 'Kagera', '35', NULL, NULL, '2020-10-13 12:54:31', '2020-10-13 12:54:31'),
(7, 'Katavi', '50', NULL, NULL, '2020-10-13 12:54:31', '2020-10-13 12:54:31'),
(8, 'Kigoma', '47', NULL, NULL, '2020-10-13 12:54:31', '2020-10-13 12:54:31'),
(9, 'Kilimanjaro', '25', NULL, NULL, '2020-10-13 12:54:31', '2020-10-13 12:54:31'),
(10, 'Lindi', '65', NULL, NULL, '2020-10-13 12:54:31', '2020-10-13 12:54:31'),
(11, 'Manyara', '27', NULL, NULL, '2020-10-13 12:54:31', '2020-10-13 12:54:31'),
(12, 'Mara', '31', NULL, NULL, '2020-10-13 12:54:31', '2020-10-13 12:54:31'),
(13, 'Mbeya', '53', NULL, NULL, '2020-10-13 12:54:31', '2020-10-13 12:54:31'),
(14, 'Morogoro', '67', NULL, NULL, '2020-10-13 12:54:31', '2020-10-13 12:54:31'),
(15, 'Mtwara', '63', NULL, NULL, '2020-10-13 12:54:31', '2020-10-13 12:54:31'),
(16, 'Mwanza', '33', NULL, NULL, '2020-10-13 12:54:31', '2020-10-13 12:54:31'),
(17, 'Njombe', '59', NULL, NULL, '2020-10-13 12:54:31', '2020-10-13 12:54:31'),
(18, 'Pemba North', '', NULL, NULL, '2020-10-13 12:54:31', '2020-10-13 12:54:31'),
(19, 'Pemba South', '', NULL, NULL, '2020-10-13 12:54:31', '2020-10-13 12:54:31'),
(20, 'Pwani', '61', NULL, NULL, '2020-10-13 12:54:31', '2020-10-13 12:54:31'),
(21, 'Rukwa', '55', NULL, NULL, '2020-10-13 12:54:31', '2020-10-13 12:54:31'),
(22, 'Ruvuma', '57', NULL, NULL, '2020-10-13 12:54:31', '2020-10-13 12:54:31'),
(23, 'Shinyanga', '37', NULL, NULL, '2020-10-13 12:54:31', '2020-10-13 12:54:31'),
(24, 'Simiyu', '39', NULL, NULL, '2020-10-13 12:54:31', '2020-10-13 12:54:31'),
(25, 'Singida', '43', NULL, NULL, '2020-10-13 12:54:31', '2020-10-13 12:54:31'),
(26, 'Songwe', '54', NULL, NULL, '2020-10-13 12:54:31', '2020-10-13 12:54:31'),
(27, 'Tabora', '45', NULL, NULL, '2020-10-13 12:54:31', '2020-10-13 12:54:31'),
(28, 'Tanga', '21', NULL, NULL, '2020-10-13 12:54:31', '2020-10-13 12:54:31'),
(29, 'Zanzibar Central South', '', NULL, NULL, '2020-10-13 12:54:31', '2020-10-13 12:54:31'),
(30, 'Zanzibar North', '', NULL, NULL, '2020-10-13 12:54:31', '2020-10-13 12:54:31');
