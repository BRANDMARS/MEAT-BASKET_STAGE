<?php

namespace App\Http\Controllers;

use App\Models\category;
use Illuminate\Http\Request;
use Image; //Intervention Image
use Illuminate\Support\Facades\Storage; //Laravel Filesystem
class managercategoryController extends Controller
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
		$sliderows = category::where('status', 1)->orderBy('id', 'DESC')->get();
		return view('manager.category.index',compact('sliderows'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
		return view('manager.category.create');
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
        'name' => 'required' ,
		],
		[
			'name.required' => 'Please enter name' ,
			
		]);
		
		
		$input = $request->all();
  
       
		 if ($image = $request->file('s_image')) {
            $destinationPath = 'assets/img/category/';
            $profileImage = 'TheMearStore_'.time() . '.' . $this->safeImageExtension($image);
            $image->move($destinationPath, $profileImage);
            $input['icon'] = "$profileImage";
        }
		
		
		
		$id=category::create($input)->id;	
		if($id!==null)
		{
			return redirect()->route('managercategory.index')
                       ->with('success','category Added successfully.');
		}
		else
		{
			return back()->with('error' , 'Failed to Add category');  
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
		$sliderow = category::where('status', 1)->find($id);
		return view('manager.category.edit',compact('sliderow','id'));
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
		$sliderrow = category::where('id', $id)->first();
		
		$input = $request->all();
		
		 if ($image = $request->file('s_image')) {
            $destinationPath = 'assets/img/category/';
            $profileImage = 'TheMearStore_'.time() . '.' . $this->safeImageExtension($image);
            $image->move($destinationPath, $profileImage);
            $input['icon'] = "$profileImage";
        }else{
            unset($input['icon']);
        }
		
		
		
		$contactrowupdate=$sliderrow->update($input);
		
		
		
		if(($contactrowupdate!==null))
		{
			return redirect()->route('managercategory.index')->with('success' , 'category Updated successfully');
		}
		else
		{
			return back()->with('error' , 'Failed to Update category');  
		}
		
		
		
    }
    
    
        public function updatenum(Request $request, $id)
    {
         request()->validate([
        'sno' => 'required' ,
		],
		[
			'sno.required' => 'Please enter Sno' ,
			
			
		]);
		$sliderrow = category::where('id', $id)->first();
		
		$input = $request->all();
		
		 
		$contactrowupdate=$sliderrow->update($input);
		
		
		
		if(($contactrowupdate!==null))
		{
			return back()->with('success' , 'Updated successfully');
		}
		else
		{
			return back()->with('error' , 'Failed to Update');  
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
       
		$sliderow=category::find($id);		
		$sliderow->status = 0;
		$sliderow->save();
  
        return redirect()->route('managercategory.index')
                        ->with('success','category deleted successfully');
    }
}
