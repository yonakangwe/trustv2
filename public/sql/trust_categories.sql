
--
-- Database: `rita`
--

-- --------------------------------------------------------

--
-- Table structure for table `trust_categories`
--

CREATE TABLE IF NOT EXISTS `trust_categories` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `trust_categories`
--

INSERT INTO `trust_categories` (`id`, `name`, `description`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'POLITICAL PARTIES', 'POLITICAL PARTIES', NULL, '2021-01-16 14:34:33', '2021-01-16 14:34:33'),
(2, 'CLUBS', 'Football clubs,Recreation centre', NULL, '2021-01-16 14:34:33', '2021-01-16 14:34:33'),
(3, 'SOCIETIES (ORGANISATIONS/GROUPS, CHURCHES, MINISTRIES, MOSQUES/MASJID,MADRASSA, OTHERS)', 'SOCIETIES (ORGANISATIONS/GROUPS, CHURCHES, MINISTRIES, MOSQUES/MASJID,MADRASSA, OTHERS)', NULL, '2021-01-16 14:35:56', '2021-01-16 14:35:56'),
(4, 'SOCIAL TRUSTS (HEALTH, EDUCATION, ENVIROMENTAL AND OTHERS)', 'SOCIAL TRUSTS (HEALTH, EDUCATION, ENVIROMENTAL AND OTHERS)', NULL, '2021-01-16 14:35:56', '2021-01-16 14:35:56'),
(5, 'FAMILY', 'FAMILY', NULL, '2021-01-16 14:35:56', '2021-01-16 14:35:56'),
(6, 'OTHERS', 'OTHERS', NULL, '2021-01-16 14:35:56', '2021-01-16 14:35:56');
