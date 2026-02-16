<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/test',function(){
   return 'this is test page';
});

route::get ('test1',function(){
    return view('test');
});

route::get('test2', function(){
 return "this function return it self";
});



route::group(['prefix'=>'nilesh'],function(){
    route::get('test3',function(){
        return"this is good";
    });
     route::get('test4',function(){
        return"this is four function ";
    });
});

