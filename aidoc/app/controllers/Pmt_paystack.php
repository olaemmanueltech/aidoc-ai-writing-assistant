<?php
    
    #[AllowDynamicProperties]
    class Pmt_paystack extends Controller
    {
        public function __construct()
        {
            if (!isLoggedIn()) {
                logout();
            }
            require APPROOT . '/views/inc/load_models.php';
        }
        
        public function paystack()
        {
            $paystack_live_enabled = $this->settingModel->getOptions('paystack_live_enabled');
            $paystack_settings = $this->settingModel->getPaystackSettings($paystack_live_enabled->option_value);
            $datay = [
                'paystack_live_enabled' => $paystack_live_enabled,
                'paystack_settings' => $paystack_settings,
            ];
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'subscription_cost' => cleanString($_POST['subscription_cost'])
                ];
            }
            $curl = curl_init();
            
            $email = user(user_id())->email;
            $amount = number_format($data['subscription_cost'], 2) * 100;  //the amount in kobo. This value is actually NGN 300

// url to go to after payment
            $callback_url = URLROOT . '/pmt_paystack/paystack_callback';
            
            curl_setopt_array($curl, array(
                CURLOPT_URL => $paystack_settings->paystack_url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CUSTOMREQUEST => "POST",
                CURLOPT_POSTFIELDS => json_encode([
                    'amount' => $amount,
                    'email' => $email,
                    'callback_url' => $callback_url
                ]),
                CURLOPT_HTTPHEADER => [
                    "authorization: Bearer " . $paystack_settings->paystack_secret_key, //replace this with your own secret key
                    "content-type: application/json",
                    "cache-control: no-cache"
                ],
            ));
            
            $response = curl_exec($curl);
            $err = curl_error($curl);
            
            if ($err) {
                // there was an error contacting the Paystack API
                die('Curl returned error: ' . $err);
            }
            
            $tranx = json_decode($response, true);
            
            if (!$tranx['status']) {
                // there was an error from the API
                print_r('API returned error: ' . $tranx['message']);
            }
            
            header('Location: ' . $tranx['data']['authorization_url']);
            die();
            
        }
        
        public function paystack_callback()
        {
            $paystack_live_enabled = $this->settingModel->getOptions('paystack_live_enabled');
            $paystack_settings = $this->settingModel->getPaystackSettings($paystack_live_enabled->option_value);
            $datay = [
                'paystack_live_enabled' => $paystack_live_enabled,
                'paystack_settings' => $paystack_settings,
            ];
            $curl = curl_init();
            $reference = isset($_GET['reference']) ? $_GET['reference'] : '';
            if (!$reference) {
                die('No reference supplied');
            }
            
            curl_setopt_array($curl, array(
                CURLOPT_URL => $paystack_settings->paystack_verification_url . rawurlencode($reference),
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_HTTPHEADER => [
                    "accept: application/json",
                    "authorization: Bearer $paystack_settings->paystack_secret_key",
                    "cache-control: no-cache"
                ],
            ));
            
            $response = curl_exec($curl);
            $err = curl_error($curl);
            
            if ($err) {
                // there was an error contacting the Paystack API
                die('Curl returned error: ' . $err);
            }
            
            $tranx = json_decode($response);
            
            if (!$tranx->status) {
                // there was an error from the API
                die('API returned error: ' . $tranx->message);
            }
            
            if ('success' == $tranx->data->status) {
                $explode = explode("|", $_SESSION['custom']);
                $data = [
                    'subscription_cost' => $tranx->data->amount / 100,
                    'subscription_uid' => uid(),
                    'transaction_id' => $tranx->data->reference,
                    'payment_option_id' => payment_option_slug('paystack')->payment_option_id,
                    'subscription_added_by' => $explode[0],
                    'transaction_reference' => NULL,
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
                        addActivityLog('subscription', $subscription_id, 'paystack_payment_added');
                        flash('user_message', 'subscriptions', 'paystack_payment_added');
                    } else {
                        flash('user_message', 'subscriptions', 'adding_paystack_payment_failed', 'danger');
                    }
                    redirect('subscriptions/show/' . $subscription_id);
                    die();
                } else {
                    redirect('subscriptions');
                }
            } else {
                flash('user_message', 'subscriptions', 'paystack_payment_transaction_failed', 'danger');
                redirect('subscriptions');
            }
            die();
            
        }
        
        public function topup()
        {
            $paystack_live_enabled = $this->settingModel->getOptions('paystack_live_enabled');
            $paystack_settings = $this->settingModel->getPaystackSettings($paystack_live_enabled->option_value);
            $datay = [
                'paystack_live_enabled' => $paystack_live_enabled,
                'paystack_settings' => $paystack_settings,
            ];
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'topup_cost' => cleanString($_POST['topup_cost'])
                ];
            }
            $curl = curl_init();
            
            $email = user(user_id())->email;
            $amount = number_format($data['topup_cost'], 2) * 100;  //the amount in kobo. This value is actually NGN 300

