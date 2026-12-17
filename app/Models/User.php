<?php

namespace App\Models;

use Issues\Model\IpModel;

use Issues\Database\Connection\Connection;

class User extends MainModel
{	

	public $table = 'users';

	public function getUsers()
	{ 		

		$query = IpModel::ChosenAll($this->table);	

		return $query;		

	}

	public function getUsersById($id)
	{ 

		$query = IpModel::chosenOne($this->table,$id);

		// $query = IpModel::chosenOrLost($this->table,$id);

		return $query;		

	}

	public function insert($rowData)
	{ 
		
		$query = IpModel::introduceUser('users',$rowData);
		return $query;	

	}

	public function deleteUsersById($id)
	{	

		$query = IpModel::slipk('users',$id);

		return $query;		

	}	

	// public function getAuthTable()
	// { 		

	// 	$query = IpModel::createAuthTable($this->table);
	// 	return $query;	

	// }

	// public function insert($rowData)
	// { 
	
	// 	$query = IpModel::introduceUser('users',$rowData);
	// 	return $query;	

	// }

	// public function getUsers()
	// { 		

	// 	$conn = Connection::getPDO();		

	// 	$sql = 'SELECT * FROM users WHERE id=1';

	// 	$result = $conn->query($sql);		
	

	// 	$row = $result->fetchAll();		

	// 	return $row;		

	// }		

	
}
