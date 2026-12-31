<?php

namespace App\Http\Controllers\Api;

use Issues\Controller\Request\IpApiController;

use App\Models\User;

use Issues\Request\Request;

use Issues\Http\Http;


class UserController extends IpApiController
{

	public function __construct() 
	{

		Http::validBearerToken();	
	}	

	public function index() 
	{    

		$user = new User();

		$users = $user->getUsers();


		return $this->json($users);  

	}

	public function show($id) 
	{    

		$user = new User();

		$users = $user->getUsersById($id);


		return $this->json($users);  

	}

	public function roles($id,$roleid) 
	{    

		$user = new User();

		// $id = Request::getPost('id');
		// $role_id = Request::getPost('role_id')

		$users = $user->getUsersByIdRole($id,$roleid);

		Http::ok();	


		return $this->json($users);

		// return $this->json($requestParams);    

	}

	public function store() 
	{	

		$user = new User();

		if (!empty(Request::getPost('email'))) {		

			$dataAdmin = array(
				"email" => Request::getPost('email'),
				"username" => Request::getPost('username'),
				"password" => Request::getPost('password'),
				"role_id" => Request::getPost('role_id')         
			);

			$data = $user->insert($dataAdmin);

			return $this->json($data); 

		} else {

			Http::conflict('409 Conflict');			
		}


	}

	public function delete($id) 
	{ 
		$user = new User();		

		$user->deleteUsersById($id);

	}

	// public function update($requestParams) 
	// {		

	// 	$user = new User();		

	// 	$user->updateUsersById($requestParams->role_id,$requestParams->id);

	// }

	public function update($id) 
	{		

		$user = new User();		

		// $user->updateUsersById($requestParams->role_id,$requestParams->id);

		print_r($id);

		print_r(Request::getRawInput('role_id'));

		exit;

		if (!empty(Request::getRawInput('role_id'))) {

			$data = array(
				"role_id" => Request::getRawInput('role_id')						         
			);			

			$user->updateUsersById($data,$id);


		} else {

			Http::conflict('409 Conflict');			
		}


	}


}



