<?php
    
    #[AllowDynamicProperties]
    class Templates extends Controller
    {
        public function __construct()
        {
            if (!isLoggedIn()) {
                logout();
                die();
            }
            require APPROOT . '/views/inc/load_models.php';
        }
        
        public function index()
        {
            $openai_templates = openai_templates(0);
            if (isSuperAdmin()) {
                $openai_templates = openai_templates(0);
            } else {
                $subscription = has_valid_subscription(user_id());
                $openai_templates = NULL;
                if(!empty($subscription)){
					$ids = package_templates_ids($subscription->package_id);
                	$openai_templates = selected_openai_templates($ids);
				}
             }
            
            $data = [
            	'is_custom' => NULL,
                'openai_templates' => $openai_templates
            ];
            if (isSuperAdmin()) {
                $this->view('templates/sindex', $data);
            } else {
                $this->view('templates/index', $data);
            }
        }
        
        public function custom_templates()
        {
            if (!isSuperAdmin()) {
                redirect(404);
                die();
            }
            $openai_templates = openai_templates(1);
                        
            $data = [
            	'is_custom' => 1,
                'openai_templates' => $openai_templates
            ];
            
            $this->view('templates/sindex', $data);
        }
        
        public function add()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'openai_template_title' => cleanString($_POST['openai_template_title']),
                    'openai_template_slug' => item_slug(cleanString($_POST['openai_template_title'])),
                    'openai_template_icon' => cleanString($_POST['openai_template_icon'], 'ignore_tags'),
                    'openai_template_description' => cleanString($_POST['openai_template_description']),
                    'openai_template_prompt' => cleanString($_POST['openai_template_prompt'], 'ignore_tags')
                ];
                if (empty($data['openai_template_title'])) {
                    $data['input_error'][] = 'please_enter_openai_template_title';
                }
                if (!empty(openai_template_exists($data['openai_template_title']))) {
                    $data['input_error'][] = 'openai_template_title_already_exists';
                }
                if (empty($data['openai_template_description'])) {
                    $data['input_error'][] = 'please_enter_openai_template_description';
                }
                if (empty($data['openai_template_prompt'])) {
                    $data['input_error'][] = 'please_enter_openai_template_prompt';
                }
                if (empty($data['input_error'])) {
                    if ($id = $this->openaiModel->addOpenAiTemplate($data)) {
                        for ($i = 0; $i < count($_POST['openai_template_field_name']); $i++) {
                            $dataf = [
                                'openai_template_id' => $id,
                                'openai_template_field_name' => item_slug(cleanString($_POST['openai_template_field_name'][$i])),
                                'openai_template_field_label' => cleanString($_POST['openai_template_field_name'][$i]),
                                'openai_template_field_placeholder' => cleanString($_POST['openai_template_field_placeholder'][$i]),
                                'openai_template_field_type' => cleanString($_POST['openai_template_field_type'][$i]),
                                'openai_template_field_required' => 1
                            ];
                            $this->openaiModel->addOpenAiTemplateField($dataf);
                        }
                        addActivityLog('template', $id, 'openai_template_added');
                        flash('user_message', 'templates', 'openai_template_added');
                        redirect('templates/show/' . $id);
                    } else {
                        flash('user_message', 'templates', 'adding_openai_template_failed', 'danger');
                        redirect('templates/add');
                    }
                    die();
                }
                $this->view('templates/add', $data);
            }
            $this->view('templates/add');
        }
        
        public function delete_openai_template_field($id = NULL)
        {
            if (!isSuperAdmin()) {
                redirect(404);
                die();
            }
            $openai_template_field = openai_template_field($id);
            if (empty($openai_template_field)) {
                redirect(404);
            }
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                if ($this->openaiModel->deleteOpenAiTemplateField($id)) {
                    addActivityLog('template', $id, 'openai_template_field_deleted');
                    flash('user_message', 'templates', 'openai_template_field_deleted');
                } else {
                    flash('user_message', 'templates', 'openai_template_field_delete_failed', 'danger');
                }
            }
            
            redirect('templates/show/' . $openai_template_field->openai_template_id);
            die();
        }
        
        public function edit($id = NULL)
        {
            if (!isSuperAdmin()) {
                redirect(404);
                die();
            }
            $openai_template = openai_template($id);
            if (empty($openai_template)) {
                redirect(404);
                die();
            }
            if (!$openai_template->is_custom) {
                redirect(404);
                die();
            }
            
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'openai_template_id' => $id,
                    'openai_template_title' => cleanString($_POST['openai_template_title']),
                    'openai_template_slug' => item_slug(cleanString($_POST['openai_template_title'])),
                    'openai_template_icon' => cleanString($_POST['openai_template_icon'], 'ignore_tags'),
                    'openai_template_description' => cleanString($_POST['openai_template_description']),
                    'openai_template_prompt' => cleanString($_POST['openai_template_prompt'], 'ignore_tags')
                ];
                if (empty($data['openai_template_title'])) {
                    $data['input_error'][] = 'please_enter_openai_template_title';
                }
                if (empty($data['openai_template_description'])) {
                    $data['input_error'][] = 'please_enter_openai_template_description';
                }
                if (empty($data['openai_template_prompt'])) {
                    $data['input_error'][] = 'please_enter_openai_template_prompt';
                }
                if (empty($data['input_error'])) {
                    if ($this->openaiModel->updateOpenAiTemplate($data)) {
                        for ($i = 0; $i < count($_POST['openai_template_field_name']); $i++) {
                            $dataf = [
                                'openai_template_field_id' => isset($_POST['openai_template_field_id'][$i]) ? cleanString($_POST['openai_template_field_id'][$i]) : NULL,
                                'openai_template_id' => $id,
                                'openai_template_field_name' => item_slug(cleanString($_POST['openai_template_field_name'][$i])),
                                'openai_template_field_label' => cleanString($_POST['openai_template_field_name'][$i]),
                                'openai_template_field_placeholder' => cleanString($_POST['openai_template_field_placeholder'][$i]),
                                'openai_template_field_type' => cleanString($_POST['openai_template_field_type'][$i]),
                                'openai_template_field_required' => 1
                            ];
                            if (!empty($dataf['openai_template_field_name'])) {
                                if (empty($dataf['openai_template_field_id'])) {
                                    $this->openaiModel->addOpenAiTemplateField($dataf);
                                } else {
                                    $this->openaiModel->updateOpenAiTemplateField($dataf);
                                }
                            }
                        }
                        addActivityLog('template', $id, 'openai_template_updated');
                        flash('user_message', 'templates', 'openai_template_updated');
                    } else {
                        flash('user_message', 'templates', 'updating_openai_template_failed', 'danger');
                    }
                    redirect('templates/show/' . $id);
                    die();
                }
                $this->view('templates/edit', $data);
            }
            $data = [
                'openai_template' => $openai_template
            ];
            $this->view('templates/edit', $data);
        }
        
        public function show($id = NULL)
        {
            $openai_template = openai_template($id);
            if (empty($openai_template)) {
                redirect(404);
                die();
            }
            $data = [
                'openai_template' => $openai_template
            ];
            $this->view('templates/show', $data);
        }
        
        public function delete($id = NULL)
        {
            if (!isSuperAdmin()) {
                redirect(404);
                die();
            }
            $openai_template = openai_template($id);
            if (empty($openai_template)) {
                redirect(404);
                die();
            }
            if (!$openai_template->is_custom) {
                redirect(404);
                die();
            }
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                if ($this->openaiModel->deleteOpenaiTemplate($id)) {
                    addActivityLog('template', $id, 'openai_template_deleted');
                    flash('user_message', 'templates', 'openai_template_deleted');
                    redirect('templates');
                } else {
                    flash('user_message', 'templates', 'openai_template_delete_failed', 'danger');
                    redirect('templates/show/' . $id);
                }
                die();
            } else {
                redirect('templates');
            }
        }
        
        
    }
