<?php

namespace App\Http\Controllers;

use App\Models\sliders;
use Illuminate\Http\Request;
use Image; //Intervention Image
use Illuminate\Support\Facades\Storage; //Laravel Filesystem
class slidersController extends Controller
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
		$sliderows = sliders::where('status', 1)->get();
		return view('admin.sliders.index',compact('sliderows'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
		return view('admin.sliders.create');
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
		],
		[
			's_image.required' => 'Please Upload sliders Image' ,
			's_image.image' => 'Please Upload sliders Image' ,
		]);

		$input = $request->all();
		 if ($image = $request->file('s_image')) {
            $destinationPath = 'assets/img/sliders/';
            $profileImage = 'TheMearStore_'.time() . '.' . $this->safeImageExtension($image);
            $image->move($destinationPath, $profileImage);
            $input['simage'] = "$profileImage";
        }
		
		
		
		
		$id=sliders::create($input)->id;	
		if($id!==null)
		{
			return redirect()->route('sliders.index')
                       ->with('success','sliders Added successfully.');
		}
		else
		{
			return back()->with('error' , 'Failed to Add sliders');  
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
		//$id=$request->route('Slider');
		$sliderow = sliders::where('status', 1)->find($id);
		return view('admin.sliders.edit',compact('sliderow','id'));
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
		request()->validate([
        
		],
		[
			
		]);
		
		//$id=$request->route('Slider');
		$sliderrow = sliders::where('id', $id)->first();
		
		
		
		$input = $request->all();
		 if ($image = $request->file('s_image')) {
            $destinationPath = 'assets/img/sliders/';
            $profileImage = 'TheMearStore_'.time() . '.' . $this->safeImageExtension($image);
            $image->move($destinationPath, $profileImage);
            $input['simage'] = "$profileImage";
        }else{
            unset($input['simage']);
        }
		
		
		
		$contactrowupdate=$sliderrow->update($input);
		
		
		
		if(($contactrowupdate!==null))
		{
			return redirect()->route('sliders.index')->with('success' , 'sliders Updated successfully');
		}
		else
		{
			return back()->with('error' , 'Failed to Update sliders');  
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
		$sliderow=sliders::find($id);
		$destinationPath = 'assets/img/sliders/';
		if(is_file($destinationPath.$sliderow->simage))
		{
			unlink(storage_path('../../assets/img/sliders/'.$sliderow->simage)); //Delete file from Server */
			$error=0;
		}
		$sliderow->delete();
  
        return redirect()->route('sliders.index')
                        ->with('success','sliders deleted successfully');
    }
}
