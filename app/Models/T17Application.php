<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class T17Application extends Model
{

    use SoftDeletes;
    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 't17_applications';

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
        'constitution_attachment',
        'form_change',
        'effect_change',
        'date_change',
        'letter_attachment',
        'formt17_attachment',
        'payment_status',
        'submitted_date',
        'approved_date',
        'application_request_status',
        'editable'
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
}
