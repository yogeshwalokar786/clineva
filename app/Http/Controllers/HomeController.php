<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Data\ServicesCatalog;
use App\Models\BlogPost;

class HomeController extends Controller
{
    /**
     * Show the Clineva Research Laboratories home page.
     */
    public function index()
    {
        $categories = ServicesCatalog::categories();
        $clinicalServices = ServicesCatalog::getByCategory('clinical-trials');
        $babeServices = ServicesCatalog::getByCategory('babe-services');
        $medicoMarketingServices = ServicesCatalog::getByCategory('medico-marketing');
        $allServices = ServicesCatalog::all();

        try {
            $latestBlogs = BlogPost::published()->latest('published_at')->take(4)->get();
        } catch (\Throwable $e) {
            $latestBlogs = collect();
        }

        return view('home', compact(
            'categories',
            'clinicalServices',
            'babeServices',
            'medicoMarketingServices',
            'allServices',
            'latestBlogs'
        ));
    }
}
