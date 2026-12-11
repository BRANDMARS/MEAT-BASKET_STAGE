<?php

namespace App\Http\Controllers;

use App\Models\products;
use App\Models\category;
use App\Models\subcategory;
use App\Models\User;
use Illuminate\Http\Request;
use Image; //Intervention Image
use Illuminate\Support\Facades\Storage; //Laravel Filesystem
class storesController extends Controller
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
        $stores = User::where('type', 2)->get();
		$subcategory = subcategory::where('status', 1)->orderBy('id', 'DESC')->get();
		$sliderows = products::where('status', 1)->orderBy('id', 'DESC')->get();
		return view('admin.stores.index',compact('sliderows','subcategory','category','stores'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $category = category::where('status', 1)->get();
		$subcategory = subcategory::where('status', 1)->orderBy('id', 'DESC')->get();
		$stores = User::where('type', 2)->get();
		return view('admin.stores.create',compact('subcategory','category','stores'));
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
            $destinationPath = 'assets/img/products/';
            $profileImage = 'TheMearStore_'.time() . '.' . $this->safeImageExtension($image);
            $image->move($destinationPath, $profileImage);
            $input['simage'] = "$profileImage";
        }
		
		
		
		$id=stores::create($input)->id;	
		if($id!==null)
		{
			return redirect()->route('stores.index')
                       ->with('success','product Added successfully.');
		}
		else
		{
			return back()->with('error' , 'Failed to Add product');  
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
		$subcategory = subcategory::where('status', 1)->orderBy('id', 'DESC')->get();
		$sliderow = products::where('status', 1)->find($id);
		return view('admin.stores.edit',compact('sliderow','id','category','subcategory'));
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
		$sliderrow = stores::where('id', $id)->first();
		
		$input = $request->all();
		
		 if ($image = $request->file('s_image')) {
            $destinationPath = 'assets/img/products/';
            $profileImage = 'TheMearStore_'.time() . '.' . $this->safeImageExtension($image);
            $image->move($destinationPath, $profileImage);
            $input['icon'] = "$profileImage";
        }else{
            unset($input['icon']);
        }
		
		
		
		$contactrowupdate=$sliderrow->update($input);
		
		
		
		if(($contactrowupdate!==null))
		{
			return redirect()->route('stores.index')->with('success' , 'product Updated successfully');
		}
		else
		{
			return back()->with('error' , 'Failed to Update product');  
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
       
		$sliderow=stores::find($id);
		
		
		$sliderow->delete();
  
        return redirect()->route('stores.index')
                        ->with('success','category deleted successfully');
    }
}
