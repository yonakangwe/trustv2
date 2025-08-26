<?php

namespace App\Helpers;

class QueryBuilder
{
  static function getPaidT11ApplicationPerMonth(){

   $sql = "SELECT
            COUNT(CASE WHEN  month(trust_incorporations.created_at)= 1  THEN 1 END) AS Jan,
            COUNT(CASE WHEN  month(trust_incorporations.created_at)= 2  THEN 1 END) AS Feb,
            COUNT(CASE WHEN  month(trust_incorporations.created_at)= 3   THEN 1 END) AS Mar,
            COUNT(CASE WHEN  month(trust_incorporations.created_at)= 4   THEN 1 END) AS Apr,
            COUNT(CASE WHEN  month(trust_incorporations.created_at)= 5   THEN 1 END) AS May,
            COUNT(CASE WHEN  month(trust_incorporations.created_at)= 6   THEN 1 END) AS June,
            COUNT(CASE WHEN  month(trust_incorporations.created_at)= 7   THEN 1 END) AS July,
            COUNT(CASE WHEN  month(trust_incorporations.created_at)= 8   THEN 1 END) AS Aug,
            COUNT(CASE WHEN  month(trust_incorporations.created_at)= 9   THEN 1 END) AS Sept,
            COUNT(CASE WHEN  month(trust_incorporations.created_at)= 10   THEN 1 END) AS Oct,
            COUNT(CASE WHEN  month(trust_incorporations.created_at)= 11   THEN 1 END) AS Nov,
            COUNT(CASE WHEN  month(trust_incorporations.created_at)= 12   THEN 1 END) AS December

            FROM `trust_incorporations`
            WHERE `trust_incorporations`.`deleted_at` IS NULL AND `trust_incorporations`.`application_payment_status` = 1  AND YEAR(trust_incorporations.created_at) =:curYear";

   return $sql;

  }

  static function getApprovedPaidT11ApplicationPerMonth(){

   $sql = "SELECT
            COUNT(CASE WHEN  month(trust_incorporations.created_at)= 1  THEN 1 END) AS Jan,
            COUNT(CASE WHEN  month(trust_incorporations.created_at)= 2  THEN 1 END) AS Feb,
            COUNT(CASE WHEN  month(trust_incorporations.created_at)= 3   THEN 1 END) AS Mar,
            COUNT(CASE WHEN  month(trust_incorporations.created_at)= 4   THEN 1 END) AS Apr,
            COUNT(CASE WHEN  month(trust_incorporations.created_at)= 5   THEN 1 END) AS May,
            COUNT(CASE WHEN  month(trust_incorporations.created_at)= 6   THEN 1 END) AS June,
            COUNT(CASE WHEN  month(trust_incorporations.created_at)= 7   THEN 1 END) AS July,
            COUNT(CASE WHEN  month(trust_incorporations.created_at)= 8   THEN 1 END) AS Aug,
            COUNT(CASE WHEN  month(trust_incorporations.created_at)= 9   THEN 1 END) AS Sept,
            COUNT(CASE WHEN  month(trust_incorporations.created_at)= 10   THEN 1 END) AS Oct,
            COUNT(CASE WHEN  month(trust_incorporations.created_at)= 11   THEN 1 END) AS Nov,
            COUNT(CASE WHEN  month(trust_incorporations.created_at)= 12   THEN 1 END) AS December

            FROM `trust_incorporations`
            WHERE `trust_incorporations`.`deleted_at` IS NULL AND `trust_incorporations`.`application_payment_status` = 1 AND `trust_incorporations`.`application_request_status` = 1 AND YEAR(trust_incorporations.created_at) =:curYear";

   return $sql;

  }

