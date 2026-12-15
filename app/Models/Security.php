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

	public function getAuthTable()
	{ 		

		$query = IpModel::createAuthTable($this->table);
		return $query;	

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
		

		$row = $result->fetchAll();		

		return $row;		

	}		

	
}
