<?php

use Issues\Display\Routes\Route;

use Issues\Request\Request;

use Issues\Http\Http;


function routeApiFactory($segment,$param1,$param2,$param3) {

	Route::get('user', 'index', 'users',$segment);

	Route::get('user', 'show', 'show',$segment,$param1);

	if (!empty($param1)&&!empty($param2)) {

		$data = array(		
			"id" => $param1,
			"role_id" => $param2	 	 		         
		);

		Route::get('user', 'roles', 'roles',$segment,$data);

	}

	Route::delete('user', 'delete', 'delete',$segment,$param1);

	if (!empty(Request::getRawInput('role_id'))) {

		$data = array(
			"role_id" => Request::getRawInput('role_id'),
			"id" => $param1	 		         
		);

		// $data = array(
		// 	"role_id" => '3',
		// 	"id" => $param1	 		         
		// );

		Route::put('user', 'update','update', 'update',$data);

	} else {

		Http::conflict('409 Conflict');			
	}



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