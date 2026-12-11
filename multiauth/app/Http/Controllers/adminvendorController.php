<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Image; //Intervention Image
use Illuminate\Support\Facades\Storage; //Laravel Filesystem
use Illuminate\Support\Facades\Hash;
use Auth;
use Carbon\Carbon;
class adminvendorController extends Controller
{
	public function __construct()
    {
       $this->middleware('auth');
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        
		$User = User::where('type', 2)->get();
		$Users = User::get();
		return view('admin.vendor.index',compact('User','Users'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $User = User::where('type', 2)->get();
		return view('admin.vendor.create',compact('User'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
      
		 request()->validate([
			'name' => ['required', 'string', 'max:255'],
			'phone' => ['required', 'string', 'min:10', 'max:10'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
		]);
		
		
		$input = $request->all();
  
        $input['password'] = Hash::make($request->password);
		$input['type'] = 2;
		
		$id=User::create($input)->id;	
		if($id!==null)
		{
			return redirect()->route('vendor.index')
                       ->with('success','Store Added successfully.');
		}
		else
		{
			return back()->with('error' , 'Failed to Add Store');  
		}
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Slider  $slider
     * @return \Illuminate\Http\Response
     */
    public function show(Slider $slider)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Slider  $slider
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request,$id)
    {
        
		$sliderow = User::find($id);
		return view('admin.vendor.edit',compact('sliderow','id'));
    }
	
	public function approvevendor(Request $request,$id)
    {
        
		$sliderrow = User::find($id);
		
		$input = $request->all();
		
		$input['status'] = 1;
		
		$sliderrow->update($input);
		
		return redirect()->route('vendor.index')->with('success' , 'vendor Approved successfully');
    }
	
    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Slider  $slider
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        
		$sliderrow = User::where('id', $id)->first();
		
		$input = $request->all();
		 
		$contactrowupdate=$sliderrow->update($input);
		
		
		
		if(($contactrowupdate!==null))
		{
			return redirect()->route('vendor.index')->with('success' , 'Store Updated successfully');
		}
		else
		{
			return back()->with('error' , 'Failed to Update Store');  
		}
		
		
		
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Slider  $slider
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request,$id)
    {
        
		$sliderow=User::find($id);
		
		$sliderow->delete();
  
        return redirect()->route('vendor.index')
                        ->with('success','Store deleted successfully');
    }
}
