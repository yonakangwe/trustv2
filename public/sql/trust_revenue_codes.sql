
--
-- Database: `rita`
--

-- --------------------------------------------------------

--
-- Table structure for table `trust_revenue_codes`
--

CREATE TABLE IF NOT EXISTS `trust_revenue_codes` (
  `id` bigint UNSIGNED NOT NULL,
  `code` varchar(5) COLLATE utf8mb4_unicode_ci NOT NULL,
  `revenue_type` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `fee` double(20,2) NOT NULL,
  `revenue_source` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gfs_code` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gfs_code_description` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `trust_revenue_codes`
--

INSERT INTO `trust_revenue_codes` (`id`, `code`, `revenue_type`, `fee`, `revenue_source`, `gfs_code`, `gfs_code_description`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'S1', 'Trustee', 50000.00, 'Gharama za wosia(501,000,000 - Kuendelea)', '140326', 'Receipt from Misceleneous Fees', NULL, NULL, NULL),
(2, 'S2', 'Trustee', 50000.00, 'Kutunza wosia(501,000,000 - Kuendelea)', '140326', 'Receipt from Misceleneous Fees', NULL, NULL, NULL),
(3, 'S3', 'Trustee', 50000.00, 'Marekebisho(501,000,000 - Kuendelea)', '140326', 'Receipt from Misceleneous Fees', NULL, NULL, NULL),
(4, 'T1', 'Trustee', 200000.00, 'usajili wa wadhamini kwa kujaza form T1', '140229', 'Receipts from Water Charges', NULL, NULL, NULL),
(5, 'T10', 'Trustee', 10000.00, 'Kupata nakala ya nyaraka', '140229', 'Receipts from Water Charges', NULL, NULL, NULL),
(6, 'T11', 'Trustee', 10000.00, 'Miscellaneous Receipts', '140229', 'Receipts from Water Charges', NULL, NULL, NULL),
(7, 'T2', 'Trustee', 150000.00, 'Ada za form za mabadiliko ya jina fomu T12 & T13', '140229', 'Receipts from Water Charges', NULL, NULL, NULL),
(8, 'T3', 'Trustee', 50000.00, 'Kutaarifu juu ya Mabadiliko ya wadhamini(T1.4)', '140229', 'Receipts from Water Charges', NULL, NULL, NULL),
(9, 'T4', 'Trustee', 50000.00, 'Marejesho ya wadhamini(Kila Mwaka) T1.5', '140229', 'Receipts from Water Charges', NULL, NULL, NULL),
(10, 'T5', 'Trustee', 50000.00, 'Kupata kibali cha kumilik ardhi', '140229', 'Receipts from Water Charges', NULL, NULL, NULL),
(11, 'T6', 'Trustee', 50000.00, 'Taarifa ya Kubadili Katiba Taratibu/ Mahitaji T1.6', '140229', 'Receipts from Water Charges', NULL, NULL, NULL),
(12, 'T7', 'Trustee', 50000.00, 'Taarifa ya Kubadili Anuani ya posta T1.6', '140229', 'Receipts from Water Charges', NULL, NULL, NULL),
(13, 'T8', 'Trustee', 50000.00, 'Upekuzi wa Taarifa za wadhamini', '140229', 'Receipts from Water Charges', NULL, NULL, NULL),
(14, 'T9', 'Trustee', 30000.00, 'Kudhibitisha Nakala', '140229', 'Receipts from Water Charges', NULL, NULL, NULL),
(15, 'W1', 'Trustee', 5000.00, 'Gharama za wosia(Kutunza Wosia 0-50,000,000)', '140326', 'Receipt from Misceleneous Fees', NULL, NULL, NULL),
(16, 'W2', 'Trustee', 5000.00, 'Kutunza wosia(Kutunza Wosia 0-50,000,000)', '140326', 'Receipt from Misceleneous Fees', NULL, NULL, NULL),
(17, 'W3', 'Trustee', 5000.00, 'Marekebisho(Kutunza Wosia 0-50,000,000)', '140326', 'Receipt from Misceleneous Fees', NULL, NULL, NULL),
(18, 'W4', 'Trustee', 20000.00, 'Gharama za wosia(51-200,000,000)', '140326', 'Receipt from Misceleneous Fees', NULL, NULL, NULL),
(19, 'W5', 'Trustee', 20000.00, 'Kutunza wosia(51-200,000,000)', '140326', 'Receipt from Misceleneous Fees', NULL, NULL, NULL),
(20, 'W6', 'Trustee', 20000.00, 'Karekebisho(51-200,000,000)', '140326', 'Receipt from Misceleneous Fees', NULL, NULL, NULL),
(21, 'W7', 'Trustee', 30000.00, 'Gharama za wosia(201,000,000-500,000,000)', '140326', 'Receipt from Misceleneous Fees', NULL, NULL, NULL),
(22, 'W8', 'Trustee', 30000.00, 'Kutunza wosia(201,000,000-500,000,000)', '140326', 'Receipt from Misceleneous Fees', NULL, NULL, NULL),
(23, 'W9', 'Trustee', 30000.00, 'Marekebisho(201,000,000-500,000,000)', '140326', 'Receipt from Misceleneous Fees', NULL, NULL, NULL);
