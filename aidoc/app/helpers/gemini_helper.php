<?php
    function gemini_text($prompt, $temperature, $n, $tokens)
    {
        $openai_model = openai_model_by_id(package(has_valid_subscription(user_id())->package_id)->openai_model);
        $available_words_prepaid = user(user_id())->user_remaining_words;
        $text = '';
        $finish_reason = '';
        $counter = 1;
        
        if(!empty($openai_model)){
        if($tokens>$openai_model->openai_model_tokens){
			$tokens = $openai_model->openai_model_tokens;
		}
		
		// Initialize cURL
		$ch = curl_init();

		// Replace with your actual API key
		$apiKey = getOption('gemini_api_key');

		// Set the URL and API key
		$url = $openai_model->openai_model_endpoint.'/'.$openai_model->openai_model.':generateContent?key='.$apiKey;

		// Prepare the data
		$post = [
		    'contents' => [
		        [
		            'parts' => [
		                [
		                    'text' => $prompt
		                ]
		            ]
		        ]
		    ]
		];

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
	        if (!isset($response['error'])) {
				// Access the text
				$content = $response['candidates'][0]['content']['parts'][0]['text'];

				// Access totalTokenCount
				$tokens = $response['usageMetadata']['totalTokenCount'];

				// Access finishReason
				$finishReason = $response['candidates'][0]['finishReason'];
			
	            $text .= $content;
	            	            
	            $data['text'] = $text;
	            $data['finish_reason'] = $finishReason;
	            $data['status'] = 'success';
	            $data['old_tokens'] = $available_words_prepaid;
	            $data['current_tokens'] = ($available_words_prepaid === -1) ? $available_words_prepaid : ($available_words_prepaid - $tokens);
	            $data['tokens_used'] = $tokens;
	            $data['chat_id'] = uid();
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

	function gemini_image($input)
    {
        $openai_model = openai_model_by_id(package(has_valid_subscription(user_id())->package_id)->openai_images_model);
        $available_images_prepaid = user(user_id())->user_remaining_images;
        $text = '';
        $finish_reason = '';
        $counter = 1;
        
        if(!empty($openai_model)){
		// API URL and key
		$apiKey = getOption('gemini_api_key');
		$apiUrl = $openai_model->openai_model_endpoint.'/'.$openai_model->openai_model.":generateContent?key=$apiKey";

		// Data payload for the POST request
		$post = [
		    "contents" => [
		        [
		            "parts" => [
		                ["text" => $input['prompt']]
		            ]
		        ]
		    ],
		    "generationConfig" => [
		        "responseModalities" => ["Text", "Image"]
		    ]
		];

		// Initialize cURL session
		$ch = curl_init();

		// Set cURL options
		curl_setopt($ch, CURLOPT_URL, $apiUrl);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($post));
		curl_setopt($ch, CURLOPT_HTTPHEADER, [
		    "Content-Type: application/json"
		]);

		// Execute the cURL request
		$result = curl_exec($ch);
		
		/*{
  "candidates": [
    {
      "content": {
        "parts": [
          {
            "inlineData": {
              "mimeType": "image/png",
              "data": "Long data"
            }
          }
        ],
        "role": "model"
      },
      "finishReason": "STOP",
      "index": 0
    }
  ],
  "usageMetadata": {
    "promptTokenCount": 33,
    "totalTokenCount": 33,
    "promptTokensDetails": [
      {
        "modality": "TEXT",
        "tokenCount": 33
      }
    ]
  },
  "modelVersion": "gemini-2.0-flash-exp-image-generation"
}*/
		
		if ($result) {
			// Decode the JSON string
			$response = json_decode($result, true);
		    if (!isset($response['error'])) {
				// Access the text
				$content = $response['candidates'][0]['content']['parts'][0]['inlineData'];

				// Access totalTokenCount
				$tokens = $response['usageMetadata']['totalTokenCount'];
				$images_used = 1;

				// Access finishReason
				$finishReason = $response['candidates'][0]['finishReason'];
						            	  
            	$data['created'] = now();          
	            $data['images'] = array($content['data']);
	            $data['finish_reason'] = $finishReason;
	            $data['status'] = 'success';
	            $data['old_images'] = $available_images_prepaid;
	            $data['current_images'] = ($available_images_prepaid === -1) ? $available_images_prepaid : ($available_images_prepaid - $images_used);
	            $data['images_used'] = $images_used;
	            $data['chat_id'] = uid();
	            $data['message'] = '';
	        } else {
	            $data['finish_reason'] = NULL;
	            $data['status'] = 'error';
	            $data['old_images'] = $available_images_prepaid;
	            $data['current_images'] = $available_images_prepaid;
	            $data['message'] = isset($response['error']) ? $response['error']['message'] : label('unknown_error');
	        }
		}else{
            $data['finish_reason'] = NULL;
            $data['status'] = 'error';
            $data['old_images'] = $available_images_prepaid;
            $data['current_images'] = $available_images_prepaid;
            $data['message'] = 'unknown_error';
		}
		
        if (curl_errno($ch)) {
            $data['finish_reason'] = NULL;
            $data['status'] = 'error';
            $data['old_images'] = $available_images_prepaid;
            $data['current_images'] = $available_images_prepaid;
            $data['message'] = curl_error($ch);
        }
        
        curl_close($ch);
        }else{
            $data['finish_reason'] = NULL;
            $data['status'] = 'error';
            $data['old_images'] = $available_words_prepaid;
            $data['current_images'] = $available_words_prepaid;
            $data['message'] = 'gemini_model_not_available';
		}
        
        return $data;
	}
	
	function gemini_imagen($input){
        $openai_model = openai_model_by_id(package(has_valid_subscription(user_id())->package_id)->openai_images_model);
        $available_images_prepaid = user(user_id())->user_remaining_images;
        $text = '';
        $finish_reason = '';
        $counter = 1;
        
        if(!empty($openai_model)){
			// API URL and key
			$apiKey = getOption('gemini_api_key');
			$apiUrl = $openai_model->openai_model_endpoint.'/'.$openai_model->openai_model.":predict?key=$apiKey";

			// Data payload for the POST request
			$data = [
			    "instances" => [
			        [
			            "prompt" => $input['prompt']
			        ]
			    ],
			    "parameters" => [
			        "sampleCount" => 1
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
			    "Content-Type: application/json"
			]);

			// Execute the cURL request
			$result = curl_exec($ch);

			if ($result) {
				/*
				{
				  "images": [
				    {
				      "bytes": "BASE64_ENCODED_IMAGE_DATA",
				      "mime_type": "image/jpeg"
				    }
				  ],
				  "metadata": {
				    "generated_images_config": {
				      "number_of_images": 1
				    },
				    "model": "imagen-3.0-generate-002",
				    "prompt": "A dog surfing at the beach",
				    "safety_attributes": [
				      {
				        "blocked": false,
				        "categories": [],
				        "scores": {}
				      }
				    ]
				  }
				}*/
				
				// Decode the JSON string
				$response = json_decode($result, true);
			    if (!isset($response['error'])) {
					// Access the text
					$content = $response['images'][0];

					$images_used = 1;

					// Access finishReason
					$finishReason = null;
							            	  
	            	$data['created'] = now();          
		            $data['images'] = array($content['bytes']);
		            $data['finish_reason'] = $finishReason;
		            $data['status'] = 'success';
		            $data['old_images'] = $available_images_prepaid;
		            $data['current_images'] = ($available_images_prepaid === -1) ? $available_images_prepaid : ($available_images_prepaid - $images_used);
		            $data['images_used'] = $images_used;
		            $data['chat_id'] = uid();
		            $data['message'] = '';
		        } else {
		            $data['finish_reason'] = NULL;
		            $data['status'] = 'error';
		            $data['old_images'] = $available_images_prepaid;
		            $data['current_images'] = $available_images_prepaid;
		            $data['message'] = isset($response['error']) ? $response['error']['message'] : label('unknown_error');
		        }
			}else{
	            $data['finish_reason'] = NULL;
	            $data['status'] = 'error';
	            $data['old_images'] = $available_images_prepaid;
	            $data['current_images'] = $available_images_prepaid;
	            $data['message'] = 'unknown_error';
			}
			
	        if (curl_errno($ch)) {
	            $data['finish_reason'] = NULL;
	            $data['status'] = 'error';
	            $data['old_images'] = $available_images_prepaid;
	            $data['current_images'] = $available_images_prepaid;
	            $data['message'] = curl_error($ch);
	        }
	        
	        curl_close($ch);
        }else{
            $data['finish_reason'] = NULL;
            $data['status'] = 'error';
            $data['old_images'] = $available_words_prepaid;
            $data['current_images'] = $available_words_prepaid;
            $data['message'] = 'gemini_model_not_available';
		}
        
        return $data;
	}
	