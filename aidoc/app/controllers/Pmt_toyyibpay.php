<?php
    
    #[AllowDynamicProperties]
    class Pmt_toyyibpay extends Controller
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
            $toyyibpay_live_enabled = $this->settingModel->getOptions('toyyibpay_live_enabled');
            $toyyibpay_settings = $this->settingModel->getToyyibpaySettings($toyyibpay_live_enabled->option_value);
            $some_data = array(
                'userSecretKey' => $toyyibpay_settings->toyyibpay_secret_key,
                'categoryCode' => $toyyibpay_settings->toyyibpay_category,
                'billName' => uid(),
                'billDescription' => company()->company_name,
                'billPriceSetting' => 1,
                'billPayorInfo' => 0,
                'billAmount' => $_POST['billAmount'],
                'billReturnUrl' => URLROOT . '/pmt_toyyibpay/toyyibpay_return',
                'billCallbackUrl' => URLROOT . '/pmt_toyyibpay/toyyibpay_callback',
                'billExternalReferenceNo' => uid(),
                'billTo' => user(user_id())->firstname . ' ' . user(user_id())->lastname,
                'billEmail' => user(user_id())->email,
                'billPhone' => user(user_id())->calling_code . user(user_id())->phone,
                'billSplitPayment' => NULL,
                'billSplitPaymentArgs' => NULL,
                'billPaymentChannel' => '2',
                'billContentEmail' => NULL,
                'billChargeToCustomer' => NULL,
                'billExpiryDate' => NULL,
                'billExpiryDays' => NULL
            );
            
            $curl = curl_init();
            curl_setopt($curl, CURLOPT_POST, 1);
            curl_setopt($curl, CURLOPT_URL, $toyyibpay_settings->toyyibpay_url . '/index.php/api/createBill');
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($curl, CURLOPT_POSTFIELDS, $some_data);
            
            $result = curl_exec($curl);
            $info = curl_getinfo($curl);
            curl_close($curl);
            $obj = json_decode($result);
            header("Location:" . $toyyibpay_settings->toyyibpay_url . "/" . $obj[0]->BillCode);
            die();
        }
        
        public function toyyibpay_return()
        {
            $toyyibpay_live_enabled = $this->settingModel->getOptions('toyyibpay_live_enabled');
            $toyyibpay_settings = $this->settingModel->getToyyibpaySettings($toyyibpay_live_enabled->option_value);
            //status_id, billcode, order_id
            $status_id = $_GET['status_id'];
            $billcode = $_GET['billcode'];
            if ($status_id == 1) {
                $some_data = array(
                    'billCode' => $billcode,
                    'billpaymentStatus' => NULL
                );
                $curl = curl_init();
                curl_setopt($curl, CURLOPT_POST, 1);
                curl_setopt($curl, CURLOPT_URL, $toyyibpay_settings->toyyibpay_url . '/index.php/api/getBillTransactions');
                curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($curl, CURLOPT_POSTFIELDS, $some_data);
                $result = curl_exec($curl);
                $info = curl_getinfo($curl);
                curl_close($curl);
                $obj = json_decode($result);
                
                if ($obj[0]->billStatus == 1) {
                    $explode = explode("|", $_SESSION['custom']);
                    $data = [
                        'subscription_cost' => $obj[0]->billpaymentAmount,
                        'subscription_uid' => uid(),
                        'transaction_id' => $obj[0]->SettlementReferenceNo,
                        'payment_option_id' => payment_option_slug('toyyibpay')->payment_option_id,
                        'subscription_added_by' => $explode[0],
                        'transaction_reference' => $billcode,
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
                            addActivityLog('subscription', $subscription_id, 'toyyibpay_payment_added');
                            flash('user_message', 'subscriptions', 'toyyibpay_payment_added');
                        } else {
                            flash('user_message', 'subscriptions', 'adding_toyyibpay_payment_failed', 'danger');
                        }
                        redirect('subscriptions/show/' . $subscription_id);
                        die();
                    } else {
                        redirect('subscriptions');
                    }
                } else {
                    flash('user_message', 'subscriptions', 'adding_toyyibpay_payment_failed', 'danger');
                    redirect('subscriptions');
                }
            } else {
                flash('user_message', 'subscriptions', 'adding_toyyibpay_payment_failed', 'danger');
                redirect('subscriptions');
            }
            die();
        }
        
        public function topup()
        {
            $toyyibpay_live_enabled = $this->settingModel->getOptions('toyyibpay_live_enabled');
            $toyyibpay_settings = $this->settingModel->getToyyibpaySettings($toyyibpay_live_enabled->option_value);
            $some_data = array(
                'userSecretKey' => $toyyibpay_settings->toyyibpay_secret_key,
                'categoryCode' => $toyyibpay_settings->toyyibpay_category,
                'billName' => uid(),
                'billDescription' => company(1)->company_name,
                'billPriceSetting' => 1,
                'billPayorInfo' => 0,
                'billAmount' => $_POST['billAmount'],
                'billReturnUrl' => URLROOT . '/pmt_toyyibpay/topup_return',
                'billCallbackUrl' => URLROOT . '/pmt_toyyibpay/topup_callback',
                'billExternalReferenceNo' => uid(),
                'billTo' => user(user_id())->firstname . ' ' . user(user_id())->lastname,
                'billEmail' => user(user_id())->email,
                'billPhone' => user(user_id())->calling_code . user(user_id())->phone,
                'billSplitPayment' => NULL,
                'billSplitPaymentArgs' => NULL,
                'billPaymentChannel' => '2',
                'billContentEmail' => NULL,
                'billChargeToCustomer' => NULL,
                'billExpiryDate' => NULL,
                'billExpiryDays' => NULL
            );
            
            $curl = curl_init();
            curl_setopt($curl, CURLOPT_POST, 1);
            curl_setopt($curl, CURLOPT_URL, $toyyibpay_settings->toyyibpay_url . '/index.php/api/createBill');
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($curl, CURLOPT_POSTFIELDS, $some_data);
            
            $result = curl_exec($curl);
            $info = curl_getinfo($curl);
            curl_close($curl);
            $obj = json_decode($result);
            header("Location:" . $toyyibpay_settings->toyyibpay_url . "/" . $obj[0]->BillCode);
            die();
        }
        
        public function topup_return()
        {
            $toyyibpay_live_enabled = $this->settingModel->getOptions('toyyibpay_live_enabled');
            $toyyibpay_settings = $this->settingModel->getToyyibpaySettings($toyyibpay_live_enabled->option_value);
            //status_id, billcode, order_id
            $status_id = $_GET['status_id'];
            $billcode = $_GET['billcode'];
            if ($status_id == 1) {
                $some_data = array(
                    'billCode' => $billcode,
                    'billpaymentStatus' => NULL
                );
                $curl = curl_init();
                curl_setopt($curl, CURLOPT_POST, 1);
                curl_setopt($curl, CURLOPT_URL, $toyyibpay_settings->toyyibpay_url . '/index.php/api/getBillTransactions');
                curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($curl, CURLOPT_POSTFIELDS, $some_data);
                $result = curl_exec($curl);
                $info = curl_getinfo($curl);
                curl_close($curl);
                $obj = json_decode($result);
                
                if ($obj[0]->billStatus == 1) {
                    $explode = explode("|", $_SESSION['custom']);
                    
                    
                    $data = [
                        'topup_cost' => $obj[0]->billpaymentAmount,
                        'topup_uid' => uid(),
                        'transaction_id' => $obj[0]->SettlementReferenceNo,
                        'payment_option_id' => payment_option_slug('toyyibpay')->payment_option_id,
                        'topup_added_by' => $explode[0],
                        'transaction_reference' => $billcode,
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
                        addActivityLog('topup', $topup_id, 'toyyibpay_payment_added');
                        flash('user_message', 'topups', 'toyyibpay_payment_added');
                    } else {
                        flash('user_message', 'topups', 'adding_toyyibpay_payment_failed', 'danger');
                    }
                } else {
                    flash('user_message', 'topups', 'adding_toyyibpay_payment_failed', 'danger');
                }
            } else {
                flash('user_message', 'topups', 'adding_toyyibpay_payment_failed', 'danger');
            }
            redirect('topups');
            die();
        }
        
        
    }
