<?php
    
    #[AllowDynamicProperties]
    class Pmt_authorize_net extends Controller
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
            $authorize_net_live_enabled = $this->settingModel->getOptions('authorize_net_live_enabled');
            $authorize_net_settings = $this->settingModel->getAuthorizeNetSettings($authorize_net_live_enabled->option_value);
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
                    'authorize_net_live_enabled' => $authorize_net_live_enabled,
                    'authorize_net_settings' => $authorize_net_settings
                ];
                require(APPROOT . '/third_party/authorize_net/AuthnetAIM.class.php');
                try {
                    $invoicea = substr(time(), 0, 6);
                    $tax = 0.00;
                    $payment = new AuthnetAIM($authorize_net_settings->authorize_net_login_id, $authorize_net_settings->authorize_net_transaction_key, true);
                    $payment->setTransaction($data['card_number'], $data['expiration_month'] . '/' . $data['expiration_year'], package($data['package_id'])->package_cost, $data['cvv'], $invoicea, $tax);
                    $payment->setParameter("x_duplicate_window", 180);
                    $payment->setParameter("x_cust_id", user_id());
                    $payment->setParameter("x_customer_ip", ip_address());
                    $payment->setParameter("x_email", $data['email']);
                    $payment->setParameter("x_email_customer", FALSE);
                    $payment->setParameter("x_first_name", $data['firstname']);
                    $payment->setParameter("x_last_name", $data['lastname']);
                    $payment->setParameter("x_address", user(user_id())->street);
                    $payment->setParameter("x_city", user(user_id())->city);
                    $payment->setParameter("x_state", user(user_id())->state);
                    $payment->setParameter("x_zip", user(user_id())->zip_code);
                    $payment->setParameter("x_phone", $data['phone']);
                    $payment->setParameter("x_ship_to_first_name", $data['firstname']);
                    $payment->setParameter("x_ship_to_last_name", $data['lastname']);
                    $payment->setParameter("x_ship_to_address", user(user_id())->street);
                    $payment->setParameter("x_ship_to_city", user(user_id())->city);
                    $payment->setParameter("x_ship_to_state", user(user_id())->state);
                    $payment->setParameter("x_ship_to_zip", user(user_id())->zip_code);
                    $payment->setParameter("x_description", 'order');
                    $payment->process();
                    
                    if ($payment->isApproved()) {
                        $approval_code = $payment->getAuthCode();
                        $avs_result = $payment->getAVSResponse();
                        $cvv_result = $payment->getCVVResponse();
                        $transaction_id = $payment->getTransactionID();
                        $data = [
                            'subscription_cost' => package($data['package_id'])->package_cost,
                            'subscription_uid' => uid(),
                            'transaction_id' => $transaction_id,
                            'payment_option_id' => payment_option_slug('authorize_net')->payment_option_id,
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
                                addActivityLog('subscription', $subscription_id, 'authorize_net_payment_added');
                                flash('user_message', 'subscriptions', 'authorize_net_payment_added');
                            } else {
                                flash('user_message', 'subscriptions', 'adding_authorize_net_payment_failed', 'danger');
                            }
                            redirect('subscriptions/show/' . $subscription_id);
                            die();
                        } else {
                            flash('user_message', 'subscriptions', 'authorize_net_payment_transaction_failed', 'danger');
                            redirect('subscriptions');
                            die();
                        }
                    } elseif ($payment->isDeclined()) {
                        flash('user_message', 'subscriptions', 'authorize_net_payment_declined', 'danger');
                    } elseif ($payment->isError()) {
                        flash('user_message', 'subscriptions', 'authorize_net_payment_error', 'danger');
                    } else {
                        flash('user_message', 'subscriptions', 'unknown_error_from_authorize_net', 'danger');
                    }
                    redirect('subscriptions');
                    die();
                } catch (AuthnetAIMException $e) {
                    flash('user_message', 'subscriptions', 'authorize_net_authorization_error', 'danger');
                    redirect('subscriptions');
                }
            }
        }
        
        public function topup()
        {
            $authorize_net_live_enabled = $this->settingModel->getOptions('authorize_net_live_enabled');
            $authorize_net_settings = $this->settingModel->getAuthorizeNetSettings($authorize_net_live_enabled->option_value);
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
                    'authorize_net_live_enabled' => $authorize_net_live_enabled,
                    'authorize_net_settings' => $authorize_net_settings
                ];
                require(APPROOT . '/third_party/authorize_net/AuthnetAIM.class.php');
                try {
                    $invoicea = substr(time(), 0, 6);
                    $tax = 0.00;
                    $payment = new AuthnetAIM($authorize_net_settings->authorize_net_login_id, $authorize_net_settings->authorize_net_transaction_key, true);
                    $payment->setTransaction($data['card_number'], $data['expiration_month'] . '/' . $data['expiration_year'], topup_plan($data['topup_plan_id'])->topup_plan_cost, $data['cvv'], $invoicea, $tax);
                    $payment->setParameter("x_duplicate_window", 180);
                    $payment->setParameter("x_cust_id", user_id());
                    $payment->setParameter("x_customer_ip", ip_address());
                    $payment->setParameter("x_email", $data['email']);
                    $payment->setParameter("x_email_customer", FALSE);
                    $payment->setParameter("x_first_name", $data['firstname']);
                    $payment->setParameter("x_last_name", $data['lastname']);
                    $payment->setParameter("x_address", user(user_id())->street);
                    $payment->setParameter("x_city", user(user_id())->city);
                    $payment->setParameter("x_state", user(user_id())->state);
                    $payment->setParameter("x_zip", user(user_id())->zip_code);
                    $payment->setParameter("x_phone", $data['phone']);
                    $payment->setParameter("x_ship_to_first_name", $data['firstname']);
                    $payment->setParameter("x_ship_to_last_name", $data['lastname']);
                    $payment->setParameter("x_ship_to_address", user(user_id())->street);
                    $payment->setParameter("x_ship_to_city", user(user_id())->city);
                    $payment->setParameter("x_ship_to_state", user(user_id())->state);
                    $payment->setParameter("x_ship_to_zip", user(user_id())->zip_code);
                    $payment->setParameter("x_description", 'order');
                    $payment->process();
                    
                    if ($payment->isApproved()) {
                        $approval_code = $payment->getAuthCode();
                        $avs_result = $payment->getAVSResponse();
                        $cvv_result = $payment->getCVVResponse();
                        $transaction_id = $payment->getTransactionID();
                        $data = [
                            'topup_cost' => topup_plan($data['topup_plan_id'])->topup_plan_cost,
                            'topup_uid' => uid(),
                            'transaction_id' => $transaction_id,
                            'payment_option_id' => payment_option_slug('authorize_net')->payment_option_id,
                            'topup_added_by' => user_id(),
                            'transaction_reference' => $a['mer_txnid'],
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
                            addActivityLog('topup', $topup_id, 'authorize_net_payment_added');
                            flash('user_message', 'topups', 'authorize_net_payment_added');
                        } else {
                            flash('user_message', 'topups', 'adding_authorize_net_payment_failed', 'danger');
                        }
                    } elseif ($payment->isDeclined()) {
                        flash('user_message', 'topups', 'authorize_net_payment_declined', 'danger');
                    } elseif ($payment->isError()) {
                        flash('user_message', 'topups', 'authorize_net_payment_error', 'danger');
                    } else {
                        flash('user_message', 'topups', 'unknown_error_from_authorize_net', 'danger');
                    }
                    redirect('topups');
                    die();
                } catch (AuthnetAIMException $e) {
                    flash('user_message', 'topups', 'authorize_net_authorization_error', 'danger');
                    redirect('topups');
                }
            }
        }
        
        
    }
