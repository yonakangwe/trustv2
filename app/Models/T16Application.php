<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class T16Application extends Model
{

    use SoftDeletes;
    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 't16_applications';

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
                  'application_request_status',
                  'approved_date',
                  'box_number',
                  'country_id',
                  'editable',
                  'formt16_attachment',
                  'minute_attachment',
                  'date_of_minute',
                  'payment_status',
                  'submitted_date',
                  'trust_incorporation_id',
                  'user_id',
                  'ward_id',
                  'district_id',
                  'region_id'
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
     * Get the Country for this model.
     */
    public function Country()
    {
        return $this->belongsTo('App\Models\Country','country_id','id');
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

    /**
     * Get the Ward for this model.
     */
    public function Ward()
    {
        return $this->belongsTo('App\Models\Ward','ward_id','id');
    }

    /**
     * Get the trustPostalAddress for this model.
     */
    public function trustPostalAddress()
    {
        return $this->hasOne('App\Models\TrustPostalAddress','t16_application_id','id');
    }


    /**
     * Get created_at in array format
     *
     * @param  string  $value
     * @return array
     */
    public function getCreatedAtAttribute($value)
    {
        return date('j/n/Y g:i A', strtotime($value));
    }

    /**
     * Get deleted_at in array format
     *
     * @param  string  $value
     * @return array
     */
    public function getDeletedAtAttribute($value)
    {
        return date('j/n/Y g:i A', strtotime($value));
    }

    /**
     * Get updated_at in array format
     *
     * @param  string  $value
     * @return array
     */
    public function getUpdatedAtAttribute($value)
    {
        return date('j/n/Y g:i A', strtotime($value));
    }

}
