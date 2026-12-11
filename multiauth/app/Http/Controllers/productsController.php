<?php

namespace App\Http\Controllers;

use App\Models\products;
use App\Models\category;
use App\Models\subcategory;
use App\Models\User;
use Illuminate\Http\Request;
use Image; //Intervention Image
use Illuminate\Support\Facades\Storage; //Laravel Filesystem
class productsController extends Controller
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
		return view('admin.products.index',compact('sliderows','subcategory','category','stores'));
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
		return view('admin.products.create',compact('subcategory','category','stores'));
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
		
		
		
		$id=products::create($input)->id;	
		if($id!==null)
		{
			return redirect()->route('products.index')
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
		$stores = User::where('type', 2)->get();
		return view('admin.products.edit',compact('sliderow','id','category','subcategory','stores'));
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
		$sliderrow = products::where('id', $id)->first();
		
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
			return redirect()->route('products.index')->with('success' , 'product Updated successfully');
		}
		else
		{
			return back()->with('error' , 'Failed to Update product');  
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
		$sliderrow = products::where('id', $id)->first();
		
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
       
		$sliderow=products::find($id);
		$sliderow->status = 0;
		$sliderow->save();
  
        return redirect()->route('products.index')
                        ->with('success','Product deleted successfully');
    }
}
