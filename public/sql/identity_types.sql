
--
-- Database: `trust2021`
--

-- --------------------------------------------------------

--
-- Table structure for table `identity_types`
--

CREATE TABLE IF NOT EXISTS `identity_types` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(90) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(90) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `identity_types`
--

INSERT INTO `identity_types` (`id`, `name`, `description`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'Voter’s Identification card', 'Voter’s Identification card', NULL, '2021-04-17 06:50:21', '2021-04-17 06:50:21'),
(2, 'National identification card', 'National identification card', NULL, '2021-04-17 06:50:21', '2021-04-17 06:50:21'),
(3, 'Birth Certificate', 'Birth Certificate', NULL, '2021-04-17 06:50:21', '2021-04-17 06:50:21'),
(4, 'Driving License', 'Driving License', NULL, '2021-04-17 06:50:21', '2021-04-17 06:50:21'),
(5, "(Non Citizen)Travelling passport or resident permit / work permit/ National ID", "(Non Citizen)Travelling passport or resident permit / work permit/ National ID", NULL, '2021-04-17 06:50:21', '2021-04-17 06:50:21');
