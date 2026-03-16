<?php
    function deepseek_text($prompt, $temperature, $n, $tokens)
    {
        $openai_model = openai_model_by_id(package(has_valid_subscription(user_id())->package_id)->openai_model);
        $available_words_prepaid = user(user_id())->user_remaining_words;
        $text = '';
        $counter = 1;
        
        if(!empty($openai_model)){
        if($tokens>$openai_model->openai_model_tokens){
			$tokens = $openai_model->openai_model_tokens;
		}
		
        $ch = curl_init();
        $post = [
		    "messages" => [
		        [
		            "content" => "You are a helpful assistant",
		            "role" => "system"
		        ],
		        [
		            "content" => $prompt,
		            "role" => "user"
		        ]
		    ],
		    "model" => $openai_model->openai_model,
		    "frequency_penalty" => 0,
		    "max_tokens" => $tokens,
		    "presence_penalty" => 0,
		    "response_format" => [
		        "type" => "text"
		    ],
		    "stop" => null,
		    "stream" => false,
		    "stream_options" => null,
		    "temperature" => $temperature,
		    "top_p" => 1,
		    "tools" => null,
		    "tool_choice" => "none",
		    "logprobs" => false,
		    "top_logprobs" => null
		];
        
        curl_setopt($ch, CURLOPT_URL, $openai_model->openai_model_endpoint);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($post));
        
        $headers = array(
            "Content-Type: application/json",
            "Authorization: Bearer " . getOption('deepseek_api_key'),
        );
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        
        $result = curl_exec($ch);
        
        if ($result) {
			// Decode the JSON string
			$response = json_decode($result, true);
	        if (isset($response) && isset($response['id'])) {
            
	            $text .= $response['choices'][0]['message']['content'];
	            $finish_reason = $response['choices'][0]['finish_reason'];
	            
	            $tokens = $response['usage']['total_tokens'];
	            
	            $data['text'] = trim($text);
	            $data['status'] = 'success';
	            $data['old_tokens'] = $available_words_prepaid;
	            $data['current_tokens'] = $available_words_prepaid - $tokens;
	            $data['tokens_used'] = $tokens;
	            $data['chat_id'] = $response['id'];
	            $data['message'] = '';
	        } else {
	        	if(isset($response['status']) && $response['status']=='error'){
	            	$data['finish_reason'] = NULL;
		            $data['status'] = 'error';
		            $data['old_tokens'] = $available_words_prepaid;
		            $data['current_tokens'] = $available_words_prepaid;
		            $data['message'] = $response['message'];
				}else{
	            	$data['finish_reason'] = NULL;
		            $data['status'] = 'error';
		            $data['old_tokens'] = $available_words_prepaid;
		            $data['current_tokens'] = $available_words_prepaid;
		            $data['message'] = isset($response['error']) ? $response['error']['type'].' - '.$response['error']['message'] : 'unknown_error';
				}
	        }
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