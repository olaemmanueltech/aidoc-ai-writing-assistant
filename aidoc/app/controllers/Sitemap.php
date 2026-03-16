<?php
    
    #[AllowDynamicProperties]
    class Sitemap extends Controller
    {
        public function __construct()
        {
            require APPROOT . '/views/inc/load_models.php';
        }
        
        public function index()
        {
            $data = [];
            $this->view('sitemaps/index', $data);
        }
        
        
    }
