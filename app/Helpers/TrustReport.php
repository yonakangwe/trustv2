<?php

namespace App\Helpers;

class TrustReport
{

  static function getRegisteredTrust($startDate, $endDate, $existing)
  {

    $subQ = " ";
    if ($existing == '0' || $existing == '1') {
      $subQ = " AND `trust_incorporations`.`existing_status` = $existing";
    } else {
      $subQ = " ";
    }

    $active = 1;
    $sql = "SELECT `trust_incorporations`.`id`,`trust_incorporations`.`application_request_id`,`trust_incorporations`.`certificate_number`,
                        `trust_incorporations`.`year_registration`,`trust_incorporations`.`trust_category_name`,
                        `trust_proposed_titles`.`title`,`trust_incorporations`.`submitted_date`,`trust_incorporations`.`created_at`,`trust_incorporations`.`approved_date`,
                        `trust_incorporations`.`submitted_date`,`trust_incorporations`.`application_payment_status`,`trust_categories`.`name`,
                        `regions`.`name` AS `region_name`,`districts`.`name` AS `district_name`
                  FROM `trust_incorporations`
                    INNER JOIN `trust_proposed_titles` ON `trust_proposed_titles`.`trust_incorporation_id` = `trust_incorporations`.`id`
                    INNER JOIN `trust_categories` ON  `trust_categories`.`id` = `trust_incorporations`.`trust_category_id`
                     LEFT JOIN `wards` ON `wards`.`id` = `trust_incorporations`.`ward_id`
                     INNER JOIN `districts` ON `districts`.`id` = `wards`.`district_id`
                     INNER JOIN `regions` ON `regions`.`id` = `districts`.`region_id`
                    WHERE `trust_incorporations`.`submitted_date` IS NOT NULL " . $subQ . "
                  AND `trust_proposed_titles`.`active` = $active
                  AND `trust_incorporations`.`deleted_at` IS NULL
                  AND `trust_incorporations`.`created_at` >= '$startDate'
                  AND `trust_incorporations`.`created_at` <= '$endDate'";

    return $sql;
  }



  static function getTrustApplications($startDate, $endDate, $status, $serviceTypeID)
  {


    switch ($serviceTypeID) {
      case 1:
        return self::t11Applications($startDate, $endDate, $status);

      case 2:
        return self::t12Applications($startDate, $endDate, $status);

      case 3:
        return self::t13Applications($startDate, $endDate, $status);

      case 4:
        return self::t14Applications($startDate, $endDate, $status);

      case 5:
        return self::t15Applications($startDate, $endDate, $status);

      case 6:
        return self::t16Applications($startDate, $endDate, $status);

      case 7:
        return self::t17Applications($startDate, $endDate, $status);

      case 8:
        return self::ConsentLandApplications($startDate, $endDate, $status);

      default:
        return '';
    }
  }


  static function getAllTrust()
  {
    $isActiveTitle = 1;
    $sql = "SELECT `trust_incorporations`.`id`,`trust_incorporations`.`application_request_id`,`trust_incorporations`.`certificate_number`,
                      `trust_incorporations`.`year_registration`,`trust_incorporations`.`trust_category_name`,
                      `trust_proposed_titles`.`title`,`trust_incorporations`.`submitted_date`,`trust_incorporations`.`created_at`,`trust_incorporations`.`approved_date`,
                      `trust_incorporations`.`submitted_date`,`trust_incorporations`.`application_payment_status`,`trust_categories`.`name`,
                      `regions`.`name` AS `region_name`,`districts`.`name` AS `district_name`
                FROM `trust_incorporations`
                  INNER JOIN `trust_proposed_titles` ON `trust_proposed_titles`.`trust_incorporation_id` = `trust_incorporations`.`id`
                  INNER JOIN `trust_categories` ON  `trust_categories`.`id` = `trust_incorporations`.`trust_category_id`
                   LEFT JOIN `wards` ON `wards`.`id` = `trust_incorporations`.`ward_id`
                   INNER JOIN `districts` ON `districts`.`id` = `wards`.`district_id`
                   INNER JOIN `regions` ON `regions`.`id` = `districts`.`region_id`
                  WHERE `trust_incorporations`.`submitted_date` IS NOT NULL
                AND `trust_proposed_titles`.`active` = $isActiveTitle
                AND `trust_incorporations`.`deleted_at` IS NULL";

    return $sql;
  }

