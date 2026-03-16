<?php
    
    #[AllowDynamicProperties]
    class Documents extends Controller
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
            $data = [
                'documents' => documents(user_id())
            ];
            $this->view('documents/index', $data);
        }
        
        public function generate($template_slug = NULL)
        {
            $openai_template = openai_template_by_slug($template_slug);
            if (empty($openai_template)) {
                redirect('templates');
                die();
            }
            
            $subscription = has_valid_subscription(user_id());
            
            if (!$subscription) {
                $flash = 'you_do_not_have_an_active_subscription';
            }
            if ($subscription && (int)user(user_id())->user_remaining_words < 1) {
                $flash = 'maximum_number_of_words_in_your_subscription_package_reached';
            }
            if ($subscription && !in_array($openai_template->openai_template_id, package_templates_ids($subscription->package_id))) {
                $flash = 'selected_template_not_available_in_your_current_subscription_package';
            }
            if (isset($flash)) {
                flash('user_message', 'documents', $flash, 'danger');
                redirect('documents');
                die();
            }
            if (!$subscription) {
                flash('user_message', 'documents', $flash, 'danger');
                redirect('documents');
                die();
            }
            $package_maximum_result_length = package($subscription->package_id)->package_maximum_result_length;
            if (package($subscription->package_id)->package_maximum_result_length > (int)user(user_id())->user_remaining_words) {
                $package_maximum_result_length = (int)user(user_id())->user_remaining_words;
            }
            $data = [
                'openai_template' => $openai_template,
                'subscription' => $subscription,
                'package_maximum_result_length' => $package_maximum_result_length
            ];
            $this->view('documents/generate', $data);
        }
        
        
        public function generate_text()
        {
        	
        	$subscription = has_valid_subscription(user_id());
        	$package = package($subscription->package_id);
        	
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'openai_template_slug' => cleanString($_POST['openai_template_slug']),
                    'language' => cleanString($_POST['language']),
                    'temperature' => cleanString($_POST['temperature']),
                    'n' => cleanString($_POST['n']),
                    'words' => cleanString($_POST['words']),
                    'tone' => cleanString($_POST['tone'])
                ];
                
                $prompt = generate_prompt($data['openai_template_slug']);
                $openai_model_vendor = openai_model_by_id($package->openai_model)->openai_model_vendor;
                if($openai_model_vendor == 'openai'){
					$response = open_ai($prompt, (int)$data['temperature'], (int)$data['n'], (int)$data['words']);
				}elseif($openai_model_vendor == 'deepseek'){
					$response = deepseek_text($prompt, (int)$data['temperature'], (int)$data['n'], (int)$data['words']);
				}elseif($openai_model_vendor == 'gemini'){
					$response = gemini_text($prompt, (int)$data['temperature'], (int)$data['n'], (int)$data['words']);
				}elseif($openai_model_vendor == 'xai'){
					$response = xai_text($prompt);
				}elseif($openai_model_vendor == 'anthropic'){
					$response = anthropic_text($prompt, (int)$data['temperature'], (int)$data['n'], (int)$data['words']);
				}
    
                if ($response['status'] == 'error') {
                    $data['input_error'] = $response['message'];
                }
                
                if (empty($data['input_error'])) {
                    
                    $dataw = [
                        'user_id' => user_id(),
                        'user_remaining_words' => (int)$response['current_tokens'],
                        'user_remaining_images' => (int)user(user_id())->user_remaining_images
                    ];
                    
                    $dataz = [
                        'user_id' => user_id(),
                        'type' => 'words',
                        'transaction_type' => 'out',
                        'package_id' => NULL,
                        'openai_template_id' => openai_template_by_slug($data['openai_template_slug'])->openai_template_id,
                        'old' => (int)$response['old_tokens'],
                        'current' => $dataw['user_remaining_words'],
                        'user_package_history_comment' => 'Chat ID: ' . $response['chat_id'],
                        'user_package_history_added_by' => user_id()
                    ];
                    $this->userModel->addUserPackageHistory($dataz);
                    $this->userModel->editUserRemaining($dataw);
                    $result = array(
                        "status" => "success",
                        "text" => nl2br($response['text']),
                        "old_tokens" => $response['old_tokens'],
                        "current_tokens" => $response['current_tokens'],
                        "words_count" => str_word_count($response['text']),
                        "characters_count" => strlen($response['text']),
                        "chat_id" => $response['chat_id'],
                        "message" => "text_generated"
                    );
                } else {
                    $result = array(
                        "status" => "error",
                        "message" => $data['input_error']
                    );
                }
                echo json_encode($result);
            }
        }
        
        public function send_email()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'to' => user(user_id())->email,
                    'email_subject' => time(),
                    'message' => cleanString($_POST['message'], 'ignore_tags')
                ];
                
                $response = sendCustomEmail($data['to'], $data['email_subject'], $data['message']);
                
                if (empty($data['input_error']) && $response) {
                    $result = array(
                        "status" => "success",
                        "message" => "email_sent"
                    );
                } else {
                    $result = array(
                        "status" => "error",
                        "message" => $data['input_error']
                    );
                }
                echo json_encode($result);
            }
        }
        
        public function save()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'document_language' => cleanString($_POST['document_language']),
                    'document_subject' => cleanString($_POST['document_subject']),
                    'document_description' => cleanString($_POST['document_description'], 'ignore_tags')
                ];
                if (empty($data['document_language'])) {
                    $data['input_error'] = 'please_enter_document_language';
                }
                if (empty($data['document_subject'])) {
                    $data['input_error'] = 'please_enter_document_subject';
                }
                if (empty($data['document_description'])) {
                    $data['input_error'] = 'please_generate_document';
                }
                if (document_exists($data['document_subject'], user_id())) {
                    $data['input_error'] = 'document_with_similar_subject_already_exists';
                }
                
                if (empty($data['input_error']) && $this->documentModel->addDocument($data)) {
                    $result = array(
                        "status" => "success",
                        "message" => "document_saved"
                    );
                } else {
                    $result = array(
                        "status" => "error",
                        "message" => $data['input_error']
                    );
                }
                echo json_encode($result);
            }
        }
        
        public function edit($id = NULL)
        {
            $document = document($id);
            if (empty($document)) {
                redirect(404);
            }
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'document_id' => $id,
                    'document_subject' => cleanString($_POST['document_subject']),
                    'document_description' => cleanString($_POST['document_description'], 'ignore_tags'),
                    'document' => $document
                ];
                if (empty($data['document_subject'])) {
                    $data['input_error'][] = 'please_enter_document_subject';
                }
                if (empty($data['document_description'])) {
                    $data['input_error'][] = 'please_enter_document_description';
                }
                if (empty($data['input_error'])) {
                    if ($this->documentModel->updateDocument($data)) {
                        addActivityLog('expense_category', $id, 'document_updated');
                        flash('user_message', 'documents', 'document_updated');
                    } else {
                        flash('user_message', 'documents', 'updating_document_failed', 'danger');
                    }
                    redirect('documents/show/' . $id);
                    die();
                }
                $this->view('documents/edit', $data);
            }
            $data = [
                'document' => $document
            ];
            $this->view('documents/edit', $data);
        }
        
        public function show($id = NULL)
        {
            $document = document($id);
            if (empty($document)) {
                redirect(404);
            }
            $data = [
                'document' => $document
            ];
            $this->view('documents/show', $data);
        }
        
        public function delete($id = NULL)
        {
            $document = document($id);
            if (empty($document)) {
                redirect(404);
            }
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                if ($this->documentModel->deleteDocument($id)) {
                    addActivityLog('document', $id, 'document_deleted');
                    flash('user_message', 'documents', 'document_deleted');
                    redirect('documents');
                } else {
                    flash('user_message', 'documents', 'document_delete_failed', 'danger');
                    redirect('documents/show/' . $id);
                }
                die();
            } else {
                redirect('documents');
            }
        }
        
        
    }
