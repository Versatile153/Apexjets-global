<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PagesController extends Controller
{
    // Method to return the Social Media Management page
    public function socialMedia()
    {
        return view('media'); // Make sure you have a Blade file at resources/views/pages/social-media.blade.php
    }
    
     public function review()
    {
        return view('pages.review'); // Make sure you have a Blade file at resources/views/pages/social-media.blade.php
    }
    
        public function ai()
    {
        return view('pages.ai'); // Make sure you have a Blade file at resources/views/pages/social-media.blade.php
    }
    
         public function agency()
    {
        return view('pages.agency'); // Make sure you have a Blade file at resources/views/pages/social-media.blade.php
    }
    
           public function brand()
    {
        return view('pages.brand'); // Make sure you have a Blade file at resources/views/pages/social-media.blade.php
    }
    
            public function multi()
    {
        return view('pages.multi'); // Make sure you have a Blade file at resources/views/pages/social-media.blade.php
    }
    
}
