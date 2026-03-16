<?php
    
    #[AllowDynamicProperties]
    class Subscriptions extends Controller
    {
        public function __construct()
        {
            if (!isLoggedIn()) {
                logout();
            }
            require APPROOT . '/views/inc/load_models.php';
        }
        
        public function index($type = NULL)
        {
            $data = [
                'subscriptions' => subscriptions()
            ];
            $this->view('subscriptions/index', $data);
        }
        
        public function show($id = NULL)
        {
            $subscription = subscription($id);
            if (empty($subscription)) {
                redirect(404);
            }
            $data = [
                'subscription' => $subscription
            ];
            $this->view('subscriptions/show', $data);
        }
        
        public function approve($id = NULL)
        {
            if (!isSuperAdmin()) {
                redirect(404);
                die();
            }
            $subscription = subscription($id);
            if (empty($subscription)) {
                redirect(404);
            }
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                $_GET = sanitize_get();
                if (in_array($subscription->subscription_status_id, array('2', '3'))) {
                    flash('user_message', 'subscriptions', 'subscription_already_processed', 'danger');
                    redirect('subscriptions/show/' . $id);
                    die();
                } else {
                    $data = [
                        'subscription_id' => $id,
                        'subscription_status_id' => '2',
                        'subscription_date_activated' => now(),
                        'subscription' => $subscription
                    ];
                    if ($this->subscriptionModel->updateSubscriptionStatus($data)) {
                        $this->subscriptionModel->updateSubscriptionDateActivated($data);
                	if(affiliate_accepted($id)){
                        $dataA = [
	                        'user_id' => user($subscription->user_id)->referred_by,
	                        'affiliate_rule_id' => getOption('affiliate_rule_id'),
	                        'affiliate_commission_rate' => getOption('affiliate_commission_rate'),
	                        'subscription_id' => $id
	                    ];
                        $this->affiliateModel->addAffiliate($dataA);
					}
                    $dataw = [
                        'user_id' => $subscription->user_id,
                        'user_remaining_words' => (int)user($subscription->user_id)->user_remaining_words + (int)json_decode(subscription($id)->subscription_items)->package_words,
                        'user_remaining_images' => (int)user($subscription->user_id)->user_remaining_images + (int)json_decode(subscription($id)->subscription_items)->package_images
                    ];
					foreach (package_types() as $type) {
                                $out_type = 'user_remaining_' . $type;
                        $dataz = [
                            'user_id' => $subscription->user_id,
                            'type' => 'words',
                            'transaction_type' => 'in',
                            'package_id' => $subscription->package_id,
                            'old' => (int)user($subscription->user_id)->$out_type,
                            'current' => $dataw[$out_type],
                            'user_package_history_comment' => json_encode(package($subscription->package_id)),
                            'user_package_history_added_by' => user_id()
                        ];
                                $this->userModel->addUserPackageHistory($dataz);
                            }
                        $this->userModel->editUserRemaining($dataw);
                        sendEmail('SubscriptionApproved', user($data['subscription']->subscription_added_by)->email, 'subscriptions', $id);
                        addActivityLog('subscription', $id, 'subscription_approved');
                        flash('user_message', 'subscriptions', 'subscription_approved');
                    } else {
                        flash('user_message', 'subscriptions', 'approving_subscription_failed', 'danger');
                    }
                    redirect('subscriptions/show/' . $id);
                    die();
                }
            } else {
                redirect('subscriptions');
            }
        }
        
        public function cancel($id = NULL)
        {
            $subscription = subscription($id);
            if (empty($subscription) || $subscription->user_id!=user_id() || $subscription->subscription_added_by!=user_id()) {
                redirect(404);
            }
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                $_GET = sanitize_get();
                if (in_array($subscription->subscription_status_id, array('3'))) {
                    flash('user_message', 'subscriptions', 'subscription_already_cancelled', 'danger');
                    redirect('subscriptions/show/' . $id);
                    die();
                } else {
                    $data = [
                        'subscription_id' => $id,
                        'subscription_status_id' => '3',
                        'subscription_date_cancelled' => now(),
                        'subscription' => $subscription
                    ];
                    if ($this->subscriptionModel->updateSubscriptionStatus($data)) {
                    	$this->subscriptionModel->updateSubscriptionDateCancelled($data);
                        sendEmail('SubscriptionCancelled', user($data['subscription']->subscription_added_by)->email, 'subscriptions', $id);
                        addActivityLog('subscription', $id, 'subscription_cancelled');
                        flash('user_message', 'subscriptions', 'subscription_cancelled');
                    } else {
                        flash('user_message', 'subscriptions', 'cancelling_subscription_failed', 'danger');
                    }
                    redirect('subscriptions/show/' . $id);
                    die();
                }
            } else {
                redirect('subscriptions');
            }
        }
        
        public function record_payment($id = NULL)
        {
            if (!isSuperAdmin()) {
                redirect(404);
                die();
            }
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                if ($_POST['plan_type'] == 'sales') {
                    $plan = $this->planModel->getSalesPlanById($id);
                } elseif ($_POST['plan_type'] == 'expense') {
                    $plan = $this->planModel->getExpensePlanById($id);
                } elseif ($_POST['plan_type'] == 'sms') {
                    $plan = $this->planModel->getSmsPlanById($id);
                } elseif ($_POST['plan_type'] == 'email') {
                    $plan = $this->planModel->getEmailPlanById($id);
                }
                $data = [
                    'company_id' => cleanString($_POST['company_id']),
                    'subscription_cost' => cleanString($_POST['amount_added']),
                    'amount_to_pay' => cleanString($_POST['subscription_cost']),
                    'subscription_uid' => cleanString($_POST['subscription_uid']),
                    'transaction_id' => cleanString($_POST['transaction_id']),
                    'payment_option_id' => cleanString($_POST['payment_option_id']),
                    'user_id' => company_owner(cleanString($_POST['company_id']))->user_id,
                    'subscription_added_by' => user_id(),
                    'transaction_reference' => NULL,
                    'plan_type' => cleanString($_POST['plan_type']),
                    'plan_id' => cleanString($_POST['plan_id']),
                    'subscription_duration' => cleanString($_POST['plan_duration']),
                    'plan_duration' => cleanString($_POST['plan_duration']),
                    'duration_type' => cleanString($_POST['duration_type']),
                    'subscription_items' => cleanString($_POST['subscription_items']),
                    'plan' => $plan
                ];
                if (empty($data['payment_option_id'])) {
                    $data['input_error'][] = 'please_enter_payment_mode';
                }
                if (!is_numeric($data['subscription_cost'])) {
                    $data['input_error'][] = 'amount_paid_only_numbers_accepted';
                }
                if (!empty(subscription_payment_by_transaction_id($data['transaction_id']))) {
                    $data['input_error'][] = 'unique_number_already_exists';
                }
                if ($data['subscription_cost'] != $data['amount_to_pay']) {
                    $data['input_error'][] = 'amount_paid_is_not_equal_to_subscription_cost';
                }
                if (empty($data['input_error'])) {
                    if ($subscription_id = $this->subscriptionModel->addSubscriptionPayment($data)) {
                        sendEmail('SubscriptionPaid', user(user_id())->email, 'subscriptions', $subscription_id, user_id());
                        addActivityLog('subscription', $subscription_id, 'subscription_payment_recorded');
                        flash('user_message', 'subscriptions', 'subscription_payment_recorded');
                    } else {
                        flash('user_message', 'subscriptions', 'subscription_payment_recording_failed', 'danger');
                    }
                    redirect('subscriptions/show/' . $subscription_id);
                    die();
                }
                $this->view('plans/choose', $data);
            }
            $this->view('plans');
        }
        
    }
