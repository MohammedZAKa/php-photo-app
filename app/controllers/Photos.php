<?php 

namespace Controller;
use \Model\Image;
use \Model\Photo;
use \Core\Pager;
use \Model\Comment;
use \Model\Like;

defined('ROOTPATH') OR exit('Access Denied!');

/**
 * Photos class
 */
class Photos
{
	use MainController;

	public function index()
	{
		$photo = new Photo();
		$limit = 24;
		$pager = new Pager($limit);
		$photo->limit=$limit;
		$offset = $pager->offset;
		$photo->offset = $offset;
		$photo->order_type = "asc";
		$data['rows'] = $photo->findAll();
		$data['image'] = new Image();
		$data['pager'] = $pager;
		$data['like'] = new Like();
		$data['comment'] = new Comment;
		$this->view('photos',$data);
	}

}
