<?php

namespace App\Http\Controllers;

use App\Models\Profile;

class PortfolioController extends Controller
{
    public function index()
    {
        $profile = Profile::with([
            'educations', 'experiences', 'skills',
            'achievements', 'projects.skills', 'socialLinks',
        ])->firstOrFail();

        return view('portfolio', compact('profile'));
    }
}