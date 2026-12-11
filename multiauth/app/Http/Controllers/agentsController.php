<?php

namespace App\Http\Controllers;

use App\Models\agents;
use App\Models\User;
use Illuminate\Http\Request;
use Image; //Intervention Image
use Illuminate\Support\Facades\Storage; //Laravel Filesystem
use Illuminate\Support\Facades\Hash;
class agentsController extends Controller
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
        //
		$sliderows = agents::where('status', 1)->get();
		return view('admin.agents.index',compact('sliderows'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
		return view('admin.agents.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
		 request()->validate([
        's_image' => 'required|image' ,
		'email' => 'required|string|email|max:255|unique:users',
		],
		[
			's_image.required' => 'Please Upload  Image' ,
			's_image.image' => 'Please Upload Image' ,
			'email.required' => 'Plz Enter Email Id' ,
			'email.unique' => 'Entered Email Alrady Exist' ,
		]);
		
		
		$input = $request->all();
  
        if ($image = $request->file('s_image')) {
            $destinationPath = 'assets/img/agents/';
            $profileImage = 'reality_'.time() . '.' . $this->safeImageExtension($image);
            $image->move($destinationPath, $profileImage);
            $input['profilepic'] = "$profileImage";
        }
		
		
		
		$User=new User();
		$User->phone=$request->phone;
		$User->email=$request->email;
		$User->password=Hash::make('123456789');
		
		$User->type=2;
		
		$User->name=$request->firstname.' '.$request->lastname;
		
		$User->save();
		$User->id;
		
		
		$input['uid'] = $User->id;
		$id=agents::create($input)->id;	
		if($id!==null)
		{
			return redirect()->route('agents.index')
                       ->with('success','Agent Added successfully.');
		}
		else
		{
			return back()->with('error' , 'Failed to Add Agent');  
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
        //
		//$id=$request->route('gallery');
		$sliderow = agents::where('status', 1)->find($id);
		return view('admin.agents.edit',compact('sliderow','id'));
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
        //
		//$id=$request->route('Slider');
		$sliderrow = agents::where('id', $id)->first();
		
		$input = $request->all();
		 if ($image = $request->file('s_image')) {
            $destinationPath = 'assets/img/agents/';
            $profileImage = 'reality_'.time() . '.' . $this->safeImageExtension($image);
            $image->move($destinationPath, $profileImage);
            $input['profilepic'] = "$profileImage";
        }else{
            unset($input['profilepic']);
        }
		
		
		$User=User::find($sliderrow->uid);
		$User->phone=$request->phone;
		$User->email=$request->email;
		$User->username=$request->email;
		
		$User->name=$request->firstname.' '.$request->lastname;
		
		$User->save();
		$User->id;
		
		
		$input['uid'] = $User->id;
		
		
		$contactrowupdate=$sliderrow->update($input);
		
		
		
		if(($contactrowupdate!==null))
		{
			return redirect()->route('agents.index')->with('success' , 'Agent Updated successfully');
		}
		else
		{
			return back()->with('error' , 'Failed to Update Agent');  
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
        //
		//$id=$request->route('Slider');
		$sliderow=agents::find($id);
		$destinationPath = 'assets/img/agents/';
		if(is_file($destinationPath.$sliderow->simage))
		{
			unlink(storage_path('assets/img/agents/'.$sliderow->simage)); //Delete file from Server */
			$error=0;
		}
		$sliderow->delete();
  
        return redirect()->route('agents.index')
                        ->with('success','Agent deleted successfully');
    }
}
