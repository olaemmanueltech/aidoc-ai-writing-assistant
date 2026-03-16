<?php
    
    #[AllowDynamicProperties]
    class Images extends Controller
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
                'images' => images(user_id())
            ];
            $this->view('images/index', $data);
        }
        
        public function generate()
        {
            $subscription = has_valid_subscription(user_id());
            
            if (!$subscription) {
                $flash = 'you_do_not_have_an_active_subscription';
            }
            if ($subscription && (int)user(user_id())->user_remaining_images < 1) {
                $flash = 'maximum_number_of_images_in_your_subscription_package_reached';
            }
            if($subscription){
	            $package_maximum_result_length = package($subscription->package_id)->package_maximum_result_length;
	            if (package($subscription->package_id)->package_maximum_result_length > (int)user(user_id())->user_remaining_words) {
	                $package_maximum_result_length = (int)user(user_id())->user_remaining_words;
	            }
			}
            if (isset($flash)) {
                flash('user_message', 'images', $flash, 'danger');
                redirect('images');
                die();
            }
            $data = [
                'subscription' => $subscription
            ];
            $this->view('images/generate', $data);
        }
        
        
        public function generate_image()
        {
			$subscription = has_valid_subscription(user_id());
    		$package = package($subscription->package_id);
            $openai_model_vendor = openai_model_by_id($package->openai_images_model)->openai_model_vendor;
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'model' => cleanString($_POST['model']),
                    'prompt' => cleanString($_POST['prompt']),
                    'width' => (int)cleanString($_POST['width']),
                    'height' => (int)cleanString($_POST['height']),
                    'n' => (int)cleanString($_POST['n']),
                    'format' => cleanString($_POST['format']),
                    'style' => cleanString($_POST['style']),
                    'quality' => cleanString($_POST['quality'])
                ];
                
                if ((($data['width']*$data['height'] ==0) || ($data['width'] % 64 != 0) || ($data['height'] % 64 != 0)) && !in_array($openai_model_vendor, array('gemini', 'gemini_imagen'))) {
                    $data['input_error'] = 'width_or_height_is_not_multiple_of_64';
                }

                if((!in_array($data['model'], stable_diffusion_engines_arrays())) && !in_array($openai_model_vendor, array('gemini', 'gemini_imagen'))){
                    if (!valid_openai_image($data['width'], $data['height'])) {
                        $data['input_error'] = 'width_and_height_must_be_equal_and_can_either_be_256_512_or_1024';
                    }
                }
                
                if (empty($data['input_error'])) {
                    if(in_array($data['model'], stable_diffusion_engines_arrays())){
                        $response = sd_text_to_image($data);
                    }else{
                    	if($openai_model_vendor=='gemini'){
							$response = gemini_image($data);
						}elseif($openai_model_vendor=='gemini_imagen'){
							$response = gemini_imagen($data);
						}elseif($openai_model_vendor=='xai'){
							$response = xai_image($data);
						}else{
							$response = dall_e($data);
						}
                    }
        
                    if ($response['status'] == 'error') {
                        $result = array(
                            "status" => "error",
                            "message" => $response['message']
                        );
                    }else{

                    $dataw = [
                        'user_id' => user_id(),
                        'type' => 'images',
                        'transaction_type' => 'out',
                        'package_id' => NULL,
                        'old' => (int)$response['old_images'],
                        'current' => (int)$response['current_images'],
                        'images_used' => (int)$response['images_used'],
                        'user_package_history_comment' => 'Created: ' . $response['created'],
                        'user_package_history_added_by' => user_id()
                    ];
                    
                    foreach ($response['images'] as $img) {
                        if(in_array($data['model'], stable_diffusion_engines_arrays())){
                    	    $imageData = base64_decode($img['base64']);
                        }else{
                            $imageData = base64_decode($img['b64_json'] ?? $img);
                        }
		            	$image = fileExists(APPROOT . IMAGES_FOLDER, uid(10).'.'.$data['format']);
		            	file_put_contents(APPROOT . IMAGES_FOLDER. $image, $imageData);
		            	list($width, $height) = getimagesize(APPROOT . IMAGES_FOLDER.$image);
                        
                        $datay = [
                            'image' => $image,
                            'image_title' => $data['prompt'],
                            'image_description' => NULL,
                            'image_resolution' => $width.'x'.$height
                        ];
                        $this->imageModel->addImage($datay);
		            }
		            
		            $dataz = [
                        'user_id' => user_id(),
                        'type' => 'images',
                        'transaction_type' => 'out',
                        'package_id' => NULL,
                        'old' => (int)$response['old_images'],
                        'current' => $dataw['current'],
                        'user_package_history_comment' => 'Created: ' . $response['created'],
                        'user_package_history_added_by' => user_id()
                    ];
                    $this->userModel->addUserPackageHistory($dataz);
                    
                    $this->userModel->editUserRemainingImages($dataw);
                    
                    
                    $result = array(
                        "status" => "success",
                        "old_images" => $response['old_images'],
                        "current_images" => $response['current_images'],
                        "images_count" => count($response['images']),
                        "chat_id" => $response['created'],
                        "message" => "image_generated"
                    );
                } 
            }else {
                    $result = array(
                        "status" => "error",
                        "message" => $data['input_error']
                    );
                }
                echo json_encode($result);
            }
        }
        
        public function download($id = NULL)
        {
            $image = image($id);
            if (empty($image)) {
                redirect(404);
            }
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
            	force_download(URLROOT . '/app' . IMAGES_FOLDER.$image->image);
            }
            redirect('images');
            die();
        }
        
        public function show($id = NULL)
        {
            $image = image($id);
            if (empty($image)) {
                redirect(404);
            }
            $data = [
                'image' => $image
            ];
            $this->view('images/show', $data);
        }
        
        public function delete($id = NULL)
        {
            $image = image($id);
            if (empty($image)) {
                redirect(404);
            }
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                if ($this->imageModel->deleteImage($id)) {
                    addActivityLog('image', $id, 'image_deleted');
                    flash('user_message', 'images', 'image_deleted');
                    redirect('images');
                } else {
                    flash('user_message', 'images', 'image_delete_failed', 'danger');
                    redirect('images/show/' . $id);
                }
                die();
            } else {
                redirect('images');
            }
        }
        
        
    }
