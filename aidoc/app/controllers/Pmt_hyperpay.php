<?php
    
    #[AllowDynamicProperties]
    class Pmt_hyperpay extends Controller
    {
        public function __construct()
        {
            if (!isLoggedIn()) {
                logout();
            }
            require APPROOT . '/views/inc/load_models.php';
        }
        
        public function index()
        {
            $hyperpay_live_enabled = $this->settingModel->getOptions('hyperpay_live_enabled');
            $hyperpay_settings = $this->settingModel->getHyperpaySettings($hyperpay_live_enabled->option_value);
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'subscription_cost' => cleanString($_POST['subscription_cost'])
                ];
            }
            $url = $hyperpay_settings->hyperpay_url . "v1/checkouts";
            $data = "entityId=" . $hyperpay_settings->hyperpay_entity_id .
                "&amount=" . $data['subscription_cost'] .
                "&currency=" . getOption('default_currency') .
                "&paymentType=DB";
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'Authorization:Bearer ' . $hyperpay_settings->hyperpay_access_token));
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);// this should be set to true in production
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $responseData = curl_exec($ch);
            $response = json_decode($responseData);
            if (curl_errno($ch)) {
                echo curl_error($ch);
            }
            curl_close($ch);
            if (isset($response->id)) {
                echo '<form action="' . URLROOT . '/pmt_hyperpay/hyperpay_success?id="' . $response->id . ' class="paymentWidgets" data-brands="' . $hyperpay_settings->hyperpay_brands . '"></form>';
                echo '<script src="' . $hyperpay_settings->hyperpay_url . 'v1/paymentWidgets.js?checkoutId=' . $response->id . '"></script>';
            }
        }
        
        public function hyperpay_success()
        {
            $hyperpay_live_enabled = $this->settingModel->getOptions('hyperpay_live_enabled');
            $hyperpay_settings = $this->settingModel->getHyperpaySettings($hyperpay_live_enabled->option_value);
            $url = $hyperpay_settings->hyperpay_url . "v1/checkouts/" . $_GET['id'] . "/payment";
            $url .= "?entityId=" . $hyperpay_settings->hyperpay_entity_id;
            
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'Authorization:Bearer ' . $hyperpay_settings->hyperpay_access_token));
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);// this should be set to true in production
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $responseData = curl_exec($ch);
            if (curl_errno($ch)) {
                return curl_error($ch);
            }
            curl_close($ch);
            $response = json_decode($responseData);
            if (!empty($response->id)) {
                $explode = explode("|", $_SESSION['custom']);
                $data = [
                    'subscription_cost' => $response->amount,
                    'subscription_uid' => uid(),
                    'transaction_id' => $response->id,
                    'payment_option_id' => payment_option_slug('hyperpay')->payment_option_id,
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
                                'user_package_history_added_by' => user_id()
                            ];
                                $this->userModel->addUserPackageHistory($dataz);
                            }
                            $this->userModel->editUserRemaining($dataw);
						}
                        sendEmail('SubscriptionPaid', user($explode[0])->email, 'subscriptions', $subscription_id, $explode[0]);
                        addActivityLog('subscription', $subscription_id, 'hyperpay_payment_added');
                        flash('user_message', 'subscriptions', 'hyperpay_payment_added');
                    } else {
                        flash('user_message', 'subscriptions', 'adding_hyperpay_payment_failed', 'danger');
                    }
                    redirect('subscriptions/show/' . $subscription_id);
                }
                die();
            }
        }
        
        public function topup()
        {
            $hyperpay_live_enabled = $this->settingModel->getOptions('hyperpay_live_enabled');
            $hyperpay_settings = $this->settingModel->getHyperpaySettings($hyperpay_live_enabled->option_value);
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'topup_cost' => cleanString($_POST['topup_cost'])
                ];
            }
            $url = $hyperpay_settings->hyperpay_url . "v1/checkouts";
            $data = "entityId=" . $hyperpay_settings->hyperpay_entity_id .
                "&amount=" . $data['topup_cost'] .
                "&currency=" . getOption('default_currency') .
                "&paymentType=DB";
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'Authorization:Bearer ' . $hyperpay_settings->hyperpay_access_token));
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);// this should be set to true in production
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $responseData = curl_exec($ch);
            $response = json_decode($responseData);
            if (curl_errno($ch)) {
                echo curl_error($ch);
            }
            curl_close($ch);
            if (isset($response->id)) {
                echo '<form action="' . URLROOT . '/pmt_hyperpay/topup_success?id="' . $response->id . ' class="paymentWidgets" data-brands="' . $hyperpay_settings->hyperpay_brands . '"></form>';
                echo '<script src="' . $hyperpay_settings->hyperpay_url . 'v1/paymentWidgets.js?checkoutId=' . $response->id . '"></script>';
            }
        }
        
        public function topup_success()
        {
            $hyperpay_live_enabled = $this->settingModel->getOptions('hyperpay_live_enabled');
            $hyperpay_settings = $this->settingModel->getHyperpaySettings($hyperpay_live_enabled->option_value);
            $url = $hyperpay_settings->hyperpay_url . "v1/checkouts/" . $_GET['id'] . "/payment";
            $url .= "?entityId=" . $hyperpay_settings->hyperpay_entity_id;
            
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'Authorization:Bearer ' . $hyperpay_settings->hyperpay_access_token));
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);// this should be set to true in production
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $responseData = curl_exec($ch);
            if (curl_errno($ch)) {
                return curl_error($ch);
            }
            curl_close($ch);
            $response = json_decode($responseData);
            if (!empty($response->id)) {
                $explode = explode("|", $_SESSION['custom']);
                $data = [
                    'topup_cost' => $response->amount,
                    'topup_uid' => uid(),
                    'transaction_id' => $response->id,
                    'payment_option_id' => payment_option_slug('esewa')->payment_option_id,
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
                    addActivityLog('topup', $topup_id, 'hyperpay_payment_added');
                    flash('user_message', 'topups', 'hyperpay_payment_added');
                } else {
                    flash('user_message', 'topups', 'adding_hyperpay_payment_failed', 'danger');
                }
            }
            redirect('topups');
            die();
        }
        
    }