  static function getPaidT12ApplicationPerMonth(){

   $sql = "SELECT
            COUNT(CASE WHEN  month(t12_applications.created_at)= 1  THEN 1 END) AS Jan,
            COUNT(CASE WHEN  month(t12_applications.created_at)= 2  THEN 1 END) AS Feb,
            COUNT(CASE WHEN  month(t12_applications.created_at)= 3   THEN 1 END) AS Mar,
            COUNT(CASE WHEN  month(t12_applications.created_at)= 4   THEN 1 END) AS Apr,
            COUNT(CASE WHEN  month(t12_applications.created_at)= 5   THEN 1 END) AS May,
            COUNT(CASE WHEN  month(t12_applications.created_at)= 6   THEN 1 END) AS June,
            COUNT(CASE WHEN  month(t12_applications.created_at)= 7   THEN 1 END) AS July,
            COUNT(CASE WHEN  month(t12_applications.created_at)= 8   THEN 1 END) AS Aug,
            COUNT(CASE WHEN  month(t12_applications.created_at)= 9   THEN 1 END) AS Sept,
            COUNT(CASE WHEN  month(t12_applications.created_at)= 10   THEN 1 END) AS Oct,
            COUNT(CASE WHEN  month(t12_applications.created_at)= 11   THEN 1 END) AS Nov,
            COUNT(CASE WHEN  month(t12_applications.created_at)= 12   THEN 1 END) AS December

            FROM `t12_applications`
            WHERE `t12_applications`.`deleted_at` IS NULL AND `t12_applications`.`payment_status` = 1  AND YEAR(t12_applications.created_at) =:curYear";

   return $sql;

  }

  static function getApprovedPaidT12ApplicationPerMonth(){

   $sql = "SELECT
            COUNT(CASE WHEN  month(t12_applications.created_at)= 1  THEN 1 END) AS Jan,
            COUNT(CASE WHEN  month(t12_applications.created_at)= 2  THEN 1 END) AS Feb,
            COUNT(CASE WHEN  month(t12_applications.created_at)= 3   THEN 1 END) AS Mar,
            COUNT(CASE WHEN  month(t12_applications.created_at)= 4   THEN 1 END) AS Apr,
            COUNT(CASE WHEN  month(t12_applications.created_at)= 5   THEN 1 END) AS May,
            COUNT(CASE WHEN  month(t12_applications.created_at)= 6   THEN 1 END) AS June,
            COUNT(CASE WHEN  month(t12_applications.created_at)= 7   THEN 1 END) AS July,
            COUNT(CASE WHEN  month(t12_applications.created_at)= 8   THEN 1 END) AS Aug,
            COUNT(CASE WHEN  month(t12_applications.created_at)= 9   THEN 1 END) AS Sept,
            COUNT(CASE WHEN  month(t12_applications.created_at)= 10   THEN 1 END) AS Oct,
            COUNT(CASE WHEN  month(t12_applications.created_at)= 11   THEN 1 END) AS Nov,
            COUNT(CASE WHEN  month(t12_applications.created_at)= 12   THEN 1 END) AS December

            FROM `t12_applications`
            WHERE `t12_applications`.`deleted_at` IS NULL AND `t12_applications`.`payment_status` = 1 AND `t12_applications`.`application_request_status` = 1 AND YEAR(t12_applications.created_at) =:curYear";

   return $sql;

  }

  static function getPaidT13ApplicationPerMonth(){

   $sql = "SELECT
            COUNT(CASE WHEN  month(t13_applications.created_at)= 1  THEN 1 END) AS Jan,
            COUNT(CASE WHEN  month(t13_applications.created_at)= 2  THEN 1 END) AS Feb,
            COUNT(CASE WHEN  month(t13_applications.created_at)= 3   THEN 1 END) AS Mar,
            COUNT(CASE WHEN  month(t13_applications.created_at)= 4   THEN 1 END) AS Apr,
            COUNT(CASE WHEN  month(t13_applications.created_at)= 5   THEN 1 END) AS May,
            COUNT(CASE WHEN  month(t13_applications.created_at)= 6   THEN 1 END) AS June,
            COUNT(CASE WHEN  month(t13_applications.created_at)= 7   THEN 1 END) AS July,
            COUNT(CASE WHEN  month(t13_applications.created_at)= 8   THEN 1 END) AS Aug,
            COUNT(CASE WHEN  month(t13_applications.created_at)= 9   THEN 1 END) AS Sept,
            COUNT(CASE WHEN  month(t13_applications.created_at)= 10   THEN 1 END) AS Oct,
            COUNT(CASE WHEN  month(t13_applications.created_at)= 11   THEN 1 END) AS Nov,
            COUNT(CASE WHEN  month(t13_applications.created_at)= 12   THEN 1 END) AS December

            FROM `t13_applications`
            WHERE `t13_applications`.`deleted_at` IS NULL AND `t13_applications`.`payment_status` = 1  AND YEAR(t13_applications.created_at) =:curYear";

   return $sql;

  }

