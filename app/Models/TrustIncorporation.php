<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrustIncorporation extends Model
{


    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'trust_incorporations';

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

        'application_payment_status',
        'application_request_date',
        'application_request_id',
        'application_request_status',
        'approved_date',
        'registered_date',
        'existing_status',
        'original_certificate_number',
        'certificate_number',
        'year_registration',
        'common_seal_affix',
        'editable',
        'cert_registrar_political_parties',
        'cert_registrar_mha',
        'cert_registration_bmt',
        'cert_registration_basata',
        'formt11_attachment',
        'incorporation_status',
        'lands_proposed_body',
        'persons_cease_circumstances',
        'submitted_date',
        'trust_category_id',
        'trust_category_name',
        'trust_subject',
        'trustees_appointed_by',
        'user_id',
        'dispute_settlement',
        'supreme_authority',
        'region_id',
        'district_id',
        'ward_id'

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
     * Get the TrustCategory for this model.
     */
    public function trustCategory()
    {
        return $this->belongsTo('App\Models\TrustCategory', 'trust_category_id', 'id');
    }

    /**
     * Get the User for this model.
     */
    public function user()
    {
        return $this->belongsTo('App\Models\User', 'user_id', 'id');
    }

    /**
     * Get the t12Application for this model.
     */
    public function t12Application()
    {
        return $this->hasOne('App\Models\T12Application', 'trust_incorporation_id', 'id');
    }

    /**
     * Get the t14Application for this model.
     */
    public function t14Application()
    {
        return $this->hasOne('App\Models\T14Application', 'trust_incorporation_id', 'id');
    }

    /**
     * Get the t15Application for this model.
     */
    public function t15Application()
    {
        return $this->hasOne('App\Models\T15Application', 'trust_incorporation_id', 'id');
    }

    /**
     * Get the t16Application for this model.
     */
    public function t16Application()
    {
        return $this->hasOne('App\Models\T16Application', 'trust_incorporation_id', 'id');
    }

    /**
     * Get the t17Application for this model.
     */
    public function t17Application()
    {
        return $this->hasOne('App\Models\T17Application', 'trust_incorporation_id', 'id');
    }

    /**
     * Get the trustee for this model.
     */
    public function trustees()
    {
        return $this->hasMany('App\Models\Trustee', 'trust_incorporation_id', 'id')->where('active', 1);
    }

    /**
     * Get the trustee for this model.
     */
    public function onlyPresentTrustees()
    {
        return $this->hasMany('App\Models\Trustee', 'trust_incorporation_id', 'id')
            ->where('status', '!=', 'REMOVED')
            ->where('status', '!=', 'RESIGNED')
            ->where('active', 1);
    }


    public function allTrustees()
    {
        return $this->hasMany('App\Models\Trustee', 'trust_incorporation_id', 'id');
    }

    public function trusteesPerT14Application()
    {
        return $this->hasMany('App\Models\Trustee', 'trust_incorporation_id', 'id');
    }

    /**
     * Get the trustPostalAddress for this model.
     */
    public function trustPostalAddress()
    {
        return $this->hasOne('App\Models\TrustPostalAddress', 'trust_incorporation_id', 'id')->where('active', 1);
    }

    public function allTrustPostalAddress()
    {
        return $this->hasMany('App\Models\TrustPostalAddress', 'trust_incorporation_id', 'id');
    }

    /**
     * Get the trustProposedTitle for this model.
     */
    public function trustProposedTitle()
    {
        return $this->hasOne('App\Models\TrustProposedTitle', 'trust_incorporation_id', 'id')->where('active', 1);
    }

    public function allTrustProposedTitle()
    {
        return $this->hasMany('App\Models\TrustProposedTitle', 'trust_incorporation_id', 'id');
    }
    /**
     * Get the certificationApplication for this model.
     */
    public function certificationApplication()
    {
        return $this->hasOne('App\Models\CertificationApplication', 'trust_incorporation_id', 'id');
    }
}
