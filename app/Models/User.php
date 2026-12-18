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

	public function getUsersByIdRole($id, $role_id)
	{ 		



		$conn = Connection::getPDO();

		$sql = "SELECT id, email FROM users WHERE id=:id AND role_id=:role_id ";

		$result = $conn->prepare($sql);


		$result->execute([
			'id' => $id,
			'role_id'    => $role_id
		]);		


		$row = $result->fetch(\PDO::FETCH_OBJ);

		return $row;


	}

	public function updateUsersById($role_id, $id)
	{ 		

		$conn = Connection::getPDO();


		$sql = 'UPDATE users SET role_id = :role_id WHERE id = :id';

		$stmt = $conn->prepare($sql);

		$result = $stmt->execute([
			'role_id'    => $role_id,			
			'id'       => $id
		]);		

		// $sql = 'SELECT * FROM users WHERE id=1';

		// $result = $conn->query($sql);		


		// $row = $result->fetchAll();		

		return $result;		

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
