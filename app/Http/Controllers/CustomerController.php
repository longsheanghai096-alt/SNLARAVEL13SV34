<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CustomerController extends Controller
{
    //1. Create function contact() to return Text
    public function contact()
    {
        return "Add Customer Services";
    }

    // 2. Create funtion about() to return view
    public function about()
    {
        return view('contact');
    }

    // 3. Create function store() => add_customer
    public function store()
    {
        return view('customer.add_customer');
    }

    // 4. Create function show => list_customer
    public function show()
    {
        return view('customer.list_customer');
    }

    
}
