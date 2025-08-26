<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConsentLandApplication extends Model
{


    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'consent_land_applications';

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
        'user_id',
        'trust_incorporation_id',
        'district_id',
        'property_type',
        'place',
        'description',
        'attachment',
        'payment_status',
        'submitted_date',
        'approved_date',
        'editable',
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
     * Get the User for this model.
     *
     * @return App\Models\User
     */
    public function user()
    {
        return $this->belongsTo('App\Models\User', 'user_id', 'id');
    }

    /**
     * Get the TrustIncorporation for this model.
     *
     * @return App\Models\TrustIncorporation
     */
    public function trustIncorporation()
    {
        return $this->belongsTo('App\Models\TrustIncorporation', 'trust_incorporation_id', 'id');
    }

      /**
     * Get the district for this model.
     *
     * @return App\Models\District
     */
    public function district()
    {
        return $this->belongsTo('App\Models\District','district_id');
    }


    /**
     * A consent-land application can have many land-detail rows.
     */
    public function landDetails()
    {
        return $this->hasMany(LandDetail::class);
        // Foreign key defaults to consent_land_application_id on land_details
        // and local key defaults to id on this model.
    }
}
