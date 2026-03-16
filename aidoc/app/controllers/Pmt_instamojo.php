<?php
    
    #[AllowDynamicProperties]
    class Pmt_instamojo extends Controller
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
            $instamojo_live_enabled = $this->settingModel->getOptions('instamojo_live_enabled');
            $instamojo_settings = $this->settingModel->getInstamojoSettings($instamojo_live_enabled->option_value);
            $datay = [
                'instamojo_live_enabled' => $instamojo_live_enabled,
                'instamojo_settings' => $instamojo_settings,
            ];
            require_once APPROOT . '/third_party/instamojo/vendor/autoload.php';
            $api = new Instamojo\Instamojo($instamojo_settings->instamojo_api_key, $instamojo_settings->instamojo_auth_token, $instamojo_settings->instamojo_url);
            
            try {
                $response = $api->paymentRequestCreate(array(
                    "purpose" => company(1)->company_name,
                    "amount" => $_POST['subscription_cost'],
                    "buyer_name" => user(user_id())->firstname . ' ' . user(user_id())->lastname,
                    "send_email" => true,
                    "email" => user(user_id())->email,
                    "phone" => user(user_id())->calling_code . user(user_id())->phone,
                    "redirect_url" => URLROOT . '/pmt_instamojo/instamojo_success'
                ));
                
                header('Location: ' . $response['longurl']);
                exit();
            } catch (Exception $e) {
                print('Error: ' . $e->getMessage());
            }
        }
        
        public function instamojo_success()
        {
            $instamojo_live_enabled = $this->settingModel->getOptions('instamojo_live_enabled');
            $instamojo_settings = $this->settingModel->getInstamojoSettings($instamojo_live_enabled->option_value);
            $datay = [
                'instamojo_live_enabled' => $instamojo_live_enabled,
                'instamojo_settings' => $instamojo_settings,
            ];
            require_once APPROOT . '/third_party/instamojo/vendor/autoload.php';
            $api = new Instamojo\Instamojo($instamojo_settings->instamojo_api_key, $instamojo_settings->instamojo_auth_token, $instamojo_settings->instamojo_url);
            
            $payid = $_GET["payment_request_id"];
            
            $response = $api->paymentRequestStatus($payid);
            //payment_id=MOJO2811L05A76109428&payment_status=Credit&payment_request_id=e732f5ec16f54864bc668922492b64b2
            if (!empty($response['payments'][0]['payment_id']) && $response['payments'][0]['status'] == 'Credit') {
                $explode = explode("|", $_SESSION['custom']);
                $data = [
                    'subscription_cost' => $response['payments'][0]['amount'],
                    'subscription_uid' => uid(),
                    'transaction_id' => $response['payments'][0]['payment_id'],
                    'payment_option_id' => payment_option_slug('instamojo')->payment_option_id,
                    'subscription_added_by' => $explode[0],
                    'transaction_reference' => $payid,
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
                        addActivityLog('subscription', $subscription_id, 'instamojo_payment_added');
                        flash('user_message', 'subscriptions', 'instamojo_payment_added');
                    } else {
                        flash('user_message', 'subscriptions', 'adding_instamojo_payment_failed', 'danger');
                    }
                    redirect('subscriptions/show/' . $subscription_id);
                    die();
                } else {
                    redirect('subscriptions');
                }
            } else {
                flash('user_message', 'subscriptions', 'instamojo_payment_transaction_failed', 'danger');
                redirect('subscriptions');
            }
            die();
        }
        
        public function topup()
        {
            $instamojo_live_enabled = $this->settingModel->getOptions('instamojo_live_enabled');
            $instamojo_settings = $this->settingModel->getInstamojoSettings($instamojo_live_enabled->option_value);
            $datay = [
                'instamojo_live_enabled' => $instamojo_live_enabled,
                'instamojo_settings' => $instamojo_settings,
            ];
            require_once APPROOT . '/third_party/instamojo/vendor/autoload.php';
            $api = new Instamojo\Instamojo($instamojo_settings->instamojo_api_key, $instamojo_settings->instamojo_auth_token, $instamojo_settings->instamojo_url);
            
            try {
                $response = $api->paymentRequestCreate(array(
                    "purpose" => company(1)->company_name,
                    "amount" => $_POST['topup_cost'],
                    "buyer_name" => user(user_id())->firstname . ' ' . user(user_id())->lastname,
                    "send_email" => true,
                    "email" => user(user_id())->email,
                    "phone" => user(user_id())->calling_code . user(user_id())->phone,
                    "redirect_url" => URLROOT . '/pmt_instamojo/topup_success'
                ));
                
                header('Location: ' . $response['longurl']);
                exit();
            } catch (Exception $e) {
                print('Error: ' . $e->getMessage());
            }
        }
        
        public function topup_success()
        {
            $instamojo_live_enabled = $this->settingModel->getOptions('instamojo_live_enabled');
            $instamojo_settings = $this->settingModel->getInstamojoSettings($instamojo_live_enabled->option_value);
            $datay = [
                'instamojo_live_enabled' => $instamojo_live_enabled,
                'instamojo_settings' => $instamojo_settings,
            ];
            require_once APPROOT . '/third_party/instamojo/vendor/autoload.php';
            $api = new Instamojo\Instamojo($instamojo_settings->instamojo_api_key, $instamojo_settings->instamojo_auth_token, $instamojo_settings->instamojo_url);
            
            $payid = $_GET["payment_request_id"];
            
            $response = $api->paymentRequestStatus($payid);
            //payment_id=MOJO2811L05A76109428&payment_status=Credit&payment_request_id=e732f5ec16f54864bc668922492b64b2
            if (!empty($response['payments'][0]['payment_id']) && $response['payments'][0]['status'] == 'Credit') {
                $explode = explode("|", $_SESSION['custom']);
                $data = [
                    'topup_cost' => $response['payments'][0]['amount'],
                    'topup_uid' => uid(),
                    'transaction_id' => $response['payments'][0]['payment_id'],
                    'payment_option_id' => payment_option_slug('instamojo')->payment_option_id,
                    'topup_added_by' => $explode[0],
                    'transaction_reference' => $payid,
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
                    addActivityLog('topup', $topup_id, 'instamojo_payment_added');
                    flash('user_message', 'topups', 'instamojo_payment_added');
                } else {
                    flash('user_message', 'topups', 'adding_instamojo_payment_failed', 'danger');
                }
            } else {
                flash('user_message', 'topups', 'instamojo_payment_transaction_failed', 'danger');
            }
            redirect('topups');
            die();
        }
        
        
    }
