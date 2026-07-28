<?php 

namespace Controller;

use Core\Pager;
use Core\Request;
use Core\Session;
use Model\Comment;
use Model\Image;

defined('ROOTPATH') OR exit('Access Denied!');

/**
 * Photos class
 */
class Photo
{
	use MainController;

	public function index($id = null)
	{
		$data['ses'] = $ses = new Session;
		$req = new Request();
		$photo = new \Model\Photo();
		$limit = 10;
		$data['pager'] = new Pager($limit);
		$offset = $data['pager']->offset;
		$query = "select * from photos join users on users.id = photos.user_id where photos.id = :id limit 1";
		$data['row'] = $photo->query($query,['id'=>$id]);
		if($data['row'])
		{
			$data['row'] = $row = $data['row'][0];
			$data['title'] = ucfirst($data['row']->title);
		}
		$comment = new Comment();
		if($req->posted() && $row && $ses->is_logged_in()) 
		{
			$post_data = $req->post();
			
			if($comment->validate($post_data))
			{
				if(!empty($post_data['comment_id']))
				{
					$comment_row = $comment->first(['id'=>$post_data['comment_id'],'uesr_id'=>user('id')]);
					if($comment_row)
					{
						$post_data['date_updated'] = date("Y-m-d H:i:s");
						$comment->update($comment_row->id,$post_data);
					}
					
					
				}
				else
				{
					$post_data['user_id'] = user('id');
					$post_data['post_id'] = $id;
					$post_data['date_created'] = date("Y-m-d H:i:s");
					$comment->insert($post_data);
					
					redirect("photo/".$id);
				}
				
			}
			else
			{
				$data['errors'] = $comment->errors;
			}
			
		}
		
		$data['image'] = new Image();
		$comment->limit = $limit;
		$comment->offset = $offset;
		$comment->order_type = 'asc';
		$data['comments'] = $comment->where(['post_id'=>$id]);
		$data['comments'] = $comment->getUserDetails($data['comments']);
		$this->view('photo',$data);
	}

}
