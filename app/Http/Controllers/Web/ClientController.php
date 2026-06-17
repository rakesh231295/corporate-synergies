<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\SiteSetting;

class ClientController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::getAllAsArray();
        $clients  = Client::active()->get();

        return view('web.clientele', compact('settings', 'clients'));
    }
}
