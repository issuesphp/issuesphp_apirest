<?php

use Issues\Display\Routes\Route;

use Issues\Request\Request;

use Issues\Http\Http;


function routeApiFactory($segment,$param1,$param2,$param3) {

	Route::get('user', 'index', 'users',$segment);

	Route::get('user', 'show', 'show',$segment,$param1);

	Route::delete('user', 'delete', 'delete',$segment,$param1);


	
	if (!empty(Request::getPost('email'))) {

		$data = array(
			"email" => Request::getPost('email'),
			"username" => Request::getPost('username'),  
			"password" => Request::getPost('password'),
			"role_id" => Request::getPost('role_id')          
		);

		Route::post('user', 'store','store', 'store',$data);	

	} else {

		Http::conflict('409 Conflict');			
	}




}



?>