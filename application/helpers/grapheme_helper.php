<?php 
if (!defined('BASEPATH')) exit('No direct script access allowed');

if (!function_exists('grapheme_length')) 
{
    function grapheme_length($text) 
	{
        if (function_exists('grapheme_strlen')) 
		{
            return grapheme_strlen($text);
        }
		
        $arr = preg_split('//u', $text, -1, PREG_SPLIT_NO_EMPTY);
		
        return is_array($arr) ? count($arr) : 0;
    }
}
