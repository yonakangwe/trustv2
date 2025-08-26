

--
-- Database: `trust2021`
--

-- --------------------------------------------------------

--
-- Table structure for table `certificate_types`
--

CREATE TABLE IF NOT EXISTS `certificate_types` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(90) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `certificate_types`
--

INSERT INTO `certificate_types` (`id`, `name`, `description`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'T1.8 Certificate of Incorporation(Initial Application)', 'T1.8 Certificate of Incorporation(Initial Application)', NULL, '2021-04-17 06:50:21', '2021-04-17 06:50:21'),
(2, 'Approval for change of body name', 'Approval for change of body name', NULL, '2021-04-17 06:50:21', '2021-04-17 06:50:21'),
(3, 'Notification for change of name of body Corporate(T1.8)', 'Notification for change of name of body Corporate(T1.8)', NULL, '2021-04-17 06:50:21', '2021-04-17 06:50:21'),
(4, 'Notification for changes of trustees of the body Corporate', 'Notification for changes of trustees of the body Corporate', NULL, '2021-04-17 06:50:21', '2021-04-17 06:50:21'),
(5, 'Filling Returns', 'Filling Returns', NULL, '2021-04-17 06:50:21', '2021-04-17 06:50:21'),
(6, 'Notification for change of Postal Address', 'Notification for change of Postal Address', NULL, '2021-04-17 06:50:21', '2021-04-17 06:50:21'),
(7, 'Notification for change of Trust', 'Notification for change of Trust', NULL, '2021-04-17 06:50:21', '2021-04-17 06:50:21'),
(8, 'Consent To Acquire Alnd', 'Consent To Acquire Alnd', NULL, '2021-04-17 06:50:21', '2021-04-17 06:50:21'),
(9, 'Search for Record of Trustees', 'Search for Record of Trustees', NULL, '2021-04-17 06:50:21', '2021-04-17 06:50:21'),
(10, 'Obtain Certified Copy', 'Obtain Certified Copy', NULL, '2021-04-17 06:50:21', '2021-04-17 06:50:21');
