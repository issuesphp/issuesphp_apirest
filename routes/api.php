<?php

use Issues\Display\Routes\RouteApi;

// use Issues\Request\Request;

// use Issues\Http\Http;


function RouteApiFactory($segment,$param1,$param2,$param3) {

	RouteApi::get('user', 'index', 'users',$segment);

	RouteApi::get('user', 'show', 'show',$segment,$param1);

	RouteApi::get('user', 'roles', 'roles',$segment,$param1,$param2);

	RouteApi::post('user', 'store','store', $segment);

	RouteApi::delete('user', 'delete', 'delete',$segment,$param1);

	RouteApi::put('user', 'update','update', $segment);	


}



?>