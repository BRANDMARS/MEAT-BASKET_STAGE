<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Eloquent;

use Spatie\Sluggable\SlugOptions;

class orders extends Model {
	
	
	/**
	* The database table used by the model.
	*
	* @var string
	*/	
	protected $table = 'orders';

	/** Order status codes used across the app */
	public const STATUSES = [1 => 'Pending', 2 => 'Order Ready', 3 => 'Completed', 0 => 'Cancelled'];

	/** Where an order came from (orders.order_source) */
	public const SOURCE_ONLINE = 'online';
	public const SOURCE_STORE  = 'store';
	public const SOURCES = [self::SOURCE_ONLINE => 'Online Purchase', self::SOURCE_STORE => 'Store Purchase'];

	/** "Online Purchase" / "Store Purchase" (orders made before tracking existed count as online) */
	public function getSourceLabelAttribute(): string
	{
		return self::SOURCES[$this->order_source ?: self::SOURCE_ONLINE] ?? 'Online Purchase';
	}

	public function getIsStoreOrderAttribute(): bool
	{
		return $this->order_source === self::SOURCE_STORE;
	}

	public function getStatusLabelAttribute(): string
	{
		return self::STATUSES[(int) $this->status] ?? 'Unknown';
	}

	/** Customer's delivery address on one line */
	public function getDeliveryAddressAttribute(): string
	{
		$cityLine = trim(collect([$this->city, trim($this->state . ' ' . $this->zip)])->filter()->join(', '));
		return collect([$this->address1, $this->address2, $cityLine])->filter()->join(', ');
	}
	/**
     * Attributes that should be mass-assignable.
     * order_source, created_by, created_by_name and coupon_code are NOT here on purpose:
     * they are set explicitly when an order is created and can't be changed through a form.
     *
     * @var array
     */
    protected $fillable = ['uid','vid','store_id','store_name','store_phone','store_address','bno','name','email','phone','amount','address1','address2','city','zip','state','pids','timing','orderpicdate','subtotal','shippingcharge','discount','tax','bookingtime','orderreadytime','complatedtime','note','canclenote','country','trid','tramount','created_at', 'updated_at', 'status'];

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
