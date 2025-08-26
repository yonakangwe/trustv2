<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrustApplicationStep extends Model
{


    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'trust_application_steps';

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
                  'service_id',
                  'service_name',
                  'service_type_id',
                  'status',
                  'step1',
                  'step10',
                  'step2',
                  'step3',
                  'step4',
                  'step5',
                  'step6',
                  'step7',
                  'step8',
                  'step9',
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
     * Get the service for this model.
     */
    public function service()
    {
        return $this->belongsTo('App\Models\Service','service_id');
    }

    /**
     * Get the serviceType for this model.
     */
    public function serviceType()
    {
        return $this->belongsTo('App\Models\ServiceType','service_type_id');
    }

    /**
     * Get the User for this model.
     */
    public function User()
    {
        return $this->belongsTo('App\Models\User','user_id','id');
    }


}
