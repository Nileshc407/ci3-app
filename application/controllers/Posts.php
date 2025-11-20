<?php 
defined('BASEPATH') OR exit('No direct script access allowed');
class Posts extends CI_Controller 
{
    public function __construct() 
	{
        parent::__construct();
        $this->load->model('Post_model','post');
        $this->load->model('Platform_model','platform');
        $this->load->helper(['url','form','grapheme']);
        $this->load->library(['pagination','session','form_validation']);
    }
	//load all post
    public function index($page = 0) 
	{
        $per = 10;
        $config['base_url'] = site_url('posts/index');
        $config['total_rows'] = $this->post->count_all();
        $config['per_page'] = $per;
        $config['uri_segment'] = 3;
		
        $this->pagination->initialize($config);

        $data['posts'] = $this->post->get_paginated($per, $page, 'priority', 'ASC');
        
        foreach ($data['posts'] as &$p) 
		{
            $rows = $this->db->select('pl.name')
                ->from('post_platform pp')->join('platforms pl','pl.id=pp.platform_id')
                ->where('pp.post_id',$p->id)->get()->result_array();
            $p->platforms = implode(', ', array_column($rows,'name'));
        }
		
        $data['pagination'] = $this->pagination->create_links();
        $this->load->view('posts/index', $data);
    }
	// edit post and send on post platform
    public function edit($id) 
	{
        $data['post'] = $this->post->get_by_id($id);
        $data['platforms'] = array_column($this->platform->get_all(), 'id','name');
        $rows = $this->db->get_where('post_platform',['post_id'=>$id])->result_array();
        $data['assigned'] = array_column($rows,'platform_id');
        $this->load->view('posts/edit', $data);
    }
// update post platform
    public function update($id) 
	{
        $this->form_validation->set_rules('title','Title','required');
        $this->form_validation->set_rules('content','Content','required');

        $plats = $this->input->post('platforms')?:[];

        if ($this->form_validation->run() == false) {
            return $this->edit($id);
        }

        $title = $this->input->post('title');
        $content = $this->input->post('content');
        $charCount = grapheme_length($title."\n".$content);

        // get platform id for 'x'
        $x = $this->platform->get_by_name('x');
        if ($x && in_array($x->id, $this->input->post('platforms')?:[]) && $charCount > 280) 
		{
            $this->session->set_flashdata('error','Post too long for X (280 chars)');
            return $this->edit($id);
        }

        $this->db->update('posts',['title'=>$title,'content'=>$content,'char_count'=>$charCount],['id'=>$id]);
       
        $platformIds = $this->input->post('platforms') ?: [];
        $this->post->assign_platforms($id, $platformIds);
		
        $this->session->set_flashdata('success','Updated');
		
        redirect('posts');
    }
// delete post
    public function delete($id) 
	{
        $this->post->delete_and_shift($id);
        $this->session->set_flashdata('success','Deleted');
        redirect('posts');
    }
// change Priority of post
    public function reorder() 
	{
        $order = $this->input->post('order');
        if (!is_array($order)) 
		{ 
			echo json_encode(['ok'=>false]); return; 
		}
        
        $this->db->trans_start();
        $prio = 1;
        $upd = $this->db->prepare ?? null;
        foreach ($order as $id) {
            $this->db->update('posts',['priority'=>$prio],['id'=>(int)$id]);
            $prio++;
        }
        $this->db->trans_complete();
        echo json_encode(['ok'=>true]);
    }
// assign platform
    public function assign_platforms() 
	{
        $id = (int)$this->input->post('id');
        $plats = $this->input->post('platforms')?:[];
        
        $post = $this->post->get_by_id($id);
        $x = $this->platform->get_by_name('x');
        $platformIds = $this->platform->get_ids_by_names($plats);
		
        if ($x && in_array($x->id, $platformIds) && $post->char_count > 280) 
		{
            echo json_encode(['ok'=>false,'error'=>'Too long for X']);
            return;
        }
        $this->post->assign_platforms($id, $platformIds);
		
        echo json_encode(['ok'=>true]);
    }
}