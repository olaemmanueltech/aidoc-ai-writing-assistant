<?php
    
    #[AllowDynamicProperties]
    class Pmt_flutterwave extends Controller
    {
        public function __construct()
        {
            if (!isLoggedIn()) {
                logout();
            }
            require APPROOT . '/views/inc/load_models.php';
        }
        
        public function flutterwave()
        {
            $flutterwave_live_enabled = $this->settingModel->getOptions('flutterwave_live_enabled');
            $flutterwave_settings = $this->settingModel->getFlutterwaveSettings($flutterwave_live_enabled->option_value);
            $datay = [
                'flutterwave_live_enabled' => $flutterwave_live_enabled,
                'flutterwave_settings' => $flutterwave_settings,
            ];
            $this->view('gateways/flutterwave', $datay);
        }
        
        public function flutterwave_success()
        {
            $flutterwave_live_enabled = $this->settingModel->getOptions('flutterwave_live_enabled');
            $flutterwave_settings = $this->settingModel->getFlutterwaveSettings($flutterwave_live_enabled->option_value);
            
            $txid = $_GET['transaction_id'];
            
            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => "https://api.flutterwave.com/v3/transactions/{$txid}/verify",
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "GET",
                CURLOPT_HTTPHEADER => array(
                    "Content-Type: application/json",
                    "Authorization: Bearer " . $flutterwave_settings->flutterwave_secret_key
                ),
            ));
            
            $response = curl_exec($curl);
            
            curl_close($curl);
            
            $res = json_decode($response);
            if ($res->status == 'success') {
                $explode = explode("|", $_SESSION['custom']);
                $data = [
                    'subscription_cost' => $res->data->charged_amount,
                    'subscription_uid' => uid(),
                    'transaction_id' => $res->data->id,
                    'payment_option_id' => payment_option_slug('flutterwave')->payment_option_id,
                    'subscription_added_by' => $explode[0],
                    'transaction_reference' => $res->data->tx_ref,
                    'package_id' => $explode[1],
                    'subscription_duration' => package($explode[1])->package_duration,
                    'duration_type' => package($explode[1])->package_duration_type,
                    'subscription_items' => json_encode(package($explode[1]))
                ];
                if (empty($data['input_error'])) {
                    if ($subscription_id = $this->subscriptionModel->addSubscriptionPayment($data)) {
                	if(affiliate_accepted($subscription_id)){
		                        $dataA = [
			                        'user_id' => user(subscription($subscription_id)->user_id)->referred_by,
			                        'affiliate_rule_id' => getOption('affiliate_rule_id'),
			                        'affiliate_commission_rate' => getOption('affiliate_commission_rate'),
			                        'subscription_id' => $subscription_id
			                    ];
		                        $this->affiliateModel->addAffiliate($dataA);
					}
					if (getOption('approve_subscription_automatically') && payment_option($data['payment_option_id'])->payment_option_online == 1) {
                            $dataw = [
                                'user_id' => $explode[0],
                                'user_remaining_words' => (int)user($explode[0])->user_remaining_words + (int)json_decode(subscription($subscription_id)->subscription_items)->package_words,
                                'user_remaining_images' => (int)user($explode[0])->user_remaining_images + (int)json_decode(subscription($subscription_id)->subscription_items)->package_images
                            ];
					foreach (package_types() as $type) {
                                $out_type = 'user_remaining_' . $type;
                        $dataz = [
                            'user_id' => $explode[0],
                            'type' => 'words',
                            'transaction_type' => 'in',
                            'package_id' => $explode[1],
                                    'old' => (int)user($explode[0])->$out_type,
                                    'current' => $dataw[$out_type],
                            'user_package_history_comment' => json_encode(package($explode[1])),
                            'user_package_history_added_by' => $explode[0]
                        ];
                                $this->userModel->addUserPackageHistory($dataz);
                            }
                        $this->userModel->editUserRemaining($dataw);
						}
                        sendEmail('SubscriptionPaid', user($explode[0])->email, 'subscriptions', $subscription_id, $explode[0]);
                        addActivityLog('subscription', $subscription_id, 'flutterwave_payment_added');
                        flash('user_message', 'subscriptions', 'flutterwave_payment_added');
                    } else {
                        flash('user_message', 'subscriptions', 'adding_flutterwave_payment_failed', 'danger');
                    }
                    redirect('subscriptions/show/' . $subscription_id);
                    die();
                } else {
                    redirect('subscriptions');
                }
            } else {
                flash('user_message', 'subscriptions', 'adding_flutterwave_payment_failed', 'danger');
                redirect('subscriptions');
            }
            die();
        }
        
        public function topup()
        {
            $flutterwave_live_enabled = $this->settingModel->getOptions('flutterwave_live_enabled');
            $flutterwave_settings = $this->settingModel->getFlutterwaveSettings($flutterwave_live_enabled->option_value);
            $datay = [
                'flutterwave_live_enabled' => $flutterwave_live_enabled,
                'flutterwave_settings' => $flutterwave_settings,
            ];
            $this->view('topup_gateways/flutterwave', $datay);
        }
        
        public function topup_success()
        {
            $flutterwave_live_enabled = $this->settingModel->getOptions('flutterwave_live_enabled');
            $flutterwave_settings = $this->settingModel->getFlutterwaveSettings($flutterwave_live_enabled->option_value);
            
            $txid = $_GET['transaction_id'];
            
            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => "https://api.flutterwave.com/v3/transactions/{$txid}/verify",
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "GET",
                CURLOPT_HTTPHEADER => array(
                    "Content-Type: application/json",
                    "Authorization: Bearer " . $flutterwave_settings->flutterwave_secret_key
                ),
            ));
            
            $response = curl_exec($curl);
            
            curl_close($curl);
            
            $res = json_decode($response);
            if ($res->status == 'success') {
                $explode = explode("|", $_SESSION['custom']);
                $data = [
                    'topup_cost' => $res->data->charged_amount,
                    'topup_uid' => uid(),
                    'transaction_id' => $res->data->id,
                    'payment_option_id' => payment_option_slug('flutterwave')->payment_option_id,
                    'topup_added_by' => $explode[0],
                    'transaction_reference' => $res->data->tx_ref,
                    'topup_plan_id' => $explode[1],
                    'topup_items' => json_encode(topup_plan($explode[1]))
                ];
                if ($topup_id = $this->topupModel->addTopupPayment($data)) {
                    if (getOption('approve_subscription_automatically') && payment_option($data['payment_option_id'])->payment_option_online == 1) {
                        $out_type = 'user_remaining_' . topup_plan($data['topup_plan_id'])->topup_plan_type;
                        $dataw = [
                            'user_id' => $explode[0],
                            'user_remaining_words' => (int)user($explode[0])->user_remaining_words + topup_items_quantities($data['topup_plan_id'])->package_words,
                            'user_remaining_images' => (int)user($explode[0])->user_remaining_images + topup_items_quantities($data['topup_plan_id'])->package_images
                        ];
                        
                        $dataz = [
                            'user_id' => $explode[0],
                            'type' => topup_plan($data['topup_plan_id'])->topup_plan_type,
                            'transaction_type' => 'topup',
                            'package_id' => has_valid_subscription($explode[0])->package_id,
                            'old' => (int)user($explode[0])->$out_type,
                            'current' => (int)user($explode[0])->$out_type + (int)topup_plan($data['topup_plan_id'])->topup_plan_quantity,
                            'user_package_history_comment' => json_encode(topup_plan($data['topup_plan_id'])),
                            'user_package_history_added_by' => $explode[0]
                        ];
                        $this->userModel->addUserPackageHistory($dataz);
                        $this->userModel->editUserRemaining($dataw);
                    }
                    sendEmail('TopupPaid', user($explode[0])->email, 'topups', $topup_id, $explode[0]);
                    addActivityLog('topup', $topup_id, 'flutterwave_payment_added');
                    flash('user_message', 'topups', 'flutterwave_payment_added');
                } else {
                    flash('user_message', 'topups', 'adding_flutterwave_payment_failed', 'danger');
                }
            } else {
                flash('user_message', 'topups', 'adding_flutterwave_payment_failed', 'danger');
            }
            redirect('topups');
            die();
        }
        
    }
