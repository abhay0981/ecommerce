<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Vendor;
use App\Models\UserDetail;
use App\Models\Product;
use Illuminate\Support\Facades\Hash;


class MasterController extends Controller
{
    public function index()
    {
        $vendor = Vendor::all();

        return view('master', compact('vendor'));
    }

    public function vendor()
    {
        return view('master.vendor');
    }

    public function addvendor(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|confirmed|min:6',
            'gst' => 'required',
            'pan' => 'required',
            'pincode' => 'required',
            'address' => 'required',
        ]);

        $userId = session('user_id');
        $user = User::create([
            'name' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => '2', // 👈 mark as vendor
        ]);
        Vendor::create([
            'username' => $request->username,
            'user_id' => $user->id,
            'shop_name' => $request->shop_name,
            'gst' => $request->gst,
            'pan' => $request->pan,
            'pincode' => $request->pincode,
            'state' => $request->state,
            'city' => $request->city,
            'address' => $request->address
        ]);
        return back()->with('success', "Vendor Added Successfully");
    }
    public function vendorlist()
    {
        $vendor = Vendor::all();
        // dd($vendor);
        return view('master.vendor_list', compact('vendor'));
    }
    public function updatevendor(Request $request, $id)
    {
        $request->validate([
            'username' => 'required',
            'gst' => 'required',
            'pan' => 'required',
            'shop_name' => 'required'
        ]);
        $vendor = Vendor::find($id);
        if ($id) {
            $vendor->username = $request->username;
            $vendor->shop_name = $request->shop_name;
            $vendor->gst = $request->gst;
            $vendor->pan = $request->pan;
            $vendor->pincode = $request->pincode;
            $vendor->city = $request->city;
            $vendor->state = $request->state;
            $vendor->update();
            return redirect('/master/vendor_list')->with('success', 'Vendor Updated Successfully');
        }
        return back()->with('error', 'Task Not Found');
    }
    public function editvendor()
    {
        $vendor = Vendor::all();
        return view('master.editvendor', compact('vendor'));
    }
    public function deletevendor(Request $request, $id)
    {
        $vendor = Vendor::find($id);
        if ($id) {
            $vendor->delete();
            return back()->with('success', 'Vendor Deleted Successfully');
        }
        return back()->with('error', 'Vendor Not Deleted');
    }
    public function approve($id)
    {
        $vendor = Vendor::find($id);

        if (!$vendor) {
            return back()->with('error', 'Vendor not found.');
        }

        $vendor->is_verified = $vendor->is_verified ? 0 : 1;
        $vendor->update();

        $status = $vendor->is_verified ? 'approved' : 'unapproved';
        return back()->with('success', "Vendor $status successfully.");
    }


    public function user()
    {
        $user = UserDetail::all();
        // dd($user);
        return view('user', compact('user'));
    }

    public function landing(){
        $pro = Product::latest()->take(8)->get();
        $cat = Category::latest()->take(4)->get();
        return view('landing', compact('pro', 'cat'));
    }
    public function details(Request $request, $id){
        $product = Product::find($id);
        return view('product.details', compact('product'));
    }
    
}
