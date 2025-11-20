<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Dashboard extends CI_Controller 
{
    public function __construct() {
        parent::__construct();
        $this->load->model('Post_model','post');
        $this->load->model('Platform_model','platform');
        $this->load->helper('url');
    }
    public function index() 
	{
        $platform = $this->input->get('platform');
		
        $page = (int)$this->input->get('page') ?: 0;
		
        $per = 0;
		// apply filter on post by platform
        if ($platform) 
		{
            $data['posts'] = $this->post->get_by_platform($platform, $per, $page);
        } 
		else 
		{
            $data['posts'] = $this->post->get_paginated_dashboard($per, $page, 'priority', 'ASC');
        }
		//get platform names
		foreach ($data['posts'] as &$p) 
		{
            $rows = $this->db->select('pl.name')
                ->from('post_platform pp')->join('platforms pl','pl.id=pp.platform_id')
                ->where('pp.post_id',$p->id)->get()->result_array();
            $p->platforms = implode(', ', array_column($rows,'name'));
        } 
	
        $data['platforms'] = array_column($this->platform->get_all(),'name');
		
        $data['selected'] = $platform;
        $this->load->view('dashboard/index', $data);
    }
}
