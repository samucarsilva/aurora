<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class AboutController extends Controller
{

    /**
     * Display about page with team information.
     */

    public function __invoke(Request $request): View
    {
        $team = config('team.members');

        return view('about', compact('team'));
    }

}