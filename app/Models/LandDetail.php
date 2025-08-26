<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;

class LandDetail extends Model
{

    use SoftDeletes;
    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'land_details';

    protected $fillable = [
        'consent_land_application_id',
        'property_type',
        'description',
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
     * Each land-detail row belongs to one consent-land application.
     */
    public function consentApplication()
    {
        return $this->belongsTo(ConsentLandApplication::class);
        // Same default keys as above
    }
}
