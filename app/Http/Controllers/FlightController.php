<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

use App\Models\Fight;

class FlightController extends Controller
{
    //

    function index(){
        echo "Controller";
            $flight = new Fight;
            $flight->name = "test Insert Flight";
            $flight->airline = "TestAirline";
            $flight->number_of_planes = 10;
            $flight->prince_per_ticket = 50.0;
            $flight->save();

            print_r(Fight::all());
    }
}
