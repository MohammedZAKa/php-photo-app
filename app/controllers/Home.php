<?php 

namespace Controller;

use Model\Comment;
use Model\Image;
use Model\Like;
use \Model\Photo;
defined('ROOTPATH') OR exit('Access Denied!');

/**
 * home class
 */
class Home
{
	use MainController;

	public function index()
	{
		$data['title'] = "home";
		$photo = new Photo();
		$photo->limit=12;
		$data['rows'] = $photo->findAll();
		$data['image'] = new Image();
		$data['like'] = new Like();
		$data['comment'] = new Comment();
		$this->view('home',$data);
	}

}
