
--
-- Database: `rita`
--

-- --------------------------------------------------------

--
-- Table structure for table `trust_categories`
--

CREATE TABLE IF NOT EXISTS `reports` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reports`
--

INSERT INTO `reports` (`id`, `name`, `deleted_at`, `created_at`, `updated_at`) VALUES

(1, 'Number of Application of Trustees (Sorted by months, Region, Districts, Categories)',  NULL, '2021-01-16 14:34:33', '2021-01-16 14:34:33'),
(2, 'Registered Trustees (Sorted by months, Region, Districts, Categories)',  NULL, '2021-01-16 14:34:33', '2021-01-16 14:34:33'),
(3, 'Current Status of Registered Trustees (Sorted by existing, revoked)',  NULL, '2021-01-16 14:34:33', '2021-01-16 14:34:33'),
(4, 'Number of Existing Trustees by Category',  NULL, '2021-01-16 14:34:33', '2021-01-16 14:34:33'),
(5, 'Number of Existing Trustees by Region and District',  NULL, '2021-01-16 14:34:33', '2021-01-16 14:34:33'),
(6, 'Time elapsed since last updated (Less than a year, 1 year, 2 years….5 years and above)',  NULL, '2021-01-16 14:34:33', '2021-01-16 14:34:33'),
(7, 'List of Existing Trustees, Sorted by Certificate Number',  NULL, '2021-01-16 14:34:33', '2021-01-16 14:34:33'),
(8, 'List of Revoked Trustees, Sorted by Certificate Number',  NULL, '2021-01-16 14:34:33', '2021-01-16 14:34:33'),
(9, 'Number of Trustees by year of Registration',  NULL, '2021-01-16 14:34:33', '2021-01-16 14:34:33'),
(10, 'Number of Trustees by current Status (exiting, new application)',  NULL, '2021-01-16 14:34:33', '2021-01-16 14:34:33'),
(11, 'List of change of Trust',  NULL, '2021-01-16 14:34:33', '2021-01-16 14:34:33'),
(12, 'Number of Dormant trust',  NULL, '2021-01-16 14:34:33', '2021-01-16 14:34:33'),
(13, 'List and Number of Rejected Application of Trustees',  NULL, '2021-01-16 14:34:33', '2021-01-16 14:34:33'),
(14, 'Total collection from trusts from all services offered',  NULL, '2021-01-16 14:34:33', '2021-01-16 14:34:33'),
(15, 'Collection by each of the services',  NULL, '2021-01-16 14:34:33', '2021-01-16 14:34:33'),
(16, 'Trustees which is paying for returns',  NULL, '2021-01-16 14:34:33', '2021-01-16 14:34:33'),
(17, 'Number of consents approved',  NULL, '2021-01-16 14:34:33', '2021-01-16 14:34:33'),
(18, 'List of trust by categories',  NULL, '2021-01-16 14:34:33', '2021-01-16 14:34:33');
