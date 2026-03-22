<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Product;
use App\Models\Vendor;
use App\Models\Category;
use App\Models\Subcategory;
use App\Models\AddtoCart;
use App\Models\Order;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $product = Product::all();
        $vendor = Vendor::all();
        $sub = Subcategory::with('category')->get();
        // dd($sub);
        return view('product.addproduct', compact('product', 'vendor', 'sub'));
    }

    /**
     * Show the form for creating a new resource.
     */
   public function create(Request $request)
{
    // dd($request->all());
    $request->validate([
        'product_name' => 'required|string|max:255',
        'description' => 'required|string',
        'price' => 'required',
        'cat_id' => 'required|integer',
        'sub_cat_id' => 'nullable|integer',
        'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);
    $vendor = session('user_id');
    // dd($vendor);
    // Handle image upload
    $imageName = null;
    if ($request->hasFile('image')) {
        $image = $request->file('image');
        $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path('uploads/products'), $imageName);
    }
    // Save product
    Product::create([
        'product_name' => $request->product_name,
        'vendor_id' => $vendor,
        'cat_id' => $request->cat_id,
        'sub_cat_id' => $request->sub_cat_id,
        'variant' => json_encode($request->variant,true),
        'description' => $request->description,
        'price' => json_encode($request->price, true),
        'dis_price' => json_encode($request->dis_price, true),
        'add_ons' => $request->add_ons,
        'free_delivery' => $request->free_delivery,
        'variant_id' => json_encode($request->variant_id, true),
        'image' => $imageName, // store filename (nullable)
    ]);

    return back()->with('success', 'Product Added Successfully');
}


    /**
     * Display the specified resource.
     */
    public function show()
    {
        $product = Product::all();
        $vendor = Vendor::all();
        $sub = Subcategory::with('category')->get();
        return view('product.list', compact('product', 'vendor', 'sub'));
    }

    /**
     * Show the form for editing the specified resource.
     */
public function edit($id)
{
    // dd('ok');
    $product = Product::find($id);
    $vendor = Vendor::all();
    $sub = Subcategory::with('category')->get();

    if (!$product) {
        return back()->with('error', 'Product not found.');
    }

    return view('product.edit', compact('product', 'vendor', 'sub'));
}


    /**
     * Update the specified resource in storage.
     */
 public function update(Request $request, $id)
{
    $request->validate([
        'product_name' => 'required|string|max:255',
        'description'  => 'required|string',
        'price'        => 'nullable',
        'cat_id'       => 'required|integer',
        'sub_cat_id'   => 'nullable|integer',
        'image'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $vendor = session('user_id');
    $product = Product::findOrFail($id);

    // Handle image upload (if new image uploaded)
    $imageName = $product->image; // keep old image by default
    if ($request->hasFile('image')) {
        // delete old image
        if ($product->image && file_exists(public_path('uploads/products/' . $product->image))) {
            unlink(public_path('uploads/products/' . $product->image));
        }

        $image = $request->file('image');
        $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path('uploads/products'), $imageName);
    }

    // Preserve old JSON fields if not changed
    $variant   = $request->filled('variant')   ? json_encode([$request->variant])   : $product->variant;
    $price     = $request->filled('price')     ? json_encode([$request->price])     : $product->price;
    $dis_price = $request->filled('dis_price') ? json_encode([$request->dis_price]) : $product->dis_price;

    // Update product data
    $product->update([
        'product_name'  => $request->product_name,
        'vendor_id'     => $vendor,
        'cat_id'        => $request->cat_id,
        'sub_cat_id'    => $request->sub_cat_id,
        'variant'       => $variant,
        'price'         => $price,
        'dis_price'     => $dis_price,
        'description'   => $request->description,
        'add_ons'       => $request->add_ons,
        'free_delivery' => $request->free_delivery,
        'image'         => $imageName,
    ]);

    return redirect()->route('product.show')->with('success', 'Product updated successfully.');
}



    /**
     * Remove the specified resource from storage.
     */
public function destroy(string $id)
{
    // Find product
    $product = Product::find($id);

    if (!$product) {
        return back()->with('error', 'Product not found.');
    }

    // Delete image file if exists
    if ($product->image && file_exists(public_path('uploads/products/' . $product->image))) {
        unlink(public_path('uploads/products/' . $product->image));
    }

    // Delete product record
    $product->delete();

    return redirect('product.addproduct')->with('success', 'Product deleted successfully.');
}
public function addtocart(Request $request)
{
    // dd('ok');
    // Validate incoming request
    $request->validate([
        'variant_id' => 'required',
        'qty' => 'nullable|integer|min:1',
    ]);

    $user_id = session('user_id');
    // dd($user_id);
    // if (!$user_id) {
    //     return redirect()->route('login')->with('error', 'Please login to add items to your cart.');
    // }

    // Get the product and vendor info
    $product = Product::findOrFail($request->id);
    $vendor_id = $product->vendor_id ?? null;
    // dd([$product, $vendor_id]);
    // Create AddtoCart entry
    AddtoCart::create([
        'product_id'         => $request->id,
        'qty'                => $request->qty ?? 1,
        'user_id'            => $user_id,
        'vendor_id'          => $vendor_id,
        'added_date'         => now(),
        'product_variant_id' => $request->variant_id,
    ]);

    return back()->with('success', 'Item added to cart successfully!');
}
public function cartlist(){
    $cart = AddtoCart::all();
    $product = Product::all();
    // dd([$cart, $product]);
    return view('product.cart', compact('cart', 'product'));
}
public function removeCart($id){
    $item = AddtoCart::find($id);
    if ($id) {
        $item->delete();
        return back()->with('success', 'Item Deleted Successfully');
    }
    return back()->with('error', 'Item Not Found');
}
public function checkout(Request $request)
{
    $request->validate([
        'cart_ids' => 'required|array',
    ]);

    $cartItems = AddtoCart::whereIn('id', $request->cart_ids)->get();

    if ($cartItems->isEmpty()) {
        return back()->with('error', 'No items selected for checkout.');
    }

    $productData = [];
    $total = 0;

    foreach ($cartItems as $item) {
        $product = Product::find($item->product_id);

        $variantIds  = json_decode($product->variant_id, true);
        $priceList   = json_decode($product->price, true);
        $variantList = json_decode($product->variant, true);

        $variantIndex = is_array($variantIds)
            ? array_search($item->product_variant_id, $variantIds)
            : false;

        $price = $priceList[$variantIndex] ?? $product->price;
        $variantName = $variantList[$variantIndex] ?? $item->product_variant_id;

        $subtotal = $price * $item->qty;
        $total += $subtotal;

        $productData[] = [
            'product' => $product,
            'variant' => $variantName,
            'price' => $price,
            'qty' => $item->qty,
            'subtotal' => $subtotal,
        ];
    }

    return view('product.checkout', compact('productData', 'total'));
}
public function placeOrder(Request $request)
{
    $request->validate([
        'address' => 'required|string',
        'total' => 'required|numeric',
    ]);

    $user_id = session('user_id');
    $orderId = 'ORD' . strtoupper(Str::random(6));

    // Fetch all cart items for the user
    $cartItems = AddtoCart::where('user_id', $user_id)->get();

    if ($cartItems->isEmpty()) {
        return back()->with('error', 'Your cart is empty.');
    }

    foreach ($cartItems as $item) {
        $product = Product::find($item->product_id);

        $variantIds  = json_decode($product->variant_id, true);
        $priceList   = json_decode($product->price, true);
        $variantList = json_decode($product->variant, true);

        $variantIndex = is_array($variantIds)
            ? array_search($item->product_variant_id, $variantIds)
            : false;

        $price = $priceList[$variantIndex] ?? $product->price;
        $variantName = $variantList[$variantIndex] ?? $item->product_variant_id;

        $subtotal = $price * $item->qty;

        // Insert each product as a separate row
        Order::create([
            'order_id'  => $orderId,
            'price'     => $price,
            'dis_price' => $subtotal,
            'address'   => $request->address,
            'status'    => 'Pending',
            'rating'    => '',
        ]);
    }

    // After placing the order, clear the cart
    AddtoCart::where('user_id', $user_id)->delete();

    return redirect()->route('landing')->with('success', 'Order placed successfully! Order ID: ' . $orderId);
}


}

