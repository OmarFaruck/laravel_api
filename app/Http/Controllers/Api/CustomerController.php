<?php

namespace App\Http\Controllers\Api;

use App\Models\Customer;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->Json(Customer::all(), 201);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
        'name'    => 'required|string',
        'email'   => 'required|email',
        'address' => 'required|string',
      ]);

      $imgpath=null();

      if ($request->hasFile('image')) {
         $imgpath=$request->file('image')->store('customer','public');
      }

      $customer=Customer::create([

        'name'=>$request->name,
        'email'=>$request->email,
        'address'=>$request->address,
        'image'=>$imgpath,

      ]);

      return response()->Json($customer , 201);


    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return Customer::FindorFail($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,$id)
    {
         $request->validate([
        'name'    => 'required|string',
        'email'   => 'required|email',
        'address' => 'required|string',
      ]);

      $customer=Customer::find($id);

      if (!$customer) {
        return response()->Json('messege' , 'customer not found');
      }

      $imgpath= $customer->image;

      if ($request->hasFile('image')) {
         $imgpath=$request->file('image')->store('customer','public');
      }

      $customer->update([

        'name'=>$request->name,
        'email'=>$request->email,
        'address'=>$request->address,
        'image'=>$imgpath,

      ]);

      return response()->Json([

        'messege' => 'customer update',
        'data'    =>$customer

      ], 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $customer=Customer::find($id);
         $customer->delete();
        return response()->Json([

        'messege' => 'customer deleted',
       

      ], 200);
    }
}
