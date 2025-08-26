<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class T15Application extends Model
{

    use SoftDeletes;
    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 't15_applications';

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
                  'application_id',
                  'start_date',
                  'end_date',
                  'fee',
                  'formt15_attachment',
                  'payment_status',
                  'total_bill_amt',
                  'penalty',
                  'submitted_date',
                  'date_of_minute',
                  'trust_incorporation_id',
                  'user_id'
              ];

    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = [];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [];

    /**
     * Get the application for this model.
     */
    public function application()
    {
        return $this->belongsTo('App\Models\Application','application_id');
    }

    /**
     * Get the TrustIncorporation for this model.
     */
    public function trustIncorporation()
    {
        return $this->belongsTo('App\Models\TrustIncorporation','trust_incorporation_id','id');
    }

    /**
     * Get the User for this model.
     */
    public function User()
    {
        return $this->belongsTo('App\Models\User','user_id','id');
    }




}