  static function getApprovedPaidT13ApplicationPerMonth(){

   $sql = "SELECT
            COUNT(CASE WHEN  month(t13_applications.created_at)= 1  THEN 1 END) AS Jan,
            COUNT(CASE WHEN  month(t13_applications.created_at)= 2  THEN 1 END) AS Feb,
            COUNT(CASE WHEN  month(t13_applications.created_at)= 3   THEN 1 END) AS Mar,
            COUNT(CASE WHEN  month(t13_applications.created_at)= 4   THEN 1 END) AS Apr,
            COUNT(CASE WHEN  month(t13_applications.created_at)= 5   THEN 1 END) AS May,
            COUNT(CASE WHEN  month(t13_applications.created_at)= 6   THEN 1 END) AS June,
            COUNT(CASE WHEN  month(t13_applications.created_at)= 7   THEN 1 END) AS July,
            COUNT(CASE WHEN  month(t13_applications.created_at)= 8   THEN 1 END) AS Aug,
            COUNT(CASE WHEN  month(t13_applications.created_at)= 9   THEN 1 END) AS Sept,
            COUNT(CASE WHEN  month(t13_applications.created_at)= 10   THEN 1 END) AS Oct,
            COUNT(CASE WHEN  month(t13_applications.created_at)= 11   THEN 1 END) AS Nov,
            COUNT(CASE WHEN  month(t13_applications.created_at)= 12   THEN 1 END) AS December

            FROM `t13_applications`
            WHERE `t13_applications`.`deleted_at` IS NULL AND `t13_applications`.`payment_status` = 1 AND `t13_applications`.`application_request_status` = 1 AND YEAR(t13_applications.created_at) =:curYear";

   return $sql;

  }

  static function getPaidT14ApplicationPerMonth(){

   $sql = "SELECT
            COUNT(CASE WHEN  month(t14_applications.created_at)= 1  THEN 1 END) AS Jan,
            COUNT(CASE WHEN  month(t14_applications.created_at)= 2  THEN 1 END) AS Feb,
            COUNT(CASE WHEN  month(t14_applications.created_at)= 3   THEN 1 END) AS Mar,
            COUNT(CASE WHEN  month(t14_applications.created_at)= 4   THEN 1 END) AS Apr,
            COUNT(CASE WHEN  month(t14_applications.created_at)= 5   THEN 1 END) AS May,
            COUNT(CASE WHEN  month(t14_applications.created_at)= 6   THEN 1 END) AS June,
            COUNT(CASE WHEN  month(t14_applications.created_at)= 7   THEN 1 END) AS July,
            COUNT(CASE WHEN  month(t14_applications.created_at)= 8   THEN 1 END) AS Aug,
            COUNT(CASE WHEN  month(t14_applications.created_at)= 9   THEN 1 END) AS Sept,
            COUNT(CASE WHEN  month(t14_applications.created_at)= 10   THEN 1 END) AS Oct,
            COUNT(CASE WHEN  month(t14_applications.created_at)= 11   THEN 1 END) AS Nov,
            COUNT(CASE WHEN  month(t14_applications.created_at)= 12   THEN 1 END) AS December

            FROM `t14_applications`
            WHERE `t14_applications`.`deleted_at` IS NULL AND `t14_applications`.`payment_status` = 1  AND YEAR(t14_applications.created_at) =:curYear";

   return $sql;

  }

