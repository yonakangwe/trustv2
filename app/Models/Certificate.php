<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Certificate extends Model
{

   use SoftDeletes;
    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'certificates';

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
                  'certificate_type_id',
                  'trust_category_id',
                  'cert_number',
                  'application_id',
                  'trust_incorporation_id',
                  'issued_by',
                  'path'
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
     * Get the CertificateType for this model.
     *
     * @return App\Models\CertificateType
     */
    public function certificateType()
    {
        return $this->belongsTo('App\Models\CertificateType','certificate_type_id','id');
    }


    /**
     * Get the TrustIncorporation for this model.
     *
     * @return App\Models\TrustIncorporation
     */
    public function trustIncorporation()
    {
        return $this->belongsTo('App\Models\TrustIncorporation','trust_incorporation_id','id');
    }

    /**
     * Get the User for this model.
     *
     * @return App\Models\User
     */
    public function user()
    {
        return $this->belongsTo('App\Models\User','issued_by','id');
    }



}
