<?php
    
    #[AllowDynamicProperties]
    class Searchs extends Controller
    {
        public function __construct()
        {
            if (!isLoggedIn()) {
                logout();
            }
            require APPROOT . '/views/inc/load_models.php';
        }
        
        public function index()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                if (isset($_GET['search']) && isset($_GET['search_from'])) {
                    $_GET = sanitize_get();
                    $search = text_number_only($_GET['search']);
                    $search_from = text_number_only($_GET['search_from']);
                    $searchFromHelper = searchFromHelper();
                    if (array_key_exists($search_from, $searchFromHelper)) {
                        $fields = $searchFromHelper[$search_from];
                        $search_result = $this->searchModel->searchFrom($search, $search_from);
                    } else {
                        redirect('searchs');
                    }
                    $data = [
                        'search' => $search_result,
                        'table' => $search_from,
                        'fields' => $fields
                    ];
                } else {
                    $data = [
                        'search' => '',
                        'table' => '',
                        'fields' => ''
                    ];
                }
                $this->view('searchs/index', $data);
            } else {
                redirect('dashboard');
            }
        }
    }
