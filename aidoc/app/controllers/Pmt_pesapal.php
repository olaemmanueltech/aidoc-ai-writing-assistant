<?php
    
    #[AllowDynamicProperties]
    class Pmt_pesapal extends Controller
    {
        public $checkout;
        
        public function __construct()
        {
            require APPROOT . '/views/inc/load_models.php';
            $checkout = 'guest_checkout';
            if (isLoggedIn()) {
                $checkout = 'checkout';
            }
            $this->checkout = $checkout;
        }
        
        public function index($silence = NULL)
        {
//silence
        }
        
        public function pesapal()
        {
            $pesapal_live_enabled = $this->settingModel->getOptions('pesapal_live_enabled');
            $pesapal_settings = $this->settingModel->getPesapalSettings($pesapal_live_enabled->option_value);
            
            $data = [
                'order_currency' => cleanString($_POST['order_currency']),
                'subscription_cost' => cleanString($_POST['subscription_cost'])
            ];
            
            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => $pesapal_settings->pesapal_authentication_url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => '{
		  "consumer_key": "' . $pesapal_settings->pesapal_consumer_key . '",
		  "consumer_secret": "' . $pesapal_settings->pesapal_consumer_secret . '"
		}',
                CURLOPT_HTTPHEADER => array(
                    'Content-Type: application/json',
                    'Accept: application/json'
                ),
            ));
            $response = curl_exec($curl);
            
            $token = json_decode($response)->token;
            $_SESSION['pesapal_token'] = $token;
            curl_close($curl);
            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => $pesapal_settings->pesapal_order_request_url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => '{
		    "id": "' . uid() . '",
		    "currency": "' . $data['order_currency'] . '",
		    "amount": ' . $data['subscription_cost'] . ',
		    "description": ' . company(1)->company_name . ',
			"callback_url": "' . URLROOT . '/pmt_pesapal/pesapal_ipn_listener",
		    "notification_id": "' . $pesapal_settings->pesapal_notification_id . '",
		    "billing_address": {
		        "email_address": "' . user(user_id())->email . '",
		        "phone_number": null,
		        "country_code": "",
		        "first_name": "' . user(user_id())->firstname . '",
		        "middle_name": "",
		        "last_name": "' . user(user_id())->lastname . '",
		        "line_1": "",
		        "line_2": "",
		        "city": "",
		        "state": "",
		        "postal_code": null,
		        "zip_code": null
		    }
		}',
                CURLOPT_HTTPHEADER => array(
                    'Content-Type: application/json',
                    'Authorization: Bearer ' . $token
                ),
            ));
            
            $response = curl_exec($curl);
            //var_dump(json_decode($response)->error); die();
            if (!empty(json_decode($response)->error)) {
                echo json_decode($response)->error->message;
            } else {
                echo '<iframe src="' . json_decode($response)->redirect_url . '" width="100%" height="650px"  scrolling="no" frameBorder="0">
			<p>Browser unable to load iFrame</p>
		</iframe>';
            }
            
            curl_close($curl);
        }
        
        public function pesapal_ipn_listener()
        {
            $pesapal_live_enabled = $this->settingModel->getOptions('pesapal_live_enabled');
            $pesapal_settings = $this->settingModel->getPesapalSettings($pesapal_live_enabled->option_value);
            $token = $_SESSION['pesapal_token'];
            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => $pesapal_settings->pesapal_transaction_status_url . '?orderTrackingId=' . $_GET['OrderTrackingId'],
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'GET',
                CURLOPT_HTTPHEADER => array(
                    'Accept: application/json',
                    'Content-Type: application/json',
                    'Authorization: Bearer ' . $token
                ),
            ));
            
            $response = curl_exec($curl);
            
            curl_close($curl);
            $response = json_decode($response);
            if ($response->payment_status_description == 'Completed' && $response->amount==package($explode[1])->package_cost) {
                $explode = explode("|", $_SESSION['custom']);
                $data = [
                    'subscription_cost' => $response->amount,
                    'subscription_uid' => uid(),
                    'transaction_id' => $_GET['OrderTrackingId'],
                    'payment_option_id' => payment_option_slug('pesapal')->payment_option_id,
                    'subscription_added_by' => $explode[0],
                    'transaction_reference' => $response->merchant_reference,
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
                        addActivityLog('subscription', $subscription_id, 'payment_added');
                        flash('user_message', 'subscriptions', 'payment_added');
                    } else {
                        flash('user_message', 'subscriptions', 'payment_failed', 'danger');
                    }
                    redirect('subscriptions/show/' . $subscription_id);
                    die();
                } else {
                    redirect('subscriptions');
                }
            } else {
                flash('user_message', 'subscriptions', 'payment_transaction_validation_not_complete', 'danger');
            }
            redirect('subscriptions');
        }
        
        public function topup()
        {
            $pesapal_live_enabled = $this->settingModel->getOptions('pesapal_live_enabled');
            $pesapal_settings = $this->settingModel->getPesapalSettings($pesapal_live_enabled->option_value);
            
            $data = [
                'order_currency' => cleanString($_POST['order_currency']),
                'topup_cost' => cleanString($_POST['topup_cost'])
            ];
            
            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => $pesapal_settings->pesapal_authentication_url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => '{
		  "consumer_key": "' . $pesapal_settings->pesapal_consumer_key . '",
		  "consumer_secret": "' . $pesapal_settings->pesapal_consumer_secret . '"
		}',
                CURLOPT_HTTPHEADER => array(
                    'Content-Type: application/json',
                    'Accept: application/json'
                ),
            ));
            $response = curl_exec($curl);
            
            $token = json_decode($response)->token;
            $_SESSION['pesapal_token'] = $token;
            curl_close($curl);
            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => $pesapal_settings->pesapal_order_request_url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => '{
		    "id": "' . uid() . '",
		    "currency": "' . $data['order_currency'] . '",
		    "amount": ' . $data['topup_cost'] . ',
		    "description": "GPT",
			"callback_url": "' . URLROOT . '/pmt_pesapal/topup_ipn_listener",
		    "notification_id": "' . $pesapal_settings->pesapal_notification_id . '",
		    "billing_address": {
		        "email_address": "' . user(user_id())->email . '",
		        "phone_number": null,
		        "country_code": "",
		        "first_name": "' . user(user_id())->firstname . '",
		        "middle_name": "",
		        "last_name": "' . user(user_id())->lastname . '",
		        "line_1": "",
		        "line_2": "",
		        "city": "",
		        "state": "",
		        "postal_code": null,
		        "zip_code": null
		    }
		}',
                CURLOPT_HTTPHEADER => array(
                    'Content-Type: application/json',
                    'Authorization: Bearer ' . $token
                ),
            ));
            
            $response = curl_exec($curl);
            //var_dump(json_decode($response)->error); die();
            if (!empty(json_decode($response)->error)) {
                echo json_decode($response)->error->message;
            } else {
                echo '<iframe src="' . json_decode($response)->redirect_url . '" width="100%" height="650px"  scrolling="no" frameBorder="0">
			<p>Browser unable to load iFrame</p>
		</iframe>';
            }
            
            curl_close($curl);
        }
        
        public function topup_ipn_listener()
        {
            $pesapal_live_enabled = $this->settingModel->getOptions('pesapal_live_enabled');
            $pesapal_settings = $this->settingModel->getPesapalSettings($pesapal_live_enabled->option_value);
            $token = $_SESSION['pesapal_token'];
            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => $pesapal_settings->pesapal_transaction_status_url . '?orderTrackingId=' . $_GET['OrderTrackingId'],
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'GET',
                CURLOPT_HTTPHEADER => array(
                    'Accept: application/json',
                    'Content-Type: application/json',
                    'Authorization: Bearer ' . $token
                ),
            ));
            
            $response = curl_exec($curl);
            
            curl_close($curl);
            $response = json_decode($response);
            if ($response->payment_status_description == 'Completed' && $response->amount==topup_plan($explode[1])->topup_plan_cost) {
                $explode = explode("|", $_SESSION['custom']);
                $data = [
                    'topup_cost' => $response->amount,
                    'topup_uid' => uid(),
                    'transaction_id' => $_GET['OrderTrackingId'],
                    'payment_option_id' => payment_option_slug('pesapal')->payment_option_id,
                    'topup_added_by' => user_id(),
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
                    sendEmail('TopupPaid', user($explode[0])->email, 'topups', $topup_id, user_id());
                    addActivityLog('topup', $topup_id, 'payment_added');
                    flash('user_message', 'topups', 'payment_added');
                } else {
                    flash('user_message', 'topups', 'adding_payment_failed', 'danger');
                }
            } else {
                flash('user_message', 'topups', 'payment_transaction_validation_not_complete', 'danger');
            }
            redirect('topups');
            die();
        }
    }
