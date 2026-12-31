<?php

namespace App\Http\Controllers\Api;

use Issues\Controller\Request\IpApiController;

use App\Models\Security;

use Issues\Request\Request;

use Issues\Http\Http;


class SecurityController extends IpApiController
{
	
	public function signin()  
	{		

		$security = new Security();

		$email = Request::getPost('email');
		$password = Request::getPost('password');		

		$user = $security->checkUser($email,$password);



		if ($user) {

			$data = Http::setBearerToken();			

			$security->updateAuthTable($email, $data['token_hash']);			

			$resp = array(
				'token' => $data['access_token'],
				'message' => 'Success'				
			);

			return $this->json($resp); 


		}else{ 	
			

			Http::unauthorized('401 Unauthorized');		

		}		


	}


}



