<?php

namespace App\Http\Controllers;

use App\Models\subcategory;
use App\Models\category;
use Illuminate\Http\Request;
use Image; //Intervention Image
use Illuminate\Support\Facades\Storage; //Laravel Filesystem
class managersubcategoryController extends Controller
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
        $category = category::where('status', 1)->get();
		$sliderows = subcategory::where('status', 1)->orderBy('id', 'DESC')->get();
		return view('manager.subcategory.index',compact('sliderows','category'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $category = category::where('status', 1)->get();
		return view('manager.subcategory.create',compact('category'));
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
            $destinationPath = 'assets/img/subcategory/';
            $profileImage = 'TheMearStore_'.time() . '.' . $this->safeImageExtension($image);
            $image->move($destinationPath, $profileImage);
            $input['icon'] = "$profileImage";
        }
		
		
		
		$id=subcategory::create($input)->id;	
		if($id!==null)
		{
			return redirect()->route('managersubcategory.index')
                       ->with('success','sub category Added successfully.');
		}
		else
		{
			return back()->with('error' , 'Failed to Add sub category');  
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
        $category = category::where('status', 1)->get();
		$sliderow = subcategory::where('status', 1)->find($id);
		return view('manager.subcategory.edit',compact('sliderow','id','category'));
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
		$sliderrow = subcategory::where('id', $id)->first();
		
		$input = $request->all();
		
		 if ($image = $request->file('s_image')) {
            $destinationPath = 'assets/img/subcategory/';
            $profileImage = 'TheMearStore_'.time() . '.' . $this->safeImageExtension($image);
            $image->move($destinationPath, $profileImage);
            $input['icon'] = "$profileImage";
        }else{
            unset($input['icon']);
        }
		
		
		
		$contactrowupdate=$sliderrow->update($input);
		
		
		
		if(($contactrowupdate!==null))
		{
			return redirect()->route('managersubcategory.index')->with('success' , 'sub category Updated successfully');
		}
		else
		{
			return back()->with('error' , 'Failed to Update sub category');  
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
		$sliderrow = subcategory::where('id', $id)->first();
		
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
       
		$sliderow=subcategory::find($id);
		
		
		$sliderow->delete();
  
        return redirect()->route('managersubcategory.index')
                        ->with('success','sub category deleted successfully');
    }
}