  static function t11Applications($startDate, $endDate, $status): string
  {
    $active = 1;
    $sql = "SELECT `trust_incorporations`.`id`,`trust_incorporations`.`application_request_id`,`trust_incorporations`.`certificate_number`,
                        `trust_incorporations`.`year_registration`,`trust_incorporations`.`trust_category_name`,
                        `trust_proposed_titles`.`title`,`trust_incorporations`.`submitted_date`,`trust_incorporations`.`created_at`,`trust_incorporations`.`approved_date`,
                        `trust_incorporations`.`submitted_date`,`trust_incorporations`.`application_payment_status`,`trust_categories`.`name`,
                        `regions`.`name` AS `region_name`,`districts`.`name` AS `district_name`
                  FROM `trust_incorporations`
                    INNER JOIN `trust_proposed_titles` ON `trust_proposed_titles`.`trust_incorporation_id` = `trust_incorporations`.`id`
                    INNER JOIN `trust_categories` ON  `trust_categories`.`id` = `trust_incorporations`.`trust_category_id`
                     LEFT JOIN `wards` ON `wards`.`id` = `trust_incorporations`.`ward_id`
                     INNER JOIN `districts` ON `districts`.`id` = `wards`.`district_id`
                     INNER JOIN `regions` ON `regions`.`id` = `districts`.`region_id`
                    WHERE `trust_incorporations`.`submitted_date` IS NOT NULL 
                  AND `trust_proposed_titles`.`active` = $active
                  AND `trust_incorporations`.`deleted_at` IS NULL
                  AND `trust_incorporations`.`submitted_date` IS NOT NULL
                  AND `trust_incorporations`.`created_at` >= '$startDate'
                  AND `trust_incorporations`.`created_at` <= '$endDate'
                  AND `trust_incorporations`.`application_request_status` =  '$status'";

    return $sql;
  }

  static function t12Applications($startDate, $endDate, $status): string
  {
    $active = 1;
    $sql = "SELECT `trust_incorporations`.`id`,`t12_applications`.`application_id` AS `application_request_id`,`trust_incorporations`.`certificate_number`,
                        `trust_incorporations`.`year_registration`,`trust_incorporations`.`trust_category_name`,
                        `trust_proposed_titles`.`title`,`trust_incorporations`.`submitted_date`,`trust_incorporations`.`created_at`,`trust_incorporations`.`approved_date`,
                        `trust_incorporations`.`submitted_date`,`t12_applications`.`payment_status` AS `application_payment_status`,`trust_categories`.`name`,
                        `regions`.`name` AS `region_name`,`districts`.`name` AS `district_name`
                  FROM `t12_applications`
                    INNER JOIN `trust_incorporations` ON `t12_applications`.`trust_incorporation_id` = `trust_incorporations`.`id`
                    INNER JOIN `trust_proposed_titles` ON `trust_proposed_titles`.`trust_incorporation_id` = `trust_incorporations`.`id`
                    INNER JOIN `trust_categories` ON  `trust_categories`.`id` = `trust_incorporations`.`trust_category_id`
                     LEFT JOIN `wards` ON `wards`.`id` = `trust_incorporations`.`ward_id`
                     INNER JOIN `districts` ON `districts`.`id` = `wards`.`district_id`
                     INNER JOIN `regions` ON `regions`.`id` = `districts`.`region_id`
                    WHERE `trust_incorporations`.`submitted_date` IS NOT NULL 
                  AND `trust_proposed_titles`.`active` = $active
                  AND `t12_applications`.`deleted_at` IS NULL
                  AND `t12_applications`.`submitted_date` IS NOT NULL
                  AND `t12_applications`.`created_at` >= '$startDate'
                  AND `t12_applications`.`created_at` <= '$endDate'
                  AND `t12_applications`.`application_request_status` =  '$status'";

    return $sql;
  }


