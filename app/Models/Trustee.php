<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Trustee extends Model
{


    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'trustees';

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
                  'trust_incorporation_id',
                  't14_application_id',
                  'parent_id',
                  'region_id',
                  'district_id',
                  'ward_id',
                  'first_name',
                  'middle_name',
                  'last_name',
                  'nin',
                  'is_verified',
                  'is_tanzanian',
                  'postal_address',
                  'phone_number',
                  'fax',
                  'change_status',
                  'house_number',
                  'email_address',
                  'photo',
                  'cv',
                  'copy_identity',
                  'identity_type_id',
                  'batch_no',
                  'batch_status',
                  'attachment',
                  'status',
                  'active',
                  'identity_number',
                  'nationality',
                  'country_id',
                  'nin_response'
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
     * Get the user's full name.
     *
     * @return string
     */
    public function getNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }

    /**
     * Get the TrustIncorporation for this model.
     */
    public function TrustIncorporation()
    {
        return $this->belongsTo('App\Models\TrustIncorporation','trust_incorporation_id','id');
    }

    /**
     * Get the Ward for this model.
     */
    public function ward()
    {
        return $this->belongsTo('App\Models\Ward','ward_id','id');
    }


}
