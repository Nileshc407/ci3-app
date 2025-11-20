<?php defined('BASEPATH') OR exit('No direct script access allowed');
// helper to get content length
require_once APPPATH . 'helpers/grapheme_helper.php';

if (file_exists(FCPATH . 'vendor/autoload.php')) 
{
    require_once FCPATH . 'vendor/autoload.php';
}

class Feeds extends CI_Controller 
{
    public function __construct() 
	{
        parent::__construct();
        $this->load->model('Post_model','post');
        $this->load->helper(['url','form','grapheme']);
        $this->load->library('session');
    }

    public function add() 
	{
        $this->load->view('feeds/add');
    }

    public function import() 
	{
        $url = $this->input->post_get('feed_url');
        $sortMode = strtoupper($this->input->post_get('sort_mode')) === 'ASC' ? 'ASC' : 'DESC';

        if (!filter_var($url, FILTER_VALIDATE_URL)) 
		{
            $this->session->set_flashdata('error', 'Invalid URL');
			
            redirect('feeds/add');
            return;
        }
//SimplePie library to read, and imported RSS
        $items = [];
        if (class_exists('\SimplePie')) 
		{
            $feed = new \SimplePie();
            $feed->set_feed_url($url);
            $feed->enable_cache(true);
            $feed->set_cache_location(APPPATH . 'cache/rss_cache');
            $feed->init();
			
            if ($feed->error()) 
			{
                $this->session->set_flashdata('error', 'Feed error: '.$feed->error());
                redirect('feeds/add'); return;
            }
            foreach ($feed->get_items() as $it) 
			{
                $items[] = [
                    'guid' => $it->get_id() ?: null,
                    'title' => $it->get_title() ?: '',
                    'content' => $it->get_content() ?: $it->get_description() ?: '',
                    'pub_date' => $it->get_date('Y-m-d H:i:s') ?: null,
                ];
            }
        } 
		else // simplexml library
		{
            libxml_use_internal_errors(true);
            $rss = @simplexml_load_file($url);
            if (!$rss) 
			{
                $this->session->set_flashdata('error','Invalid RSS feed or SimplePie not available.');
                redirect('feeds/add'); return;
            }
          
            $nodes = isset($rss->channel) ? $rss->channel->item : $rss->entry;
            foreach ($nodes as $it) 
			{
                $title = (string)($it->title ?? '');
                $desc = (string)($it->description ?? ($it->content ?? ''));
                $pub = (string)($it->pubDate ?? $it->published ?? null);
                $items[] = [
                    'guid' => md5($title.$pub),
                    'title' => $title,
                    'content' => $desc,
                    'pub_date' => $pub ? date('Y-m-d H:i:s', strtotime($pub)) : null,
                ];
            }
        }

    
        usort($items, function($a,$b) use ($sortMode) 
		{
            $ta = $a['pub_date'] ?: '1970-01-01 00:00:00';
            $tb = $b['pub_date'] ?: '1970-01-01 00:00:00';
			
            if ($sortMode === 'ASC') return strtotime($ta) <=> strtotime($tb);
            return strtotime($tb) <=> strtotime($ta);
        });

        $this->db->trans_start();
        $N = count($items);
        if ($N > 0) 
		{
            if ($sortMode === 'DESC') 
			{
              
                $this->db->query('UPDATE posts SET priority = priority + ?', [$N]);
                $priority = 1;
                foreach ($items as $it) 
				{
                    $guid = $it['guid'] ?: md5($it['title'].'||'.$it['pub_date']);
                  
                    $exists = $this->db->get_where('posts',['feed_url'=>$url,'guid'=>$guid])->row();
                    if ($exists) continue;
                    $charCount = grapheme_length($it['title']."\n".$it['content']);
                    $this->db->insert('posts', [
                        'feed_url'=>$url,
                        'guid'=>$guid,
                        'title'=>$it['title'],
                        'content'=>$it['content'],
                        'char_count'=>$charCount,
                        'pub_date'=>$it['pub_date'],
                        'priority'=>$priority
                    ]);
                    $priority++;
                }
            } else {
                $row = $this->db->select_max('priority')->get('posts')->row();
                $max = isset($row->priority) ? (int)$row->priority : 0;
                $priority = $max + 1;
				
                foreach ($items as $it) 
				{
                    $guid = $it['guid'] ?: md5($it['title'].'||'.$it['pub_date']);
                    $exists = $this->db->get_where('posts',['feed_url'=>$url,'guid'=>$guid])->row();
                    if ($exists) continue;
					
                    $charCount = grapheme_length($it['title']."\n".$it['content']);
                    $this->db->insert('posts', [
                        'feed_url'=>$url,
                        'guid'=>$guid,
                        'title'=>$it['title'],
                        'content'=>$it['content'],
                        'char_count'=>$charCount,
                        'pub_date'=>$it['pub_date'],
                        'priority'=>$priority
                    ]);
                    $priority++;
                }
            }
        }
        $this->db->trans_complete();
        $this->session->set_flashdata('success','Feed imported.');
        redirect('posts');
    }
}