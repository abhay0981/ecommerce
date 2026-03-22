<?php

namespace App\Http\Controllers;

use App\Models\Delivery;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;


class DeliveryController extends Controller
{
    public function index(){
        $delivery = Delivery::all();
        return view('delivery.addpartner', compact('delivery'));
    }
    public function addpartner(Request $request){
        $request->validate([
            'username' => 'required',
            'company_name' => 'required',
            'vehicle_no' => 'required',
            'licence_no' => 'required',
            'address' => 'required',
        ]);
        $userId = session('user_id');
        // dd($userId);
        $user = User::create([
            'name' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => '4', // 👈 mark as vendor
        ]);
        Delivery::create([
            'username' => $request->username,
            'user_id' => $user->id,
            'company_name' => $request->company_name,
            'vehicle_no' => $request->vehicle_no,
            'licence_no' => $request->licence_no,
            'address' => $request->address,
        ]);
        return back()->with('success', 'Delivery Partner Added Successfully');
    }
    public function partnerlist(){
        $delivery = Delivery::all();
        // dd($delivery);
        return view('delivery.partnerlist', compact('delivery'));
    }
    public function updatepartner(){
        $delivery = Delivery::all();
        return view('delivery.updatepartner', compact('delivery'));
    }
    public function update(Request $request, $id){
        $request->validate([
            'username' => 'required',
            'company_name' => 'required',
            'vehicle_no' => 'required',
            'licence_no' => 'required',
            'address' => 'required',
        ]);
        $delivery = Delivery::find($id);
        // dd($id);
        if ($id) {
            $delivery->username = $request->username;
            $delivery->company_name = $request->company_name; 
            $delivery->vehicle_no = $request->vehicle_no; 
            $delivery->licence_no = $request->licence_no;
            $delivery->address = $request->address;
            $delivery->update();
            return redirect('/delivery/partnerlist')->with('success', 'Delivery Partner Updated Successfully');
        }
        return back()->with('error', 'Task Not Found');
    }
    public function delete(Request $request, $id){
        $delivery = Delivery::find($id);
        // dd($id);
        if ($id) {
            $delivery->delete();
            return redirect('/delivery/partnerlist')->with('success', 'Partner Deleted Successfully');
        }
        return back()->with('error', 'Partner Not Deleted');
    }
    public function order(){
        $order = Order::all();
        // dd($order);
        return view('delivery.order', compact('order'));
    }
   public function acceptorder(Request $request, $id)
{
    // Get logged-in user ID
    $user_id = session('user_id');
// dd($user_id);
    // Find the order
    $order = Order::find($id);

    // If no record is found
    if (!$order) {
        return back()->with('error', 'Order not found');
    }

    // Update status and partner
    $order->status = "Accepted";
    $order->partner_id = $user_id;
    $order->update();

    return back()->with('success', 'Order Accepted Successfully');
}


}
