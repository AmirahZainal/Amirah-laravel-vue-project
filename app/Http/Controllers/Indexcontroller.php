<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Indexcontroller extends Controller
{
    public function index() 
    {
        return inertia (
            'Index/Index',
            [
                'message' => 'Hello from laravel!'
            ]
        );
    }

    public function show () 
    {
        return inertia (component:'Index/Show'); //after slash tu yg berlainan 
    }
}
