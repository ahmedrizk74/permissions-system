<?php

namespace App\Http\Controllers;

use App\Models\User_Role;
use Illuminate\Http\Request;

class UserRoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $userRoles = User_Role::with(['user','role'])->get();
    return response()->json($userRoles);
}


   

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{
    $request->validate([
        'user_id' => 'required|exists:users,id',
        'role_id' => 'required|exists:roles,id',
    ]);

    $userRole = User_Role::create([
        'user_id' => $request->user_id,
        'role_id' => $request->role_id,
    ]);

    return response()->json([
        'message' => 'Role assigned to user successfully',
        'data' => $userRole
    ], 201);
}


    
    public function update(Request $request, $id)
{
    $request->validate([
        'role_id' => 'required|exists:roles,id',
    ]);

    $userRole = User_Role::findOrFail($id);
    $userRole->role_id = $request->role_id;
    $userRole->save();

    return response()->json([
        'message' => 'Role updated successfully',
        'data' => $userRole
    ]);
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
{
    $userRole = User_Role::findOrFail($id);
    $userRole->delete();

    return response()->json([
        'message' => 'Role removed from user successfully'
    ]);
}

}
