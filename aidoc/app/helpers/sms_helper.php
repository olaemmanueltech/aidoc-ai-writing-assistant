<?php
    function setting_model()
    {
        return new Setting;
    }
    
    function sms_gateways($is_custom = NULL)
    {
        $model = setting_model();
        if (isset($is_custom)) {
            $results = $model->getSmsGateways($is_custom);
        } else {
            $results = $model->getSmsGateways();
        }
        return $results;
    }
    
    function custom_sms_gateways_array()
    {
        $gateways = [];
        foreach (sms_gateways(1) as $sms_gateway) {
            $gateways[] = $sms_gateway->sms_gateway_slug;
        }
        return $gateways;
    }
    
    function sms_gateway($sms_template_id)
    {
        $model = setting_model();
        $row = $model->getSmsGatewayById($sms_template_id);
        return $row;
    }
    
    function sms_gateways_names()
    {
        $model = setting_model();
        $results = $model->getSmsGateways();
        foreach ($results as $result) {
            $final[] = strtolower($result->sms_gateway_name) . '_live_enabled';
        }
        return $final;
    }
    
    function subscribed_sms_gateways($subscriber_id)
    {
        $plan_ids = array();
        $no_of_smss = array();
        foreach (user_subscriptions($subscriber_id, 'sms') as $subscription) {
            $plan_ids[] = $subscription->plan_id;
            $no_of_smss[] = $subscription->subscription_items;
        }
        $min = array();
        foreach ($no_of_smss as $gateway) {
            $min[] = json_decode($gateway, TRUE);
        }
        $mm = array();
        foreach ($min as $m) {
            $mm[] = $m['sms_gateway_id'];
        }
        return $mm;
        
    }
    
    function isSmsTemplateEnabled($sms_template_id)
    {
        $model = setting_model();
        $row = $model->getEmailTemplateById($sms_template_id);
        if ($row->sms_template_status == 1) {
            return true;
        } else {
            return false;
        }
    }
    
    function smsTemplate($sms_template_id)
    {
        $model = setting_model();
        $row = $model->getEmailTemplateById($sms_template_id);
        return $row->sms_message;
    }
    
    function getSmsTemplate($sms_template_id)
    {
        $model = setting_model();
        $row = $model->getEmailTemplateById($sms_template_id);
        return $row;
    }
    
    function disable_other_sms_gateways($ignore)
    {
        foreach (sms_gateways() as $gateway) {
            if ($gateway != $ignore) {
                $data = [
                    'option_name' => $gateway,
                    'option_value' => 0,
                    'option_autoload' => 0
                ];
                $update_option = $this->settingModel->updateOptions($data);
                $update_autoload = $this->settingModel->updateOptionsAutoload($data);
            }
        }
        if ($update_autoload) {
            return true;
        } else {
            return false;
        }
    }
    
    function getActiveSmsGateway()
    {
        if (getOption('clickatell_live_enabled') == 1) {
            return 'clickatell';
        } elseif (getOption('movesms_live_enabled') == 1) {
            return 'movesms';
        } elseif (getOption('msg91_live_enabled') == 1) {
            return 'msg91';
        } elseif (getOption('bulksms_live_enabled') == 1) {
            return 'bulksms';
        } elseif (getOption('plivo_live_enabled') == 1) {
            return 'plivo';
        } elseif (getOption('smscluster_live_enabled') == 1) {
            return 'smscluster';
        } elseif (getOption('celcom_live_enabled') == 1) {
            return 'celcom';
        } elseif (getOption('smsgatewayhub_live_enabled') == 1) {
            return 'smsgatewayhub';
        } elseif (getOption('easysendsms_live_enabled') == 1) {
            return 'easysendsms';
        } elseif (getOption('twilio_live_enabled') == 1) {
            return 'twilio';
        } elseif (getOption('infobip_live_enabled') == 1) {
            return 'infobip';
        }
    }
    
    function sendSms($sms_template_type, $phone)
    {
        $template = email_template_by_type($sms_template_type);
        if (isSmsTemplateEnabled($template->email_template_id)) {
            $gt = getActiveSmsGateway();
// Send sms
            if ($gt($phone, $sms->sms_message)) {
                return true;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
    
    function sendMarketingSms($gt, $phone, $sms, $custom = NULL)
    {
// Send sms
        if ((is_numeric(subscription_balance_broken(company_id(), 'no_of_sms', 'sms')) && subscription_balance_broken(company_id(), 'no_of_sms', 'sms') >= 1) || subscription_balance_broken(company_id(), 'no_of_sms', 'sms') == 'unlimited') {
            if (isset($custom)) {
                $use = 'use_custom_gateway_' . custom_gateway($custom)->custom_gateway_method;
                if ($use($custom, $phone, $sms)) {
                    return true;
                } else {
                    return false;
                }
            } else {
                if ($gt($phone, $sms)) {
                    return true;
                } else {
                    return false;
                }
            }
        } else {
            return false;
        }
        
    }
    
    function movesms($number, $message)
    {
        $model = setting_model();
        $movesms_live_enabled = $model->getOptions('movesms_live_enabled');
        $movesms_settings = $model->getMovesmsSettings($movesms_live_enabled->option_value);
        $url = "https://www.sms.movesms.co.ke/API/";
        
        $postData = array(
            'action' => 'compose',
            'username' => $movesms_settings->movesms_username,
            'api_key' => $movesms_settings->movesms_api_key,
            'sender' => $movesms_settings->movesms_sender_id,
            'to' => $number,
            'message' => $message,
            'msgtype' => 5,
            'dlr' => 0,
        );
        
        $ch = curl_init();
        curl_setopt_array($ch, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $postData
        ));
        
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
        
        $output = curl_exec($ch);
        
        if (curl_errno($ch)) {
            $output = curl_error($ch);
            addActivityLog($number, 1, 'sending_sms_via_movesms_failed');
            return false;
        } else {
            addActivityLog($number, 1, 'sms_send_via_movesms');
            return true;
        }
        
        curl_close($ch);
        
    }
    
    function clickatell($number, $message)
    {
        $model = setting_model();
        $clickatell_live_enabled = $model->getOptions('clickatell_live_enabled');
        $clickatell_settings = $model->getClickatellSettings($clickatell_live_enabled->option_value);
        
        $url = 'https://platform.clickatell.com/messages/http/send?' . http_build_query([
                'apiKey' => $clickatell_settings->clickatell_api_key,
                'to' => $number,
                'content' => $message,
            ]);
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'X-Version: 1',
            'Content-Type: application/json',
            'Accept: application/json',
        ]);
        
        $result = curl_exec($ch);
        
        $error = false;
        
        if (!$result) {
            $error = curl_error($ch);
        } elseif ($result) {
            $result = json_decode($result);
            
            if (isset($result->messages[0]->accepted) && $result->messages[0]->accepted == true) {
                addActivityLog($number, 1, 'sms_send_via_clickatell');
                return true;
            } else {
                addActivityLog($number, 1, 'sending_sms_via_clickatell_failed');
                return false;
            }
        }
        if ($error !== false && $error !== null) {
            addActivityLog($number, 1, 'sending_sms_via_clickatell_failed');
            return false;
        }
    }
    
    require_once APPROOT . '/third_party/twilio/vendor/autoload.php';
    
    use Twilio\Rest\Client;
    
    function twilio($number, $message)
    {
        $model = setting_model();
        $twilio_live_enabled = $model->getOptions('twilio_live_enabled');
        $twilio_settings = $model->getTwilioSettings($twilio_live_enabled->option_value);
        
        $twilio = new Client($twilio_settings->twilio_account_sid, $twilio_settings->twilio_auth_token);
        
        $result = $twilio->messages->create($number, // to
            [
                "body" => $message,
                "from" => $twilio_settings->twilio_phone_number
            ]
        );
        if (!$result) {
            $error = curl_error($ch);
        } elseif ($result) {
            $result = json_decode($result);
            
            if (isset($result->messages[0]->accepted) && $result->messages[0]->accepted == true) {
                addActivityLog($number, 1, 'sms_send_via_twilio');
                return true;
            } else {
                addActivityLog($number, 1, 'sending_sms_via_twilio_failed');
                return false;
            }
        }
        if ($error !== false && $error !== null) {
            addActivityLog($number, 1, 'sending_sms_via_twilio_failed');
            return false;
        }
    }
    
    require_once APPROOT . '/third_party/infobip/vendor/autoload.php';
    
    use GuzzleHttp\Client as Infobip_Client;
    use Infobip\Api\SendSmsApi;
    use Infobip\Configuration;
    use Infobip\Model\SmsAdvancedTextualRequest;
    use Infobip\Model\SmsDestination;
    use Infobip\Model\SmsTextualMessage;
    
    function infobip($number, $message)
    {
        $model = setting_model();
        $infobip_live_enabled = $model->getOptions('infobip_live_enabled');
        $infobip_settings = $model->getInfobipSettings($infobip_live_enabled->option_value);
        
        $configuration = (new Configuration())
            ->setHost($infobip_settings->infobip_url)
            ->setApiKeyPrefix('Authorization', 'App')
            ->setApiKey('Authorization', $infobip_settings->infobip_api_key);
        
        $client = new Infobip_Client();
        
        $sendSmsApi = new SendSMSApi($client, $configuration);
        $destination = (new SmsDestination())->setTo($number);
        $send_message = (new SmsTextualMessage())
            ->setFrom($infobip_settings->infobip_sender_id)
            ->setText($message)
            ->setDestinations([$destination]);
        
        $request = (new SmsAdvancedTextualRequest())->setMessages([$send_message]);
        $result = $sendSmsApi->sendSmsMessage($request);
        if (!$result) {
            $error = curl_error($ch);
        } elseif ($result) {
            $result = json_decode($result);
            
            if (isset($result->messages[0]->accepted) && $result->messages[0]->accepted == true) {
                addActivityLog($number, 1, 'sms_send_via_infobip');
                return true;
            } else {
                addActivityLog($number, 1, 'sending_sms_via_infobip_failed');
                return false;
            }
        }
        if ($error !== false && $error !== null) {
            addActivityLog($number, 1, 'sending_sms_via_infobip_failed');
            return false;
        }
    }
    
    function msg91($number, $message)
    {
        $model = setting_model();
        $msg91_live_enabled = $model->getOptions('msg91_live_enabled');
        $msg91_settings = $model->getMsg91Settings($msg91_live_enabled->option_value);
        $msg91_auth_key = $msg91_settings->msg91_auth_key;
        $curl = curl_init();
        $fields = [];
        $fields['sender'] = empty($msg91_settings->msg91_sender_id) ? company(1)->company_name : $msg91_settings->msg91_sender_id;
        $fields['route'] = 4;
        $fields['country'] = 0;
        $fields['sms'] = [];
        $fields['sms'][] = ['message' => urlencode($message), 'to' => [$number]];
        curl_setopt_array($curl, [
            CURLOPT_URL => 'http://api.msg91.com/api/v2/sendsms',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode($fields),
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_SSL_VERIFYPEER => 0,
            CURLOPT_HTTPHEADER => [
                "authkey: $msg91_auth_key",
                'content-type: application/json',
            ],
        ]);
        
        $response = curl_exec($curl);
        $json = json_decode($response);
        
        curl_close($curl);
        
        if ($json->type == 'success') {
            addActivityLog($number, 1, 'sms_send_via_msg91');
            return true;
        } else {
            addActivityLog($number, 1, 'sending_sms_via_msg91_failed');
            return false;
        }
    }

