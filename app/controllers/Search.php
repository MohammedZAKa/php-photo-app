<?php 

namespace Controller;

use Core\Pager;
use Core\Session;
use Model\Image;

defined('ROOTPATH') OR exit('Access Denied!');

/**
 * Search class
 */
class Search
{
	use MainController;

	public function index($id = null)
	{
		$data['title'] = "search";
		$photo = new \Model\Photo();
      $limit = 24;
      $pager = new Pager($limit);
      $photo->limit = $limit;
      $offset = $pager->offset; 
      $find = $_GET['find'] ?? '';
      if(!empty($find))
      {
         $find = "%$find%";
         $query = "select * from photos where title like :find limit $limit offset $offset";
		   $data['row'] = $photo->query($query,['find'=>$find]);
         if($data['row'])
		   {
			   $data['row'] = $data['row'][0];
		   }
      }
	
		$data['pager'] = $pager;
		$data['image'] = new Image();
		$data['ses'] = new Session;

		$this->view('search',$data);
	}

}
