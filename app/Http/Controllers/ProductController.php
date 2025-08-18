<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    /*public static $products = [
    ["id"=>"1", "name"=>"TV", "description"=>"Best TV", "price" => 150],
    ["id"=>"2", "name"=>"iPhone", "description"=>"Best iPhone", "price" => 999],
    ["id"=>"3", "name"=>"Chromecast", "description"=>"Best Chromecast", "price" => 35],
    ["id"=>"4", "name"=>"Glasses", "description"=>"Best Glasses", "price" => 70]
];*/

    public function index(): View
    {
        $viewData = [];
        $viewData['title'] = 'Products - Online Store';
        $viewData['subtitle'] = 'List of products';
        $viewData['products'] = Product::all();

        return view('product.index')->with('viewData', $viewData);
    }

    public function show(string $id): View
    {
        $viewData = [];
        $product = Product::findOrFail($id);
        $viewData['title'] = $product['name'].' - Online Store';
        $viewData['subtitle'] = $product['name'].' - Product information';
        $viewData['product'] = $product;

        return view('product.show')->with('viewData', $viewData);
    }

    public function create(): View
    {
        $viewData = [];
        $viewData['title'] = 'Create product';

        return view('product.create')->with('viewData', $viewData);
    }

    public function save(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric|min:1',
        ]);

        Product::create($request->only(['name', 'price']));

        return back();
    }
}
