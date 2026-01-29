<?php

namespace App\Http\Controllers\POS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function getProducts()
    {
        $client = new \GuzzleHttp\Client();
        $response = $client->get(config('app.api_url') . '/products');
        $data = json_decode($response->getBody()->getContents(), true);

        return response()->json($data);
    }
}
