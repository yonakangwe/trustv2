<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TrustApplicationInvoice extends Model
{
    use SoftDeletes;

    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'trust_application_invoices';

    /**
    * The database primary key value.
    *
    * @var string
    */
    protected $primaryKey = 'id';
    protected $keyType = 'integer';
    public $incrementing = true;


    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = [
      'trust_revenue_code_id',
      'issued_by',
      'bill_id',
      'service_id',
      'service_type_id',
      'bill_amount',
      'paid_amount',
      'control_number',
      'payment_receipt',
      'pay_email',
      'pay_phone',
      'payment_status',
      'payment_date'
  ];


}
