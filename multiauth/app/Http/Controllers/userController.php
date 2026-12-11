<?php
  
namespace App\Http\Controllers;
 
use Illuminate\Http\Request;
use App\Providers\RouteServiceProvider;
use App\Models\Siteinfo;
use App\Models\User;
use App\Models\Enquries;
use App\Models\products;
use App\Models\orders;
use App\Models\orderslist;


use Image; //Intervention Image
use Illuminate\Support\Facades\Storage; //Laravel Filesystem
use Mail;
use Illuminate\Support\Facades\Hash;
use Auth;
use Carbon\Carbon;
  
class userController extends Controller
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
	
	
		
	
  public function serviceenquries()
    {
		$id=auth()->user()->id;	
		$sliderow = agentenquries::where('uid', $id)->where('sid', '!=', null)->get();
		
		$seller = User::where('type', 2)->get();
		$listing = listing::where('status', 1)->get();
		$agents = agents::where('status', 1)->get();
		return view('user/enquries',compact('sliderow','id','seller','listing','agents'));
        
    } 
  	
  	
		
  public function allorders()
    {
		$id=auth()->user()->id;	
		$totalorders = orders::where('uid',Auth::id())->get();
		
		return view('user/totalorders',compact('totalorders','id'));
        
    } 
  	
  		
  public function singleallorder(Request $request,$id)
    {
		
		// Only the customer's own orders (was: any order by id)
		$totalorders = orders::where('uid', (string) Auth::id())->findOrFail($id);
		$orderlist = orderslist::where('uid',Auth::id())->where('oid',$id)->get();
		$products = products::get();
		$seller = User::where('type', 2)->get();
		
		return view('user/singleorder',compact('totalorders','id','orderlist','products','seller'));
        
    } 
  	
  		
	
  public function servicedestroy(Request $request,$id)
    {
		
		$sliderow=agentenquries::find($id);
		
		
		$sliderow->delete();
  
        return back()->with('error' , 'Enqurie Delite Success');
        
    } 
  	
  	
   		
	
  public function agentenquries()
    {
		$id=auth()->user()->id;	
		$sliderow = agentenquries::where('uid', $id)->where('sid', null)->get();
		
		$seller = User::where('type', 2)->get();
		$enquries = Enquries::where('status', 1)->get();
		return view('user/aghentenquries',compact('sliderow','id','seller','enquries'));
        
    } 
  	
  	
	
	
  public function agentdestroy(Request $request,$id)
    {
		
		$sliderow=agentenquries::find($id);
		
		
		$sliderow->delete();
  
        return back()->with('error' , 'Enqurie Delite Success');
        
    } 
  	
  	   		
	
  public function heartlist()
    {
		$id=auth()->user()->id;	
		$sliderow = heartlist::where('uid', $id)->get();
		
		$seller = User::where('type', 2)->get();
		$agents = agents::where('status', 1)->get();
		$listing = listing::where('status', 1)->get();
		return view('user/heartlist',compact('sliderow','id','seller','agents','listing'));
        
    } 
  	
  	
	
	
  public function heartlistdestroy(Request $request,$id)
    {
		
		$sliderow=heartlist::find($id);
		
		
		$sliderow->delete();
  
        return back()->with('error' , 'Heart List Delite Success');
        
    } 
  	
  	
   
   
   
	public function editsiteinfo()
    {
		$rdate = date('Y-m-d');
		$id=auth()->user()->id;	
        $sliderow = User::find($id);
        $user = User::find($id);
        $name = $sliderow->name;
		$siteinforow= Siteinfo::where('status', 1)->find(1);
		
		return view('user.siteinfo.edit',compact('siteinforow','id','sliderow','name','user','rdate')); 
	}
	
	public function updatesiteinfo(Request $request)
    {
			
		$id=auth()->user()->id;	
		$siteinforow= User::find($id);
		$sliderrow = User::where('id', $id)->first();
		
		
		// Security: customers may only change these fields (never 'type', 'password', ...)
		$request->validate([
			'name'    => 'nullable|string|max:100',
			'email'   => 'nullable|email|max:150|unique:users,email,' . $id,
			'phone'   => 'nullable|string|max:30',
			'address' => 'nullable|string|max:500',
		]);
		$input = array_filter($request->only(['name', 'email', 'phone', 'address']), fn ($v) => $v !== null && $v !== '');

      if ($imageap = $request->file('s_image')) {
            $destinationPathap = 'adminassets/img/';
            $profileImageap = $sliderrow->business.time() . '.' . $this->safeImageExtension($imageap);
            $imageap->move($destinationPathap, $profileImageap);
            $input['image'] = "$profileImageap";
        }else{
            unset($input['image']);
        }
		
		
		
		
		
		$siteinfoupdate=$siteinforow->update($input);
		return redirect()->route('user.editsiteinfo')->with('success' , 'User Details Updated successfully');
	}
  		
   

}