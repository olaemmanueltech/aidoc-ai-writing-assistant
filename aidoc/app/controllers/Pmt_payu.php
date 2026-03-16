<?php
    
    #[AllowDynamicProperties]
    class Pmt_payu extends Controller
    {
        public function __construct()
        {
            if (!isLoggedIn()) {
                logout();
            }
            require APPROOT . '/views/inc/load_models.php';
        }
        
        public function payu_success()
        {
            $payu_money_live_enabled = $this->settingModel->getOptions('payu_money_live_enabled');
            $payu_money_settings = $this->settingModel->getPayuMoneySettings($payu_money_live_enabled->option_value);
            $postdata = $_POST;
            if (isset($postdata ['key'])) {
                $key = $postdata['key'];
                $txnid = $postdata['txnid'];
                $amount = $postdata['amount'];
                $productInfo = $postdata['productinfo'];
                $firstname = $postdata['firstname'];
                $email = $postdata['email'];
                $udf5 = $postdata['udf5'];
                $mihpayid = $postdata['mihpayid'];
                $status = $postdata['status'];
                $resphash = $postdata['hash'];
                //Calculate response hash to verify
                $keyString = $key . '|' . $txnid . '|' . $amount . '|' . $productInfo . '|' . $firstname . '|' . $email . '|||||' . $udf5 . '|||||';
                $keyArray = explode("|", $keyString);
                $reverseKeyArray = array_reverse($keyArray);
                $reverseKeyString = implode("|", $reverseKeyArray);
                $CalcHashString = strtolower(hash('sha521', $payu_money_settings->payu_money_merchant_salt . '|' . $status . '|' . $reverseKeyString));
                
                if ($status == 'success' && $resphash == $CalcHashString) {
                    $explode = explode("_", $productInfo);
                    $data = [
                        'subscription_cost' => $amount,
                        'subscription_uid' => uid(8),
                        'transaction_id' => $txnid,
                        'payment_option_id' => payment_option_slug('payu_money')->payment_option_id,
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
                            addActivityLog('subscription', $subscription_id, 'payu_money_payment_added');
                            flash('user_message', 'subscriptions', 'payu_money_payment_added');
                        } else {
                            flash('user_message', 'subscriptions', 'adding_payu_money_ayment_failed', 'danger');
                        }
                    } else {
                        flash('user_message', 'subscriptions', 'payu_money_payment_transaction_verification_failed', 'danger');
                    }
                } else {
                    flash('user_message', 'subscriptions', 'payu_money_payment_transaction_is_invalid', 'danger');
                }
                redirect('subscriptions/show/' . $subscription_id);
                die();
            }
        }
        
        public function payu_cancelled()
        {
            flash('user_message', 'subscriptions', 'payu_money_payment_transaction_has_been_cancelled', 'danger');
            redirect('subscriptions');
            die();
        }
        
        public function payu_failed()
        {
            flash('user_message', 'subscriptions', 'payu_money_payment_transaction_has_failed', 'danger');
            redirect('subscriptions');
            die();
        }
        
        public function topup_success()
        {
            $payu_money_live_enabled = $this->settingModel->getOptions('payu_money_live_enabled');
            $payu_money_settings = $this->settingModel->getPayuMoneySettings($payu_money_live_enabled->option_value);
            $postdata = $_POST;
            if (isset($postdata ['key'])) {
                $key = $postdata['key'];
                $txnid = $postdata['txnid'];
                $amount = $postdata['amount'];
                $productInfo = $postdata['productinfo'];
                $firstname = $postdata['firstname'];
                $email = $postdata['email'];
                $udf5 = $postdata['udf5'];
                $mihpayid = $postdata['mihpayid'];
                $status = $postdata['status'];
                $resphash = $postdata['hash'];
                //Calculate response hash to verify
                $keyString = $key . '|' . $txnid . '|' . $amount . '|' . $productInfo . '|' . $firstname . '|' . $email . '|||||' . $udf5 . '|||||';
                $keyArray = explode("|", $keyString);
                $reverseKeyArray = array_reverse($keyArray);
                $reverseKeyString = implode("|", $reverseKeyArray);
                $CalcHashString = strtolower(hash('sha521', $payu_money_settings->payu_money_merchant_salt . '|' . $status . '|' . $reverseKeyString));
                
                if ($status == 'success' && $resphash == $CalcHashString) {
                    $explode = explode("_", $productInfo);
                    $data = [
                        'topup_cost' => $amount,
                        'topup_uid' => uid(),
                        'transaction_id' => $txnid,
                        'payment_option_id' => payment_option_slug('payu_money')->payment_option_id,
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
                        addActivityLog('topup', $topup_id, 'payu_money_payment_added');
                        flash('user_message', 'topups', 'payu_money_payment_added');
                    } else {
                        flash('user_message', 'topups', 'adding_payu_money_payment_failed', 'danger');
                    }
                } else {
                    flash('user_message', 'topups', 'payu_money_payment_transaction_is_invalid', 'danger');
                }
            }
            redirect('topups');
            die();
        }
        
        public function topup_cancelled()
        {
            flash('user_message', 'topups', 'payu_money_payment_transaction_has_been_cancelled', 'danger');
            redirect('topups');
            die();
        }
        
        public function topup_failed()
        {
            flash('user_message', 'topups', 'payu_money_payment_transaction_has_failed', 'danger');
            redirect('topups');
            die();
        }
        
    }
