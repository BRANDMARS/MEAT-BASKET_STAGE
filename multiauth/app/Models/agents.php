<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class agents extends Model {
	/**
	* The database table used by the model.
	*
	* @var string
	*/	
	protected $table = 'agents';
	/**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['uid','profilepic','phone','email','description','firstname','lastname','company','state','city','zip','agentType','dre','facebook','twitter','linkedin','youtube','instagram','other_social','created_at', 'updated_at', 'status'];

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
