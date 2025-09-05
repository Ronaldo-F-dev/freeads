<?php

namespace App\Http\Controllers;

use Ads;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class ArtController extends Controller
{
    
     public function showPrivate ()
    {
         if(!Auth::check()){
            
            return redirect()->route('home');
        }
        $user = Auth::user();
        $ads = $user->ads()->paginate(6);
        return view('article',[
            "ads" => $ads
        ]);
    }

   
}
       

