<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use App\Jobs\SendReportJob;
use App\Mail\ReportProductMail;
use Illuminate\Support\Facades\Bus;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        // $products = Product::all();
        $query = Product::query();
        if (request()->has("search") && $request->input('search')) {
            $query = $query->where("name", "like", "%" . $request->input('search') . "%")
                ->orWhere('description', 'like', "%" . $request->input('search') . "%");
        }
        $products = $query->latest()->paginate(8);

        return view("product.product-list", compact("products"));
    }

    public function create()
    {
        $categories = Category::all();
        return view("product.create", compact("categories"));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            "name" => "required|string",
            "description" => "nullable|string",
            "price" => "required|numeric",
            "quantity" => "required|numeric",
            "status" => "required",
            "category_id" => "required",
            "image" => "nullable|image|mimes:jpg,png",

        ]);
        if ($request->hasFile("image")) {
            $validated["image"] = $request->file("image")->store("products", "public");
        }
        Product::create($validated);

        return redirect()->route("product.index")->with("success", "Produto Adicionado com Sucesso");
    }

    public function show($id)
    {
        $product = Product::find($id);
        return view("product.show", compact("product"));
    }

    public function edit($id)
    {
        $categories = Category::all();
        $product = Product::find($id);
        return view("product.edit", compact("product", "categories", "id"));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            "name" => "required|string",
            "description" => "nullable|string",
            "price" => "required|numeric",
            "quantity" => "required|numeric",
            "status" => "required",
            "category_id" => "required",
            "image" => "nullable|image|mimes:jpg,png",
        ]);

        if ($request->hasFile("image")) {
            if ($request->input('image') && Storage::disk("public")->exists($request->input('image'))) {
                Storage::disk("public")->delete($request->input('image'));
            }
            $validated["image"] = $request->file("image")->store("products", "public");
        }

        Product::find($id)->update($validated);

        return redirect()->route("product.index")->with("success", "Produto Atualizado com Sucesso!");
    }

    public function destroy($id)
    {
        Product::find($id)->delete();
        return redirect()->route("product.index")->with("success", "Produto Deletado com Sucesso!");
    }

    public function trashedProducts(Request $request)
    {
        $query = Product::query()->onlyTrashed();
        if (request()->has("search") && $request->input('search')) {
            $query = $query->where("name", "like", "%" . $request->input('search') . "%")
                ->orWhere('description', 'like', "%" . $request->input('search') . "%");
        }
        $products = $query->paginate(5);
        return view("product.deleted-products", compact("products"));
    }

    public function showTrashed($id)
    {
        $product = Product::onlyTrashed()->findOrFail($id);
        return view("product.show", compact("product"));
    }

    public function restoreProduct($id)
    {
        $product = Product::onlyTrashed()->findOrFail($id);
        $product->restore();
        return redirect()->route("product.index")->with("success", "product restored successfully");
    }

    public function destroyProduct($id)
    {
        $product = Product::onlyTrashed()->findOrFail($id);
        if ($product->input('image') && Storage::exists($product->input('image'))) {
            Storage::delete($product->input('image'));
        }
        $product->forceDelete();

        return redirect()->route("product.index")->with("success", "product was force deleted successfully!");
    }

 }