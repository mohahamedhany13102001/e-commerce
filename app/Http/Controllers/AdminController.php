<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Flasher\Toastr\Prime\ToastrInterface;



class AdminController extends Controller
{
    public function view_category()
    {
        $data = Category::all();
        return view('admin.category', compact('data'));
    }
    public function add_category(Request $request)
    {

        $category = new Category;
        $category->category_name = $request->category;
        $category->save();
        toastr()->addSuccess('Category added sucessfuly');
        return redirect()->back();
    }
    public function delete_category($id)
    {
        $data = Category::find($id);
        $data->delete();
        toastr()->addSuccess('تم حذف الفئة بنجاح');

        return redirect()->back();
    }

    public function edit_category($id)
    {
        $data = Category::find($id);

        return view('admin.edit_category', compact('data'));
    }
    public function update_category(Request $request, $id)
    {
        $data = Category::find($id);
        $data->category_name = $request->category;
        $data->save();
        toastr()->addSuccess('Category updatedd sucessfuly');
        return redirect('/view_category');
    }
    public function add_product()
    {
        $category = Category::all();
        return view('admin.add_product', compact('category'));
    }
    public function upload_product(Request $request)
    {
        $product = new Product();
        $product->title = $request->title;
        $product->desc = $request->desc;
        $product->price = $request->price;
        $product->quantity = $request->quantity;
        $product->category = $request->category;
        $image = $request->image;
        if ($image) {
            $imageName = $request->image->getClientOriginalExtension(); // ✅
            $request->image->move('products', $imageName);
            $product->image = $imageName;
        }
        $product->save();
        toastr()->addSuccess('Product Created sucessfuly');
        return redirect()->back();
    }
    public function view_product()
    {
        $product = Product::paginate(5);
        return view('admin.view_product', compact('product'));
    }
    public function delete_product($id)
    {
        $data = Product::find($id);
        $imagePath = public_path('products/' . $data->image);
        if (File_exists($imagePath)) {
            unlink($imagePath);
        }
        $data->delete();
        toastr()->addSuccess('تم حذف الفئة بنجاح');

        return redirect()->back();
    }
    public function edit_product($id)
    {
        $data = Product::find($id);
        $category = Category::all();

        return view('admin.edit_page', compact('data', 'category'));
    }
    public function update_product(Request $request, $id)
    {
        $data = Product::find($id);
        $data->title = $request->title;
        $data->desc = $request->desc;
        $data->price = $request->price;
        $data->quantity = $request->quantity;
        $data->category = $request->category;
        $image = $request->image;
        if ($image) {
            $imageName = $request->image->getClientOriginalExtension(); // ✅
            $request->image->move('products', $imageName);
            $data->image = $imageName;
        }
        $data->save();
        toastr()->addSuccess('Category updatedd sucessfuly');
        return redirect('/view_product');
    }
    public function product_search(Request $request){
$search = $request->search;
 $product =  Product::where('title', 'LIKE', '%'.$search.'%');
return view('admin.view_product' ,compact('product'));
    }
    public function view_orders(){
        $data = Order::all();
return view('admin.order' , compact('data'));
    }
    public function on_the_way($id){
$data = Order::find($id);
$data->status= 'ON the WAY';
$data->save();
return redirect('/view_orders');
    }
     public function delivered($id){
$data = Order::find($id);
$data->status= 'Delivered';
$data->save();
return redirect('/view_orders');
    }
    public function print_pdf($id){
$data = Order::find($id);
 $pdf = Pdf::loadView('admin.invoice',compact('data'));
    return $pdf->download('invoice.pdf');
    }
}