  static function getApprovedPaidT14ApplicationPerMonth(){

   $sql = "SELECT
            COUNT(CASE WHEN  month(t14_applications.created_at)= 1  THEN 1 END) AS Jan,
            COUNT(CASE WHEN  month(t14_applications.created_at)= 2  THEN 1 END) AS Feb,
            COUNT(CASE WHEN  month(t14_applications.created_at)= 3   THEN 1 END) AS Mar,
            COUNT(CASE WHEN  month(t14_applications.created_at)= 4   THEN 1 END) AS Apr,
            COUNT(CASE WHEN  month(t14_applications.created_at)= 5   THEN 1 END) AS May,
            COUNT(CASE WHEN  month(t14_applications.created_at)= 6   THEN 1 END) AS June,
            COUNT(CASE WHEN  month(t14_applications.created_at)= 7   THEN 1 END) AS July,
            COUNT(CASE WHEN  month(t14_applications.created_at)= 8   THEN 1 END) AS Aug,
            COUNT(CASE WHEN  month(t14_applications.created_at)= 9   THEN 1 END) AS Sept,
            COUNT(CASE WHEN  month(t14_applications.created_at)= 10   THEN 1 END) AS Oct,
            COUNT(CASE WHEN  month(t14_applications.created_at)= 11   THEN 1 END) AS Nov,
            COUNT(CASE WHEN  month(t14_applications.created_at)= 12   THEN 1 END) AS December

            FROM `t14_applications`
            WHERE `t14_applications`.`deleted_at` IS NULL AND `t14_applications`.`payment_status` = 1 AND `t14_applications`.`application_request_status` = 1 AND YEAR(t14_applications.created_at) =:curYear";

   return $sql;

  }


  static function getPaidT16ApplicationPerMonth(){

   $sql = "SELECT
            COUNT(CASE WHEN  month(t16_applications.created_at)= 1  THEN 1 END) AS Jan,
            COUNT(CASE WHEN  month(t16_applications.created_at)= 2  THEN 1 END) AS Feb,
            COUNT(CASE WHEN  month(t16_applications.created_at)= 3   THEN 1 END) AS Mar,
            COUNT(CASE WHEN  month(t16_applications.created_at)= 4   THEN 1 END) AS Apr,
            COUNT(CASE WHEN  month(t16_applications.created_at)= 5   THEN 1 END) AS May,
            COUNT(CASE WHEN  month(t16_applications.created_at)= 6   THEN 1 END) AS June,
            COUNT(CASE WHEN  month(t16_applications.created_at)= 7   THEN 1 END) AS July,
            COUNT(CASE WHEN  month(t16_applications.created_at)= 8   THEN 1 END) AS Aug,
            COUNT(CASE WHEN  month(t16_applications.created_at)= 9   THEN 1 END) AS Sept,
            COUNT(CASE WHEN  month(t16_applications.created_at)= 10   THEN 1 END) AS Oct,
            COUNT(CASE WHEN  month(t16_applications.created_at)= 11   THEN 1 END) AS Nov,
            COUNT(CASE WHEN  month(t16_applications.created_at)= 12   THEN 1 END) AS December

            FROM `t16_applications`
            WHERE `t16_applications`.`deleted_at` IS NULL AND `t16_applications`.`payment_status` = 1  AND YEAR(t16_applications.created_at) =:curYear";

   return $sql;

  }

  static function getApprovedPaidT16ApplicationPerMonth(){

   $sql = "SELECT
            COUNT(CASE WHEN  month(t16_applications.created_at)= 1  THEN 1 END) AS Jan,
            COUNT(CASE WHEN  month(t16_applications.created_at)= 2  THEN 1 END) AS Feb,
            COUNT(CASE WHEN  month(t16_applications.created_at)= 3   THEN 1 END) AS Mar,
            COUNT(CASE WHEN  month(t16_applications.created_at)= 4   THEN 1 END) AS Apr,
            COUNT(CASE WHEN  month(t16_applications.created_at)= 5   THEN 1 END) AS May,
            COUNT(CASE WHEN  month(t16_applications.created_at)= 6   THEN 1 END) AS June,
            COUNT(CASE WHEN  month(t16_applications.created_at)= 7   THEN 1 END) AS July,
            COUNT(CASE WHEN  month(t16_applications.created_at)= 8   THEN 1 END) AS Aug,
            COUNT(CASE WHEN  month(t16_applications.created_at)= 9   THEN 1 END) AS Sept,
            COUNT(CASE WHEN  month(t16_applications.created_at)= 10   THEN 1 END) AS Oct,
            COUNT(CASE WHEN  month(t16_applications.created_at)= 11   THEN 1 END) AS Nov,
            COUNT(CASE WHEN  month(t16_applications.created_at)= 12   THEN 1 END) AS December

            FROM `t16_applications`
            WHERE `t16_applications`.`deleted_at` IS NULL AND `t16_applications`.`payment_status` = 1 AND `t16_applications`.`application_request_status` = 1 AND YEAR(t16_applications.created_at) =:curYear";

   return $sql;

  }

