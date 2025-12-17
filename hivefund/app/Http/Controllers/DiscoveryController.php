<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class DiscoveryController extends Controller
{
    public function index($id) {
        $category = Category::findOrFail($id);
        return view('pages.discovery', ['category' => $category]);
    }
}
