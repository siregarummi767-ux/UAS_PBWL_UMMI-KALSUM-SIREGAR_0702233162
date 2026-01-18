<?php

namespace App\Http\Controllers;

abstract class Controller
{
    public function index()
{
    $products = \App\Models\Product::all();
    return view('products.index', compact('products'));
}


}
