<?php
    function sd_text_to_image($data)
    {
        $available_images_prepaid = user(user_id())->user_remaining_images;
        
        $ch = curl_init();
        
        $post = array(
            'text_prompts' => array(array('text' => $data['prompt'], 'weight' => 1)),
            'height' => (int)$data['height'],
            'width' => (int)$data['width'],
            'samples' => (int)$data['n']
        );
        
        curl_setopt($ch, CURLOPT_URL, "https://api.stability.ai/v1/generation/" . $data['model'] . "/text-to-image");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($post));
        
        $headers = array(
            "Content-Type: application/json",
            "Authorization: Bearer " . getOption('stable_diffusion_api_key'),
        );
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        
        $result = curl_exec($ch);
        
        $response = json_decode($result, true);
        
        if (isset($response['artifacts'])) {
            
            $images_used = $data['n'];
            
            $data['model'] = 'stable_diffusion';
            $data['created'] = time();
            $data['images'] = $response['artifacts'];
            $data['status'] = 'success';
            $data['old_images'] = $available_images_prepaid;
            $data['current_images'] = $available_images_prepaid - $images_used;
            $data['images_used'] = $images_used;
            $data['message'] = '';
        } else {
            $data['status'] = 'error';
            $data['old_images'] = $available_images_prepaid;
            $data['current_images'] = $available_images_prepaid;
            $data['message'] = isset($response['name']) ? $response['name'] . ' - ' . $response['message'] : 'unknown_error';
        }
        return $data;
        
        if (curl_errno($ch)) {
            echo 'Error:' . curl_error($ch);
        }
        curl_close($ch);
        
    }
    