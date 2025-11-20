<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Platform_model extends CI_Model 
{
    public function __construct()
	{ 
		parent::__construct(); 
	}
    public function get_all()
	{ 
		return $this->db->get('platforms')->result(); 
	}
    public function get_by_name($name)
	{ 
		return $this->db->get_where('platforms',['name'=>$name])->row(); 
	}
    public function get_ids_by_names($names=[])
	{
        if (empty($names)) return [];
		
        $this->db->select('id'); $this->db->where_in('name',$names);
        $q = $this->db->get('platforms');
		
        return array_column($q->result_array(),'id');
    }
}