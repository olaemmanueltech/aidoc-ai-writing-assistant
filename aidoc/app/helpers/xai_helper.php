<?php
    function xai_text($prompt)
    {
        $openai_model = openai_model_by_id(package(has_valid_subscription(user_id())->package_id)->openai_model);
        $available_words_prepaid = user(user_id())->user_remaining_words;
        $text = '';
        $finish_reason = '';
        $counter = 1;
        
        if(!empty($openai_model)){		
		// Initialize cURL
		$ch = curl_init();

		// Replace with your actual API key
		$apiKey = getOption('xai_api_key');

		// Set the URL and API key
		$url = $openai_model->openai_model_endpoint.'/v1/chat/completions';

		// Prepare the data
		$post = array(
            'model' => $openai_model->openai_model,
            'messages' =>
                array(
                    0 =>
                        array(
                            'role' => 'system',
                            'content' => "You're an assistant"
                        ),
                        array(
                            'role' => 'user',
                            'content' => $prompt
                        )
                )
        );
        
		// Convert data to JSON
		$jsonData = json_encode($post);

		// Set cURL options
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, [
		    'Content-Type: application/json',
		]);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);

		// Execute cURL request
		$result = curl_exec($ch);
		if ($result) {
			// Decode the JSON string
			$response = json_decode($result, true);
	        if (isset($response['id'])) {
	        	$tokens = $response['usage']['total_tokens'];
	        	
                $text .= $response['choices'][0]['message']['content'];
                $finish_reason = $response['choices'][0]['finish_reason'];
				            	            
	            $data['text'] = $text;
	            $data['finish_reason'] = $finishReason;
	            $data['status'] = 'success';
	            $data['old_tokens'] = $available_words_prepaid;
	            $data['current_tokens'] = ($available_words_prepaid === -1) ? $available_words_prepaid : ($available_words_prepaid - $tokens);
	            $data['tokens_used'] = $tokens;
	            $data['chat_id'] = $response['id'];
	            $data['message'] = '';
	        } else {
	            $data['finish_reason'] = NULL;
	            $data['status'] = 'error';
	            $data['old_tokens'] = $available_words_prepaid;
	            $data['current_tokens'] = $available_words_prepaid;
	            $data['message'] = isset($response['error']) ? $response['error']['message'] : label('unknown_error');
	        }
		}else{
            $data['finish_reason'] = NULL;
            $data['status'] = 'error';
            $data['old_tokens'] = $available_words_prepaid;
            $data['current_tokens'] = $available_words_prepaid;
            $data['message'] = 'unknown_error';
		}
		
        if (curl_errno($ch)) {
            $data['finish_reason'] = NULL;
            $data['status'] = 'error';
            $data['old_tokens'] = $available_words_prepaid;
            $data['current_tokens'] = $available_words_prepaid;
            $data['message'] = curl_error($ch);
        }
        
        curl_close($ch);
        }else{
            $data['finish_reason'] = NULL;
            $data['status'] = 'error';
            $data['old_tokens'] = $available_words_prepaid;
            $data['current_tokens'] = $available_words_prepaid;
            $data['message'] = 'gemini_model_not_available';
		}
        
        return $data;
	}
	
	function xai_image($input)
    {
        $openai_model = openai_model_by_id(package(has_valid_subscription(user_id())->package_id)->openai_images_model);
        $available_images_prepaid = user(user_id())->user_remaining_images;
        $text = '';
        $finish_reason = '';
        $counter = 1;
        
        if(!empty($openai_model)){
		// API URL and key
		$apiKey = getOption('xai_api_key');
		$url = $openai_model->openai_model_endpoint;

		// Data to be sent in the request
		$data = [
		    'model' => !empty($input['model']) ? $input['model'] : $openai_model->openai_model,
		    'prompt' => $input['prompt'],
		    'n' => $input['n'],
            'response_format' => 'b64_json'
		];
		
		// Initialize cURL session
		$ch = curl_init($url);

		// Set the cURL options
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, [
		    'Accept: application/json',
		    'Authorization: Bearer ' . $apiKey,
		    'Content-Type: application/json',
		]);
		curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

		// Execute the cURL request and get the response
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
            $data['message'] = $response['code'].' - '.$response['error'];
        }
        return $data;
         
        if (curl_errno($ch)) {
            echo 'Error:' . curl_error($ch);
        }
        curl_close($ch);
        }else{
            $data['status'] = 'error';
            $data['old_images'] = $available_images_prepaid;
            $data['current_images'] = $available_images_prepaid;
            $data['message'] = '   model_not_available';
		}
        
        return $data;
	}
	