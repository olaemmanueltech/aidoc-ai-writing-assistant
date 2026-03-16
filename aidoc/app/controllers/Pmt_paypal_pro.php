<?php
    
    #[AllowDynamicProperties]
    class Pmt_paypal_pro extends Controller
    {
        public function __construct()
        {
            if (!isLoggedIn() && !isClientLoggedIn()) {
                logout();
            }
            require APPROOT . '/views/inc/load_models.php';
        }
        
        public function index($silence = NULL)
        {
//silence
        }
        
        public function paypal_pro()
        {
            $paypal_live_enabled = $this->settingModel->getOptions('paypal_pro_live_enabled');
            $paypal_settings = $this->settingModel->getPaypalProSettings($paypal_live_enabled->option_value);
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $data = [
                    'firstname' => cleanString($_POST['firstname']),
                    'lastname' => cleanString($_POST['lastname']),
                    'email' => cleanString($_POST['email']),
                    'phone' => cleanString($_POST['phone']),
                    'card_number' => cleanString(str_replace(" ", "", $_POST['credit_card'])),
                    'cvv' => cleanString($_POST['cvv']),
                    'expiration_month' => cleanString($_POST['expiration_month']),
                    'expiration_year' => cleanString($_POST['expiration_year']),
                    'package_id' => $_POST['package_id'],
                    'paypal_live_enabled' => $paypal_live_enabled,
                    'paypal_settings' => $paypal_settings
                ];
                require_once APPROOT . '/third_party/paypal/PaypalPro.php';
                $paypal = new PaypalPro;
                $paypalParams = array(
                    'paymentAction' => 'Sale',
                    'amount' => package($data['package_id'])->package_cost,
                    'currencyCode' => getOption('default_currency'),
                    'creditCardType' => '',
                    'creditCardNumber' => $data['card_number'],
                    'expMonth' => $data['expiration_month'],
                    'expYear' => $data['expiration_year'],
                    'cvv' => $data['cvv'],
                    'firstName' => $data['firstname'],
                    'lastName' => $data['lastname'],
                    'city' => $_POST['city'],
                    'zip' => $_POST['zipcode'],
                    'countryCode' => country($_POST['country_id'])->iso2,
                );
                $configOptions = array(
                    'apiUsername' => $paypal_settings->paypal_pro_username,
                    'apiPassword' => $paypal_settings->paypal_pro_password,
                    'apiSignature' => $paypal_settings->paypal_pro_signature,
                    'apiEndpoint' => $paypal_settings->paypal_pro_endpoint,
                    'subject' => '',
                    'authToken' => '',
                    'authSignature' => '',
                    'authTimestamp' => '',
                    'useProxy' => FALSE,
                    'proxyHost' => '127.0.0.1',
                    'proxyPort' => 808,
                    'paypalURL' => $paypal_settings->paypal_pro_url,
                    'version' => '65.1',
                    'ackSuccess' => 'SUCCESS',
                    'ackSuccessWarning' => 'SUCCESSWITHWARNING',
                );
                $response = $paypal->paypalCall($paypalParams, $configOptions);
                
                $paymentStatus = strtoupper($response["ACK"]);
                if ($paymentStatus == "SUCCESS") {
                    $data = [
                        'subscription_cost' => $response['AMT'],
                        'subscription_uid' => uid(),
                        'transaction_id' => $response['TRANSACTIONID'],
                        'payment_option_id' => payment_option_slug('paypal_pro')->payment_option_id,
                        'subscription_added_by' => user_id(),
                        'transaction_reference' => NULL,
                        'package_id' => $data['package_id'],
                        'subscription_duration' => package($data['package_id'])->package_duration,
                        'duration_type' => package($data['package_id'])->package_duration_type,
                        'subscription_items' => json_encode(package($data['package_id']))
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
                                'user_id' => user_id(),
                                'user_remaining_words' => (int)user(user_id())->user_remaining_words + (int)json_decode(subscription($subscription_id)->subscription_items)->package_words,
                                'user_remaining_images' => (int)user(user_id())->user_remaining_images + (int)json_decode(subscription($subscription_id)->subscription_items)->package_images
                            ];
					foreach (package_types() as $type) {
                                $out_type = 'user_remaining_' . $type;
                            $dataz = [
                                'user_id' => user_id(),
                                'type' => 'words',
                                'transaction_type' => 'in',
                                'package_id' => $data['package_id'],
                                    'old' => (int)user(user_id())->$out_type,
                                    'current' => $dataw[$out_type],
                                'user_package_history_comment' => json_encode(package($data['package_id'])),
                                'user_package_history_added_by' => user_id()
                            ];
                                $this->userModel->addUserPackageHistory($dataz);
                            }
                            $this->userModel->editUserRemaining($dataw);
							}
                            sendEmail('SubscriptionPaid', user(user_id())->email, 'subscriptions', $subscription_id, user_id());
                            addActivityLog('subscription', $subscription_id, 'paypal_pro_payment_added');
                            flash('user_message', 'subscriptions', 'paypal_pro_payment_added');
                        } else {
                            flash('user_message', 'subscriptions', 'adding_paypal_pro_payment_failed', 'danger');
                        }
                        redirect('subscriptions/show/' . $subscription_id);
                        die();
                    } else {
                        redirect('subscriptions');
                    }
                } else {
                    flash('user_message', 'subscriptions', 'paypal_pro_payment_transaction_failed', 'danger');
                    redirect('subscriptions');
                }
                die();
            }
        }
        
        public function topup()
        {
            $paypal_live_enabled = $this->settingModel->getOptions('paypal_pro_live_enabled');
            $paypal_settings = $this->settingModel->getPaypalProSettings($paypal_live_enabled->option_value);
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $data = [
                    'firstname' => cleanString($_POST['firstname']),
                    'lastname' => cleanString($_POST['lastname']),
                    'email' => cleanString($_POST['email']),
                    'phone' => cleanString($_POST['phone']),
                    'card_number' => cleanString(str_replace(" ", "", $_POST['credit_card'])),
                    'cvv' => cleanString($_POST['cvv']),
                    'expiration_month' => cleanString($_POST['expiration_month']),
                    'expiration_year' => cleanString($_POST['expiration_year']),
                    'topup_plan_id' => $_POST['topup_plan_id'],
                    'paypal_live_enabled' => $paypal_live_enabled,
                    'paypal_settings' => $paypal_settings
                ];
                require_once APPROOT . '/third_party/paypal/PaypalPro.php';
                $paypal = new PaypalPro;
                $paypalParams = array(
                    'paymentAction' => 'Sale',
                    'amount' => topup_plan($data['topup_plan_id'])->topup_plan_cost,
                    'currencyCode' => getOption('default_currency'),
                    'creditCardType' => '',
                    'creditCardNumber' => $data['card_number'],
                    'expMonth' => $data['expiration_month'],
                    'expYear' => $data['expiration_year'],
                    'cvv' => $data['cvv'],
                    'firstName' => $data['firstname'],
                    'lastName' => $data['lastname'],
                    'city' => $_POST['city'],
                    'zip' => $_POST['zipcode'],
                    'countryCode' => country($_POST['country_id'])->iso2,
                );
                $configOptions = array(
                    'apiUsername' => $paypal_settings->paypal_pro_username,
                    'apiPassword' => $paypal_settings->paypal_pro_password,
                    'apiSignature' => $paypal_settings->paypal_pro_signature,
                    'apiEndpoint' => $paypal_settings->paypal_pro_endpoint,
                    'subject' => '',
                    'authToken' => '',
                    'authSignature' => '',
                    'authTimestamp' => '',
                    'useProxy' => FALSE,
                    'proxyHost' => '127.0.0.1',
                    'proxyPort' => 808,
                    'paypalURL' => $paypal_settings->paypal_pro_url,
                    'version' => '65.1',
                    'ackSuccess' => 'SUCCESS',
                    'ackSuccessWarning' => 'SUCCESSWITHWARNING',
                );
                $response = $paypal->paypalCall($paypalParams, $configOptions);
                var_dump($response);
                $paymentStatus = strtoupper($response["ACK"]);
                if ($paymentStatus == "SUCCESS") {
                    
                    $data = [
                        'topup_cost' => $response['AMT'],
                        'topup_uid' => uid(),
                        'transaction_id' => $response['TRANSACTIONID'],
                        'payment_option_id' => payment_option_slug('paypal_pro')->payment_option_id,
                        'topup_added_by' => user_id(),
                        'transaction_reference' => NULL,
                        'topup_plan_id' => $data['topup_plan_id'],
                        'topup_items' => json_encode(topup_plan($data['topup_plan_id']))
                    ];
                    if ($topup_id = $this->topupModel->addTopupPayment($data)) {
                    if (getOption('approve_subscription_automatically') && payment_option($data['payment_option_id'])->payment_option_online == 1) {
                        $out_type = 'user_remaining_' . topup_plan($data['topup_plan_id'])->topup_plan_type;
                        $dataw = [
                            'user_id' => user_id(),
                            'user_remaining_words' => (int)user(user_id())->user_remaining_words + topup_items_quantities($data['topup_plan_id'])->package_words,
                            'user_remaining_images' => (int)user(user_id())->user_remaining_images + topup_items_quantities($data['topup_plan_id'])->package_images
                        ];
                        
                        $dataz = [
                            'user_id' => user_id(),
                            'type' => topup_plan($data['topup_plan_id'])->topup_plan_type,
                            'transaction_type' => 'topup',
                            'package_id' => has_valid_subscription(user_id())->package_id,
                            'old' => (int)user(user_id())->$out_type,
                            'current' => (int)user(user_id())->$out_type + (int)topup_plan($data['topup_plan_id'])->topup_plan_quantity,
                            'user_package_history_comment' => json_encode(topup_plan($data['topup_plan_id'])),
                            'user_package_history_added_by' => user_id()
                        ];
                        $this->userModel->addUserPackageHistory($dataz);
                        $this->userModel->editUserRemaining($dataw);
                    }
                        sendEmail('TopupPaid', user(user_id())->email, 'topups', $topup_id, user_id());
                        addActivityLog('topup', $topup_id, 'paypal_pro_payment_added');
                        flash('user_message', 'topups', 'paypal_pro_payment_added');
                    } else {
                        flash('user_message', 'topups', 'adding_paypal_pro_payment_failed', 'danger');
                    }
                } else {
                    flash('user_message', 'topups', 'paypal_pro_payment_transaction_failed', 'danger');
                }
                redirect('topups');
                die();
            }
        }
        
        
    }
