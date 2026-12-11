<?php
  
namespace App\Http\Controllers;
 
use Illuminate\Http\Request;
use App\Providers\RouteServiceProvider;
use App\Models\Siteinfo;
use App\Models\User;
use App\Models\Enquries;



use Image; //Intervention Image
use Illuminate\Support\Facades\Storage; //Laravel Filesystem
use Mail;
use Illuminate\Support\Facades\Hash;
use Auth;
use Carbon\Carbon;
  
class managerController extends Controller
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
		$agents = agents::where('uid', $id)->where('status', 1)->first();
		$seller = User::where('type', 2)->get();
		
		
		$sliderow = agentenquries::where('aid', $agents->id)->where('sid', '!=', null)->get();
		
		
		$listing = listing::where('status', 1)->get();
		
		return view('manager/enquries',compact('sliderow','id','seller','listing','agents'));
        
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
		$agents = agents::where('uid', $id)->where('status', 1)->first();
		
		
		$sliderow = agentenquries::where('aid', $agents->id)->where('sid', null)->get();
		
		$seller = User::where('type', 2)->get();
		$enquries = Enquries::where('status', 1)->get();
		return view('manager/aghentenquries',compact('sliderow','id','seller','enquries'));
        
    } 
  	
  	
	
	
  public function agentdestroy(Request $request,$id)
    {
		
		$sliderow=agentenquries::find($id);
		
		
		$sliderow->delete();
  
        return back()->with('error' , 'Enqurie Delite Success');
        
    } 
  	

   
   
	public function editsiteinfo()
    {
		$rdate = date('Y-m-d');
		$id=auth()->user()->id;	
		
		$sliderow = User::find($id);
        $user = User::find($id);
        $name = $sliderow->name;
		$siteinforow= Siteinfo::where('status', 1)->find(1);
		
		return view('manager.siteinfo.edit',compact('siteinforow','id','sliderow','name','user','rdate')); 
	}
	
	public function updatesiteinfo(Request $request)
    {
			
		$id=auth()->user()->id;	
		
		$siteinforow= User::find($id);
				$sliderrow = User::where('id', $id)->first();
		$input = $request->all();
		  if ($imageap = $request->file('s_image')) {
            $destinationPathap = 'adminassets/img/';
            $profileImageap = $sliderrow->business.time() . '.' . $this->safeImageExtension($imageap);
            $imageap->move($destinationPathap, $profileImageap);
            $input['image'] = "$profileImageap";
        }else{
            unset($input['image']);
        }
		
		
	
		$contactrowupdate=$siteinforow->update($input);
		
		
		return redirect()->route('manager.editsiteinfo')->with('success' , 'Manager Details Updated successfully');
	}
  		
   

}