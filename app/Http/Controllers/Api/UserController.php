<?php

namespace App\Http\Controllers\Api;

use Issues\Controller\Request\IpApiController;

use App\Models\User;


class UserController extends IpApiController
{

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

	public function roles($requestParams) 
	{    

		$user = new User();

		$users = $user->getUsersByIdRole($requestParams->id,$requestParams->role_id);


		return $this->json($users);

		// return $this->json($requestParams);    

	}

	public function store($request) 
	{	

		$user = new User();		
		
		$dataAdmin = array(
			"email" => $request->email,
			"username" => $request->username,
			"password" => $request->password,
			"role_id" => $request->role_id          
		);

		$data = $user->insert($dataAdmin);

		return $this->json($data); 


	}

	public function delete($id) 
	{ 
		$user = new User();		

		$user->deleteUsersById($id);

	}

	public function update($requestParams) 
	{		

		$user = new User();		

		$user->updateUsersById($requestParams->role_id,$requestParams->id);

	}


}



