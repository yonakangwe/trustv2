


CREATE TABLE IF NOT EXISTS `trust_attachment_types` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `trust_attachment_types`
--

INSERT INTO `trust_attachment_types` (`id`, `name`, `description`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'Recommendation letter from District Officer of the District in which intended body corporate has its headquarters', 'Recommendation letter from District Officer of the District in which intended body corporate has its headquarters', NULL, '2021-03-19 14:38:21', '2021-03-19 14:38:21'),
(2, 'Copy of a full registration of the political party', 'Copy of a full registration of the political party', NULL, '2021-03-19 14:38:21', '2021-03-19 14:38:21'),
(3, 'Minutes of the meeting approving a constitution and electing trustees', 'Minutes of the meeting approving a constitution and electing trustees', NULL, '2021-03-19 14:40:09', '2021-03-19 14:40:09'),
(4, 'Copy of registration Certificate of the club from BMT', 'Copy of registration Certificate of the club from BMT', NULL, '2021-03-19 14:43:28', '2021-03-19 14:43:28'),
(5, 'Recommendation letter from relevant supreme religious institution if applicant is a religious', 'Recommendation letter from relevant supreme religious institution if applicant is a religious', NULL, '2021-03-19 14:43:28', '2021-03-19 14:43:28'),
(6, 'Registration Certificate from Registrar of societies', 'Registration Certificate from Registrar of societies', NULL, '2021-03-19 14:43:28', '2021-03-19 14:43:28'),
(7, 'Recommendation letter from the relevant Sectoral Government Institutions', 'Recommendation letter from the relevant Sectoral Government Institutions', NULL, '2021-03-19 14:43:28', '2021-03-19 14:43:28');
