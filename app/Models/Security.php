<?php

namespace App\Models;

use Issues\Model\IpModel;

use Issues\Database\Connection\Connection;

class Security extends MainModel
{	

	public $table = 'users';

	public function checkUser($email, $password)
	{ 		

		$query = IpModel::getUserLogin($this->table,$email, $password);
		return $query;	

	}

	public function checkUserToken($email, $token)
	{ 		

		$query = IpModel::getUserTokenlogin($this->table,$email, $token);
		return $query;	

	}	

	public function getAuthTable()
	{ 		

		$query = IpModel::createAuthTable($this->table);
		return $query;	

	}

	public function updateAuthTable($email, $token_hash , $expire_in)
	{ 		

		$conn = Connection::getPDO();


		$sql = 'UPDATE users SET token_hash = :token_hash, expire_in = :expire_in   WHERE email = :email';

		$stmt = $conn->prepare($sql);

		$result = $stmt->execute([
			'email'    => $email,	
			'token_hash'    => $token_hash,			
			'expire_in'       => $expire_in
		]);				

		return $result;		

	}	

	public function insert($rowData)
	{ 
		
		$query = IpModel::introduceUser('users',$rowData);
		return $query;	

	}

	public function getUsers()
	{ 		

		$conn = Connection::getPDO();		

		$sql = 'SELECT * FROM users WHERE id=1';

		$result = $conn->query($sql);		
		

		$row = $result->fetchAll(PDO::FETCH_ASSOC);		

		return $row;		

	}		

	
}