  static function t13Applications($startDate, $endDate, $status): string
  {
    $active = 1;
    $sql = "SELECT `trust_incorporations`.`id`,`t13_applications`.`application_id` AS `application_request_id`,`trust_incorporations`.`certificate_number`,
                        `trust_incorporations`.`year_registration`,`trust_incorporations`.`trust_category_name`,
                        `trust_proposed_titles`.`title`,`trust_incorporations`.`submitted_date`,`trust_incorporations`.`created_at`,`trust_incorporations`.`approved_date`,
                        `trust_incorporations`.`submitted_date`,`t13_applications`.`payment_status` AS `application_payment_status`,`trust_categories`.`name`,
                        `regions`.`name` AS `region_name`,`districts`.`name` AS `district_name`
                  FROM `t13_applications`
                    INNER JOIN `t12_applications` ON `t12_applications`.`id` = `t13_applications`.`t12_application_id`
                    INNER JOIN `trust_incorporations` ON `t13_applications`.`trust_incorporation_id` = `trust_incorporations`.`id`
                    INNER JOIN `trust_proposed_titles` ON `trust_proposed_titles`.`trust_incorporation_id` = `trust_incorporations`.`id`
                    INNER JOIN `trust_categories` ON  `trust_categories`.`id` = `trust_incorporations`.`trust_category_id`
                     LEFT JOIN `wards` ON `wards`.`id` = `trust_incorporations`.`ward_id`
                     INNER JOIN `districts` ON `districts`.`id` = `wards`.`district_id`
                     INNER JOIN `regions` ON `regions`.`id` = `districts`.`region_id`
                    WHERE `trust_incorporations`.`submitted_date` IS NOT NULL 
                  AND `trust_proposed_titles`.`active` = $active
                  AND `t13_applications`.`deleted_at` IS NULL
                  AND `t13_applications`.`submitted_date` IS NOT NULL
                  AND `t13_applications`.`created_at` >= '$startDate'
                  AND `t13_applications`.`created_at` <= '$endDate'
                  AND `t13_applications`.`application_request_status` =  '$status'";

    return $sql;
  }

  static function t14Applications($startDate, $endDate, $status): string
  {
    $active = 1;
    $sql = "SELECT `trust_incorporations`.`id`,`t14_applications`.`application_id` AS `application_request_id`,`trust_incorporations`.`certificate_number`,
                        `trust_incorporations`.`year_registration`,`trust_incorporations`.`trust_category_name`,
                        `trust_proposed_titles`.`title`,`trust_incorporations`.`submitted_date`,`trust_incorporations`.`created_at`,`trust_incorporations`.`approved_date`,
                        `trust_incorporations`.`submitted_date`,`t14_applications`.`payment_status` AS `application_payment_status`,`trust_categories`.`name`,
                        `regions`.`name` AS `region_name`,`districts`.`name` AS `district_name`
                  FROM `t14_applications`
                    INNER JOIN `trust_incorporations` ON `t14_applications`.`trust_incorporation_id` = `trust_incorporations`.`id`
                    INNER JOIN `trust_proposed_titles` ON `trust_proposed_titles`.`trust_incorporation_id` = `trust_incorporations`.`id`
                    INNER JOIN `trust_categories` ON  `trust_categories`.`id` = `trust_incorporations`.`trust_category_id`
                     LEFT JOIN `wards` ON `wards`.`id` = `trust_incorporations`.`ward_id`
                     INNER JOIN `districts` ON `districts`.`id` = `wards`.`district_id`
                     INNER JOIN `regions` ON `regions`.`id` = `districts`.`region_id`
                    WHERE `trust_incorporations`.`submitted_date` IS NOT NULL 
                  AND `trust_proposed_titles`.`active` = $active
                  AND `t14_applications`.`deleted_at` IS NULL
                  AND `t14_applications`.`submitted_date` IS NOT NULL
                  AND `t14_applications`.`created_at` >= '$startDate'
                  AND `t14_applications`.`created_at` <= '$endDate'
                  AND `t14_applications`.`application_request_status` =  '$status'";

    return $sql;
  }

