<?php
    
    #[AllowDynamicProperties]
    class Pmt_esewa extends Controller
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
        
        }
        
        public function esewa_success()
        {
            $esewa_live_enabled = $this->settingModel->getOptions('esewa_live_enabled');
            $esewa_settings = $this->settingModel->getEsewaSettings($esewa_live_enabled->option_value);
            $datay = [
                'esewa_live_enabled' => $esewa_live_enabled,
                'esewa_settings' => $esewa_settings,
            ];
            $url = $esewa_settings->esewa_verification_url;
            $dataX = [
                'amt' => $_GET['amt'],
                'rid' => $_GET['refId'],
                'pid' => $_GET['oid'],
                'scd' => $esewa_settings->esewa_merchant_code
            ];
            
            $curl = curl_init($url);
            curl_setopt($curl, CURLOPT_POST, true);
            curl_setopt($curl, CURLOPT_POSTFIELDS, $dataX);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            $response = curl_exec($curl);
            curl_close($curl);
            
            $xml = simplexml_load_string($response);
            $response_code = (string)$xml->response_code;
            
            if (trim($response_code) == 'Success' && !subscription_payment_by_transaction_id($dataX['rid'])) {
                $explode = explode("|", $_SESSION['custom']);
                $data = [
                    'subscription_cost' => $dataX['amt'],
                    'subscription_uid' => uid(),
                    'transaction_id' => $dataX['rid'],
                    'payment_option_id' => payment_option_slug('esewa')->payment_option_id,
                    'subscription_added_by' => $explode[0],
                    'transaction_reference' => $dataX['pid'],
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
                        addActivityLog('subscription', $subscription_id, 'esewa_payment_added');
                        flash('user_message', 'subscriptions', 'esewa_payment_added');
                    } else {
                        flash('user_message', 'subscriptions', 'adding_esewa_payment_failed', 'danger');
                    }
                    redirect('subscriptions/show/' . $subscription_id);
                    die();
                } else {
                    redirect('subscriptions');
                }
            } else {
                flash('user_message', 'subscriptions', 'esewa_payment_transaction_failed', 'danger');
                redirect('subscriptions');
            }
            die();
        }
        
        public function esewa_failed()
        {
            flash('user_message', 'subscriptions', 'esewa_payment_transaction_failed', 'danger');
            redirect('subscriptions');
            die();
        }
        
        public function topup_success()
        {
            $esewa_live_enabled = $this->settingModel->getOptions('esewa_live_enabled');
            $esewa_settings = $this->settingModel->getEsewaSettings($esewa_live_enabled->option_value);
            $datay = [
                'esewa_live_enabled' => $esewa_live_enabled,
                'esewa_settings' => $esewa_settings,
            ];
            $url = $esewa_settings->esewa_verification_url;
            $dataX = [
                'amt' => $_GET['amt'],
                'rid' => $_GET['refId'],
                'pid' => $_GET['oid'],
                'scd' => $esewa_settings->esewa_merchant_code
            ];
            
            $curl = curl_init($url);
            curl_setopt($curl, CURLOPT_POST, true);
            curl_setopt($curl, CURLOPT_POSTFIELDS, $dataX);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            $response = curl_exec($curl);
            curl_close($curl);
            
            $xml = simplexml_load_string($response);
            $response_code = (string)$xml->response_code;
            
            if (trim($response_code) == 'Success' && !subscription_payment_by_transaction_id($dataX['rid'])) {
                $explode = explode("|", $_SESSION['custom']);
                $data = [
                    'topup_cost' => $dataX['amt'],
                    'topup_uid' => uid(),
                    'transaction_id' => $dataX['rid'],
                    'payment_option_id' => payment_option_slug('esewa')->payment_option_id,
                    'topup_added_by' => $explode[0],
                    'transaction_reference' => $dataX['pid'],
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
                    addActivityLog('topup', $topup_id, 'esewa_payment_added');
                    flash('user_message', 'topups', 'esewa_payment_added');
                } else {
                    flash('user_message', 'topups', 'adding_esewa_payment_failed', 'danger');
                }
            } else {
                flash('user_message', 'topups', 'esewa_payment_transaction_failed', 'danger');
                redirect('topups');
            }
            die();
        }
        
        public function topup_failed()
        {
            flash('user_message', 'topups', 'esewa_payment_transaction_failed', 'danger');
            redirect('topups');
            die();
        }
    }
