<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SearchApplication extends Model
{

    use SoftDeletes;
    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'search_applications';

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
                  'title',
                  'first_name',
                  'middle_name',
                  'last_name',
                  'gender',
                  'marital_status',
                  'date_of_birth',
                  'identity_type',
                  'identity_number',
                  'country_id',
                  'region_id',
                  'district_id',
                  'email_address',
                  'mobile_number',
                  'trust_category_id',
                  'trust_name',
                  'trust_postal_address',
                  'description',
                  'payment_status',
                  'submitted_date',
                  'approved_date',
                  'application_request_status'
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
     * Get the Country for this model.
     *
     * @return App\Models\Country
     */
    public function country()
    {
        return $this->belongsTo('App\Models\Country','country_id','id');
    }

    /**
     * Get the Region for this model.
     *
     * @return App\Models\Region
     */
    public function region()
    {
        return $this->belongsTo('App\Models\Region','region_id','id');
    }

    /**
     * Get the District for this model.
     *
     * @return App\Models\District
     */
    public function district()
    {
        return $this->belongsTo('App\Models\District','district_id','id');
    }

    /**
     * Get the TrustCategory for this model.
     *
     * @return App\Models\TrustCategory
     */
    public function trustCategory()
    {
        return $this->belongsTo('App\Models\TrustCategory','trust_category_id','id');
    }


}
