<?php
    
    #[AllowDynamicProperties]
    class Pmt_voguepay extends Controller
    {
        public function __construct()
        {
            if (!isLoggedIn()) {
                logout();
            }
            require APPROOT . '/views/inc/load_models.php';
        }
        
        public function voguepay_callback()
        {
            //get the full transaction details as an json from voguepay
            $json = file_get_contents('https://voguepay.com/?v_transaction_id=' . $_GET['v_transaction_id'] . '&type=json');
            //create new array to store our transaction detail
            $transaction = json_decode($json, true);
            if ($transaction['status'] == "Approved") {
                $explode = explode("|", $_SESSION['custom']);
                $data = [
                    'subscription_cost' => $transaction['total'],
                    'subscription_uid' => uid(),
                    'transaction_id' => $transaction['transaction_id'],
                    'payment_option_id' => payment_option_slug('voguepay')->payment_option_id,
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
                            'user_package_history_added_by' => $explode[0]
                        ];
                                $this->userModel->addUserPackageHistory($dataz);
                            }
                        $this->userModel->editUserRemaining($dataw);
						}
                        sendEmail('SubscriptionPaid', user($explode[0])->email, 'subscriptions', $subscription_id, $explode[0]);
                        addActivityLog('subscription', $subscription_id, 'voguepay_payment_added');
                        flash('user_message', 'subscriptions', 'voguepay_payment_added');
                    } else {
                        flash('user_message', 'subscriptions', 'adding_voguepay_payment_failed', 'danger');
                    }
                    redirect('subscriptions/show/' . $subscription_id);
                    die();
                } else {
                    redirect('subscriptions');
                }
            } else {
                flash('user_message', 'subscriptions', 'voguepay_payment_transaction_failed', 'danger');
                redirect('subscriptions');
            }
            die();
            
        }
        
        public function topup_callback()
        {
            //get the full transaction details as an json from voguepay
            $json = file_get_contents('https://voguepay.com/?v_transaction_id=' . $_GET['v_transaction_id'] . '&type=json');
            //create new array to store our transaction detail
            $transaction = json_decode($json, true);
            if ($transaction['status'] == "Approved") {
                $explode = explode("|", $_SESSION['custom']);
                $data = [
                    'topup_cost' => $transaction['total'],
                    'topup_uid' => uid(),
                    'transaction_id' => $transaction['transaction_id'],
                    'payment_option_id' => payment_option_slug('voguepay')->payment_option_id,
                    'topup_added_by' => $explode[0],
                    'transaction_reference' => $response->merchant_reference,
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
                    addActivityLog('topup', $topup_id, 'voguepay_payment_added');
                    flash('user_message', 'topups', 'voguepay_payment_added');
                } else {
                    flash('user_message', 'topups', 'adding_voguepay_payment_failed', 'danger');
                }
            } else {
                flash('user_message', 'topups', 'voguepay_payment_transaction_failed', 'danger');
            }
            redirect('topups');
            die();
            
        }
