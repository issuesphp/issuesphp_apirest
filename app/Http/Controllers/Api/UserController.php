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

	public function store($request) 
	{	

		$data=array(					
			'welcome' => $request->welcome													
		);

		return $this->json($data); 


	}

	public function delete($id) 
	{ 
		return $this->json($id); 

	}


}



