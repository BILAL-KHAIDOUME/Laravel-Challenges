<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;

class ContactController extends Controller
{
    //
    public function index() 
    {
        $contacts = contact::all();

        return view('contacts.index', compact('contacts'));
    }
}
