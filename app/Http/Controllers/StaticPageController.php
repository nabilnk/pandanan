<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StaticPageController extends Controller
{
    public function show($page)
    {
        $pages = [
            'restoration' => 'Coral Reef Restoration',
            'ecotourism' => 'Ecotourism',
            'internship' => 'Internship',
        ];

        if (!array_key_exists($page, $pages)) {
            abort(404); 
        }

        return view('landing.static-page', [
            'pageTitle' => $pages[$page],
            'pageView' => $page, 
        ]);
    }
}