<?php
    
    #[AllowDynamicProperties]
    class Favourites extends Controller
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
            $data = [
                'favourites' => favourites(user_id())
            ];
            $this->view('favourites/index', $data);
        }
        
        public function add()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'favourite_added_by' => user_id(),
                    'openai_template_id' => cleanString($_POST['openai_template_id'])
                ];
                if (empty($data['openai_template_id'])) {
                    $data['input_error'][] = 'please_select_favourite_template';
                }
                if (empty($data['input_error'])) {
                    if ($id = $this->favouriteModel->addFavourite($data)) {
                        addActivityLog('favourite', $id, 'template_added_to_favourites');
                        flash('user_message', 'favourites', 'template_added_to_favourites');
                    } else {
                        flash('user_message', 'favourites', 'adding_template_to_favourites_failed', 'danger');
                    }
                } else {
                    flash('user_message', 'favourites', $data['input_error'], 'danger');
                }
            }
            redirect(referrer_without_urlroot(referrer()));
            die();
        }
        
        public function remove($id)
        {
            $favourite = favourite($id);
            if (empty($favourite)) {
                redirect(404);
            }
            
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                if ($favourite->favourite_added_by != user_id()) {
                    $data['input_error'] = 'favourite_template_cannot_be_removed';
                }
                
                if (empty($data['input_error'])) {
                    if ($this->favouriteModel->deleteFavourite($id)) {
                        addActivityLog('favourite', $id, 'template_removed_from_favourites');
                        flash('user_message', 'favourites', 'template_removed_from_favourites');
                    } else {
                        flash('user_message', 'favourites', 'removing_template_from_favourites_failed', 'danger');
                    }
                } else {
                    flash('user_message', 'favourites', $data['input_error'], 'danger');
                }
            }
            redirect('dashboards');
            die();
        }
        
        
    }
