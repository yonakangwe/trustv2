<?php

namespace App\Helpers;

class TrustIncorporationAppQueryBuilder
{

   static  function queryCheckT11ApplicationRequest(){

    return 'SELECT t1.id as id
            FROM trust_incorporations t1
            WHERE t1.user_id = :userID';
   }

}
