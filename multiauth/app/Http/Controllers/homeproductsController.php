<?php

namespace App\Http\Controllers;

use App\Models\homeproducts;
use App\Models\products;
use Illuminate\Http\Request;
use Image; //Intervention Image
use Illuminate\Support\Facades\Storage; //Laravel Filesystem
class homeproductsController extends Controller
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
		$sliderows = homeproducts::where('status', 1)->orderBy('id', 'DESC')->get();
		$products = products::where('status', 1)->orderBy('id', 'DESC')->get();
		return view('admin.homeproducts.index',compact('sliderows','products'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $products = products::where('status', 1)->orderBy('id', 'DESC')->get();
		return view('admin.homeproducts.create',compact('products'));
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
        'pid' => 'required' ,
		],
		[
			'name.required' => 'Select Product ID' ,
			
		]);
		
		
		$input = $request->all();
  
       
		
		$id=homeproducts::create($input)->id;	
		
		if($id!==null)
		{
			return redirect()->route('homeproducts.index')
                       ->with('success','Products Added successfully.');
		}
		else
		{
			return back()->with('error' , 'Failed to Add Products');  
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
		$sliderow = homeproducts::where('status', 1)->find($id);
		return view('admin.homeproducts.edit',compact('sliderow','id'));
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
		$sliderrow = homeproducts::where('id', $id)->first();
		
		$input = $request->all();
		
		
		
		$contactrowupdate=$sliderrow->update($input);
		
		
		
		if(($contactrowupdate!==null))
		{
			return redirect()->route('homeproducts.index')->with('success' , 'Products Updated successfully');
		}
		else
		{
			return back()->with('error' , 'Failed to Update Products');  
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
       
		$sliderow=homeproducts::find($id);
		
		
		$sliderow->delete();
  
        return redirect()->route('homeproducts.index')
                        ->with('success','Products deleted successfully');
    }
}
