<?php

namespace App\Imports;
use Maatwebsite\Excel\Concerns\ToArray;

class ImportExcelFileToTheSystem  implements ToArray
{
    public function array(array $array)
    {
        $data = $array;
        foreach ($array as $row){
            $data[] = $row[0];
        }
        return $data;
    }
}
