<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RealEstate;
use App\Http\Requests\StoreRealEstateRequest;

class RealEstateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return RealEstate::select('id','name','real_state_type','city','country')->get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRealEstateRequest $request)
    {
        $data = RealEstate::create($request->validated());
        return response()->json($data,201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return RealEstate::findOrFail($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreRealEstateRequest $request,$id)
    {
        $real = RealEstate::findOrFail($id);
        $real->update($request->validated());
        return response()->json($real);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $real = RealEstate::findOrFail($id);
        $real->delete();
        return response()->json($real);
    }
}
