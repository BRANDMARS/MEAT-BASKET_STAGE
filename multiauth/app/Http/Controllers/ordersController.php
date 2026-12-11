<?php

namespace App\Http\Controllers;

use App\Models\category;
use App\Models\orders;
use App\Models\orderslist;
use App\Models\User;
use Illuminate\Http\Request;
use Image; //Intervention Image
use Illuminate\Support\Facades\Storage; //Laravel Filesystem
class ordersController extends Controller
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
		$sliderows = orders::orderBy('id', 'DESC')->get();
		$orderslist = orderslist::where('status', 1)->orderBy('id', 'DESC')->get();
		$user = User::get();
		return view('admin.orders.index',compact('sliderows','orderslist','user'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
		return view('admin.orders.create');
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
			return redirect()->route('category.index')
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
		$sliderow = orders::findOrFail($id);
		$items = orderslist::where('oid', (string) $sliderow->id)->get();
		$productNames = \App\Models\products::whereIn('id', $items->pluck('pid'))->pluck('name', 'id');
		return view('admin.orders.edit',compact('sliderow','id','items','productNames'));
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
		$sliderrow = orders::where('id', $id)->first();
		
		$input = $request->all();
		
		if($request->status == 2){
		    $input['status'] = 2;
		    
		    $input['orderreadytime'] = date("Y-m-d H:i:s");
		}
		
		if($request->status == 3){
		    $input['status'] = 3;
		    
		    $input['complatedtime'] = date("Y-m-d H:i:s");
		}
		
		if($request->status == 1){
		    $input['status'] = 1;
		    
		}
		
		if($request->status == 0){
		    
		    $input['status'] = 0;
		    $input['canclenote'] = $request->canclenote;
		}
		
		$contactrowupdate=$sliderrow->update($input);
		
		
		
		if(($contactrowupdate!==null))
		{
			return back()->with('success' , 'Order to Update category');  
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
		
		
		$sliderow->delete();
  
        return redirect()->route('category.index')
                        ->with('success','category deleted successfully');
    }
}
