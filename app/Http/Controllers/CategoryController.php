<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Subcategory;

class CategoryController extends Controller
{
    public function index(){
        $cat = Category::all();
        return view('category.add', compact('cat'));
    }
    public function add(Request $request){
        $request->validate([
            'cat_name' => 'required',
        ]);
        Category::create([
            'cat_name' => $request->cat_name,
        ]);
        return back()->with('success', 'Category Added Successfully');
    }
    public function list(){
        $cat = Category::all();
        return view('category.add', compact('cat'));
    }

    public function update(){
         $cat = Category::all();
        return view('category.update', compact('cat'));
    }
    public function updateproduct(Request $request, $id){
        $request->validate([
            'cat_name' => 'required',
        ]);
        $cat = Category::find($id);
        // dd($id);
        if ($id) {
            $cat->cat_name = $request->cat_name;
            $cat->update();
            return redirect('/category/category')->with('success', 'Category Updated Successfully');
        }
        return back()->with('error', 'Category not Updated');
    }
    public function delete(Request $request, $id){
        $cat = Category::find($id);
        if ($id) {
            $cat->delete();
            return back()->with('success', 'Category Deleted Successfully');
        }
        return back()->with('error', 'Category not Deleted');
    }
    public function addsubcategory(){
        $subcat = Subcategory::with('category')->get();
        $cat = Category::all();
        return view('subcategory.addsubcategory', compact('subcat', 'cat'));
    }
    public function makesubcategory(Request $request){
        $request->validate([
            'sub_cat_name' => 'required',
        ]);
        Subcategory::create([
            'cat_id' => $request->cat_id,
            'sub_cat_name' => $request->sub_cat_name,
        ]);
        return back()->with('success', 'SubCategory Added');
    }
    public function updatesubcat(Request $request, $id){
        $request->validate([
            'sub_cat_name' => 'required',
        ]);
        $subcat = Subcategory::find($id);
        if ($id) {
            $subcat->sub_cat_name = $request->sub_cat_name;
            $subcat->cat_id = $request->cat_id;
            $subcat->update();
            return redirect('/subcategory/subcategory')->with('success', 'SubCategory Updated Successfully');
        }
        return back()->with('error', 'SubCategory not Updated');
    }
    public function deletesubcat(Request $request, $id){
        $subcat = Subcategory::find($id);
        if ($id) {
            $subcat->delete();
            return back()->with('success', 'Subcategory Deleted');
        }
        return back()->with('error', 'Subcategory not Deleted');
    }
    public function updatesub(){
        // dd('ok');
        $subcat = Subcategory::with('category')->get();
        $cat = Category::all();
        return view('subcategory.updatesub', compact('subcat', 'cat'));
    }
}