  static function getPaidT17ApplicationPerMonth(){

   $sql = "SELECT
            COUNT(CASE WHEN  month(t17_applications.created_at)= 1  THEN 1 END) AS Jan,
            COUNT(CASE WHEN  month(t17_applications.created_at)= 2  THEN 1 END) AS Feb,
            COUNT(CASE WHEN  month(t17_applications.created_at)= 3   THEN 1 END) AS Mar,
            COUNT(CASE WHEN  month(t17_applications.created_at)= 4   THEN 1 END) AS Apr,
            COUNT(CASE WHEN  month(t17_applications.created_at)= 5   THEN 1 END) AS May,
            COUNT(CASE WHEN  month(t17_applications.created_at)= 6   THEN 1 END) AS June,
            COUNT(CASE WHEN  month(t17_applications.created_at)= 7   THEN 1 END) AS July,
            COUNT(CASE WHEN  month(t17_applications.created_at)= 8   THEN 1 END) AS Aug,
            COUNT(CASE WHEN  month(t17_applications.created_at)= 9   THEN 1 END) AS Sept,
            COUNT(CASE WHEN  month(t17_applications.created_at)= 10   THEN 1 END) AS Oct,
            COUNT(CASE WHEN  month(t17_applications.created_at)= 11   THEN 1 END) AS Nov,
            COUNT(CASE WHEN  month(t17_applications.created_at)= 12   THEN 1 END) AS December

            FROM `t17_applications`
            WHERE `t17_applications`.`deleted_at` IS NULL AND `t17_applications`.`payment_status` = 1  AND YEAR(t17_applications.created_at) =:curYear";

   return $sql;

  }

  static function getApprovedPaidT17ApplicationPerMonth(){

   $sql = "SELECT
            COUNT(CASE WHEN  month(t17_applications.created_at)= 1  THEN 1 END) AS Jan,
            COUNT(CASE WHEN  month(t17_applications.created_at)= 2  THEN 1 END) AS Feb,
            COUNT(CASE WHEN  month(t17_applications.created_at)= 3   THEN 1 END) AS Mar,
            COUNT(CASE WHEN  month(t17_applications.created_at)= 4   THEN 1 END) AS Apr,
            COUNT(CASE WHEN  month(t17_applications.created_at)= 5   THEN 1 END) AS May,
            COUNT(CASE WHEN  month(t17_applications.created_at)= 6   THEN 1 END) AS June,
            COUNT(CASE WHEN  month(t17_applications.created_at)= 7   THEN 1 END) AS July,
            COUNT(CASE WHEN  month(t17_applications.created_at)= 8   THEN 1 END) AS Aug,
            COUNT(CASE WHEN  month(t17_applications.created_at)= 9   THEN 1 END) AS Sept,
            COUNT(CASE WHEN  month(t17_applications.created_at)= 10   THEN 1 END) AS Oct,
            COUNT(CASE WHEN  month(t17_applications.created_at)= 11   THEN 1 END) AS Nov,
            COUNT(CASE WHEN  month(t17_applications.created_at)= 12   THEN 1 END) AS December

            FROM `t17_applications`
            WHERE `t17_applications`.`deleted_at` IS NULL AND `t17_applications`.`payment_status` = 1 AND `t17_applications`.`application_request_status` = 1 AND YEAR(t17_applications.created_at) =:curYear";

   return $sql;

  }


}
