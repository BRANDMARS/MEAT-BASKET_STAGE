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
  
class AdminController extends Controller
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
	


	public function editprofile(Request $request)
    {
		$id=auth()->user()->id;	
        $sliderow = User::where('type', 1)->find($id);
		return view('admin.view',compact('sliderow','id'));
    }
	
	
	    public function updateprofile(Request $request, $id)
    {
        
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
		
		 
		
		//$input['password'] = Hash::make($request->password);
		$contactrowupdate=$sliderrow->update($input);
		
		
		
		if(($contactrowupdate!==null))
		{
			return redirect()->route('admin.editsiteinfo')->with('success' , 'Business Details Updated successfully');
		}
		else
		{
			return back()->with('error' , 'Failed to Update User');  
		}
		
		
		
    }
	
	
	
  public function contactenquries()
    {
		$id=auth()->user()->id;	
		$sliderow = User::where('type', 1)->find($id);
		
		$seller = User::where('type', 2)->get();
		$enquries = Enquries::where('status', 1)->get();
		return view('admin/enquries',compact('sliderow','id','seller','enquries'));
        
    } 
  	
  	
	
	
  public function enquriesdestroy(Request $request,$id)
    {
		
		$sliderow=Enquries::find($id);
		
		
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
		
		return view('admin.siteinfo.edit',compact('siteinforow','id','sliderow','name','user','rdate')); 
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
		
		
		
		$siteinfoupdate=$siteinforow->update($input);
		return redirect()->route('admin.editsiteinfo')->with('success' , 'Business Details Updated successfully');
	}
  		
   
	public function editwebsite()
    {
		$rdate = date('Y-m-d');
		$id=auth()->user()->id;	
        $sliderow = siteinfo::find(1);
        $user = User::find($id);
        $name = $sliderow->name;
		
		return view('admin.website.edit',compact('id','sliderow','name','user','rdate')); 
	}
	
	public function updatewebsite(Request $request)
    {
			
		$id=auth()->user()->id;	
		$siteinforow= siteinfo::find(1);
		$sliderrow = siteinfo::where('id', 1)->first();
		
		
		$input = $request->all();
		$lookus = "Realty_about";
		$lookus1 = "Realty_about";
		$lookus2 = "Realty_about";
		 		
  
			 		
        if ($imagep = $request->file('s_image')) {
            $destinationPathp = 'assets/img/logo/';
            $profileImagep = $lookus.time() . '.' . $this->safeImageExtension($imagep);
            $imagep->move($destinationPathp, $profileImagep);
            $input['logo'] = "$profileImagep";
        }else{
            unset($input['logo']);
        }
		
		
				 		
        if ($imagep = $request->file('s_image1')) {
            $destinationPathp = 'assets/img/logo/';
            $profileImagep = $lookus1.time() . '.' . $this->safeImageExtension($imagep);
            $imagep->move($destinationPathp, $profileImagep);
            $input['fav'] = "$profileImagep";
        }else{
            unset($input['fav']);
        }
		
		
				 		
        if ($imagep = $request->file('s_image2')) {
            $destinationPathp = 'assets/img/about/';
            $profileImagep = $lookus2.time() . '.' . $this->safeImageExtension($imagep);
            $imagep->move($destinationPathp, $profileImagep);
            $input['aboutimg'] = "$profileImagep";
        }else{
            unset($input['aboutimg']);
        }
		
		
		
		
		$siteinfoupdate=$siteinforow->update($input);
		return back()->with('success' , 'Details Updated successfully');
	}
  	

}