<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Eloquent;

use Spatie\Sluggable\SlugOptions;

class orderslist extends Model {
	
	
	/**
	* The database table used by the model.
	*
	* @var string
	*/	
	protected $table = 'orderslist';
	/**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['uid','vid','oid','pid','count','amount','totalamount','created_at', 'updated_at', 'status'];

    /**
     * The attributes excluded from the model's JSON form.
     *
     * @var array
     */
    protected $hidden = [];

    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [];
	/**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = ['created_at', 'updated_at'];	
	
	 public function venderservice() {
            return $this->hasMany('App\Models\venderservice');
        }
}
