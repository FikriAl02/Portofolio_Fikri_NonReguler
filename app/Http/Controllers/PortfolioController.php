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
        ])->first();

        if (! $profile) {
            return response('Database berhasil terhubung, tetapi data profil belum diisi.', 200);
        }

        return view('portfolio', compact('profile'));
    }
}