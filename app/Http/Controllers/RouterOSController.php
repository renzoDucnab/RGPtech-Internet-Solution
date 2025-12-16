<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use RouterosAPI;

class RouterOSController extends Controller
{
    public function testConnection()
    {
        // Replace with your RouterOS credentials and IP address
        $host = 'tunnel3.mozitechsvc.com:65149';
        $user = 'Admin';
        $pass = 'Admin123xd?';

        $API = new RouterosAPI();
        $API->debug = true;

        if ($API->connect($host, $user, $pass)) {
            // Connection successful, do something
            $response = $API->write('/interface/print');

            // Output response
            dd($response);

            //$API->disconnect();
        } else {
            // Connection failed
            dd('Connection failed');
        }
    }
}