// url to go to after payment
            $callback_url = URLROOT . '/pmt_paystack/topup_callback';
            
            curl_setopt_array($curl, array(
                CURLOPT_URL => $paystack_settings->paystack_url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CUSTOMREQUEST => "POST",
                CURLOPT_POSTFIELDS => json_encode([
                    'amount' => $amount,
                    'email' => $email,
                    'callback_url' => $callback_url
                ]),
                CURLOPT_HTTPHEADER => [
                    "authorization: Bearer " . $paystack_settings->paystack_secret_key, //replace this with your own secret key
                    "content-type: application/json",
                    "cache-control: no-cache"
                ],
            ));
            
            $response = curl_exec($curl);
            $err = curl_error($curl);
            
            if ($err) {
                // there was an error contacting the Paystack API
                die('Curl returned error: ' . $err);
            }
            
            $tranx = json_decode($response, true);
            
            if (!$tranx['status']) {
                // there was an error from the API
                print_r('API returned error: ' . $tranx['message']);
            }
            
            header('Location: ' . $tranx['data']['authorization_url']);
            die();
            
        }
        
        public function topup_callback()
        {
            $paystack_live_enabled = $this->settingModel->getOptions('paystack_live_enabled');
            $paystack_settings = $this->settingModel->getPaystackSettings($paystack_live_enabled->option_value);
            $datay = [
                'paystack_live_enabled' => $paystack_live_enabled,
                'paystack_settings' => $paystack_settings,
            ];
            $curl = curl_init();
            $reference = isset($_GET['reference']) ? $_GET['reference'] : '';
            if (!$reference) {
                die('No reference supplied');
            }
            
            curl_setopt_array($curl, array(
                CURLOPT_URL => $paystack_settings->paystack_verification_url . rawurlencode($reference),
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_HTTPHEADER => [
                    "accept: application/json",
                    "authorization: Bearer $paystack_settings->paystack_secret_key",
                    "cache-control: no-cache"
                ],
            ));
            
            $response = curl_exec($curl);
            $err = curl_error($curl);
            
            if ($err) {
                // there was an error contacting the Paystack API
                die('Curl returned error: ' . $err);
            }
            
            $tranx = json_decode($response);
            
            if (!$tranx->status) {
                // there was an error from the API
                die('API returned error: ' . $tranx->message);
            }
            
            if ('success' == $tranx->data->status) {
                $explode = explode("|", $_SESSION['custom']);
                $data = [
                    'topup_cost' => $tranx->data->amount / 100,
                    'topup_uid' => uid(),
                    'transaction_id' => $tranx->data->reference,
                    'payment_option_id' => payment_option_slug('paystack')->payment_option_id,
                    'topup_added_by' => $explode[0],
                    'transaction_reference' => NULL,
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
                    addActivityLog('topup', $topup_id, 'paystack_payment_added');
                    flash('user_message', 'topups', 'paystack_payment_added');
                } else {
                    flash('user_message', 'topups', 'adding_paystack_payment_failed', 'danger');
                }
            } else {
                flash('user_message', 'topups', 'paystack_payment_transaction_failed', 'danger');
            }
            redirect('topups');
            die();
        }
        
        
    }
