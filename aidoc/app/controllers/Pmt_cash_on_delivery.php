<?php
    
    #[AllowDynamicProperties]
    class Pmt_cash_on_delivery extends Controller
    {
        public function __construct()
        {
            if (!isLoggedIn()) {
                logout();
            }
            require APPROOT . '/views/inc/load_models.php';
        }
        
        public function pay()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $data = [
                    'subscription_cost' => $_POST['subscription_cost'],
                    'subscription_uid' => uid(),
                    'transaction_id' => time() . user_id(),
                    'payment_option_id' => $_POST['payment_option_id'],
                    'subscription_added_by' => user_id(),
                    'transaction_reference' => NULL,
                    'package_id' => $_POST['package_id'],
                    'subscription_duration' => package($_POST['package_id'])->package_duration,
                    'duration_type' => package($_POST['package_id'])->package_duration_type,
                    'subscription_items' => json_encode(package($_POST['package_id']))
                ];
                if ($subscription_id = $this->subscriptionModel->addSubscriptionPayment($data)) {
                    if (getOption('approve_subscription_automatically') && payment_option($data['payment_option_id'])->payment_option_online == 1) {
                	if(affiliate_accepted($subscription_id)){
		                        $dataA = [
			                        'user_id' => user(subscription($subscription_id)->user_id)->referred_by,
			                        'affiliate_rule_id' => getOption('affiliate_rule_id'),
			                        'affiliate_commission_rate' => getOption('affiliate_commission_rate'),
			                        'subscription_id' => $subscription_id
			                    ];
		                        $this->affiliateModel->addAffiliate($dataA);
					}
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
                            'package_id' => $data['payment_option_id'],
                                    'old' => (int)user(user_id())->$out_type,
                                    'current' => $dataw[$out_type],
                            'user_package_history_comment' => json_encode(package($data['package_id'])),
                            'user_package_history_added_by' => user_id()
                        ];
                                $this->userModel->addUserPackageHistory($dataz);
                            }
                        $this->userModel->editUserRemaining($dataw);
                    sendEmail('SubscriptionPaid', user(user_id())->email, 'subscriptions', $subscription_id, user_id());
                    addActivityLog('subscription', $subscription_id, 'payment_added');
                    flash('user_message', 'subscriptions', 'payment_added');
                } else {
                    flash('user_message', 'subscriptions', 'adding_payment_failed', 'danger');
                }
            } else {
                flash('user_message', 'subscriptions', 'adding_payment_failed', 'danger');
            }
        }
        redirect('subscriptions');
        }
        
        public function topup()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $data = [
                    'topup_cost' => $_POST['topup_cost'],
                    'topup_uid' => uid(),
                    'transaction_id' => time() . user_id(),
                    'payment_option_id' => $_POST['payment_option_id'],
                    'topup_added_by' => user_id(),
                    'transaction_reference' => NULL,
                    'topup_plan_id' => $_POST['topup_plan_id'],
                    'topup_items' => json_encode(topup_plan($_POST['topup_plan_id']))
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
                    addActivityLog('topup', $topup_id, 'payment_added');
                    flash('user_message', 'topups', 'payment_added');
                } else {
                    flash('user_message', 'topups', 'adding_payment_failed', 'danger');
                }
            } else {
                flash('user_message', 'topups', 'adding_payment_failed', 'danger');
            }
            redirect('topups');
            die();
        }
        
    }
