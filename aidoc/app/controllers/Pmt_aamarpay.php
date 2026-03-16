<?php
    
    #[AllowDynamicProperties]
    class Pmt_aamarpay extends Controller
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
            $aamarpay_live_enabled = $this->settingModel->getOptions('aamarpay_live_enabled');
            $aamarpay_settings = $this->settingModel->getAamarpaySettings($aamarpay_live_enabled->option_value);
            
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'order_currency' => cleanString($_POST['order_currency']),
                    'subscription_cost' => cleanString($_POST['subscription_cost'])
                ];
            }
            
            $fields = array(
                'store_id' => $aamarpay_settings->aamarpay_store_id,
                'amount' => $data['subscription_cost'],
                'payment_type' => '',
                'currency' => getOption('default_currency'),
                'tran_id' => strtoupper(uid(10)),
                'cus_name' => user(user_id())->firstname . ' ' . user(user_id())->lastname,
                'cus_email' => user(user_id())->email,
                'cus_add1' => user(user_id())->city,
                'cus_add2' => user(user_id())->street,
                'cus_city' => user(user_id())->city,
                'cus_state' => user(user_id())->state,
                'cus_postcode' => user(user_id())->postal_code,
                'cus_country' => country(user(user_id())->country_id)->iso2,
                'cus_phone' => user(user_id())->calling_code . user(user_id())->phone,
                'cus_fax' => 'Not-Applicable',
                'ship_name' => user(user_id())->firstname . ' ' . user(user_id())->lastname,
                'ship_add1' => user(user_id())->city,
                'ship_add2' => user(user_id())->street,
                'ship_city' => user(user_id())->city,
                'ship_state' => user(user_id())->state,
                'ship_postcode' => user(user_id())->postal_code,
                'ship_country' => country(user(user_id())->country_id)->iso2,
                'desc' => company(1)->company_name,
                'success_url' => URLROOT . '/pmt_aamarpay/aamarpay_success',
                'fail_url' => URLROOT . '/pmt_aamarpay/aamarpay_fail',
                'cancel_url' => URLROOT . '/pmt_aamarpay/aamarpay_cancel',
                'opt_a' => '',
                'opt_b' => '',
                'opt_c' => '',
                'opt_d' => '',
                'signature_key' => $aamarpay_settings->aamarpay_signature_key);
            
            $fields_string = '';
            foreach ($fields as $key => $value) {
                $fields_string .= $key . '=' . $value . '&';
            }
            $fields_string = rtrim($fields_string, '&');
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_VERBOSE, true);
            curl_setopt($ch, CURLOPT_URL, $aamarpay_settings->aamarpay_url);
            curl_setopt($ch, CURLOPT_POST, count($fields));
            curl_setopt($ch, CURLOPT_POSTFIELDS, $fields_string);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            $url_forward = str_replace('"', '', stripslashes(curl_exec($ch)));
            curl_close($ch);
            
            echo '<html xmlns="http://www.w3.org/1999/xhtml">
      <head><script type="text/javascript">
        function closethisasap() { document.forms["redirectpost"].submit(); } 
      </script></head>
      <body onLoad="closethisasap();">
      
        <form name="redirectpost" method="post" action="' . $aamarpay_settings->aamarpay_url . '"></form>
      </body>
    </html>';
        }
        
        public function aamarpay_success()
        {
            if ($_POST['pay_status'] == "Successful") {
                $merTxnId = $_POST['mer_txnid'];
            }
            $curl_handle = curl_init();
            curl_setopt($curl_handle, CURLOPT_URL, $aamarpay_settings->aamarpay_verification_url . "?request_id=" . $merTxnId . "&store_id=" . $aamarpay_settings->aamarpay_store_id . "&signature_key=" . $aamarpay_settings->aamarpay_signature_key . "&type=json");
            
            curl_setopt($curl_handle, CURLOPT_VERBOSE, true);
            curl_setopt($curl_handle, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($curl_handle, CURLOPT_SSL_VERIFYPEER, false);
            $buffer = curl_exec($curl_handle);
            curl_close($curl_handle);
            $a = (array)json_decode($buffer);
            
            if ($a['pay_status'] == "Successful") {
                $explode = explode("|", $_SESSION['custom']);
                $data = [
                    'subscription_cost' => $a['amount'],
                    'subscription_uid' => uid(),
                    'transaction_id' => $a['pg_txnid'],
                    'payment_option_id' => payment_option_slug('aamarpay')->payment_option_id,
                    'subscription_added_by' => $explode[0],
                    'transaction_reference' => $a['mer_txnid'],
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
                        addActivityLog('subscription', $subscription_id, 'aamarpay_payment_added');
                        flash('user_message', 'subscriptions', 'aamarpay_payment_added');
                    } else {
                        flash('user_message', 'subscriptions', 'adding_aamarpay_payment_failed', 'danger');
                    }
                    redirect('subscriptions/show/' . $subscription_id);
                    die();
                } else {
                    redirect('subscriptions');
                }
            } else {
                flash('user_message', 'subscriptions', 'aamarpay_payment_transaction_failed', 'danger');
                redirect('subscriptions');
            }
            die();
        }
        
        public function aamarpay_fail()
        {
            flash('user_message', 'subscriptions', 'aamarpay_payment_transaction_failed', 'danger');
            redirect('subscriptions');
            die();
        }
        
        public function aamarpay_cancel()
        {
            flash('user_message', 'subscriptions', 'aamarpay_payment_transaction_cancelled', 'danger');
            redirect('subscriptions');
            die();
        }
        
        public function topup()
        {
            $aamarpay_live_enabled = $this->settingModel->getOptions('aamarpay_live_enabled');
            $aamarpay_settings = $this->settingModel->getAamarpaySettings($aamarpay_live_enabled->option_value);
            
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'order_currency' => cleanString($_POST['order_currency']),
                    'topup_cost' => cleanString($_POST['topup_cost'])
                ];
            }
            
            $fields = array(
                'store_id' => $aamarpay_settings->aamarpay_store_id,
                'amount' => $data['topup_cost'],
                'payment_type' => '',
                'currency' => getOption('default_currency'),
                'tran_id' => strtoupper(uid(10)),
                'cus_name' => user(user_id())->firstname . ' ' . user(user_id())->lastname,
                'cus_email' => user(user_id())->email,
                'cus_add1' => user(user_id())->city,
                'cus_add2' => user(user_id())->street,
                'cus_city' => user(user_id())->city,
                'cus_state' => user(user_id())->state,
                'cus_postcode' => user(user_id())->postal_code,
                'cus_country' => country(user(user_id())->country_id)->iso2,
                'cus_phone' => user(user_id())->calling_code . user(user_id())->phone,
                'cus_fax' => 'Not-Applicable',
                'ship_name' => user(user_id())->firstname . ' ' . user(user_id())->lastname,
                'ship_add1' => user(user_id())->city,
                'ship_add2' => user(user_id())->street,
                'ship_city' => user(user_id())->city,
                'ship_state' => user(user_id())->state,
                'ship_postcode' => user(user_id())->postal_code,
                'ship_country' => country(user(user_id())->country_id)->iso2,
                'desc' => company(1)->company_name,
                'success_url' => URLROOT . '/pmt_aamarpay/topup_success',
                'fail_url' => URLROOT . '/pmt_aamarpay/topup_fail',
                'cancel_url' => URLROOT . '/pmt_aamarpay/topup_cancel',
                'opt_a' => '',
                'opt_b' => '',
                'opt_c' => '',
                'opt_d' => '',
                'signature_key' => $aamarpay_settings->aamarpay_signature_key);
            
            $fields_string = '';
            foreach ($fields as $key => $value) {
                $fields_string .= $key . '=' . $value . '&';
            }
            $fields_string = rtrim($fields_string, '&');
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_VERBOSE, true);
            curl_setopt($ch, CURLOPT_URL, $aamarpay_settings->aamarpay_url);
            curl_setopt($ch, CURLOPT_POST, count($fields));
            curl_setopt($ch, CURLOPT_POSTFIELDS, $fields_string);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            $url_forward = str_replace('"', '', stripslashes(curl_exec($ch)));
            curl_close($ch);
            
            echo '<html xmlns="http://www.w3.org/1999/xhtml">
      <head><script type="text/javascript">
        function closethisasap() { document.forms["redirectpost"].submit(); } 
      </script></head>
      <body onLoad="closethisasap();">
      
        <form name="redirectpost" method="post" action="' . $aamarpay_settings->aamarpay_url . '"></form>
      </body>
    </html>';
        }
        
        public function topup_success()
        {
            if ($_POST['pay_status'] == "Successful") {
                $merTxnId = $_POST['mer_txnid'];
            }
            $curl_handle = curl_init();
            curl_setopt($curl_handle, CURLOPT_URL, $aamarpay_settings->aamarpay_verification_url . "?request_id=" . $merTxnId . "&store_id=" . $aamarpay_settings->aamarpay_store_id . "&signature_key=" . $aamarpay_settings->aamarpay_signature_key . "&type=json");
            
            curl_setopt($curl_handle, CURLOPT_VERBOSE, true);
            curl_setopt($curl_handle, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($curl_handle, CURLOPT_SSL_VERIFYPEER, false);
            $buffer = curl_exec($curl_handle);
            curl_close($curl_handle);
            $a = (array)json_decode($buffer);
            
            if ($a['pay_status'] == "Successful") {
                $explode = explode("|", $_SESSION['custom']);
                $data = [
                    'topup_cost' => $a['amount'],
                    'topup_uid' => uid(),
                    'transaction_id' => $a['pg_txnid'],
                    'payment_option_id' => payment_option_slug('aamarpay')->payment_option_id,
                    'topup_added_by' => $explode[0],
                    'transaction_reference' => $a['mer_txnid'],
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
                    addActivityLog('topup', $topup_id, 'aamarpay_payment_added');
                    flash('user_message', 'topups', 'aamarpay_payment_added');
                } else {
                    flash('user_message', 'topups', 'adding_aamarpay_payment_failed', 'danger');
                }
            } else {
                flash('user_message', 'topups', 'adding_aamarpay_payment_failed', 'danger');
            }
            redirect('topups');
            die();
        }
        
        public function topup_fail()
        {
            flash('user_message', 'topups', 'aamarpay_payment_transaction_failed', 'danger');
            redirect('topups');
            die();
        }
        
        public function topup_cancel()
        {
            flash('user_message', 'topups', 'aamarpay_payment_transaction_cancelled', 'danger');
            redirect('topups');
            die();
        }
        
    }
