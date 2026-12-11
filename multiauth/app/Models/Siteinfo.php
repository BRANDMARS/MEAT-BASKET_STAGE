<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Siteinfo extends Model {
	/**
	* The database table used by the model.
	*
	* @var string
	*/	
	protected $table = 'siteinfo';
	/**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['name','phone', 'email','logo','fav','footertext','address','address2','website','fb','google','twitter','instra','pintrest','map','aboutimg','abouttitle','aboutcontent','aboutcontent2','created_at', 'updated_at', 'status'];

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

}
