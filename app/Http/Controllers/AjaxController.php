<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;

class AjaxController extends Controller
{
    public function getButtonOption(Request $request)
    {
    	$data 		= $request->all();
        $id         = $data['id'];
        $url        = $data['buttons'] ?? [];
        $viewPath   = 'layouts.button_option';

        // Check if custom button_option exists for the module
        if (isset($data['module']) && view()->exists($data['module'] . '.button_option')) {
            $viewPath = $data['module'] . '.button_option';
        }

    	$view 		= [
    		'status' 			=> true,
    		'view' 				=> view($viewPath)->with(['id' => $id, 'url' => $url])->render()
    	];

    	return response()->json($view);
    }
}
