<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class POSController extends Controller
{
    public function index()
    {
        $client = new \GuzzleHttp\Client();
        
        // Fetch Categories
        $catResponse = $client->get(config('app.api_url') . '/pos/categories');
        $categories = json_decode($catResponse->getBody()->getContents(), true)['data'] ?? [];

        // Fetch Products
        $prodResponse = $client->get(config('app.api_url') . '/products');
        $products = json_decode($prodResponse->getBody()->getContents(), true)['data'] ?? [];

        return view('pos', compact('categories', 'products'));
    }
}
