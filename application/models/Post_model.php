<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Post_model extends CI_Model 
{
    protected $table = 'posts';
	
    public function __construct()
	{
		parent::__construct(); 
		
		$this->load->database();
	}

    public function insert_bulk($rows) 
	{
        if (empty($rows)) return false;
		
        return $this->db->insert_batch($this->table, $rows);
    }

    public function count_all() 
	{ 
		return $this->db->count_all($this->table); 
	}

    public function get_paginated($limit, $offset, $orderBy='priority', $dir='ASC') 
	{
        $this->db->order_by($orderBy, $dir);
        $q = $this->db->get($this->table, $limit, $offset);
        return $q->result();
    }
	public function get_paginated_dashboard($limit, $offset, $orderBy='priority', $dir='ASC') 
	{
        $this->db->order_by($orderBy, $dir);
		
		$this->db->select('p.*');
        $this->db->from('posts p');
        $this->db->join('post_platform pp','pp.post_id=p.id');
        $this->db->group_by('pp.post_id');
		$q = $this->db->get();
        return $q->result();
    }

    public function get_by_id($id) 
	{
        return $this->db->get_where($this->table, ['id'=>$id])->row();
    }

    public function update_priority_reorder($postId, $newPriority) 
	{
        $this->db->trans_start();
        $row = $this->db->query("SELECT priority FROM posts WHERE id = ? FOR UPDATE", [$postId])->row();
        if (!$row) 
		{ 
			$this->db->trans_complete(); return false;
		}
		
        $old = (int)$row->priority;
		
        if ($newPriority < $old) 
		{
            $this->db->query("UPDATE posts SET priority = priority + 1 WHERE priority >= ? AND priority < ?", [$newPriority, $old]);
        } 
		elseif ($newPriority > $old) 
		{
            $this->db->query("UPDATE posts SET priority = priority - 1 WHERE priority <= ? AND priority > ?", [$newPriority, $old]);
        }
        $this->db->update($this->table, ['priority'=>$newPriority], ['id'=>$postId]);
        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    public function delete_and_shift($id) 
	{
        $this->db->trans_start();
        $row = $this->db->get_where($this->table,['id'=>$id])->row();
        if (!$row) 
		{ 
			$this->db->trans_complete(); return false; 
		}
        $old = (int)$row->priority;
        $this->db->delete($this->table, ['id'=>$id]);
        $this->db->query("UPDATE posts SET priority = priority - 1 WHERE priority > ?", [$old]);
        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    public function assign_platforms($postId, $platformIds=[]) 
	{
        $this->db->trans_start();
        $this->db->delete('post_platform', ['post_id'=>$postId]);
        if (!empty($platformIds)) 
		{
            $rows = [];
            foreach ($platformIds as $pid) $rows[] = ['post_id'=>$postId,'platform_id'=>$pid];
            $this->db->insert_batch('post_platform', $rows);
        }
		
        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    public function get_by_platform($platformName, $limit, $offset) 
	{
        $this->db->select('p.*');
        $this->db->from('posts p');
        $this->db->join('post_platform pp','pp.post_id=p.id');
        $this->db->join('platforms pl','pl.id=pp.platform_id');
        $this->db->where('pl.name', $platformName);
        $this->db->order_by('p.priority','ASC');
        $q = $this->db->get('', $limit, $offset);
		
        return $q->result();
    }
}