  static function t15Applications($startDate, $endDate, $status): string
  {
    $active = 1;
    $sql = "SELECT `trust_incorporations`.`id`,`t15_applications`.`application_id` AS `application_request_id`,`trust_incorporations`.`certificate_number`,
                        `trust_incorporations`.`year_registration`,`trust_incorporations`.`trust_category_name`,
                        `trust_proposed_titles`.`title`,`trust_incorporations`.`submitted_date`,`trust_incorporations`.`created_at`,`trust_incorporations`.`approved_date`,
                        `trust_incorporations`.`submitted_date`,`t15_applications`.`payment_status` AS `application_payment_status`,`trust_categories`.`name`,
                        `regions`.`name` AS `region_name`,`districts`.`name` AS `district_name`
                  FROM `t15_applications`
                    INNER JOIN `trust_incorporations` ON `t15_applications`.`trust_incorporation_id` = `trust_incorporations`.`id`
                    INNER JOIN `trust_proposed_titles` ON `trust_proposed_titles`.`trust_incorporation_id` = `trust_incorporations`.`id`
                    INNER JOIN `trust_categories` ON  `trust_categories`.`id` = `trust_incorporations`.`trust_category_id`
                     LEFT JOIN `wards` ON `wards`.`id` = `trust_incorporations`.`ward_id`
                     INNER JOIN `districts` ON `districts`.`id` = `wards`.`district_id`
                     INNER JOIN `regions` ON `regions`.`id` = `districts`.`region_id`
                    WHERE `trust_incorporations`.`submitted_date` IS NOT NULL 
                  AND `trust_proposed_titles`.`active` = $active
                  AND `t15_applications`.`deleted_at` IS NULL
                  AND `t15_applications`.`submitted_date` IS NOT NULL
                  AND `t15_applications`.`created_at` >= '$startDate'
                  AND `t15_applications`.`created_at` <= '$endDate'
                  AND `t15_applications`.`payment_status` =  '$status'";

    return $sql;
  }
  static function t16Applications($startDate, $endDate, $status): string
  {
    $active = 1;
    $sql = "SELECT `trust_incorporations`.`id`,`t16_applications`.`application_id` AS `application_request_id`,`trust_incorporations`.`certificate_number`,
                        `trust_incorporations`.`year_registration`,`trust_incorporations`.`trust_category_name`,
                        `trust_proposed_titles`.`title`,`trust_incorporations`.`submitted_date`,`trust_incorporations`.`created_at`,`trust_incorporations`.`approved_date`,
                        `trust_incorporations`.`submitted_date`,`t16_applications`.`payment_status` AS `application_payment_status`,`trust_categories`.`name`,
                        `regions`.`name` AS `region_name`,`districts`.`name` AS `district_name`
                  FROM `t16_applications`
                    INNER JOIN `trust_incorporations` ON `t16_applications`.`trust_incorporation_id` = `trust_incorporations`.`id`
                    INNER JOIN `trust_proposed_titles` ON `trust_proposed_titles`.`trust_incorporation_id` = `trust_incorporations`.`id`
                    INNER JOIN `trust_categories` ON  `trust_categories`.`id` = `trust_incorporations`.`trust_category_id`
                     LEFT JOIN `wards` ON `wards`.`id` = `trust_incorporations`.`ward_id`
                     INNER JOIN `districts` ON `districts`.`id` = `wards`.`district_id`
                     INNER JOIN `regions` ON `regions`.`id` = `districts`.`region_id`
                    WHERE `trust_incorporations`.`submitted_date` IS NOT NULL 
                  AND `trust_proposed_titles`.`active` = $active
                  AND `t16_applications`.`deleted_at` IS NULL
                  AND `t16_applications`.`submitted_date` IS NOT NULL
                  AND `t16_applications`.`created_at` >= '$startDate'
                  AND `t16_applications`.`created_at` <= '$endDate'
                  AND `t16_applications`.`application_request_status` =  '$status'";

    return $sql;
  }


