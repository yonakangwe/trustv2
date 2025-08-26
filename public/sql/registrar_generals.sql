--
-- Database: `trust`
--

-- --------------------------------------------------------

--
-- Table structure for table `registrar_generals`
--

CREATE TABLE IF NOT EXISTS `registrar_generals` (
  `id` bigint(20) unsigned NOT NULL,
  `first_name` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `second_name` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_name` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '0',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `registrar_generals`
--

INSERT INTO `registrar_generals` (`id`, `first_name`, `second_name`, `last_name`, `start_date`, `end_date`, `status`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'Emmy', 'K.', 'Hudson', '2015-02-12', NULL, 1, NULL, NULL, NULL),
(2, 'Phillip', 'G.', 'Saliboko', '2008-09-01', '2015-02-11', 0, NULL, NULL, NULL),
(3, 'Dickson', 'E.', 'Maimu', '2006-12-01', '2008-08-31', 0, NULL, NULL, NULL),
(4, 'Christabella ', 'Octavian', 'Kaisi', '1998-12-01', '2006-11-30', 0, NULL, NULL, NULL),
(5, 'Donasian', 'Marwa', 'Mwita', '1991-01-02', '1998-11-30', 0, NULL, NULL, NULL),
(6, 'Kajitan ', 'Phillip', 'Kobello', '1976-05-01', '1991-01-01', 0, NULL, NULL, NULL),
(7, 'Damian', 'Seleka', 'Meela', '1972-12-31', '1976-04-30', 0, NULL, NULL, NULL),
(8, 'Victor', 'Ossian', 'Slesser', '1969-10-01', '1972-12-30', 0, NULL, NULL, NULL),
(9, 'Anthony', 'Joseph', 'Downdall', '1910-10-01', '1969-09-30', 0, NULL, NULL, NULL);
