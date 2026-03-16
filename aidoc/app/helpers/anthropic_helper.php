<?php
    function anthropic_text($prompt, $temperature, $n, $tokens)
    {
        $openai_model = openai_model_by_id(package(has_valid_subscription(user_id())->package_id)->openai_model);
        $available_words_prepaid = user(user_id())->user_remaining_words;
        $text = '';
        $finish_reason = '';
        $counter = 1;
        
        if(!empty($openai_model)){
		// API URL and key
		$apiUrl = $openai_model->openai_model_endpoint."/v1/messages";
		$apiKey = getOption('anthropic_api_key');
		$apiVersion = getOption('anthropic_version');

		// Data payload for the POST request
		$data = [
		    "model" => $openai_model->openai_model,
		    "max_tokens" => $tokens,
		    "messages" => [
		        ["role" => "user", "content" => $prompt]
		    ]
		];

		// Initialize cURL session
		$ch = curl_init();

		// Set cURL options
		curl_setopt($ch, CURLOPT_URL, $apiUrl);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
		curl_setopt($ch, CURLOPT_HTTPHEADER, [
		    "x-api-key: $apiKey",
		    "anthropic-version: $apiVersion",
		    "Content-Type: application/json"
		]);

		// Execute the cURL request
		$result = curl_exec($ch);

		if ($result) {			
			// Decode the JSON string
			$response = json_decode($result, true);
	        if (isset($response['id'])) {
	        	$tokens = $response['usage']['input_tokens'] + $response['usage']['output_tokens'];
	        	
                $text .= $response['content'][0]['text'];
                $finish_reason = $response['stop_reason'];
				            	            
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
            $data['message'] = 'anthropic_model_not_available';
		}
        
        return $data;
	}
	