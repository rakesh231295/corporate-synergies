<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Models\TeamMember;

class TeamController extends Controller
{
    public function index()
    {
        $settings   = SiteSetting::getAllAsArray();
        $leadership = TeamMember::active()->where('type', 'leadership')->get();
        $founding   = TeamMember::active()->where('type', 'founding')->get();

        return view('web.team', compact('settings', 'leadership', 'founding'));
    }
}
