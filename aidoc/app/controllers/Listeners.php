<?php
    
    #[AllowDynamicProperties]
    class Listeners extends Controller
    {
        public function __construct()
        {
            require APPROOT . '/views/inc/load_models.php';
        }
        
        public function index()
        {
            redirect('dashboards');
        }
        
        public function paypal_ipn_listener()
        {
            $paypal_standard_live_enabled = $this->settingModel->getOptions('paypal_standard_live_enabled');
            $paypal_standard_settings = $this->settingModel->getPaypalStandardSettings($paypal_standard_live_enabled->option_value);
            
            if (isset($_POST['ipn_track_id']) && !empty($_POST['ipn_track_id'])) {
                $explode = explode("|", $_POST['custom']);
                
                $data = [
                    'subscription_cost' => $_POST['mc_gross'],
                    'subscription_uid' => uid(),
                    'transaction_id' => $_POST['txn_id'],
                    'payment_option_id' => payment_option_slug('paypal_standard')->payment_option_id,
                    'subscription_added_by' => $explode[0],
                    'transaction_reference' => NULL,
                    'package_id' => $explode[1],
                    'subscription_duration' => package($explode[1])->package_duration,
                    'duration_type' => package($explode[1])->package_duration_type,
                    'subscription_items' => json_encode(package($explode[1]))
                ];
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
					
					if (getOption('approve_subscription_automatically') && payment_option(payment_option_slug('paypal_standard')->payment_option_id)->payment_option_online == 1) {
						$dataw = [
                                'user_id' => $explode[0],
                                'user_remaining_words' => (int)user($explode[0])->user_remaining_words + (int)json_decode(subscription($subscription_id)->subscription_items)->package_words,
                                'user_remaining_images' => (int)user($explode[0])->user_remaining_images + (int)json_decode(subscription($subscription_id)->subscription_items)->package_images
                            ];
					foreach (package_types() as $type) {
                        $dataz = [
                            'user_id' => $explode[0],
                            'type' => 'words',
                            'transaction_type' => 'in',
                            'package_id' => $explode[1],
                            'old' => (int)user($explode[0])->user_remaining_words,
                            'current' => (int)user($explode[0])->user_remaining_words + (int)package($explode[1])->package_words,
                            'user_package_history_comment' => json_encode(package($explode[1])),
                            'user_package_history_added_by' => $explode[0]
                        ];
                        $this->userModel->addUserPackageHistory($dataz);
					}
                        $this->userModel->editUserRemaining($dataw);
                }
                    sendEmail('SubscriptionPaid', user($explode[0])->email, 'subscriptions', $subscription_id, $explode[0]);
                    addActivityLog('subscription', $subscription_id, 'paypal_standard_payment_added');
            }
        }
        
        public function topup_ipn_listener()
        {
            $paypal_standard_live_enabled = $this->settingModel->getOptions('paypal_standard_live_enabled');
            $paypal_standard_settings = $this->settingModel->getPaypalStandardSettings($paypal_standard_live_enabled->option_value);
            
            if (isset($_POST['ipn_track_id']) && !empty($_POST['ipn_track_id'])) {
                $explode = explode("|", $_POST['custom']);
                $data = [
                    'topup_cost' => $_POST['mc_gross'],
                    'topup_uid' => uid(),
                    'transaction_id' => $_POST['txn_id'],
                    'payment_option_id' => payment_option_slug('paypal_standard')->payment_option_id,
                    'topup_added_by' => $explode[0],
                    'transaction_reference' => NULL,
                    'topup_plan_id' => $explode[1],
                    'topup_items' => json_encode(topup_plan($explode[1]))
                ];
                if ($topup_id = $this->topupModel->addTopupPayment($data)) {
                    if (getOption('approve_subscription_automatically') && payment_option($data['payment_option_id'])->payment_option_online == 1) {
                        $dataw = [
                            'user_id' => $explode[0],
                            'type' => 'words',
                            'transaction_type' => 'topup',
                            'package_id' => has_valid_subscription($explode[0])->package_id,
                            'old' => (int)user($explode[0])->user_remaining_words,
                            'current' => (int)user($explode[0])->user_remaining_words + (int)topup_plan($data['topup_plan_id'])->topup_plan_words,
                            'user_package_history_comment' => json_encode(topup_plan($data['topup_plan_id'])),
                            'user_package_history_added_by' => $explode[0]
                        ];
                        $this->userModel->editUserRemaining($dataw);
                    }
                    sendEmail('TopupPaid', user($explode[0])->email, 'topups', $topup_id, $explode[0]);
                    addActivityLog('topup', $topup_id, 'hyperpay_payment_added');
                }
            }
        }
        
        public function payhere_notify()
        {
            $payhere_live_enabled = $this->settingModel->getOptions('payhere_live_enabled');
            $payhere_settings = $this->settingModel->getPayhereSettings($payhere_live_enabled->option_value);
            
            $merchant_id = $_POST['merchant_id'];
            $order_id = $_POST['order_id'];
            $payhere_amount = $_POST['payhere_amount'];
            $payhere_currency = $_POST['payhere_currency'];
            $status_code = $_POST['status_code'];
            $md5sig = $_POST['md5sig'];
            $custom_1 = $_POST['custom_1'];
            $custom_2 = $_POST['custom_2'];
            
            $merchant_secret = $payhere_settings->payhere_secret; // Replace with your Merchant Secret (Can be found on your PayHere account's Settings page)
            
            $local_md5sig = strtoupper(
                md5(
                    $merchant_id .
                    $order_id .
                    $payhere_amount .
                    $payhere_currency .
                    $status_code .
                    strtoupper(md5($merchant_secret))
                )
            );
            
            if (($local_md5sig === $md5sig) and ($status_code == 2)) {
                $explode = explode("|", $custom_1);
                
                $data = [
                    'subscription_cost' => $payhere_amount,
                    'subscription_uid' => uid(),
                    'transaction_id' => $order_id,
                    'payment_option_id' => payment_option_slug('payhere')->payment_option_id,
                    'subscription_added_by' => $explode[0],
                    'transaction_reference' => NULL,
                    'package_id' => $explode[1],
                    'subscription_duration' => package($explode[1])->package_duration,
                    'duration_type' => package($explode[1])->package_duration_type,
                    'subscription_items' => json_encode(package($explode[1]))
                ];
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
                        $dataw = [
                            'user_id' => $explode[0],
                            'type' => 'words',
                            'transaction_type' => 'in',
                            'package_id' => $explode[1],
                                    'old' => (int)user($explode[0])->$out_type,
                                    'current' => $dataw[$out_type],
                            'user_package_history_comment' => json_encode(package($explode[1])),
                            'user_package_history_added_by' => user_id()
                        ];
                        $this->userModel->editUserRemaining($dataw);
					}
                    sendEmail('SubscriptionPaid', user($explode[0])->email, 'subscriptions', $subscription_id, $explode[0]);
                    addActivityLog('subscription', $subscription_id, 'payhere_payment_added');
                }
            }
		}
		
        public function topup_notify()
        {
            $payhere_live_enabled = $this->settingModel->getOptions('payhere_live_enabled');
            $payhere_settings = $this->settingModel->getPayhereSettings($payhere_live_enabled->option_value);
            
            $merchant_id = $_POST['merchant_id'];
            $order_id = $_POST['order_id'];
            $payhere_amount = $_POST['payhere_amount'];
            $payhere_currency = $_POST['payhere_currency'];
            $status_code = $_POST['status_code'];
            $md5sig = $_POST['md5sig'];
            $custom_1 = $_POST['custom_1'];
            $custom_2 = $_POST['custom_2'];
            
            $merchant_secret = $payhere_settings->payhere_secret; // Replace with your Merchant Secret (Can be found on your PayHere account's Settings page)
            
            $local_md5sig = strtoupper(
                md5(
                    $merchant_id .
                    $order_id .
                    $payhere_amount .
                    $payhere_currency .
                    $status_code .
                    strtoupper(md5($merchant_secret))
                )
            );
            
            if (($local_md5sig === $md5sig) and ($status_code == 2)) {
                $explode = explode("|", $custom_1);
                $data = [
                    'topup_cost' => $payhere_amount,
                    'topup_uid' => uid(),
                    'transaction_id' => $order_id,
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
                    addActivityLog('topup', $topup_id, 'payhere_payment_added');
				}
            }
		}
    }