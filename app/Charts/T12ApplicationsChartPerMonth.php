<?php

declare(strict_types = 1);

namespace App\Charts;

use Chartisan\PHP\Chartisan;
use ConsoleTVs\Charts\BaseChart;
use Illuminate\Http\Request;
use App\Helpers\QueryBuilder;


class T12ApplicationsChartPerMonth extends BaseChart
{

    /**
     * Determines the middlewares that will be applied
     * to the chart endpoint.
     */
    public ?array $middlewares = ['auth'];

    /**
     * Handles the HTTP request for the given chart.
     * It must always return an instance of Chartisan
     * and never a string or an array.
     */
    public function handler(Request $request): Chartisan
    {
      $_months = [];
      $_total = [];
      $curMonth = date('m');
      $curYear = date('Y');

      $results1 = \DB::select(QueryBuilder::getPaidT12ApplicationPerMonth(),['curYear'=>$curYear]);
      $results2 = \DB::select(QueryBuilder::getApprovedPaidT12ApplicationPerMonth(),['curYear'=>$curYear]);

      $data1 = $results1[0];
      $data2 = $results2[0];
      //$data3 = $results3[0];

      $_totals1 = [
        $data1->Jan,$data1->Feb,$data1->Mar,$data1->Apr,
        $data1->May,$data1->June,$data1->July,$data1->Aug,
        $data1->Sept,$data1->Oct,$data1->Nov,$data1->December
      ];
      $_totals2 = [
        $data2->Jan,$data2->Feb,$data2->Mar,$data2->Apr,
        $data2->May,$data2->June,$data2->July,$data2->Aug,
        $data2->Sept,$data2->Oct,$data2->Nov,$data2->December
      ];
      $_totals3 = [
        ($data1->Jan - $data2->Jan),($data1->Feb - $data2->Feb),($data1->Mar - $data2->Mar),($data1->Apr - $data2->Apr),
        ($data1->May - $data2->May),($data1->June - $data2->June),($data1->July - $data2->July),($data1->Aug - $data2->Aug),
        ($data1->Sept - $data2->Sept),($data1->Oct - $data2->Oct),($data1->Nov - $data2->Nov),($data1->December - $data2->December)
      ];

      $_months = [
        'January','February','March','April',
        'May','June','July','August',
        'September','October','November','December'
      ];




    return Chartisan::build()
       ->labels(array_values($_months))
       ->dataset('All TI.2 Applications', array_values($_totals1))
       ->dataset('Approved', array_values($_totals2))
       ->dataset('Pending', array_values($_totals3));
    }


}