//Bulksms
    function character_resolve($body)
    {
        $special_chrs = array(
            'Δ' => '0xD0', 'Φ' => '0xDE', 'Γ' => '0xAC', 'Λ' => '0xC2', 'Ω' => '0xDB',
            'Π' => '0xBA', 'Ψ' => '0xDD', 'Σ' => '0xCA', 'Θ' => '0xD4', 'Ξ' => '0xB1',
            '¡' => '0xA1', '£' => '0xA3', '¤' => '0xA4', '¥' => '0xA5', '§' => '0xA7',
            '¿' => '0xBF', 'Ä' => '0xC4', 'Å' => '0xC5', 'Æ' => '0xC6', 'Ç' => '0xC7',
            'É' => '0xC9', 'Ñ' => '0xD1', 'Ö' => '0xD6', 'Ø' => '0xD8', 'Ü' => '0xDC',
            'ß' => '0xDF', 'à' => '0xE0', 'ä' => '0xE4', 'å' => '0xE5', 'æ' => '0xE6',
            'è' => '0xE8', 'é' => '0xE9', 'ì' => '0xEC', 'ñ' => '0xF1', 'ò' => '0xF2',
            'ö' => '0xF6', 'ø' => '0xF8', 'ù' => '0xF9', 'ü' => '0xFC',
        );
        $ret_msg = '';
        if (mb_detect_encoding($body, 'UTF-8') != 'UTF-8') {
            $body = utf8_encode($body);
        }
        for ($i = 0; $i < mb_strlen($body, 'UTF-8'); $i++) {
            $c = mb_substr($body, $i, 1, 'UTF-8');
            if (isset($special_chrs[$c])) {
                $ret_msg .= chr($special_chrs[$c]);
            } else {
                $ret_msg .= $c;
            }
        }
        return $ret_msg;
    }
    
    function make_post_body($post_fields)
    {
        $post_fields['stop_dup_id'] = 0;
        
        $post_body = '';
        foreach ($post_fields as $key => $value) {
            $post_body .= urlencode($key) . '=' . urlencode($value) . '&';
        }
        $post_body = rtrim($post_body, '&');
        return $post_body;
    }
    
    function seven_bit_sms($username, $password, $message, $number)
    {
        $post_fields = array(
            'username' => $username,
            'password' => $password,
            'message' => character_resolve($message),
            'msisdn' => $number,
            'allow_concat_text_sms' => 0, # Change to 1 to enable long messages
            'concat_text_sms_max_parts' => 2
        );
        return make_post_body($post_fields);
    }
    
    function bulksms($number, $message)
    {
        $model = setting_model();
        $bulksms_live_enabled = $model->getOptions('bulksms_live_enabled');
        $bulksms_settings = $model->getBulksmsSettings($bulksms_live_enabled->option_value);
        $url = 'https://bulksms.vsms.net/eapi/submission/send_sms/2/2.0';
        
        $post_body = seven_bit_sms($bulksms_settings->bulksms_username, $bulksms_settings->bulksms_password, $message, $number);
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post_body);
        // Allowing cUrl funtions 20 second to execute
        curl_setopt($ch, CURLOPT_TIMEOUT, 20);
        // Waiting 20 seconds while trying to connect
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 20);
        $response_string = curl_exec($ch);
        $api_result = explode('|', $response_string);
        $status_code = $api_result[0];
        if ($status_code == '0' || $status_code == '1') {
            addActivityLog($number, 1, 'sms_send_via_bulksms');
            return true;
        } else {
            addActivityLog($number, 1, 'sending_sms_via_bulksms_failed');
            return false;
        }
    }
    
    function plivo($number, $message)
    {
        $model = setting_model();
        $plivo_live_enabled = $model->getOptions('plivo_live_enabled');
        $plivo_settings = $model->getPlivoSettings($plivo_live_enabled->option_value);
        
        $url = 'https://api.plivo.com/v1/Account/' . $plivo_settings->plivo_auth_id . '/Message/';
        
        $data = array("src" => $plivo_settings->plivo_phone_number, "dst" => "+$number", "text" => "$message");
        $data_string = json_encode($data);
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data_string);
        curl_setopt($ch, CURLOPT_HEADER, 0);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_COOKIEJAR, "my_cookies.txt");
        curl_setopt($ch, CURLOPT_COOKIEFILE, "my_cookies.txt");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows; U; Windows NT 5.1; en-US; rv:1.8.1.3) Gecko/20070309 Firefox/2.0.0.3");
        curl_setopt($ch, CURLOPT_USERPWD, $plivo_settings->plivo_auth_id . ":" . $plivo_settings->plivo_auth_token);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
        $response = curl_exec($ch);
        curl_close($ch);
        
        $response = json_decode($response, TRUE);
        
        if (!empty($response['message_uuid'])) {
            addActivityLog($number, 1, 'sms_send_via_plivo');
            return true;
        } else {
            addActivityLog($number, 1, 'sending_sms_via_plivo_failed');
            return false;
        }
    }
    
    function smscluster($number, $message)
    {
        $model = setting_model();
        $smscluster_live_enabled = $model->getOptions('smscluster_live_enabled');
        $smscluster_settings = $model->getSmsclusterSettings($smscluster_live_enabled->option_value);
        
        $route = "default";
        $getData = 'authkey=' . $smscluster_settings->smscluster_auth_key . '&mobiles=' . $number . '&message=' . urlencode($message) . '&sender=' . $smscluster_settings->smscluster_sender_id . '&route=' . $route;
        $url = "http://msg.msgclub.net/rest/services/sendSMS/sendGroupSms" . "?" . $getData;
        
        $result = file_get_contents($url);
        $fjson = json_encode($result);
        $farray = json_decode(json_decode($fjson));
        $farray2 = json_decode($farray);
        if ($farray->responseCode == '3001') {
            addActivityLog($number, 1, 'sms_send_via_smscluster');
            return true;
        } else {
            addActivityLog($number, 1, 'sending_sms_via_smscluster_failed');
            return false;
        }
    }
    
    function celcom($number, $message)
    {
        $model = setting_model();
        $celcom_live_enabled = $model->getOptions('celcom_live_enabled');
        $celcom_settings = $model->getCelcomSettings($celcom_live_enabled->option_value);
        
        $url = 'http://sms.celcomafrica.com/sendsms.jsp?user=' . $celcom_settings->celcom_username . '&password=' . $celcom_settings->celcom_password . '&mobiles=' . $number . '&sms=' . urlencode($message) . '&unicode=1&senderid=' . $celcom_settings->celcom_sender_id;
        $result = simplexml_load_string(file_get_contents($url));
        $fjson = json_encode($result);
        $farray = json_decode($fjson, TRUE);
        if (!empty($farray['sms'])) {
            if ($farray['sms']['messageid'] > 0) {
                addActivityLog($number, 1, 'sms_send_via_celcom');
                return true;
            } else {
                addActivityLog($number, 1, 'sending_sms_via_celcom_failed');
                return false;
            }
        } else {
            addActivityLog($number, 1, 'sending_sms_via_celcom_failed');
            return false;
        }
    }
    
    function smsgatewayhub($number, $message)
    {
        $model = setting_model();
        $smsgatewayhub_live_enabled = $model->getOptions('smsgatewayhub_live_enabled');
        $smsgatewayhub_settings = $model->getSmsgatewayhubSettings($smsgatewayhub_live_enabled->option_value);
        
        $url = 'https://www.smsgatewayhub.com/api/mt/SendSMS?APIKey=' . $smsgatewayhub_settings->smsgatewayhub_api_key . '&senderid=' . $smsgatewayhub_settings->smsgatewayhub_sender_id . '&channel=2&DCS=0&flashsms=0&number=' . $number . '&text=' . urlencode($message) . '&route=' . $smsgatewayhub_settings->smsgatewayhub_route;
        
        $result = file_get_contents($url);
        $farray = json_decode($result, TRUE);
        
        if ($farray['ErrorMessage'] == 'Success') {
            addActivityLog($number, 1, 'sms_send_via_smsgatewayhub');
            return true;
        } else {
            addActivityLog($number, 1, 'sending_sms_via_smsgatewayhub_failed');
            return false;
        }
    }
    
    function easysendsms($number, $message)
    {
        $model = setting_model();
        $easysendsms_live_enabled = $model->getOptions('easysendsms_live_enabled');
        $easysendsms_settings = $model->getEasySendSmsSettings($easysendsms_live_enabled->option_value);
        
        $url = 'https://www.easysendsms.com/sms/bulksms-api/bulksms-api?username=' . $easysendsms_settings->easysendsms_username . '&password=' . $easysendsms_settings->easysendsms_password . '&from=' . $easysendsms_settings->easysendsms_sender_id . '&to=' . $number . '&message=' . urlencode($message) . '&type=0';
        $result = file_get_contents($url);
        $farray = json_decode($result, TRUE);
        
        if ($farray == 'Ok:' . $number) {
            addActivityLog($number, 1, 'sms_send_via_easysendsms');
            return true;
        } else {
            addActivityLog($number, 1, 'sending_sms_via_easysendsms_failed');
            return false;
        }
    }