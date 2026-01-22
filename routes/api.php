<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserRoleController;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\CheckSubscription;


require __DIR__.'/auth.php';

Route::middleware(['auth:sanctum'])->group(function () {
  
     Route::get('/products', [ProductController::class,'index']);
     Route::get('/products/{products_id}', [ProductController::class,'show']);

     Route::middleware(['CheckSubscription:gold,premium'])->group(function(){

         Route::get('/profiles', [ProfileController::class, 'index']);

         Route::post('/profiles', [ProfileController::class, 'store']);

         Route::get('/profiles/{id}', [ProfileController::class, 'show']);

         Route::put('/profiles/{id}', [ProfileController::class, 'update']);
         // Route::post('/profiles/{id}', [ProfileController::class, 'update']);

         Route::delete('/profiles/{id}', [ProfileController::class, 'destroy']);

         Route::post('/products', [ProductController::class,'store']);

         Route::post('/products/{id}', [ProductController::class,'update']);

         Route::delete('/products/{id}', [ProductController::class,'destroy']);
});
    Route::middleware(['CheckSubscription:gold'])->group(function(){

         Route::get('/count', [ProductController::class, 'numberOfProduct']);
         
         Route::get('/count/user/{userId}', [ProductController::class, 'NumberOfProducts']);
         
         Route::get('/total-price', [ProductController::class, 'totalProductsPrice']);
        
         Route::get('/average-price', [ProductController::class, 'averageProductPrice']);
        
         Route::get('/latest', [ProductController::class, 'latestProducts']);


    });

     Route::middleware('check.admin:admin,super-admin')->group(function () {

       Route::get('/user-roles', [UserRoleController::class, 'index']);
       
    });      

    Route::middleware('check.admin:admin,super-admin')->group(function ()  {
        
        Route::delete('/users/{id}',  [RoleController::class, 'deleteUser']);

         Route::post('/user-roles', [UserRoleController::class, 'store']);

         Route::put('/user-roles/{id}', [UserRoleController::class, 'update']);  
       
         Route::delete('/user-roles/{id}', [UserRoleController::class, 'destroy']);

});


});











  
  
   

