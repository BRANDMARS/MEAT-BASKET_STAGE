<?php
  
namespace App\Http\Controllers;
 
use Illuminate\Http\Request;
use Illuminate\View\View;
use Carbon\Carbon;
use App\Models\orders;
use App\Models\orderslist;
use App\Models\User;
use Auth;
  
class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }
  
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(): View
    {
        
        $user = User::where('id',Auth::id())->first();
        $orders = orders::where('uid',Auth::id())->paginate(5);
        
        $totalorders = orders::where('uid',Auth::id())->get();
        
        return view('home',compact('user','orders','totalorders'));
    } 
  
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function adminHome(): View
    {
        return view('adminHome');
    }
  
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function managerHome(): View
    {
        // Today's numbers for the manager's own store (none when no store is assigned yet)
        $store = Auth::user()->store;
        $today = null;
        if ($store) {
            $base = orders::where('store_id', $store->id)->whereDate('bookingtime', Carbon::today())->where('status', '!=', 0);
            $today = [
                'store_orders'  => (clone $base)->where('order_source', orders::SOURCE_STORE)->count(),
                'online_orders' => (clone $base)->where('order_source', orders::SOURCE_ONLINE)->count(),
                'sales'         => (float) (clone $base)->sum('amount'),
                'pending'       => orders::where('store_id', $store->id)->where('status', 1)->count(),
            ];
        }
        return view('managerHome', compact('store', 'today'));
    }
}