<?php
    
    #[AllowDynamicProperties]
    class Pmt_sslcommerz extends Controller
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
            $sslcommerz_live_enabled = $this->settingModel->getOptions('sslcommerz_live_enabled');
            $sslcommerz_settings = $this->settingModel->getSslcommerzSettings($sslcommerz_live_enabled->option_value);
            $datay = [
                'sslcommerz_live_enabled' => $sslcommerz_live_enabled,
                'sslcommerz_settings' => $sslcommerz_settings,
            ];
            $post_data = array();
            $post_data['store_id'] = $sslcommerz_settings->sslcommerz_store_id;
            $post_data['store_passwd'] = $sslcommerz_settings->sslcommerz_password;
            $post_data['total_amount'] = package(cleanString($_POST['package_id']))->package_cost;
            $post_data['currency'] = getOption('default_currency');
            $post_data['tran_id'] = company(1)->company_name . uniqid();
            $post_data['success_url'] = URLROOT . "/pmt_sslcommerz/sslcommerz_success.php";
            $post_data['fail_url'] = URLROOT . "/pmt_sslcommerz/sslcommerz_fail.php";
            $post_data['cancel_url'] = URLROOT . "/pmt_sslcommerz/sslcommerz_cancel.php";
# $post_data['multi_card_name'] = "mastercard,visacard,amexcard";  # DISABLE TO DISPLAY ALL AVAILABLE

# EMI INFO
            $post_data['emi_option'] = "1";
            $post_data['emi_max_inst_option'] = "9";
            $post_data['emi_selected_inst'] = "9";

# CUSTOMER INFORMATION
            $post_data['cus_name'] = user(user_id())->firstname . ' ' . user(user_id())->lastname;
            $post_data['cus_email'] = user(user_id())->email;
            $post_data['cus_add1'] = user(user_id())->street;
            $post_data['cus_add2'] = user(user_id())->street;
            $post_data['cus_city'] = user(user_id())->city;
            $post_data['cus_state'] = user(user_id())->state;
            $post_data['cus_postcode'] = user(user_id())->postal_code;
            $post_data['cus_country'] = country(user(user_id())->country_id)->short_name;
            $post_data['cus_phone'] = "0" . user(user_id())->phone;
            $post_data['cus_fax'] = "0" . user(user_id())->phone;

# SHIPMENT INFORMATION
            $post_data['shipping_method'] = 'NO';
            $post_data['ship_name'] = company(1)->company_name;
            $post_data['ship_add1 '] = user(user_id())->street;
            $post_data['ship_add2'] = user(user_id())->street;
            $post_data['ship_city'] = user(user_id())->city;
            $post_data['ship_state'] = user(user_id())->state;
            $post_data['ship_postcode'] = user(user_id())->postal_code;
            $post_data['ship_country'] = country(user(user_id())->country_id)->short_name;

# PRODUCT INFORMATION
            $post_data['product_name'] = 'ecommerce';
            $post_data['product_category'] = 'online';
            $post_data['product_profile'] = 'general';


# CART PARAMETERS
            $post_data['cart'] = json_encode(array(
                array("product" => company(1)->company_name, "amount" => package(cleanString($_POST['package_id']))->package_cost)
            ));
            $post_data['product_amount'] = package(cleanString($_POST['package_id']))->package_cost;
            $post_data['vat'] = "0";
            $post_data['discount_amount'] = "0";
            $post_data['convenience_fee'] = "0";


