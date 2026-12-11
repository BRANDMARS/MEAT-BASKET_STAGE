<?php

namespace App\Http\Controllers;

use App\Models\testimonial;
use App\Models\agents;
use Illuminate\Http\Request;
use Image; //Intervention Image
use Illuminate\Support\Facades\Storage; //Laravel Filesystem
class testimonialController extends Controller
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
        $agents = agents::where('status', 1)->get();
		$sliderows = testimonial::where('status', 1)->get();
		return view('admin.testimonial.index',compact('sliderows','agents'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $agents = agents::where('status', 1)->get();
		return view('admin.testimonial.create',compact('agents'));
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

		],
		[
			
		]);
		
		
		$input = $request->all();
  
       
		
		
		$id=testimonial::create($input)->id;	
		if($id!==null)
		{
			return redirect()->route('testimonial.index')
                       ->with('success','testimonial Added successfully.');
		}
		else
		{
			return back()->with('error' , 'Failed to Add testimonial');  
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
		$agents = agents::where('status', 1)->get();
		$sliderow = testimonial::where('status', 1)->find($id);
		return view('admin.testimonial.edit',compact('sliderow','id','agents'));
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
		$sliderrow = testimonial::where('id', $id)->first();
		
		$input = $request->all();
		 if ($image = $request->file('s_image')) {
            $destinationPath = 'assets/img/testimonial/';
            $profileImage = 'reality_'.time() . '.' . $this->safeImageExtension($image);
            $image->move($destinationPath, $profileImage);
            $input['simage'] = "$profileImage";
        }else{
            unset($input['simage']);
        }
		
		
		$contactrowupdate=$sliderrow->update($input);
		
		
		
		if(($contactrowupdate!==null))
		{
			return redirect()->route('testimonial.index')->with('success' , 'Testimonial Updated successfully');
		}
		else
		{
			return back()->with('error' , 'Failed to Update Testimonial');  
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
		$sliderow=testimonial::find($id);
		$destinationPath = 'assets/img/testimonial/';
		if(is_file($destinationPath.$sliderow->simage))
		{
			unlink(storage_path('../../assets/img/testimonial/'.$sliderow->simage)); //Delete file from Server */
			$error=0;
		}
		$sliderow->delete();
  
        return redirect()->route('testimonial.index')
                        ->with('success','Image deleted successfully');
    }
}
