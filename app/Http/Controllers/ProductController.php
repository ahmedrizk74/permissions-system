<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use Illuminate\Auth\Events\Validated;
use Illuminate\Support\Facades\Storage;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    
    public function index()
    {
    
        $products=Product::all();
        return response()->json([$products],200);
    }

  public function store(StoreProductRequest $request)
{
    $data = $request->validated(); // جلب البيانات المصدقة

    // لو فيه صورة
    if($request->hasFile('product_picture')){
        $path = $request->file('product_picture')->store('product', 'public');
        $data['product_picture'] = $path;   
    }

    // إضافة user_id الحالي
     $data['user_id'] = Auth::id();

    // إنشاء المنتج
    $product = Product::create($data);

    return response()->json([
        'message' => 'Product stored successfully',
        'data' => $product
    ], 201);
}


    /**
     * Display the specified resource.
     */
    public function show($products_id)
    {
        $product=Product::findOrFail($products_id);
    //     $product = Product::where('id', $products_id)
    //    ->where('user_id', Auth::id())
    //    ->firstOrFail();

             return response()->json([
        'message' => 'product retrieved successfully',
        'data' => $product
    ], 200);
    }

    
    public function update(UpdateProductRequest $request, $id)
    {
        // $product=Product::findOrFail($id);
        $product = Product::where('id', $id)
    ->where('user_id', Auth::id())
    ->firstOrFail();

        $data=$request->validated();
        if($request->hasFile('product_picture')){
        if ($product-> product_picture && Storage::disk('public')->exists($product->Cover)) {
            Storage::disk('public')->delete($product->product_picture);
   }
        $path = $request->file('product_picture')->store('product', 'public');
        $data['product_picture'] = $path;
      }

        
          $product->update($data);
          return response()->json([
            'message' => 'product update successfully',
            'data' => $product
        ], 201);
    }

    /**
     * Remove the specified resource from storage.
     */
   public function destroy($id)
{
    try {
        // جلب المنتج اللي يخص المستخدم الحالي
        $product = Product::where('id', $id)->where('user_id', Auth::id())->firstOrFail();

        $product->delete();

        return response()->json([
            'message' => 'Product deleted successfully'
        ], 200);

    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        // لو المنتج مش موجود أو مش ملك المستخدم
        return response()->json([
            'message' => 'Product not found or you are not authorized'
        ], 404);

    } catch (\Exception $e) {
        // أي خطأ آخر غير متوقع
        return response()->json([
            'message' => 'Something went wrong',
            'error' => $e->getMessage()
        ], 500);
    }
}   

public function NumberOfProducts($userId)
{
    return Product::where('user_id', $userId)->count();
}

public function numberOfProduct()
{
    return Product::count();
}

public function totalProductsPrice()
{
    return Product::sum('price');
}

public function averageProductPrice()
{
    return Product::avg('price');
}
public function latestProducts()
{
    return Product::latest()->take(5)->get();
}

}
