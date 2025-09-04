<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ArtController extends Controller
{
    
     public function showPrivate ()
    {
         if(Auth::check()){
            
            return view('article');
        }
        return redirect()->route('home');;
    }


}
