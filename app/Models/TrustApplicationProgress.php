<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrustApplicationProgress extends Model
{


    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'application_progress';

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
                  'active',
                  'comments',
                  'date',
                  'role_id',
                  'service_id',
                  'service_type_id',
                  'status',
                  'sender_id',
                  'receiver_id',
                  'user_id',
                  'progress',
                  'previous_id'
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
     * Get the Role for this model.
     */
    public function Role()
    {
        return $this->belongsTo('App\Models\Role','role_id','id');
    }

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
    public function sender()
    {
        return $this->belongsTo('App\Models\User','sender_id','id');
    }

    /**
     * Get the User for this model.
     */
    public function receiver()
    {
        return $this->belongsTo('App\Models\User','receiver_id','id');
    }

    /**
     * Set the date.
     *
     * @param  string  $value
     * @return void
     */
    public function setDateAttribute($value)
    {
        $this->attributes['date'] = !empty($value) ? date($this->getDateFormat(), strtotime($value)) : null;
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
     * Get date in array format
     *
     * @param  string  $value
     * @return array
     */
    public function getDateAttribute($value)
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
