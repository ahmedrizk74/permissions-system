<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProfileRequest;
use App\Models\profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
   
    public function index()
    {
        $profiles=Profile::all();
         return response()->json([$profiles],200);

    }

 
     public function store(StoreProfileRequest $request)    {
     $data = $request->validated(); 
     $data['user_id'] = Auth::id();

    $profile=profile::create($data);
    return response()->json([$profile],201);
    
    }

    public function show(profile $profile_id)
    {
        $proflie=profile::findOrFail($profile_id);
        return response()->json([$proflie],201);

    }

    public function update(StoreProfileRequest $request, $id)
    {
        $profile=profile::where('id',$id)->where('user_id', Auth::id())
    ->firstOrFail();
     $data=$request->validated();
     $profile->update($data);
      return response()->json([$profile],200);


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $profile=profile::where('id',$id)->where('user_id',Auth::id())->firstOrFail();
        $profile->delete();
        return response()->json(['message' => 'profile deleted successfully']);
    }
}
