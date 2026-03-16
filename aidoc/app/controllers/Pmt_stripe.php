<?php
    
    #[AllowDynamicProperties]
    class Pmt_stripe extends Controller
    {
        public function __construct()
        {
            if (!isLoggedIn()) {
                logout();
            }
            require APPROOT . '/views/inc/load_models.php';
        }
        
        public function stripe_charge()
        {
            $stripe_live_enabled = $this->settingModel->getOptions('stripe_live_enabled');
            $stripe_settings = $this->settingModel->getStripeSettings($stripe_live_enabled->option_value);
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                require_once APPROOT . '/third_party/stripe/config.php';
                $accepted_currencies_array = array_map('trim', explode(',', payment_option_slug('stripe')->payment_option_zero_decimal_currencies));
                if (in_array(getOption('default_currency'), $accepted_currencies_array)) {
                    $amount_in_cents = $_SESSION['subscription_cost'];
                } else {
                    $amount_in_cents = $_SESSION['subscription_cost'] * 100;
                }
                
                $token = $_POST['stripeToken'];
                
                try{
	                \Stripe\Stripe::setApiKey($stripe_settings->stripe_secret_key);
	                
	                $customer = \Stripe\Customer::create(array(
	                    'name' => user(user_id())->firstname . ' ' . user(user_id())->lastname,
	                    'description' => company(1)->company_name,
	                    'email' => user(user_id())->email,
	                    'source' => $token,
	                    "address" => ["city" => user(user_id())->city, "country" => country(user(user_id())->country_id)->short_name, "line1" => user(user_id())->street, "line2" => "", "postal_code" => user(user_id())->zip_code, "state" => user(user_id())->state]
	                ));
	                
	                $charge = \Stripe\Charge::create(array(
	                    'customer' => $customer->id,
	                    'amount' => $amount_in_cents,
	                    'currency' => getOption('default_currency'),
	                    'description' => company(1)->company_name,
	                    'metadata' => array(
	                        'order_id' => $_SESSION['custom']
	                    )
	                ));
	                
	                $transaction_id = $charge->id;
	                $amountX = $charge->amount;
	                if (in_array(getOption('default_currency'), $accepted_currencies_array)) {
	                    $amount = $amountX;
	                } else {
	                    $amount = $amountX / 100;
	                }
	                $explode = explode("|", $charge->metadata->order_id);
	                $data = [
	                    'subscription_cost' => $amount,
	                    'subscription_uid' => uid(),
	                    'transaction_id' => $transaction_id,
	                    'payment_option_id' => payment_option_slug('stripe')->payment_option_id,
	                    'subscription_added_by' => user_id(),
	                    'transaction_reference' => NULL,
	                    'package_id' => $explode[1],
	                    'subscription_duration' => package($explode[1])->package_duration,
	                    'duration_type' => package($explode[1])->package_duration_type,
	                    'subscription_items' => json_encode(package($explode[1]))
	                ];
	                if (!empty($data['transaction_id'])) {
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
	                        addActivityLog('subscription', $subscription_id, 'stripe_payment_added');
	                        flash('user_message', 'subscriptions', 'stripe_payment_added');
	                        redirect('subscriptions/show/' . $subscription_id);
	                    } else {
	                        flash('user_message', 'subscriptions', 'adding_stripe_payment_failed', 'danger');
	                        redirect('subscriptions');
	                    }
	                } else {
	                    flash('user_message', 'subscriptions', 'stripe_payment_transaction_failed', 'danger');
	                    redirect('subscriptions');
	                }
			    } catch (InvalidRequestException $e) {
				    // Check if the error message contains the specific error you want to catch    
				    flash('user_message', 'subscriptions', $e->getMessage(), 'danger');
				    redirect('subscriptions');
				} catch (\Exception $e) {
				    // Handle other exceptions
				    flash('user_message', 'subscriptions', $e->getMessage(), 'danger');
	                redirect('subscriptions');
				}
            } else {
                redirect('subscriptions');
            }
            die();
        }
        
        public function topup_charge()
        {
            $stripe_live_enabled = $this->settingModel->getOptions('stripe_live_enabled');
            $stripe_settings = $this->settingModel->getStripeSettings($stripe_live_enabled->option_value);
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                require_once APPROOT . '/third_party/stripe/config.php';
                $accepted_currencies_array = array_map('trim', explode(',', payment_option_slug('stripe')->payment_option_zero_decimal_currencies));
                if (in_array(getOption('default_currency'), $accepted_currencies_array)) {
                    $amount_in_cents = $_SESSION['topup_cost'];
                } else {
                    $amount_in_cents = $_SESSION['topup_cost'] * 100;
                }
                
                $token = $_POST['stripeToken'];
                
                try{
	                \Stripe\Stripe::setApiKey($stripe_settings->stripe_secret_key);
                
                $customer = \Stripe\Customer::create(array(
                    'name' => user(user_id())->firstname . ' ' . user(user_id())->lastname,
                    'description' => company(1)->company_name,
                    'email' => user(user_id())->email,
                    'source' => $token,
                    "address" => ["city" => user(user_id())->city, "country" => country(user(user_id())->country_id)->short_name, "line1" => user(user_id())->street, "line2" => "", "postal_code" => user(user_id())->zip_code, "state" => user(user_id())->state]
                ));
                
                $charge = \Stripe\Charge::create(array(
                    'customer' => $customer->id,
                    'amount' => $amount_in_cents,
                    'currency' => getOption('default_currency'),
                    'description' => company(1)->company_name,
                    'metadata' => array(
                        'order_id' => $_SESSION['custom']
                    )
                ));
                $transaction_id = $charge->id;
                $amountX = $charge->amount;
                if (in_array(getOption('default_currency'), $accepted_currencies_array)) {
                    $amount = $amountX;
                } else {
                    $amount = $amountX / 100;
                }
                $explode = explode("|", $charge->metadata->order_id);
                
                $data = [
                    'topup_cost' => $amount,
                    'topup_uid' => uid(),
                    'transaction_id' => $transaction_id,
                    'payment_option_id' => payment_option_slug('stripe')->payment_option_id,
                    'topup_added_by' => user_id(),
                    'transaction_reference' => NULL,
                    'topup_plan_id' => $explode[1],
                    'topup_items' => json_encode(topup_plan($explode[1]))
                ];
                if ($topup_id = $this->topupModel->addTopupPayment($data)) {
                    if (getOption('approve_subscription_automatically') && payment_option($data['payment_option_id'])->payment_option_online == 1) {
                        $dataw = [
                            'user_id' => user_id(),
                            'type' => 'words',
                            'transaction_type' => 'topup',
                            'package_id' => has_valid_subscription(user_id())->package_id,
                            'old' => (int)user(user_id())->user_remaining_words,
                            'current' => (int)user(user_id())->user_remaining_words + (int)topup_plan($data['topup_plan_id'])->topup_plan_words,
                            'user_package_history_comment' => json_encode(topup_plan($data['topup_plan_id'])),
                            'user_package_history_added_by' => user_id()
                        ];
                        $this->userModel->editUserRemaining($dataw);
                    }
                    sendEmail('TopupPaid', user(user_id())->email, 'topups', $topup_id, user_id());
                    addActivityLog('topup', $topup_id, 'stripe_payment_added');
                    flash('user_message', 'topups', 'stripe_payment_added');
                } else {
                    flash('user_message', 'topups', 'adding_stripe_payment_failed', 'danger');
                }
		    } catch (InvalidRequestException $e) {
			    // Check if the error message contains the specific error you want to catch    
			    flash('user_message', 'topups', $e->getMessage(), 'danger');
			} catch (\Exception $e) {
			    // Handle other exceptions
			    flash('user_message', 'topups', $e->getMessage(), 'danger');
			}
        }
            redirect('topups');
            die();
        }
        
        
    }
