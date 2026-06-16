<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use App\Services\TaxCalculator;

class PostController extends Controller
{
    // use TaxCalculator;


    // protected $productRepository;

    // public function __construct(ProductRepositoryInterface $productRepository)
    // {
    //     $this->productRepository = $productRepository;
    // }



    // public function index()
    // {
    //     $products = $this->productService->all();
    //     return 

    // }

    // /**
    //  * Display a listing of the resource.
    //  */
    // public function index(Request $request)
    // {
    //     // Get filter parameters from the request
    //     $categoryId = $request->input('category_id');
    //     $startDate = $request->input('startDate');
    //     $endDate = $request->input('endDate');

    //     // Query posts with the specified filters
    //     $posts = Post::when($categoryId, function ($query) use ($categoryId) {
    //                 return $query->where('category_id', $categoryId);
    //             })
    //             ->when($startDate && $endDate, function ($query) use ($startDate, $endDate) {
    //                 return $query->whereBetween('published_at', [$startDate, $endDate]);
    //             })
    //             ->get();

    //     // Return the posts as a JSON response or a view
    //     return response()->json($posts);
    // }


    // abstract calss Parent {
    //     ab... fun make()
    // }


   





    // /**
    //  * Store a newly created resource in storage.
    //  */
    // public function store(Request $request)
    // {
    //     $product_price  = 1000;


    //     $tax = TaxCalculator::calculate($product_price); // Outputs: 150
    //     $total_price =     $product_price + $tax;

    //     Log::response()
    // }

    // /**
    //  * Display the specified resource.
    //  */
    // public function show(Post $post)
    // {
    //     //
    // }

    // /**
    //  * Update the specified resource in storage.
    //  */
    // public function update(Request $request, Post $post)
    // {
    //     //
    // }

    // /**
    //  * Remove the specified resource from storage.
    //  */
    // public function destroy(Post $post)
    // {
    //     //
    // }
}