  static function t17Applications($startDate, $endDate, $status): string
  {
    $active = 1;
    $sql = "SELECT `trust_incorporations`.`id`,`t17_applications`.`application_id` AS `application_request_id`,`trust_incorporations`.`certificate_number`,
                        `trust_incorporations`.`year_registration`,`trust_incorporations`.`trust_category_name`,
                        `trust_proposed_titles`.`title`,`trust_incorporations`.`submitted_date`,`trust_incorporations`.`created_at`,`trust_incorporations`.`approved_date`,
                        `trust_incorporations`.`submitted_date`,`t17_applications`.`payment_status` AS `application_payment_status`,`trust_categories`.`name`,
                        `regions`.`name` AS `region_name`,`districts`.`name` AS `district_name`
                  FROM `t17_applications`
                    INNER JOIN `trust_incorporations` ON `t17_applications`.`trust_incorporation_id` = `trust_incorporations`.`id`
                    INNER JOIN `trust_proposed_titles` ON `trust_proposed_titles`.`trust_incorporation_id` = `trust_incorporations`.`id`
                    INNER JOIN `trust_categories` ON  `trust_categories`.`id` = `trust_incorporations`.`trust_category_id`
                     LEFT JOIN `wards` ON `wards`.`id` = `trust_incorporations`.`ward_id`
                     INNER JOIN `districts` ON `districts`.`id` = `wards`.`district_id`
                     INNER JOIN `regions` ON `regions`.`id` = `districts`.`region_id`
                    WHERE `trust_incorporations`.`submitted_date` IS NOT NULL 
                  AND `trust_proposed_titles`.`active` = $active
                  AND `t17_applications`.`deleted_at` IS NULL
                  AND `t17_applications`.`submitted_date` IS NOT NULL
                  AND `t17_applications`.`created_at` >= '$startDate'
                  AND `t17_applications`.`created_at` <= '$endDate'
                  AND `t17_applications`.`application_request_status` =  '$status'";

    return $sql;
  }

  static function ConsentLandApplications($startDate, $endDate, $status): string
  {
    $active = 1;
    $sql = "SELECT `trust_incorporations`.`id`,`consent_land_applications`.`application_id` AS `application_request_id`,`trust_incorporations`.`certificate_number`,
                        `trust_incorporations`.`year_registration`,`trust_incorporations`.`trust_category_name`,
                        `trust_proposed_titles`.`title`,`trust_incorporations`.`submitted_date`,`trust_incorporations`.`created_at`,`trust_incorporations`.`approved_date`,
                        `trust_incorporations`.`submitted_date`,`consent_land_applications`.`payment_status` AS `application_payment_status`,`trust_categories`.`name`,
                        `regions`.`name` AS `region_name`,`districts`.`name` AS `district_name`
                  FROM `consent_land_applications`
                    INNER JOIN `trust_incorporations` ON `consent_land_applications`.`trust_incorporation_id` = `trust_incorporations`.`id`
                    INNER JOIN `trust_proposed_titles` ON `trust_proposed_titles`.`trust_incorporation_id` = `trust_incorporations`.`id`
                    INNER JOIN `trust_categories` ON  `trust_categories`.`id` = `trust_incorporations`.`trust_category_id`
                     LEFT JOIN `wards` ON `wards`.`id` = `trust_incorporations`.`ward_id`
                     INNER JOIN `districts` ON `districts`.`id` = `wards`.`district_id`
                     INNER JOIN `regions` ON `regions`.`id` = `districts`.`region_id`
                    WHERE `trust_incorporations`.`submitted_date` IS NOT NULL 
                  AND `trust_proposed_titles`.`active` = $active
                  AND `consent_land_applications`.`deleted_at` IS NULL
                  AND `consent_land_applications`.`submitted_date` IS NOT NULL
                  AND `consent_land_applications`.`created_at` >= '$startDate'
                  AND `consent_land_applications`.`created_at` <= '$endDate'
                  AND `consent_land_applications`.`application_request_status` =  '$status'";

    return $sql;
  }
}

