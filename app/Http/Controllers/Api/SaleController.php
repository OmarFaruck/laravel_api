<?php

namespace App\Http\Controllers\Api;

use App\Models\Sale;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SaleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->Json(Sale::all(), 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
           $validated = $request->validate([
            'name'   => 'required',
            'email'  => 'required|email|unique:students',
            'address'=> 'required',
            'image'  => 'nullable|image|mimes:jpg,jpeg,png'
        ]);

        $imgpath=null();
            if($request->hasfile('image')){
                $imgpath=$request->file('image')->store('student','public');
            }
            $sale=Sale::create([
                'name'=>$request->name,
                'email'=>$request->email,
                'address'=>$request->address,
                'image'=>$request->$imgpath,
            ]);

            return response()->Json([
                'message'=>'Sale created sucessfully',
                'date'=>$sale,
            ],201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return Sale::FindorFail($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name'   => 'required',
            'email'  => 'required|email|unique:students',
            'address'=> 'required',
            'image'  => 'nullable|image|mimes:jpg,jpeg,png'
        ]);

        $sale=Sale::find($id);

        if (!$sale) {
           return response ->Json(['message'=>'Sale not found'],404);
        }

        $imgpath=$sale->image;
            if($request->hasfile('image')){
                $imgpath=$request->file('image')->store('student','public');
            }
            $sale->update([
                'name'=>$request->name,
                'email'=>$request->email,
                'address'=>$request->address,
                'image'=>$request->$imgpath,
            ]);

            return response()->Json([
                'message'=>'Sale update sucessfully',
                'date'=>$sale,
            ],200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $sale=Sale::find($id);
        $sale->delete();
        return response()->Json([
            'message'=>'sale deleted successfuly',
        ],200);
    }
}