# REQUEST SEND TO SSLCOMMERZ
            $direct_api_url = $sslcommerz_settings->sslcommerz_endpoint_url;
            
            $handle = curl_init();
            curl_setopt($handle, CURLOPT_URL, $direct_api_url);
            curl_setopt($handle, CURLOPT_TIMEOUT, 30);
            curl_setopt($handle, CURLOPT_CONNECTTIMEOUT, 30);
            curl_setopt($handle, CURLOPT_POST, 1);
            curl_setopt($handle, CURLOPT_POSTFIELDS, $post_data);
            curl_setopt($handle, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($handle, CURLOPT_SSL_VERIFYPEER, FALSE); # KEEP IT FALSE IF YOU RUN FROM LOCAL PC
            
            
            $content = curl_exec($handle);
            
            $code = curl_getinfo($handle, CURLINFO_HTTP_CODE);
            
            if ($code == 200 && !(curl_errno($handle))) {
                curl_close($handle);
                $sslcommerzResponse = $content;
            } else {
                curl_close($handle);
                echo "FAILED TO CONNECT WITH SSLCOMMERZ API";
                exit;
            }
# PARSE THE JSON RESPONSE
            $sslcz = json_decode($sslcommerzResponse, true);
            
            if (isset($sslcz['GatewayPageURL']) && $sslcz['GatewayPageURL'] != "") {
                # THERE ARE MANY WAYS TO REDIRECT - Javascript, Meta Tag or Php Header Redirect or Other
                # echo "<script>window.location.href = '". $sslcz['GatewayPageURL'] ."';</script>";
                echo "<meta http-equiv='refresh' content='0;url=" . $sslcz['GatewayPageURL'] . "'>";
                # header("Location: ". $sslcz['GatewayPageURL']);
                exit;
            } else {
                echo "JSON Data parsing error!";
            }
            
        }
        
        public function sslcommerz_success()
        {
            $sslcommerz_live_enabled = $this->settingModel->getOptions('sslcommerz_live_enabled');
            $sslcommerz_settings = $this->settingModel->getsslcommerzSettings($sslcommerz_live_enabled->option_value);
            
            $val_id = urlencode($_POST['val_id']);
            $store_id = urlencode($sslcommerz_settings->sslcommerz_store_id);
            $store_passwd = urlencode($sslcommerz_settings->sslcommerz_password);
            $requested_url = ($sslcommerz_settings->sslcommerz_validation_url . "?val_id=" . $val_id . "&store_id=" . $store_id . "&store_passwd=" . $store_passwd . "&v=1&format=json");
            
            $handle = curl_init();
            curl_setopt($handle, CURLOPT_URL, $requested_url);
            curl_setopt($handle, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($handle, CURLOPT_SSL_VERIFYHOST, false); # IF YOU RUN FROM LOCAL PC
            curl_setopt($handle, CURLOPT_SSL_VERIFYPEER, false); # IF YOU RUN FROM LOCAL PC
            
            $result = curl_exec($handle);
            
            $code = curl_getinfo($handle, CURLINFO_HTTP_CODE);
            
            if ($code == 200 && !(curl_errno($handle))) {
                # TO CONVERT AS OBJECT
                $result = json_decode($result);
                
                # TRANSACTION INFO
                $status = $result->status;
                $tran_date = $result->tran_date;
                $tran_id = $result->tran_id;
                $val_id = $result->val_id;
                $amount = $result->amount;
                $store_amount = $result->store_amount;
                $bank_tran_id = $result->bank_tran_id;
                $card_type = $result->card_type;
                
                $explode = explode("|", $_SESSION['custom']);
                $data = [
                    'subscription_cost' => $amount,
                    'subscription_uid' => uid(),
                    'transaction_id' => $tran_id,
                    'payment_option_id' => payment_option_slug('sslcommerz')->payment_option_id,
                    'subscription_added_by' => user_id(),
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
                            'user_id' => user_id(),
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
                        sendEmail('SubscriptionPaid', user(user_id())->email, 'subscriptions', $subscription_id, user_id());
                        addActivityLog('subscription', $subscription_id, 'sslcommerz_payment_added');
                        flash('user_message', 'subscriptions', 'sslcommerz_payment_added');
                    } else {
                        flash('user_message', 'subscriptions', 'adding_sslcommerz_payment_failed', 'danger');
                    }
                    redirect('subscriptions/show/' . $subscription_id);
                    die();
                } else {
                    redirect('subscriptions');
                }
            } else {
                flash('user_message', 'subscriptions', 'sslcommerz_payment_transaction_failed', 'danger');
                redirect('subscriptions');
            }
            die();
        }
        
        public function topup()
        {
            $sslcommerz_live_enabled = $this->settingModel->getOptions('sslcommerz_live_enabled');
            $sslcommerz_settings = $this->settingModel->getSslcommerzSettings($sslcommerz_live_enabled->option_value);
            $datay = [
                'sslcommerz_live_enabled' => $sslcommerz_live_enabled,
                'sslcommerz_settings' => $sslcommerz_settings,
            ];
            $post_data = array();
            $post_data['store_id'] = $sslcommerz_settings->sslcommerz_store_id;
            $post_data['store_passwd'] = $sslcommerz_settings->sslcommerz_password;
            $post_data['total_amount'] = topup_plan(cleanString($_POST['topup_plan_id']))->topup_plan_cost;
            $post_data['currency'] = getOption('default_currency');
            $post_data['tran_id'] = company(1)->company_name . uniqid();
            $post_data['success_url'] = URLROOT . "/pmt_sslcommerz/topup_success.php";
            $post_data['fail_url'] = URLROOT . "/pmt_sslcommerz/topup_fail.php";
            $post_data['cancel_url'] = URLROOT . "/pmt_sslcommerz/topup_cancel.php";
# $post_data['multi_card_name'] = "mastercard,visacard,amexcard";  # DISABLE TO DISPLAY ALL AVAILABLE

# EMI INFO
            $post_data['emi_option'] = "1";
            $post_data['emi_max_inst_option'] = "9";
            $post_data['emi_selected_inst'] = "9";

# CUSTOMER INFORMATION
            $post_data['cus_name'] = user(user_id())->firstname . ' ' . user(user_id())->lastname;
            $post_data['cus_email'] = user(user_id())->email;
            $post_data['cus_add1'] = user(user_id())->street;
            $post_data['cus_add2'] = user(user_id())->street;
            $post_data['cus_city'] = user(user_id())->city;
            $post_data['cus_state'] = user(user_id())->state;
            $post_data['cus_postcode'] = user(user_id())->postal_code;
            $post_data['cus_country'] = country(user(user_id())->country_id)->short_name;
            $post_data['cus_phone'] = "0" . user(user_id())->phone;
            $post_data['cus_fax'] = "0" . user(user_id())->phone;

# SHIPMENT INFORMATION
            $post_data['shipping_method'] = 'NO';
            $post_data['ship_name'] = company(1)->company_name;
            $post_data['ship_add1 '] = user(user_id())->street;
            $post_data['ship_add2'] = user(user_id())->street;
            $post_data['ship_city'] = user(user_id())->city;
            $post_data['ship_state'] = user(user_id())->state;
            $post_data['ship_postcode'] = user(user_id())->postal_code;
            $post_data['ship_country'] = country(user(user_id())->country_id)->short_name;

# PRODUCT INFORMATION
            $post_data['product_name'] = 'ecommerce';
            $post_data['product_category'] = 'online';
            $post_data['product_profile'] = 'general';


# CART PARAMETERS
            $post_data['cart'] = json_encode(array(
                array("product" => company(1)->company_name, "amount" => topup_plan(cleanString($_POST['topup_plan_id']))->topup_plan_cost)
            ));
            $post_data['product_amount'] = topup_plan(cleanString($_POST['topup_plan_id']))->topup_plan_cost;
            $post_data['vat'] = "0";
            $post_data['discount_amount'] = "0";
            $post_data['convenience_fee'] = "0";


# REQUEST SEND TO SSLCOMMERZ
            $direct_api_url = $sslcommerz_settings->sslcommerz_endpoint_url;
            
            $handle = curl_init();
            curl_setopt($handle, CURLOPT_URL, $direct_api_url);
            curl_setopt($handle, CURLOPT_TIMEOUT, 30);
            curl_setopt($handle, CURLOPT_CONNECTTIMEOUT, 30);
            curl_setopt($handle, CURLOPT_POST, 1);
            curl_setopt($handle, CURLOPT_POSTFIELDS, $post_data);
            curl_setopt($handle, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($handle, CURLOPT_SSL_VERIFYPEER, FALSE); # KEEP IT FALSE IF YOU RUN FROM LOCAL PC
            
            
            $content = curl_exec($handle);
            
            $code = curl_getinfo($handle, CURLINFO_HTTP_CODE);
            
            if ($code == 200 && !(curl_errno($handle))) {
                curl_close($handle);
                $sslcommerzResponse = $content;
            } else {
                curl_close($handle);
                echo "FAILED TO CONNECT WITH SSLCOMMERZ API";
                exit;
            }
# PARSE THE JSON RESPONSE
            $sslcz = json_decode($sslcommerzResponse, true);
            
            if (isset($sslcz['GatewayPageURL']) && $sslcz['GatewayPageURL'] != "") {
                # THERE ARE MANY WAYS TO REDIRECT - Javascript, Meta Tag or Php Header Redirect or Other
                # echo "<script>window.location.href = '". $sslcz['GatewayPageURL'] ."';</script>";
                echo "<meta http-equiv='refresh' content='0;url=" . $sslcz['GatewayPageURL'] . "'>";
                # header("Location: ". $sslcz['GatewayPageURL']);
                exit;
            } else {
                echo "JSON Data parsing error!";
            }
            
        }
        
        public function topup_success()
        {
            $sslcommerz_live_enabled = $this->settingModel->getOptions('sslcommerz_live_enabled');
            $sslcommerz_settings = $this->settingModel->getsslcommerzSettings($sslcommerz_live_enabled->option_value);
            
            $val_id = urlencode($_POST['val_id']);
            $store_id = urlencode($sslcommerz_settings->sslcommerz_store_id);
            $store_passwd = urlencode($sslcommerz_settings->sslcommerz_password);
            $requested_url = ($sslcommerz_settings->sslcommerz_validation_url . "?val_id=" . $val_id . "&store_id=" . $store_id . "&store_passwd=" . $store_passwd . "&v=1&format=json");
            
            $handle = curl_init();
            curl_setopt($handle, CURLOPT_URL, $requested_url);
            curl_setopt($handle, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($handle, CURLOPT_SSL_VERIFYHOST, false); # IF YOU RUN FROM LOCAL PC
            curl_setopt($handle, CURLOPT_SSL_VERIFYPEER, false); # IF YOU RUN FROM LOCAL PC
            
            $result = curl_exec($handle);
            
            $code = curl_getinfo($handle, CURLINFO_HTTP_CODE);
            
            if ($code == 200 && !(curl_errno($handle))) {
                # TO CONVERT AS OBJECT
                $result = json_decode($result);
                
                # TRANSACTION INFO
                $status = $result->status;
                $tran_date = $result->tran_date;
                $tran_id = $result->tran_id;
                $val_id = $result->val_id;
                $amount = $result->amount;
                $store_amount = $result->store_amount;
                $bank_tran_id = $result->bank_tran_id;
                $card_type = $result->card_type;
                
                $explode = explode("|", $_SESSION['custom']);
                $data = [
                    'topup_cost' => $amount,
                    'topup_uid' => uid(),
                    'transaction_id' => $tran_id,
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
                    addActivityLog('topup', $topup_id, 'sslcommerz_payment_added');
                    flash('user_message', 'topups', 'sslcommerz_payment_added');
                } else {
                    flash('user_message', 'topups', 'adding_sslcommerz_payment_failed', 'danger');
                }
            } else {
                flash('user_message', 'topups', 'sslcommerz_payment_transaction_failed', 'danger');
            }
            redirect('topups');
            die();
        }
        
    }
