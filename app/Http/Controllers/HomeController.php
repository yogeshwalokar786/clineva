<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use App\Data\ServicesCatalog;
use App\Models\BlogPost;
use App\Models\TeamMember;
use App\Models\Testimonial;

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

        try {
            $teamMembers = Schema::hasTable('team_members')
                ? TeamMember::active()->ordered()->get()
                : collect();
        } catch (\Throwable $e) {
            $teamMembers = collect();
        }

        try {
            $testimonials = Schema::hasTable('testimonials')
                ? Testimonial::active()->ordered()->get()
                : collect();
        } catch (\Throwable $e) {
            $testimonials = collect();
        }

        return view('home', compact(
            'categories',
            'clinicalServices',
            'babeServices',
            'medicoMarketingServices',
            'allServices',
            'latestBlogs',
            'teamMembers',
            'testimonials'
        ));
    }
}
