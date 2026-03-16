<?php
    function openai_model()
    {
        return new Openai;
    }
    
    function openai_templates($is_custom=NULL)
    {
        $model = openai_model();
        if(isset($is_custom)){
	        $results = $model->getOpenAiTemplates($is_custom);
		}else{
			$results = $model->getOpenAiTemplates();
		}
        return $results;
    }
    
    function selected_openai_templates($ids)
    {
        $model = openai_model();
        $results = $model->getSelectedOpenAiTemplates($ids);
        return $results;
    }
    
    function openai_template($openai_template_id)
    {
        $model = openai_model();
        $row = $model->getOpenAiTemplateById($openai_template_id);
        return $row;
    }
    
    function openai_template_by_slug($openai_template_slug)
    {
        $model = openai_model();
        $row = $model->getOpenAiTemplateBySlug($openai_template_slug);
        return $row;
    }
    
    function openai_template_exists($openai_template)
    {
        $model = openai_model();
        $row = $model->getOpenAiTemplateByTitle($openai_template);
        if (!empty($row) > 0) {
            return true;
        } else {
            return false;
        }
    }
    
    function openai_template_fields($openai_template_id)
    {
        $model = openai_model();
        $results = $model->getOpenAiTemplateFields($openai_template_id);
        return $results;
    }
    
    function openai_tones()
    {
        $model = openai_model();
        $results = $model->getOpenAiTones();
        return $results;
    }
    
    function openai_models()
    {
        $model = openai_model();
        $results = $model->getOpenAiModels();
        return $results;
    }
    
    function openai_model_by_id($openai_model)
    {
        $model = openai_model();
        $row = $model->getOpenAiModel($openai_model);
        return $row;
    }
    
    function openai_template_field($openai_template_field_id)
    {
        $model = openai_model();
        $row = $model->getOpenAiTemplateFieldById($openai_template_field_id);
        return $row;
    }
    
    function generate_prompt($openai_template_slug)
    {
        $openai_template = openai_template_by_slug($openai_template_slug);
        foreach (openai_template_fields($openai_template->openai_template_id) as $field) {
            $template_target_fields[] = $field->openai_template_field_name;
            $template_fields[] = '{' . $field->openai_template_field_name . '}';
        }
        for ($i = 0; $i < count($template_target_fields); $i++) {
            $template_values[] = $_POST[$template_target_fields[$i]];
        }
        $template = $openai_template->openai_template_prompt;
        if (getOption('htmlentities_decode_enabled') == 0) {
            $template = strip_tags($openai_template->openai_template_prompt);
        }
        
        $language_field = array('{language}');
        $language_value = array($_POST['language']);
        
        return str_replace(array_merge($language_field, $template_fields), array_merge($language_value, $template_values), $template);
    }
    
    function open_ai($prompt, $temperature, $n, $tokens)
    {
        $openai_model = openai_model_by_id(package(has_valid_subscription(user_id())->package_id)->openai_model);
        $available_words_prepaid = user(user_id())->user_remaining_words;
        $text = '';
        $counter = 1;
        $ch = curl_init();
        $post = array(
            'model' => $openai_model->openai_model,
            'messages' =>
                array(
                    0 =>
                        array(
                            'role' => 'user',
                            'content' => $prompt
                        ),
                ),
            'temperature' => $temperature,
            'max_tokens' => $tokens,
            'n' => $n
        );
        curl_setopt($ch, CURLOPT_URL, 'https://api.openai.com/'.$openai_model->openai_model_endpoint);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($post));
        
        $headers = array(
            "Content-Type: application/json",
            "Authorization: Bearer " . getOption('openai_api_key'),
        );
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        
        $result = curl_exec($ch);
        
        $response = json_decode($result, true);
        
        if (isset($response) && !isset($response['error'])) {
            if (count($response['choices']) > 1) {
                foreach ($response['choices'] as $value) {
                    $text .= $counter . '. ' . trim($value['message']['content']) . "\r\n\r\n\r\n";
                    $finish_reason = $value['finish_reason'];
                    $counter++;
                }
            } else {
                $text .= $response['choices'][0]['message']['content'];
                $finish_reason = $response['choices'][0]['finish_reason'];
            }
            $tokens = $response['usage']['completion_tokens'];
            
            $data['text'] = trim($text);
            $data['status'] = 'success';
            $data['old_tokens'] = $available_words_prepaid;
            $data['current_tokens'] = $available_words_prepaid - $tokens;
            $data['tokens_used'] = $tokens;
            $data['chat_id'] = $response['id'];
            $data['message'] = '';
        } else {
            $data['status'] = 'error';
            $data['old_tokens'] = $available_words_prepaid;
            $data['current_tokens'] = $available_words_prepaid;
            $data['message'] = isset($response['error']) ? $response['error']['type'].' - '.$response['error']['message'] : 'unknown_error';
        }
        return $data;
         
        if (curl_errno($ch)) {
            echo 'Error:' . curl_error($ch);
        }
        curl_close($ch);
        
    }
    
    function dall_e($data)
    {
    	$package = package(has_valid_subscription(user_id())->package_id);
        $available_images_prepaid = user(user_id())->user_remaining_images;
        
        $ch = curl_init();
        
        $post = array(
            'model' => !empty($data['model']) ? $data['model'] : $package->openai_images_model,
            'prompt' => $data['prompt'],
            'size' => $data['width'] . 'x' . $data['height'],
            'n' => $data['n'],
            'response_format' => 'b64_json'
        );
        if(!empty($data['style'])){
			$post['style'] = $data['style'];
		}
        if(!empty($data['quality'])){
			$post['quality'] = $data['quality'];
		}
		
		curl_setopt($ch, CURLOPT_URL, 'https://api.openai.com/v1/images/generations');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($post));
        
        $headers = array(
            "Content-Type: application/json",
            "Authorization: Bearer " . getOption('openai_api_key'),
        );
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        
        $result = curl_exec($ch);
        
        $response = json_decode($result, true);
        
        if (!isset($response['error'])) {
            
            $images_used = count($response['data']);
            
            $data['created'] = $response['created'];
            $data['images'] = $response['data'];
            $data['status'] = 'success';
            $data['old_images'] = $available_images_prepaid;
            $data['current_images'] = $available_images_prepaid - $images_used;
            $data['images_used'] = $images_used;
            $data['message'] = '';
        } else {
            $data['status'] = 'error';
            $data['old_images'] = $available_images_prepaid;
            $data['current_images'] = $available_images_prepaid;
            $data['message'] = $response['error']['type'].' - '.$response['error']['message'];
        }
        return $data;
         
        if (curl_errno($ch)) {
            echo 'Error:' . curl_error($ch);
        }
        curl_close($ch);
        
    }
    
    function valid_openai_image($width, $height)
    {
        $accepted_px = array('256', '512', '1024');
        if ($width != $height) {
            $out = false;
        } elseif (($width == $height) && (in_array($width, $accepted_px)) && (in_array($height, $accepted_px))) {
            $out = true;
        } else {
            $out = false;
        }
        return $out;
    }