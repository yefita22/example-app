<?php

namespace App\Http\Controllers;

use App\Models\link_video;
use App\Models\data_post;
use Illuminate\Http\Request;

class DataPostController extends Controller
{
     public function index()
    {
        $datapost= data_post::all();  
        $linkvideo= link_video::all();
        return view('index', compact(['datapost', 'linkvideo']));
    }
}
