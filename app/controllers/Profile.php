<?php 

namespace Controller;

use Core\Session;
use Model\User;

defined('ROOTPATH') OR exit('Access Denied!');

/**
 * Profile class
 */
class Profile
{
	use MainController;

	public function index($id = null)
	{
		$user = new User();
		$data['ses'] = $ses= new Session;
		$id = $id ?? $ses->user('id');
		$data['row'] = $user->first(['id'=>$id]);
		
		

		$this->view('profile',$data);
	}

}
