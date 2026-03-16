<?php
// Simple page redirect
    function redirect($page)
    {
        if (is_numeric($page)) {
            switch ($page) {
                case 404:
                    header('HTTP/1.0 404 Not Found');
                    include APPROOT . '/views/inc/404.php';
                    exit();
                    break;
                
                default:
                    break;
                    die();
            }
        }
        header('location: ' . URLROOT . '/' . $page);
    }
    
    function referrer()
    {
        if (isset($_SERVER['HTTP_REFERER'])) {
            return $_SERVER['HTTP_REFERER'];
        } else {
            return false;
        }
    }
    
    
    function referrer_without_urlroot($referrer)
    {
        return str_replace(URLROOT . '/', '', $referrer);
    }
    
    function page_title($page = NULL)
    {
        $page = isset($page) ? $page : NULL;
        $current_id = current_id();
        if ($page == 'generate') {
            $current_id = openai_template_by_slug(current_id())->openai_template_title;
        }
        return label($page) . ' ' . $current_id;
    }
    
    function primary_url()
    {
        $primary_url = getExplodedUrl();
        if (count($primary_url) == 1) {
            $primary_urlzero = end($primary_url);
            $primary_url = URLROOT . '/' . $primary_urlzero;
        } elseif (count($primary_url) == 2) {
            $primary_urlzero = end($primary_url);
            $primary_url = URLROOT . '/' . $primary_url[0] . '/' . $primary_urlzero;
        } elseif (count($primary_url) == 3) {
            $primary_url = URLROOT . '/' . $primary_url[0];
        }
        return $primary_url;
    }
    
    function current_controller()
    {
        $primary_url = getExplodedUrl();
        $primary_url = $primary_url[0];
        return $primary_url;
    }
    
    function current_file()
    {
        $primary_url = getExplodedUrl();
        $primary_url = $primary_url[1];
        return $primary_url;
    }
    
    function current_id()
    {
        $primary_url = getExplodedUrl();
        $primary_url = isset($primary_url[2]) ? $primary_url[2] : NULL;
        return $primary_url;
    }