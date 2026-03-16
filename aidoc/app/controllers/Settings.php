<?php
    
    #[AllowDynamicProperties]
    class Settings extends Controller
    {
        public function __construct()
        {
            if (!isLoggedIn()) {
                logout();
            } elseif (!isSuperAdmin()) {
                redirect(404);
            }
            require APPROOT . '/views/inc/load_models.php';
        }
        
        public function index()
        {
            redirect('dashboards');
        }
        
        public function payment_settings()
        {
            $this->view('settings/payment_settings');
        }
        
        public function email_settings()
        {
            $smtp_live_enabled = $this->settingModel->getOptions('smtp_live_enabled');
            $smtp_settings = $this->settingModel->getSMTPSettings($smtp_live_enabled->option_value);
            $mailchimp_live_enabled = $this->settingModel->getOptions('mailchimp_live_enabled');
            $mailchimp_settings = $this->settingModel->getMailchimpSettings($mailchimp_live_enabled->option_value);
            $sendgrid_live_enabled = $this->settingModel->getOptions('sendgrid_live_enabled');
            $sendgrid_settings = $this->settingModel->getSendgridSettings($sendgrid_live_enabled->option_value);
            $data = [
                'smtp_live_enabled' => $smtp_live_enabled,
                'smtp_settings' => $smtp_settings,
                'mailchimp_live_enabled' => $mailchimp_live_enabled,
                'mailchimp_settings' => $mailchimp_settings,
                'sendgrid_live_enabled' => $sendgrid_live_enabled,
                'sendgrid_settings' => $sendgrid_settings,
            ];
            $this->view('settings/email_settings', $data);
        }
        
        public function update_paypal_standard_settings()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'option_name' => 'paypal_standard_live_enabled',
                    'option_autoload' => cleanString($_POST['option_autoload']),
                    'option_value' => cleanString($_POST['paypal_standard_status']),
                    'paypal_standard_email' => cleanString($_POST['paypal_standard_email'])
                ];
                $data_label = [
                    'option_name' => 'paypal_standard_label',
                    'option_value' => cleanString($_POST['paypal_standard_label']),
                ];
                $data_currencies = [
                    'payment_option_currencies' => cleanString($_POST['payment_option_currencies']),
                    'payment_option_zero_decimal_currencies' => isset($_POST['payment_option_zero_decimal_currencies']) ? cleanString($_POST['payment_option_zero_decimal_currencies']) : NULL,
                    'payment_option_id' => payment_option_slug('paypal_standard')->payment_option_id
                ];
                if ($this->settingModel->updateOptions($data) && $this->settingModel->updatePaypalStandardSettings($data) && $this->settingModel->updateOptionsAutoload($data) && $this->settingModel->updateOptions($data_label) && $this->paymentModel->updatePaymentOptionCurrencies($data_currencies)) {
                    addActivityLog('setting', user_id(), 'paypal_standard_settings_updated');
                    flash('user_message', 'settings', 'paypal_standard_settings_updated');
                } else {
                    flash('user_message', 'settings', 'paypal_standard_settings_update_failed', 'danger');
                }
            }
            redirect('settings/payment_settings');
            die();
        }
        
        public function update_paypal_pro_settings()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'option_name' => 'paypal_pro_live_enabled',
                    'option_autoload' => cleanString($_POST['option_autoload']),
                    'option_value' => cleanString($_POST['paypal_pro_status']),
                    'paypal_pro_username' => cleanString($_POST['paypal_pro_username']),
                    'paypal_pro_password' => cleanString($_POST['paypal_pro_password']),
                    'paypal_pro_signature' => cleanString($_POST['paypal_pro_signature'])
                ];
                $data_label = [
                    'option_name' => 'paypal_pro_label',
                    'option_value' => cleanString($_POST['paypal_pro_label']),
                ];
                $data_currencies = [
                    'payment_option_currencies' => cleanString($_POST['payment_option_currencies']),
                    'payment_option_zero_decimal_currencies' => isset($_POST['payment_option_zero_decimal_currencies']) ? cleanString($_POST['payment_option_zero_decimal_currencies']) : NULL,
                    'payment_option_id' => payment_option_slug('paypal_pro')->payment_option_id
                ];
                if ($this->settingModel->updateOptions($data) && $this->settingModel->updatePaypalProSettings($data) && $this->settingModel->updateOptionsAutoload($data) && $this->settingModel->updateOptions($data_label) && $this->paymentModel->updatePaymentOptionCurrencies($data_currencies)) {
                    addActivityLog('setting', user_id(), 'paypal_pro_settings_updated');
                    flash('user_message', 'settings', 'paypal_pro_settings_updated');
                } else {
                    flash('user_message', 'settings', 'paypal_pro_settings_update_failed', 'danger');
                }
            }
            redirect('settings/payment_settings');
            die();
        }
        
        public function update_stripe_settings()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'option_name' => 'stripe_live_enabled',
                    'option_autoload' => cleanString($_POST['option_autoload']),
                    'option_value' => cleanString($_POST['stripe_status']),
                    'stripe_secret_key' => cleanString($_POST['stripe_secret_key']),
                    'stripe_publishable_key' => cleanString($_POST['stripe_publishable_key'])
                ];
                $data_label = [
                    'option_name' => 'stripe_label',
                    'option_value' => cleanString($_POST['stripe_label']),
                ];
                $data_currencies = [
                    'payment_option_currencies' => cleanString($_POST['payment_option_currencies']),
                    'payment_option_zero_decimal_currencies' => isset($_POST['payment_option_zero_decimal_currencies']) ? cleanString($_POST['payment_option_zero_decimal_currencies']) : NULL,
                    'payment_option_id' => payment_option_slug('stripe')->payment_option_id
                ];
                if ($this->settingModel->updateOptions($data) && $this->settingModel->updateStripeSettings($data) && $this->settingModel->updateOptionsAutoload($data) && $this->settingModel->updateOptions($data_label) && $this->paymentModel->updatePaymentOptionCurrencies($data_currencies)) {
                    addActivityLog('setting', user_id(), 'stripe_settings_updated');
                    flash('user_message', 'settings', 'stripe_settings_updated');
                } else {
                    flash('user_message', 'settings', 'stripe_settings_update_failed', 'danger');
                }
            }
            redirect('settings/payment_settings');
            die();
        }
        
        public function update_authorize_net_settings()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'option_name' => 'authorize_net_live_enabled',
                    'option_autoload' => cleanString($_POST['option_autoload']),
                    'option_value' => cleanString($_POST['authorize_net_status']),
                    'authorize_net_login_id' => cleanString($_POST['authorize_net_login_id']),
                    'authorize_net_transaction_key' => cleanString($_POST['authorize_net_transaction_key'])
                ];
                $data_label = [
                    'option_name' => 'authorize_net_label',
                    'option_value' => cleanString($_POST['authorize_net_label']),
                ];
                $data_currencies = [
                    'payment_option_currencies' => cleanString($_POST['payment_option_currencies']),
                    'payment_option_zero_decimal_currencies' => isset($_POST['payment_option_zero_decimal_currencies']) ? cleanString($_POST['payment_option_zero_decimal_currencies']) : NULL,
                    'payment_option_id' => payment_option_slug('authorize_net')->payment_option_id
                ];
                if ($this->settingModel->updateOptions($data) && $this->settingModel->updateAuthorizeNetSettings($data) && $this->settingModel->updateOptionsAutoload($data) && $this->settingModel->updateOptions($data_label) && $this->paymentModel->updatePaymentOptionCurrencies($data_currencies)) {
                    addActivityLog('setting', user_id(), 'authorize_net_settings_updated');
                    flash('user_message', 'settings', 'authorize_net_settings_updated');
                } else {
                    flash('user_message', 'settings', 'authorize_net_settings_update_failed', 'danger');
                }
            }
            redirect('settings/payment_settings');
            die();
        }
        
        public function update_two_checkout_settings()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'option_name' => 'twocheckout_live_enabled',
                    'option_autoload' => cleanString($_POST['option_autoload']),
                    'option_value' => cleanString($_POST['twocheckout_status']),
                    'twocheckout_publishable_key' => cleanString($_POST['twocheckout_publishable_key']),
                    'twocheckout_private_key' => cleanString($_POST['twocheckout_private_key']),
                    'twocheckout_account_number' => cleanString($_POST['twocheckout_account_number'])
                ];
                $data_label = [
                    'option_name' => 'twocheckout_label',
                    'option_value' => cleanString($_POST['twocheckout_label']),
                ];
                $data_currencies = [
                    'payment_option_currencies' => cleanString($_POST['payment_option_currencies']),
                    'payment_option_zero_decimal_currencies' => isset($_POST['payment_option_zero_decimal_currencies']) ? cleanString($_POST['payment_option_zero_decimal_currencies']) : NULL,
                    'payment_option_id' => payment_option_slug('twocheckout')->payment_option_id
                ];
                if ($this->settingModel->updateOptions($data) && $this->settingModel->updateTwoCheckoutSettings($data) && $this->settingModel->updateOptionsAutoload($data) && $this->settingModel->updateOptions($data_label) && $this->paymentModel->updatePaymentOptionCurrencies($data_currencies)) {
                    addActivityLog('setting', user_id(), '2checkout_settings_updated');
                    flash('user_message', 'settings', '2checkout_settings_updated');
                } else {
                    flash('user_message', 'settings', '2checkout_settings_update_failed', 'danger');
                }
            }
            redirect('settings/payment_settings');
            die();
        }
        
        public function update_pesapal_settings()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'option_name' => 'pesapal_live_enabled',
                    'option_autoload' => cleanString($_POST['option_autoload']),
                    'option_value' => cleanString($_POST['pesapal_status']),
                    'pesapal_consumer_key' => cleanString($_POST['pesapal_consumer_key']),
                    'pesapal_consumer_secret' => cleanString($_POST['pesapal_consumer_secret'])
                ];
                $data_label = [
                    'option_name' => 'pesapal_label',
                    'option_value' => cleanString($_POST['pesapal_label']),
                ];
                $data_currencies = [
                    'payment_option_currencies' => cleanString($_POST['payment_option_currencies']),
                    'payment_option_zero_decimal_currencies' => isset($_POST['payment_option_zero_decimal_currencies']) ? cleanString($_POST['payment_option_zero_decimal_currencies']) : NULL,
                    'payment_option_id' => payment_option_slug('pesapal')->payment_option_id
                ];
                if ($this->settingModel->updateOptions($data) && $this->settingModel->updatePesapalSettings($data) && $this->settingModel->updateOptionsAutoload($data) && $this->settingModel->updateOptions($data_label) && $this->paymentModel->updatePaymentOptionCurrencies($data_currencies)) {
                    addActivityLog('setting', user_id(), 'pesapal_settings_updated');
                    flash('user_message', 'settings', 'pesapal_settings_updated');
                } else {
                    flash('user_message', 'settings', 'pesapal_settings_update_failed', 'danger');
                }
            }
            redirect('settings/payment_settings');
            die();
        }
        
        public function update_paytm_settings()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'option_name' => 'paytm_live_enabled',
                    'option_autoload' => cleanString($_POST['option_autoload']),
                    'option_value' => cleanString($_POST['paytm_status']),
                    'paytm_merchant_key' => cleanString($_POST['paytm_merchant_key']),
                    'paytm_merchant_mid' => cleanString($_POST['paytm_merchant_mid']),
                    'paytm_merchant_website' => cleanString($_POST['paytm_merchant_website'])
                ];
                $data_label = [
                    'option_name' => 'paytm_label',
                    'option_value' => cleanString($_POST['paytm_label']),
                ];
                $data_currencies = [
                    'payment_option_currencies' => cleanString($_POST['payment_option_currencies']),
                    'payment_option_zero_decimal_currencies' => isset($_POST['payment_option_zero_decimal_currencies']) ? cleanString($_POST['payment_option_zero_decimal_currencies']) : NULL,
                    'payment_option_id' => payment_option_slug('paytm')->payment_option_id
                ];
                if ($this->settingModel->updateOptions($data) && $this->settingModel->updatePayTMSettings($data) && $this->settingModel->updateOptionsAutoload($data) && $this->settingModel->updateOptions($data_label) && $this->paymentModel->updatePaymentOptionCurrencies($data_currencies)) {
                    addActivityLog('setting', user_id(), 'paytm_settings_updated');
                    flash('user_message', 'settings', 'paytm_settings_updated');
                } else {
                    flash('user_message', 'settings', 'paytm_settings_update_failed', 'danger');
                }
            }
            redirect('settings/payment_settings');
            die();
        }
        
        public function update_payu_money_settings()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'option_name' => 'payu_money_live_enabled',
                    'option_autoload' => cleanString($_POST['option_autoload']),
                    'option_value' => cleanString($_POST['payu_money_status']),
                    'payu_money_merchant_id' => cleanString($_POST['payu_money_merchant_id']),
                    'payu_money_merchant_key' => cleanString($_POST['payu_money_merchant_key']),
                    'payu_money_merchant_salt' => cleanString($_POST['payu_money_merchant_salt'])
                ];
                $data_label = [
                    'option_name' => 'payu_money_label',
                    'option_value' => cleanString($_POST['payu_money_label']),
                ];
                $data_currencies = [
                    'payment_option_currencies' => cleanString($_POST['payment_option_currencies']),
                    'payment_option_zero_decimal_currencies' => isset($_POST['payment_option_zero_decimal_currencies']) ? cleanString($_POST['payment_option_zero_decimal_currencies']) : NULL,
                    'payment_option_id' => payment_option_slug('payu_money')->payment_option_id
                ];
                if ($this->settingModel->updateOptions($data) && $this->settingModel->updatePayUMoneySettings($data) && $this->settingModel->updateOptionsAutoload($data) && $this->settingModel->updateOptions($data_label) && $this->paymentModel->updatePaymentOptionCurrencies($data_currencies)) {
                    addActivityLog('setting', user_id(), 'payu_money_settings_updated');
                    flash('user_message', 'settings', 'payu_money_settings_updated');
                } else {
                    flash('user_message', 'settings', 'payu_money_settings_update_failed', 'danger');
                }
            }
            redirect('settings/payment_settings');
            die();
        }
        
        public function update_mpesa_settings()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'option_name' => 'mpesa_live_enabled',
                    'option_autoload' => cleanString($_POST['option_autoload']),
                    'option_value' => cleanString($_POST['mpesa_status']),
                    'mpesa_short_code' => cleanString($_POST['mpesa_short_code']),
                    'mpesa_consumer_key' => cleanString($_POST['mpesa_consumer_key']),
                    'mpesa_consumer_secret' => cleanString($_POST['mpesa_consumer_secret']),
                    'mpesa_secret_token' => cleanString($_POST['mpesa_secret_token'])
                ];
                $data_label = [
                    'option_name' => 'mpesa_label',
                    'option_value' => cleanString($_POST['mpesa_label']),
                ];
                $data_currencies = [
                    'payment_option_currencies' => cleanString($_POST['payment_option_currencies']),
                    'payment_option_zero_decimal_currencies' => isset($_POST['payment_option_zero_decimal_currencies']) ? cleanString($_POST['payment_option_zero_decimal_currencies']) : NULL,
                    'payment_option_id' => payment_option_slug('mpesa')->payment_option_id
                ];
                if ($this->settingModel->updateOptions($data) && $this->settingModel->updatempesaSettings($data) && $this->settingModel->updateOptionsAutoload($data) && $this->settingModel->updateOptions($data_label) && $this->paymentModel->updatePaymentOptionCurrencies($data_currencies)) {
                    addActivityLog('setting', user_id(), 'mpesa_settings_updated');
                    flash('user_message', 'settings', 'mpesa_settings_updated');
                } else {
                    flash('user_message', 'settings', 'mpesa_settings_update_failed', 'danger');
                }
            }
            redirect('settings/payment_settings');
            die();
        }
        
        public function update_flutterwave_settings()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'option_name' => 'flutterwave_live_enabled',
                    'option_autoload' => cleanString($_POST['option_autoload']),
                    'option_value' => cleanString($_POST['flutterwave_status']),
                    'flutterwave_public_key' => cleanString($_POST['flutterwave_public_key']),
                    'flutterwave_secret_key' => cleanString($_POST['flutterwave_secret_key']),
                    'flutterwave_encryption_key' => cleanString($_POST['flutterwave_encryption_key'])
                ];
                $data_label = [
                    'option_name' => 'flutterwave_label',
                    'option_value' => cleanString($_POST['flutterwave_label']),
                ];
                $data_currencies = [
                    'payment_option_currencies' => cleanString($_POST['payment_option_currencies']),
                    'payment_option_zero_decimal_currencies' => isset($_POST['payment_option_zero_decimal_currencies']) ? cleanString($_POST['payment_option_zero_decimal_currencies']) : NULL,
                    'payment_option_id' => payment_option_slug('flutterwave')->payment_option_id
                ];
                if ($this->settingModel->updateOptions($data) && $this->settingModel->updateFlutterwaveSettings($data) && $this->settingModel->updateOptionsAutoload($data) && $this->settingModel->updateOptions($data_label) && $this->paymentModel->updatePaymentOptionCurrencies($data_currencies)) {
                    addActivityLog('setting', user_id(), 'flutterwave_settings_updated');
                    flash('user_message', 'settings', 'flutterwave_settings_updated');
                } else {
                    flash('user_message', 'settings', 'flutterwave_settings_update_failed', 'danger');
                }
            }
            redirect('settings/payment_settings');
            die();
        }
        
        public function update_sslcommerz_settings()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'option_name' => 'sslcommerz_live_enabled',
                    'option_autoload' => cleanString($_POST['option_autoload']),
                    'option_value' => cleanString($_POST['sslcommerz_status']),
                    'sslcommerz_store_id' => cleanString($_POST['sslcommerz_store_id']),
                    'sslcommerz_password' => cleanString($_POST['sslcommerz_password'])
                ];
                $data_label = [
                    'option_name' => 'sslcommerz_label',
                    'option_value' => cleanString($_POST['sslcommerz_label']),
                ];
                $data_currencies = [
                    'payment_option_currencies' => cleanString($_POST['payment_option_currencies']),
                    'payment_option_zero_decimal_currencies' => isset($_POST['payment_option_zero_decimal_currencies']) ? cleanString($_POST['payment_option_zero_decimal_currencies']) : NULL,
                    'payment_option_id' => payment_option_slug('sslcommerz')->payment_option_id
                ];
                if ($this->settingModel->updateOptions($data) && $this->settingModel->updateSslcommerzSettings($data) && $this->settingModel->updateOptionsAutoload($data) && $this->settingModel->updateOptions($data_label) && $this->paymentModel->updatePaymentOptionCurrencies($data_currencies)) {
                    addActivityLog('setting', user_id(), 'sslcommerz_settings_updated');
                    flash('user_message', 'settings', 'sslcommerz_settings_updated');
                } else {
                    flash('user_message', 'settings', 'sslcommerz_settings_update_failed', 'danger');
                }
            }
            redirect('settings/payment_settings');
            die();
        }
        
        public function update_voguepay_settings()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'option_name' => 'voguepay_live_enabled',
                    'option_autoload' => cleanString($_POST['option_autoload']),
                    'option_value' => cleanString($_POST['voguepay_status']),
                    'voguepay_merchant_id' => cleanString($_POST['voguepay_merchant_id']),
                    'voguepay_developer_code' => cleanString($_POST['voguepay_developer_code'])
                ];
                $data_label = [
                    'option_name' => 'voguepay_label',
                    'option_value' => cleanString($_POST['voguepay_label']),
                ];
                $data_currencies = [
                    'payment_option_currencies' => cleanString($_POST['payment_option_currencies']),
                    'payment_option_zero_decimal_currencies' => isset($_POST['payment_option_zero_decimal_currencies']) ? cleanString($_POST['payment_option_zero_decimal_currencies']) : NULL,
                    'payment_option_id' => payment_option_slug('voguepay')->payment_option_id
                ];
                if ($this->settingModel->updateOptions($data) && $this->settingModel->updateVoguepaySettings($data) && $this->settingModel->updateOptionsAutoload($data) && $this->settingModel->updateOptions($data_label) && $this->paymentModel->updatePaymentOptionCurrencies($data_currencies)) {
                    addActivityLog('setting', user_id(), 'voguepay_settings_updated');
                    flash('user_message', 'settings', 'voguepay_settings_updated');
                } else {
                    flash('user_message', 'settings', 'voguepay_settings_update_failed', 'danger');
                }
            }
            redirect('settings/payment_settings');
            die();
        }
        
        public function update_cashfree_settings()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'option_name' => 'cashfree_live_enabled',
                    'option_autoload' => cleanString($_POST['option_autoload']),
                    'option_value' => cleanString($_POST['cashfree_status']),
                    'cashfree_app_id' => cleanString($_POST['cashfree_app_id']),
                    'cashfree_secret_key' => cleanString($_POST['cashfree_secret_key'])
                ];
                $data_label = [
                    'option_name' => 'cashfree_label',
                    'option_value' => cleanString($_POST['cashfree_label']),
                ];
                $data_currencies = [
                    'payment_option_currencies' => cleanString($_POST['payment_option_currencies']),
                    'payment_option_zero_decimal_currencies' => isset($_POST['payment_option_zero_decimal_currencies']) ? cleanString($_POST['payment_option_zero_decimal_currencies']) : NULL,
                    'payment_option_id' => payment_option_slug('cashfree')->payment_option_id
                ];
                if ($this->settingModel->updateOptions($data) && $this->settingModel->updateCashfreeSettings($data) && $this->settingModel->updateOptionsAutoload($data) && $this->settingModel->updateOptions($data_label) && $this->paymentModel->updatePaymentOptionCurrencies($data_currencies)) {
                    addActivityLog('setting', user_id(), 'cashfree_settings_updated');
                    flash('user_message', 'settings', 'cashfree_settings_updated');
                } else {
                    flash('user_message', 'settings', 'cashfree_settings_update_failed', 'danger');
                }
            }
            redirect('settings/payment_settings');
            die();
        }
        
        public function update_esewa_settings()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'option_name' => 'esewa_live_enabled',
                    'option_autoload' => cleanString($_POST['option_autoload']),
                    'option_value' => cleanString($_POST['esewa_status']),
                    'esewa_merchant_code' => cleanString($_POST['esewa_merchant_code'])
                ];
                $data_label = [
                    'option_name' => 'esewa_label',
                    'option_value' => cleanString($_POST['esewa_label']),
                ];
                $data_currencies = [
                    'payment_option_currencies' => cleanString($_POST['payment_option_currencies']),
                    'payment_option_zero_decimal_currencies' => isset($_POST['payment_option_zero_decimal_currencies']) ? cleanString($_POST['payment_option_zero_decimal_currencies']) : NULL,
                    'payment_option_id' => payment_option_slug('esewa')->payment_option_id
                ];
                if ($this->settingModel->updateOptions($data) && $this->settingModel->updateEsewaSettings($data) && $this->settingModel->updateOptionsAutoload($data) && $this->settingModel->updateOptions($data_label) && $this->paymentModel->updatePaymentOptionCurrencies($data_currencies)) {
                    addActivityLog('setting', user_id(), 'esewa_settings_updated');
                    flash('user_message', 'settings', 'esewa_settings_updated');
                } else {
                    flash('user_message', 'settings', 'esewa_settings_update_failed', 'danger');
                }
            }
            redirect('settings/payment_settings');
            die();
        }
        
        public function update_instamojo_settings()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'option_name' => 'instamojo_live_enabled',
                    'option_autoload' => cleanString($_POST['option_autoload']),
                    'option_value' => cleanString($_POST['instamojo_status']),
                    'instamojo_api_key' => cleanString($_POST['instamojo_api_key']),
                    'instamojo_auth_token' => cleanString($_POST['instamojo_auth_token'])
                ];
                $data_label = [
                    'option_name' => 'instamojo_label',
                    'option_value' => cleanString($_POST['instamojo_label']),
                ];
                $data_currencies = [
                    'payment_option_currencies' => cleanString($_POST['payment_option_currencies']),
                    'payment_option_zero_decimal_currencies' => isset($_POST['payment_option_zero_decimal_currencies']) ? cleanString($_POST['payment_option_zero_decimal_currencies']) : NULL,
                    'payment_option_id' => payment_option_slug('instamojo')->payment_option_id
                ];
                if ($this->settingModel->updateOptions($data) && $this->settingModel->updateInstamojoSettings($data) && $this->settingModel->updateOptionsAutoload($data) && $this->settingModel->updateOptions($data_label) && $this->paymentModel->updatePaymentOptionCurrencies($data_currencies)) {
                    addActivityLog('setting', user_id(), 'instamojo_settings_updated');
                    flash('user_message', 'settings', 'instamojo_settings_updated');
                } else {
                    flash('user_message', 'settings', 'instamojo_settings_update_failed', 'danger');
                }
            }
            redirect('settings/payment_settings');
            die();
        }
        
        public function update_razorpay_settings()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'option_name' => 'razorpay_live_enabled',
                    'option_autoload' => cleanString($_POST['option_autoload']),
                    'option_value' => cleanString($_POST['razorpay_status']),
                    'razorpay_key_id' => cleanString($_POST['razorpay_key_id']),
                    'razorpay_secret_key' => cleanString($_POST['razorpay_secret_key'])
                ];
                $data_label = [
                    'option_name' => 'razorpay_label',
                    'option_value' => cleanString($_POST['razorpay_label']),
                ];
                $data_currencies = [
                    'payment_option_currencies' => cleanString($_POST['payment_option_currencies']),
                    'payment_option_zero_decimal_currencies' => isset($_POST['payment_option_zero_decimal_currencies']) ? cleanString($_POST['payment_option_zero_decimal_currencies']) : NULL,
                    'payment_option_id' => payment_option_slug('razorpay')->payment_option_id
                ];
                if ($this->settingModel->updateOptions($data) && $this->settingModel->updateRazorpaySettings($data) && $this->settingModel->updateOptionsAutoload($data) && $this->settingModel->updateOptions($data_label) && $this->paymentModel->updatePaymentOptionCurrencies($data_currencies)) {
                    addActivityLog('setting', user_id(), 'razorpay_settings_updated');
                    flash('user_message', 'settings', 'razorpay_settings_updated');
                } else {
                    flash('user_message', 'settings', 'razorpay_settings_update_failed', 'danger');
                }
            }
            redirect('settings/payment_settings');
            die();
        }
        
        public function update_paystack_settings()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'option_name' => 'paystack_live_enabled',
                    'option_autoload' => cleanString($_POST['option_autoload']),
                    'option_value' => cleanString($_POST['paystack_status']),
                    'paystack_secret_key' => cleanString($_POST['paystack_secret_key']),
                    'paystack_public_key' => cleanString($_POST['paystack_public_key'])
                ];
                $data_label = [
                    'option_name' => 'paystack_label',
                    'option_value' => cleanString($_POST['paystack_label']),
                ];
                $data_currencies = [
                    'payment_option_currencies' => cleanString($_POST['payment_option_currencies']),
                    'payment_option_zero_decimal_currencies' => isset($_POST['payment_option_zero_decimal_currencies']) ? cleanString($_POST['payment_option_zero_decimal_currencies']) : NULL,
                    'payment_option_id' => payment_option_slug('paystack')->payment_option_id
                ];
                if ($this->settingModel->updateOptions($data) && $this->settingModel->updatepaystackSettings($data) && $this->settingModel->updateOptionsAutoload($data) && $this->settingModel->updateOptions($data_label) && $this->paymentModel->updatePaymentOptionCurrencies($data_currencies)) {
                    addActivityLog('setting', user_id(), 'paystack_settings_updated');
                    flash('user_message', 'settings', 'paystack_settings_updated');
                } else {
                    flash('user_message', 'settings', 'paystack_settings_update_failed', 'danger');
                }
            }
            redirect('settings/payment_settings');
            die();
        }
        
        public function update_aamarpay_settings()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'option_name' => 'aamarpay_live_enabled',
                    'option_autoload' => cleanString($_POST['option_autoload']),
                    'option_value' => cleanString($_POST['aamarpay_status']),
                    'aamarpay_store_id' => cleanString($_POST['aamarpay_store_id']),
                    'aamarpay_signature_key' => cleanString($_POST['aamarpay_signature_key'])
                ];
                $data_label = [
                    'option_name' => 'aamarpay_label',
                    'option_value' => cleanString($_POST['aamarpay_label']),
                ];
                $data_currencies = [
                    'payment_option_currencies' => cleanString($_POST['payment_option_currencies']),
                    'payment_option_zero_decimal_currencies' => isset($_POST['payment_option_zero_decimal_currencies']) ? cleanString($_POST['payment_option_zero_decimal_currencies']) : NULL,
                    'payment_option_id' => payment_option_slug('aamarpay')->payment_option_id
                ];
                if ($this->settingModel->updateOptions($data) && $this->settingModel->updateAamarpaySettings($data) && $this->settingModel->updateOptionsAutoload($data) && $this->settingModel->updateOptions($data_label) && $this->paymentModel->updatePaymentOptionCurrencies($data_currencies)) {
                    addActivityLog('setting', user_id(), 'aamarpay_settings_updated');
                    flash('user_message', 'settings', 'aamarpay_settings_updated');
                } else {
                    flash('user_message', 'settings', 'aamarpay_settings_update_failed', 'danger');
                }
            }
            redirect('settings/payment_settings');
            die();
        }
        
        public function update_hyperpay_settings()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'option_name' => 'hyperpay_live_enabled',
                    'option_autoload' => cleanString($_POST['option_autoload']),
                    'option_value' => cleanString($_POST['hyperpay_status']),
                    'hyperpay_access_token' => cleanString($_POST['hyperpay_access_token']),
                    'hyperpay_entity_id' => cleanString($_POST['hyperpay_entity_id']),
                    'hyperpay_brands' => cleanString($_POST['hyperpay_brands'])
                ];
                $data_label = [
                    'option_name' => 'hyperpay_label',
                    'option_value' => cleanString($_POST['hyperpay_label']),
                ];
                $data_currencies = [
                    'payment_option_currencies' => cleanString($_POST['payment_option_currencies']),
                    'payment_option_zero_decimal_currencies' => isset($_POST['payment_option_zero_decimal_currencies']) ? cleanString($_POST['payment_option_zero_decimal_currencies']) : NULL,
                    'payment_option_id' => payment_option_slug('hyperpay')->payment_option_id
                ];
                if ($this->settingModel->updateOptions($data) && $this->settingModel->updatehyperpaySettings($data) && $this->settingModel->updateOptionsAutoload($data) && $this->settingModel->updateOptions($data_label) && $this->paymentModel->updatePaymentOptionCurrencies($data_currencies)) {
                    addActivityLog('setting', user_id(), 'hyperpay_settings_updated');
                    flash('user_message', 'settings', 'hyperpay_settings_updated');
                } else {
                    flash('user_message', 'settings', 'hyperpay_settings_update_failed', 'danger');
                }
            }
            redirect('settings/payment_settings');
            die();
        }
        
        public function update_nagad_settings()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'option_name' => 'nagad_live_enabled',
                    'option_autoload' => cleanString($_POST['option_autoload']),
                    'option_value' => cleanString($_POST['nagad_status']),
                    'nagad_account' => cleanString($_POST['nagad_account']),
                    'nagad_merchantid' => cleanString($_POST['nagad_merchantid']),
                    'nagad_merchant_private_key' => cleanString($_POST['nagad_merchant_private_key']),
                    'nagad_merchant_pg_public_key' => cleanString($_POST['nagad_merchant_pg_public_key'])
                ];
                $data_label = [
                    'option_name' => 'nagad_label',
                    'option_value' => cleanString($_POST['nagad_label']),
                ];
                $data_currencies = [
                    'payment_option_currencies' => cleanString($_POST['payment_option_currencies']),
                    'payment_option_zero_decimal_currencies' => isset($_POST['payment_option_zero_decimal_currencies']) ? cleanString($_POST['payment_option_zero_decimal_currencies']) : NULL,
                    'payment_option_id' => payment_option_slug('nagad')->payment_option_id
                ];
                if ($this->settingModel->updateOptions($data) && $this->settingModel->updateNagadSettings($data) && $this->settingModel->updateOptionsAutoload($data) && $this->settingModel->updateOptions($data_label) && $this->paymentModel->updatePaymentOptionCurrencies($data_currencies)) {
                    addActivityLog('setting', user_id(), 'nagad_settings_updated');
                    flash('user_message', 'settings', 'nagad_settings_updated');
                } else {
                    flash('user_message', 'settings', 'nagad_settings_update_failed', 'danger');
                }
            }
            redirect('settings/payment_settings');
            die();
        }
        
        public function update_payhere_settings()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'option_name' => 'payhere_live_enabled',
                    'option_autoload' => cleanString($_POST['option_autoload']),
                    'option_value' => cleanString($_POST['payhere_status']),
                    'payhere_merchant_id' => cleanString($_POST['payhere_merchant_id']),
                    'payhere_secret' => cleanString($_POST['payhere_secret'])
                ];
                $data_label = [
                    'option_name' => 'payhere_label',
                    'option_value' => cleanString($_POST['payhere_label']),
                ];
                $data_currencies = [
                    'payment_option_currencies' => cleanString($_POST['payment_option_currencies']),
                    'payment_option_zero_decimal_currencies' => isset($_POST['payment_option_zero_decimal_currencies']) ? cleanString($_POST['payment_option_zero_decimal_currencies']) : NULL,
                    'payment_option_id' => payment_option_slug('payhere')->payment_option_id
                ];
                if ($this->settingModel->updateOptions($data) && $this->settingModel->updatePayhereSettings($data) && $this->settingModel->updateOptionsAutoload($data) && $this->settingModel->updateOptions($data_label) && $this->paymentModel->updatePaymentOptionCurrencies($data_currencies)) {
                    addActivityLog('setting', user_id(), 'payhere_settings_updated');
                    flash('user_message', 'settings', 'payhere_settings_updated');
                } else {
                    flash('user_message', 'settings', 'payhere_settings_update_failed', 'danger');
                }
            }
            redirect('settings/payment_settings');
            die();
        }
        
        public function update_toyyibpay_settings()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'option_name' => 'toyyibpay_live_enabled',
                    'option_autoload' => cleanString($_POST['option_autoload']),
                    'option_value' => cleanString($_POST['toyyibpay_status']),
                    'toyyibpay_secret_key' => cleanString($_POST['toyyibpay_secret_key']),
                    'toyyibpay_category' => cleanString($_POST['toyyibpay_category'])
                ];
                $data_label = [
                    'option_name' => 'toyyibpay_label',
                    'option_value' => cleanString($_POST['toyyibpay_label']),
                ];
                $data_currencies = [
                    'payment_option_currencies' => cleanString($_POST['payment_option_currencies']),
                    'payment_option_zero_decimal_currencies' => isset($_POST['payment_option_zero_decimal_currencies']) ? cleanString($_POST['payment_option_zero_decimal_currencies']) : NULL,
                    'payment_option_id' => payment_option_slug('toyyibpay')->payment_option_id
                ];
                if ($this->settingModel->updateOptions($data) && $this->settingModel->updateToyyibpaySettings($data) && $this->settingModel->updateOptionsAutoload($data) && $this->settingModel->updateOptions($data_label) && $this->paymentModel->updatePaymentOptionCurrencies($data_currencies)) {
                    addActivityLog('setting', user_id(), 'toyyibpay_settings_updated');
                    flash('user_message', 'settings', 'toyyibpay_settings_updated');
                } else {
                    flash('user_message', 'settings', 'toyyibpay_settings_update_failed', 'danger');
                }
            }
            redirect('settings/payment_settings');
            die();
        }
        
        public function update_paygate_settings()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'option_name' => 'paygate_live_enabled',
                    'option_autoload' => cleanString($_POST['option_autoload']),
                    'option_value' => cleanString($_POST['paygate_status']),
                    'paygate_paygate_id' => cleanString($_POST['paygate_paygate_id']),
                    'paygate_encryption_key' => cleanString($_POST['paygate_encryption_key'])
                ];
                $data_label = [
                    'option_name' => 'paygate_label',
                    'option_value' => cleanString($_POST['paygate_label']),
                ];
                $data_currencies = [
                    'payment_option_currencies' => cleanString($_POST['payment_option_currencies']),
                    'payment_option_zero_decimal_currencies' => isset($_POST['payment_option_zero_decimal_currencies']) ? cleanString($_POST['payment_option_zero_decimal_currencies']) : NULL,
                    'payment_option_id' => payment_option_slug('paygate')->payment_option_id
                ];
                if ($this->settingModel->updateOptions($data) && $this->settingModel->updatePaygateSettings($data) && $this->settingModel->updateOptionsAutoload($data) && $this->settingModel->updateOptions($data_label) && $this->paymentModel->updatePaymentOptionCurrencies($data_currencies)) {
                    addActivityLog('setting', user_id(), 'paygate_settings_updated');
                    flash('user_message', 'settings', 'paygate_settings_updated');
                } else {
                    flash('user_message', 'settings', 'paygate_settings_update_failed', 'danger');
                }
            }
            redirect('settings/payment_settings');
            die();
        }
        
        public function update_paiementpro_settings()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'option_name' => 'paiementpro_live_enabled',
                    'option_autoload' => cleanString($_POST['option_autoload']),
                    'option_value' => cleanString($_POST['paiementpro_status']),
                    'paiementpro_merchantid' => cleanString($_POST['paiementpro_merchantid']),
                    'paiementpro_apicredid' => cleanString($_POST['paiementpro_apicredid'])
                ];
                $data_label = [
                    'option_name' => 'paiementpro_label',
                    'option_value' => cleanString($_POST['paiementpro_label']),
                ];
                $data_currencies = [
                    'payment_option_currencies' => cleanString($_POST['payment_option_currencies']),
                    'payment_option_zero_decimal_currencies' => isset($_POST['payment_option_zero_decimal_currencies']) ? cleanString($_POST['payment_option_zero_decimal_currencies']) : NULL,
                    'payment_option_id' => payment_option_slug('paiementpro')->payment_option_id
                ];
                if ($this->settingModel->updateOptions($data) && $this->settingModel->updatePaiementProSettings($data) && $this->settingModel->updateOptionsAutoload($data) && $this->settingModel->updateOptions($data_label) && $this->paymentModel->updatePaymentOptionCurrencies($data_currencies)) {
                    addActivityLog('setting', user_id(), 'paiementpro_settings_updated');
                    flash('user_message', 'settings', 'paiementpro_settings_updated');
                } else {
                    flash('user_message', 'settings', 'paiementpro_settings_update_failed', 'danger');
                }
            }
            redirect('settings/payment_settings');
            die();
        }
        
        public function update_coinbase_settings()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'option_name' => 'coinbase_live_enabled',
                    'option_autoload' => cleanString($_POST['option_autoload']),
                    'option_value' => cleanString($_POST['coinbase_status']),
                    'coinbase_api_key' => cleanString($_POST['coinbase_api_key'])
                ];
                $data_label = [
                    'option_name' => 'coinbase_label',
                    'option_value' => cleanString($_POST['coinbase_label']),
                ];
                $data_currencies = [
                    'payment_option_currencies' => cleanString($_POST['payment_option_currencies']),
                    'payment_option_zero_decimal_currencies' => isset($_POST['payment_option_zero_decimal_currencies']) ? cleanString($_POST['payment_option_zero_decimal_currencies']) : NULL,
                    'payment_option_id' => payment_option_slug('coinbase')->payment_option_id
                ];
                if ($this->settingModel->updateOptions($data) && $this->settingModel->updateCoinbaseSettings($data) && $this->settingModel->updateOptionsAutoload($data) && $this->settingModel->updateOptions($data_label) && $this->paymentModel->updatePaymentOptionCurrencies($data_currencies)) {
                    addActivityLog('setting', user_id(), 'coinbase_settings_updated');
                    flash('user_message', 'settings', 'coinbase_settings_updated');
                } else {
                    flash('user_message', 'settings', 'coinbase_settings_update_failed', 'danger');
                }
            }
            redirect('settings/payment_settings');
            die();
        }
        
        public function update_smtp_settings()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'option_name' => 'smtp_live_enabled',
                    'option_autoload' => cleanString($_POST['option_autoload']),
                    'option_value' => cleanString($_POST['option_autoload']),
                    'smtp_host' => cleanString($_POST['smtp_host']),
                    'smtp_encryption' => cleanString($_POST['smtp_encryption']),
                    'smtp_username' => cleanString($_POST['smtp_username']),
                    'smtp_password' => cleanString($_POST['smtp_password']),
                    'smtp_port' => cleanString($_POST['smtp_port'])
                ];
                if ($this->settingModel->updateOptions($data) && $this->settingModel->updateSMTPSettings($data) && $this->settingModel->updateOptionsAutoload($data)) {
                    addActivityLog('setting', user_id(), 'smtp_settings_updated');
                    flash('user_message', 'settings', 'smtp_settings_updated');
                } else {
                    flash('user_message', 'settings', 'smtp_settings_update_failed', 'danger');
                }
            }
            redirect('settings/email_settings');
            die();
        }
        
        public function update_mailchimp_settings()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'option_name' => 'mailchimp_live_enabled',
                    'option_autoload' => cleanString($_POST['option_autoload']),
                    'option_value' => cleanString($_POST['option_autoload']),
                    'mailchimp_api_key' => cleanString($_POST['mailchimp_api_key']),
                    'mailchimp_list_id' => cleanString($_POST['mailchimp_list_id']),
                ];
                if ($this->settingModel->updateOptions($data) && $this->settingModel->updatemailchimpSettings($data) && $this->settingModel->updateOptionsAutoload($data)) {
                    addActivityLog('setting', user_id(), 'mailchimp_settings_updated');
                    flash('user_message', 'settings', 'mailchimp_settings_updated');
                } else {
                    flash('user_message', 'settings', 'mailchimp_settings_update_failed', 'danger');
                }
            }
            redirect('settings/email_settings');
            die();
        }
        
        public function update_sendgrid_settings()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'option_name' => 'sendgrid_live_enabled',
                    'option_autoload' => cleanString($_POST['option_autoload']),
                    'option_value' => cleanString($_POST['option_autoload']),
                    'sendgrid_api_key' => cleanString($_POST['sendgrid_api_key']),
                ];
                if ($this->settingModel->updateOptions($data) && $this->settingModel->updatesendgridSettings($data) && $this->settingModel->updateOptionsAutoload($data)) {
                    addActivityLog('setting', user_id(), 'sendgrid_settings_updated');
                    flash('user_message', 'settings', 'sendgrid_settings_updated');
                } else {
                    flash('user_message', 'settings', 'sendgrid_settings_update_failed', 'danger');
                }
            }
            redirect('settings/email_settings');
            die();
        }
        
        public function email_templates()
        {
            $users_templates = $this->settingModel->getEmailTemplatesByItem('users');
            $subscriptions_templates = $this->settingModel->getEmailTemplatesByItem('subscriptions');
            $topups_templates = $this->settingModel->getEmailTemplatesByItem('topups');
            $data = [
                'users_templates' => $users_templates,
                'subscriptions_templates' => $subscriptions_templates,
                'topups_templates' => $topups_templates
            ];
            $this->view('settings/email_templates', $data);
        }
        
        public function use_email()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'option_name' => 'use_email',
                    'option_value' => cleanString($_POST['use_email'])
                ];
                if (!validate_email($_POST['use_email']) && $this->settingModel->updateOptions($data)) {
                    addActivityLog('user', user_id(), 'use_email_settings_updated');
                    flash('user_message', 'settings', 'use_email_settings_updated');
                } else {
                    flash('user_message', 'settings', 'use_email_settings_update_failed', 'danger');
                }
            }
            redirect('settings/email_templates');
            die();
        }
        
        public function email_template($id = NULL)
        {
            $email_template = $this->settingModel->getEmailTemplateById($id);
            if (empty($email_template)) {
                redirect(404);
            }
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'email_template_id' => $id,
                    'email_subject' => cleanString($_POST['email_subject']),
                    'email_message' => cleanString($_POST['email_message'], 'ignore_tags')
                ];
                if (empty($data['email_subject'])) {
                    $data['input_error'][] = 'please_enter_template_subject';
                }
                if (empty($data['email_message'])) {
                    $data['input_error'][] = 'please_enter_template_message';
                }
                if (empty($data['input_error'])) {
                    if ($this->settingModel->updateEmailTemplate($data)) {
                        addActivityLog('user', user_id(), 'email_template_updated');
                        flash('user_message', 'settings', 'email_template_updated');
                    } else {
                        flash('user_message', 'settings', 'email_template_update_failed', 'danger');
                    }
                    redirect('settings/email_template/' . $id);
                    die();
                } else {
                    $this->view('settings/email_template', $data);
                }
            }
            $data = [
                'email_template' => $email_template
            ];
            $this->view('settings/email_template', $data);
        }
        
        public function enable_template($id = NULL)
        {
            $email_template = $this->settingModel->getEmailTemplateById($id);
            if (empty($email_template)) {
                redirect(404);
            }
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                if ($this->settingModel->enableTemplate($id)) {
                    addActivityLog('user', user_id(), 'email_template_enabled');
                    flash('user_message', 'settings', 'email_template_enabled');
                } else {
                    flash('user_message', 'settings', 'email_template_enabling_failed', 'danger');
                }
                redirect('settings/email_templates');
                die();
            } else {
                redirect('settings/email_templates');
            }
        }
        
        public function disable_template($id = NULL)
        {
            $email_template = $this->settingModel->getEmailTemplateById($id);
            if (empty($email_template)) {
                redirect(404);
            }
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                if ($this->settingModel->disableTemplate($id)) {
                    addActivityLog('user', user_id(), 'email_template_disabled');
                    flash('user_message', 'settings', 'email_template_disabled');
                } else {
                    flash('user_message', 'settings', 'email_template_disabling_failed', 'danger');
                }
                redirect('settings/email_templates');
                die();
            } else {
                redirect('settings/email_templates');
            }
        }
        
        public function create_accounts()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'option_name' => 'create_accounts',
                    'option_value' => cleanString($_POST['create_accounts'])
                ];
                if ($this->settingModel->updateOptions($data)) {
                    addActivityLog('user', user_id(), 'create_accounts_settings_updated');
                    flash('user_message', 'settings', 'create_accounts_settings_updated');
                } else {
                    flash('user_message', 'settings', 'create_accounts_settings_update_failed', 'danger');
                }
                redirect('settings/create_accounts');
                die();
            }
            $this->view('settings/create_accounts');
        }
        
        public function item_prefixes()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                for ($i = 0; $i < count($_POST['item_prefix']); $i++) {
                    $item_prefix = $_POST['item_prefix'][$i];
                    $data = [
                        'option_name' => itemsPrefixed()[$i] . '_prefix',
                        'option_value' => cleanString($item_prefix)
                    ];
                    $insert = $this->settingModel->updateOptions($data);
                }
                if ($insert) {
                    addActivityLog('user', user_id(), 'item_prefixes_settings_updated');
                    flash('user_message', 'settings', 'item_prefixes_settings_updated');
                } else {
                    flash('user_message', 'settings', 'item_prefixes_settings_update_failed', 'danger');
                }
                redirect('settings/item_prefixes');
                die();
            }
            $this->view('settings/item_prefixes');
        }
        
        
        public function subscription_settings()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'approve_subscription_automatically' => isset($_POST['approve_subscription_automatically']) ? cleanString($_POST['approve_subscription_automatically']) : '0',
                    'minimum_payment_acceptable' => isset($_POST['minimum_payment_acceptable']) ? cleanString($_POST['minimum_payment_acceptable']) : '0.1',
                    'enable_sales_subscriptions' => cleanString($_POST['enable_sales_subscriptions']),
                    'company_sales_commission_rate' => isset($_POST['company_sales_commission_rate']) ? cleanString($_POST['company_sales_commission_rate']) : getOption('company_sales_commission_rate')
                ];
                if ($data['company_sales_commission_rate'] > 1) {
                    flash('user_message', 'settings', 'company_sales_commission_rate_cannot_be_greater_than_1', 'danger');
                    redirect('settings/subscription_settings');
                    die();
                }
                foreach ($data as $keys => $options) {
                    $data = [
                        'option_name' => $keys,
                        'option_value' => $options
                    ];
                    $insert = $this->settingModel->updateOptions($data);
                }
                if ($insert) {
                    addActivityLog('user', user_id(), 'subscription_settings_updated');
                    flash('user_message', 'settings', 'subscription_settings_updated');
                } else {
                    flash('user_message', 'settings', 'subscription_settings_update_failed', 'danger');
                }
                redirect('settings/subscription_settings');
                die();
            }
            $this->view('settings/subscription_settings');
        }
        
        public function timezone_settings()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'default_timezone' => $_POST['default_timezone']
                ];
                foreach ($data as $keys => $options) {
                    $data = [
                        'option_name' => $keys,
                        'option_value' => $options
                    ];
                    $insert = $this->settingModel->updateOptions($data);
                }
                if ($insert) {
                    addActivityLog('user', user_id(), 'timezone_settings_updated');
                    flash('user_message', 'settings', 'timezone_settings_updated');
                } else {
                    flash('user_message', 'settings', 'timezone_settings_update_failed', 'danger');
                }
                redirect('settings/timezone_settings');
                die();
            }
            $this->view('settings/timezone_settings');
        }
        
        public function records_per_page()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'option_name' => 'records_per_page',
                    'option_value' => cleanString($_POST['records_per_page'])
                ];
                if ($this->settingModel->updateOptions($data)) {
                    addActivityLog('user', user_id(), 'records_per_page_settings_updated');
                    flash('user_message', 'settings', 'records_per_page_settings_updated');
                } else {
                    flash('user_message', 'settings', 'records_per_page_settings_update_failed', 'danger');
                }
                redirect('settings/records_per_page');
                die();
            }
            $this->view('settings/records_per_page');
        }
        
        public function html_decoding()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'htmlentities_decode_enabled' => cleanString($_POST['htmlentities_decode_enabled'])
                ];
                foreach ($data as $keys => $options) {
                    $data = [
                        'option_name' => $keys,
                        'option_value' => $options
                    ];
                    $insert = $this->settingModel->updateOptions($data);
                }
                if ($insert) {
                    addActivityLog('user', user_id(), 'html_decoding_settings_updated');
                    flash('user_message', 'settings', 'html_decoding_settings_updated');
                } else {
                    flash('user_message', 'settings', 'html_decoding_settings_update_failed', 'danger');
                }
                redirect('settings/html_decoding');
                die();
            }
            $this->view('settings/html_decoding');
        }
        
        public function datetime_formats()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'default_date_format' => cleanString($_POST['default_date_format']),
                    'default_datetime_format' => cleanString($_POST['default_datetime_format']),
                ];
                $stringD = str_split(onlyLetters($data['default_date_format']));
                foreach ($stringD as $character) {
                    if (!in_array($character, validDateFormatCharacters())) {
                        $data['default_datetime_format_err'] = 'invalid_date_format_character';
                    }
                }
                $stringDT = str_split(onlyLetters($data['default_datetime_format']));
                foreach ($stringDT as $character) {
                    if (!in_array($character, array_merge(validDateTimeFormatCharacters(), validDateFormatCharacters()))) {
                        $data['default_datetime_format_err'] = 'invalid_date_time_format_character';
                    }
                }
                if (empty($data['default_datetime_format_err'])) {
                    foreach ($data as $keys => $options) {
                        $data = [
                            'option_name' => $keys,
                            'option_value' => $options
                        ];
                        $insert = $this->settingModel->updateOptions($data);
                    }
                    if ($insert) {
                        addActivityLog('users', user_id(), 'date_time_formats_settings_updated');
                        flash('user_message', 'settings', 'date_time_formats_settings_updated');
                    } else {
                        flash('user_message', 'settings', 'date_time_settings_update_failed', 'danger');
                    }
                } else {
                    flash('user_message', 'settings', $data['default_datetime_format_err'], 'danger');
                }
                redirect('settings/datetime_formats');
                die();
            }
            $this->view('settings/datetime_formats');
        }
        
        public function use_currency_symbol()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'use_currency_symbol' => cleanString($_POST['use_currency_symbol'])
                ];
                foreach ($data as $keys => $options) {
                    $data = [
                        'option_name' => $keys,
                        'option_value' => $options
                    ];
                    $insert = $this->settingModel->updateOptions($data);
                }
                if ($insert) {
                    addActivityLog('user', user_id(), 'use_currency_symbol_settings_updated');
                    flash('user_message', 'settings', 'use_currency_symbol_settings_updated');
                } else {
                    flash('user_message', 'settings', 'use_currency_symbol_settings_update_failed', 'danger');
                }
                redirect('settings/use_currency_symbol');
                die();
            }
            $this->view('settings/use_currency_symbol');
        }
        
        public function default_language()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'default_language' => cleanString($_POST['default_language'])
                ];
                foreach ($data as $keys => $options) {
                    $data = [
                        'option_name' => $keys,
                        'option_value' => $options
                    ];
                    $insert = $this->settingModel->updateOptions($data);
                }
                if ($insert) {
                    addActivityLog('user', user_id(), 'default_language_settings_updated');
                    flash('user_message', 'settings', 'default_language_settings_updated');
                } else {
                    flash('user_message', 'settings', 'default_language_settings_update_failed', 'danger');
                }
                redirect('settings/default_language');
                die();
            }
            $this->view('settings/default_language');
        }
        
        public function default_currency()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'default_currency' => cleanString($_POST['default_currency']),
                    'currency_symbol' => cleanString($_POST['currency_symbol'])
                ];
                foreach ($data as $keys => $options) {
                    $data = [
                        'option_name' => $keys,
                        'option_value' => $options
                    ];
                    $insert = $this->settingModel->updateOptions($data);
                }
                if ($insert) {
                    addActivityLog('user', user_id(), 'default_currency_settings_updated');
                    flash('user_message', 'settings', 'default_currency_settings_updated');
                } else {
                    flash('user_message', 'settings', 'default_currency_settings_update_failed', 'danger');
                }
                redirect('settings/default_currency');
                die();
            }
            $this->view('settings/default_currency');
        }
        
        public function default_currency_addon($iso = NULL)
        {
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                $currency = $this->settingModel->getSupportedCurrencyByIso($iso);
                $data = [
                    'currency' => $currency
                ];
                $this->view('settings/defaultCurrencyAddon', $data);
            }
        }
        
        public function font_settings()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'google_font_link' => cleanString($_POST['google_font_link'], 'ignore_tags'),
                    'google_font_css_rules' => cleanString($_POST['google_font_css_rules'])
                ];
                foreach ($data as $keys => $options) {
                    $data = [
                        'option_name' => $keys,
                        'option_value' => $options
                    ];
                    $insert = $this->settingModel->updateOptions($data);
                }
                if ($insert) {
                    addActivityLog('user', user_id(), 'font_settings_updated');
                    flash('user_message', 'settings', 'font_settings_updated');
                } else {
                    flash('user_message', 'settings', 'font_settings_update_failed', 'danger');
                }
                redirect('settings/font_settings');
                die();
            }
            $this->view('settings/font_settings');
        }
        
        public function google_recaptcha_settings()
        {
            $google_recaptcha_settings = $this->settingModel->getGoogleRecaptchaSettings();
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'google_recaptcha_site_key' => cleanString($_POST['google_recaptcha_site_key']),
                    'google_recaptcha_secret_key' => cleanString($_POST['google_recaptcha_secret_key']),
                    'google_recaptcha_settings' => $google_recaptcha_settings
                ];
                if ($this->settingModel->updateGoogleRecaptchaSettings($data)) {
                    $data = [
                        'option_name' => 'enable_google_recaptcha',
                        'option_value' => isset($_POST['enable_google_recaptcha']) ? cleanString($_POST['enable_google_recaptcha']) : 0
                    ];
                    $this->settingModel->updateOptions($data);
                    addActivityLog('user', user_id(), 'google_recaptcha_settings_updated');
                    flash('user_message', 'settings', 'google_recaptcha_settings_updated');
                } else {
                    flash('user_message', 'settings', 'google_recaptcha_settings_update_failed', 'danger');
                }
                redirect('settings/google_recaptcha_settings');
                die();
            }
            $data = [
                'google_recaptcha_settings' => $google_recaptcha_settings
            ];
            $this->view('settings/google_recaptcha_settings', $data);
        }
        
        public function custom_script_and_css()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'custom_script_in_header' => cleanString($_POST['custom_script_in_header'], 'ignore_tags'),
                    'custom_script_in_footer' => cleanString($_POST['custom_script_in_footer'], 'ignore_tags')
                ];
                foreach ($data as $keys => $options) {
                    $data = [
                        'option_name' => $keys,
                        'option_value' => $options
                    ];
                    $insert = $this->settingModel->updateOptions($data);
                }
                if ($insert) {
                    addActivityLog('user', user_id(), 'custom_script_and_css_updated');
                    flash('user_message', 'settings', 'custom_script_and_css_updated');
                } else {
                    flash('user_message', 'settings', 'custom_script_and_css_update_failed', 'danger');
                }
                redirect('settings/custom_script_and_css');
                die();
            }
            $this->view('settings/custom_script_and_css');
        }
        
        public function homepage_start()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'homepage_start_title' => cleanString($_POST['homepage_start_title']),
                    'homepage_start_description' => cleanString($_POST['homepage_start_description']),
                    'homepage_start_link' => cleanString($_POST['homepage_start_link']),
                    'homepage_start_link_description' => cleanString($_POST['homepage_start_link_description']),
                    'homepage_start_id' => 1
                ];
                if ($this->homepageModel->updateHomepageStart($data)) {
                    if (!empty($_FILES['homepage_start_image']['name'])) {
                        $image_name = fileExists(APPROOT . COMPANY_FOLDER, $_FILES['homepage_start_image']['name']);
                        upload_image($image_name, 'company', $_FILES['homepage_start_image']['tmp_name']);
                        $dataX = [
                            'homepage_start_image' => $image_name,
                            'homepage_start_id' => 1
                        ];
                        $this->homepageModel->updateHomepageStartImage($dataX);
                    }
                    addActivityLog('user', user_id(), 'homepage_settings_updated');
                    flash('user_message', 'settings', 'homepage_settings_updated');
                } else {
                    flash('user_message', 'settings', 'homepage_settings_update_failed', 'danger');
                }
                redirect('settings/homepage_start');
                die();
            }
            $this->view('settings/homepage_start');
        }
        
        public function homepage_features()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'homepage_feature_heading' => cleanString($_POST['homepage_feature_heading']),
                    'homepage_feature_title' => cleanString($_POST['homepage_feature_title']),
                    'homepage_feature_description' => cleanString($_POST['homepage_feature_description']),
                    'homepage_feature_id' => 1
                ];
                if ($this->homepageModel->updateHomepageFeature($data)) {
                    addActivityLog('user', user_id(), 'homepage_settings_updated');
                    flash('user_message', 'settings', 'homepage_settings_updated');
                } else {
                    flash('user_message', 'settings', 'homepage_settings_update_failed', 'danger');
                }
                redirect('settings/homepage_features');
                die();
            }
            $this->view('settings/homepage_features');
        }
        
        public function homepage_howitworks()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'homepage_howitworks_heading' => cleanString($_POST['homepage_howitworks_heading']),
                    'homepage_howitworks_title' => cleanString($_POST['homepage_howitworks_title']),
                    'homepage_howitworks_description' => cleanString($_POST['homepage_howitworks_description']),
                    'homepage_howitworks_link' => cleanString($_POST['homepage_howitworks_link']),
                    'homepage_howitworks_link_description' => cleanString($_POST['homepage_howitworks_link_description']),
                    'homepage_howitworks_video_link' => cleanString($_POST['homepage_howitworks_video_link']),
                    'homepage_howitworks_video_link_description' => cleanString($_POST['homepage_howitworks_video_link_description']),
                    'homepage_howitworks_id' => 1
                ];
                if ($this->homepageModel->updateHomepageHowitworks($data)) {
                    for ($i = 0; $i <= count($_POST['homepage_howitworks_step_title']); $i++) {
                        $dataX = [
                            'homepage_howitworks_step_icon' => cleanString($_POST['homepage_howitworks_step_icon'][$i], 'ignore_tags'),
                            'homepage_howitworks_step_title' => cleanString($_POST['homepage_howitworks_step_title'][$i]),
                            'homepage_howitworks_step_description' => cleanString($_POST['homepage_howitworks_step_description'][$i], 'ignore_tags'),
                            'homepage_howitworks_step_id' => cleanString($_POST['homepage_howitworks_step_id'][$i])
                        ];
                        $this->homepageModel->updateHomepageHowitworksSteps($dataX);
                    }
                    addActivityLog('user', user_id(), 'homepage_settings_updated');
                    flash('user_message', 'settings', 'homepage_settings_updated');
                } else {
                    flash('user_message', 'settings', 'homepage_settings_update_failed', 'danger');
                }
                redirect('settings/homepage_howitworks');
                die();
            }
            $this->view('settings/homepage_howitworks');
        }
        
        public function homepage_testimonials()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                for ($i = 0; $i < count($_POST['homepage_testimonial_title']); $i++) {
                    $image_name = !empty($_FILES["homepage_testimonial_image"]["name"][$i]) ? fileExists(APPROOT . MEDIA_FOLDER, $_FILES["homepage_testimonial_image"]["name"][$i]) : homepage_testimonial($_POST['homepage_testimonial_id'][$i])->homepage_testimonial_image;
                    $data = [
                        'homepage_testimonial_id' => cleanString($_POST['homepage_testimonial_id'][$i]),
                        'homepage_testimonial_title' => cleanString($_POST['homepage_testimonial_title'][$i]),
                        'homepage_testimonial_position' => cleanString($_POST['homepage_testimonial_position'][$i]),
                        'homepage_testimonial_rating' => cleanString($_POST['homepage_testimonial_rating'][$i]),
                        'homepage_testimonial_image' => $image_name,
                        'homepage_testimonial_order' => !empty($_POST['homepage_testimonial_order'][$i]) ? cleanString($_POST['homepage_testimonial_order'][$i]) : NULL,
                        'homepage_testimonial_description' => cleanString($_POST['homepage_testimonial_description'][$i], 'ignore_tags')
                    ];
                    if (!is_numeric($data['homepage_testimonial_rating']) || (is_numeric($data['homepage_testimonial_rating']) && (($data['homepage_testimonial_rating'] > 0) && ($data['homepage_testimonial_rating'] > 5)))) {
                        flash('user_message', 'settings', 'rating_should_be_a_number_between_0_and_5', 'danger');
                        redirect('settings/homepage_settings');
                        die();
                    }
                    !empty($_FILES["homepage_testimonial_image"]["name"][$i]) ? upload_image($image_name, 'media', $_FILES['homepage_testimonial_image']['tmp_name'][$i]) : NULL;
                    $insert = $this->homepageModel->updateHomepageTestimonial($data);
                }
                $dataY = [
                    'company_id' => 1,
                    'company_testimonials_heading' => cleanString($_POST['company_testimonials_heading']),
                    'company_testimonials_subheading' => cleanString($_POST['company_testimonials_subheading'])
                ];
                $this->companyModel->updateCompanyHomepage($dataY);
                if ($insert) {
                    addActivityLog('user', user_id(), 'homepage_settings_updated');
                    flash('user_message', 'settings', 'homepage_settings_updated');
                } else {
                    flash('user_message', 'settings', 'homepage_settings_update_failed', 'danger');
                }
                redirect('settings/homepage_testimonials');
                die();
            }
            $this->view('settings/homepage_testimonials');
        }
        
        public function homepage_pricing()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'homepage_pricing_heading' => cleanString($_POST['homepage_pricing_heading']),
                    'homepage_pricing_title' => cleanString($_POST['homepage_pricing_title']),
                    'homepage_pricing_description' => cleanString($_POST['homepage_pricing_description']),
                    'homepage_pricing_id' => 1
                ];
                if ($this->homepageModel->updateHomepagepricing($data)) {
                    addActivityLog('user', user_id(), 'homepage_settings_updated');
                    flash('user_message', 'settings', 'homepage_settings_updated');
                } else {
                    flash('user_message', 'settings', 'homepage_settings_update_failed', 'danger');
                }
                redirect('settings/homepage_pricing');
                die();
            }
            $this->view('settings/homepage_pricing');
        }
        
        public function homepage_contactus()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'homepage_contactus_heading' => cleanString($_POST['homepage_contactus_heading']),
                    'homepage_contactus_title' => cleanString($_POST['homepage_contactus_title']),
                    'homepage_contactus_description' => cleanString($_POST['homepage_contactus_description'], 'ignore_tags'),
                    'homepage_contactus_email' => cleanString($_POST['homepage_contactus_email']),
                    'homepage_contactus_id' => 1
                ];
                if ($this->homepageModel->updateHomepageContactus($data)) {
                    addActivityLog('user', user_id(), 'homepage_settings_updated');
                    flash('user_message', 'settings', 'homepage_settings_updated');
                } else {
                    flash('user_message', 'settings', 'homepage_settings_update_failed', 'danger');
                }
                redirect('settings/homepage_contactus');
                die();
            }
            $this->view('settings/homepage_contactus');
        }
        
        public function homepage_footer_block()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'homepage_footer_block_heading' => cleanString($_POST['homepage_footer_block_heading']),
                    'homepage_footer_block_title' => cleanString($_POST['homepage_footer_block_title']),
                    'homepage_footer_block_description' => cleanString($_POST['homepage_footer_block_description']),
                    'homepage_footer_block_link' => cleanString($_POST['homepage_footer_block_link']),
                    'homepage_footer_block_link_description' => cleanString($_POST['homepage_footer_block_link_description']),
                    'homepage_footer_block_link_icon' => cleanString($_POST['homepage_footer_block_link_icon'], 'ignore_tags'),
                    'homepage_footer_block_id' => 1
                ];
                if ($this->homepageModel->updateHomepageFooterBlock($data)) {
                    for ($i = 0; $i <= count($_POST['homepage_footer_block_feature_description']); $i++) {
                        $dataX = [
                            'homepage_footer_block_feature_description' => cleanString($_POST['homepage_footer_block_feature_description'][$i]),
                            'homepage_footer_block_feature_id' => cleanString($_POST['homepage_footer_block_feature_id'][$i])
                        ];
                        $this->homepageModel->updateHomepageFooterBlockFeatures($dataX);
                    }
                    addActivityLog('user', user_id(), 'homepage_settings_updated');
                    flash('user_message', 'settings', 'homepage_settings_updated');
                } else {
                    flash('user_message', 'settings', 'homepage_settings_update_failed', 'danger');
                }
                redirect('settings/homepage_footer_block');
                die();
            }
            $this->view('settings/homepage_footer_block');
        }
        
        public function affiliate_settings()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'enable_affiliate' => isset($_POST['enable_affiliate']) ? cleanString($_POST['enable_affiliate']) : 0,
                    'affiliate_rule_id' => cleanString($_POST['affiliate_rule_id']),
                    'affiliate_commission_rate' => cleanString($_POST['affiliate_commission_rate']),
                    'affiliate_minimum_payout' => cleanString($_POST['affiliate_minimum_payout']),
                    'affiliate_action_phrase' => cleanString($_POST['affiliate_action_phrase'], 'ignore_tags'),
                    'affiliate_guidelines' => cleanString($_POST['affiliate_guidelines'], 'ignore_tags')
                ];
                foreach ($data as $keys => $options) {
                    $data = [
                        'option_name' => $keys,
                        'option_value' => $options
                    ];
                    $insert = $this->settingModel->updateOptions($data);
                }
                if ($insert) {
                    addActivityLog('user', user_id(), 'affiliate_settings_updated');
                    flash('user_message', 'settings', 'affiliate_settings_updated');
                } else {
                    flash('user_message', 'settings', 'affiliate_settings_update_failed', 'danger');
                }
                redirect('settings/affiliate_settings');
                die();
            }
            $this->view('settings/affiliate_settings');
        }
        
        public function update_homepage_image()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $data = [
                    'company_banner' => !empty($_FILES['file']['name']) ? trim($_FILES['file']['name']) : company(1)->company_banner,
                    'company_id' => 1
                ];
                if ($this->companyModel->updateCompanyHomepageImage($data)) {
                    if (!empty($_FILES['file']['name'])) {
                        $image_name = fileExists(APPROOT . COMPANY_FOLDER, $data['company_banner']);
                        upload_image($image_name, 'company', $_FILES['file']['tmp_name']);
                    }
                    addActivityLog('user', user_id(), 'homepage_settings_updated');
                    flash('user_message', 'settings', 'homepage_settings_updated');
                } else {
                    flash('user_message', 'settings', 'homepage_settings_update_failed', 'danger');
                }
                redirect('settings/homepage_settings');
                die();
            }
            $this->view('settings/homepage_settings');
        }
        
        public function homepage_parts()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'company_id' => 1,
                    'homepage_part_title' => cleanString($_POST['homepage_part_title']),
                    'homepage_part_image_link' => !empty($_POST['homepage_part_image_link']) ? str_replace(URLROOT . '/app/uploads/media/', '', cleanString($_POST['homepage_part_image_link'])) : NULL,
                    'align_part_image' => !empty($_POST['align_part_image']) ? cleanString($_POST['align_part_image']) : NULL,
                    'homepage_part_order' => !empty($_POST['homepage_part_order']) ? cleanString($_POST['homepage_part_order']) : NULL,
                    'show_in_header' => isset($_POST['show_in_header']) ? cleanString($_POST['show_in_header']) : 0,
                    'homepage_part_description' => cleanString($_POST['homepage_part_description'], 'ignore_tags')
                ];
                $insert = false;
                if ($_POST['action'] == 'add_homepage_part') {
                    $insert = $this->homepageModel->addHomepagePart($data);
                } elseif ($_POST['action'] == 'update_homepage_part') {
                    $datay = [
                        'homepage_part_id' => cleanString($_POST['homepage_part_id'])
                    ];
                    $insert = $this->homepageModel->updateHomepagePart(array_merge($data, $datay));
                }
                if ($insert) {
                    addActivityLog('user', user_id(), 'homepage_settings_updated');
                    flash('user_message', 'settings', 'homepage_settings_updated');
                } else {
                    flash('user_message', 'settings', 'homepage_settings_update_failed', 'danger');
                }
                redirect('settings/homepage_settings');
                die();
            }
            $this->view('settings/homepage_settings');
        }
        
        public function update_part_order()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                
                $i = 1;
                foreach (explode(',', $_GET['position']) as $k => $v) {
                    $data = [
                        'homepage_part_order' => $i,
                        'homepage_part_id' => $v
                    ];
                    $this->homepageModel->updateHomepagePartOrder($data);
                    $i++;
                }
            }
        }
        
        public function features_heading()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'company_id' => 1,
                    'company_features_heading' => cleanString($_POST['company_features_heading']),
                    'company_features_subheading' => cleanString($_POST['company_features_subheading'])
                ];
                if ($this->companyModel->updateCompanyHomepage($data)) {
                    addActivityLog('user', user_id(), 'homepage_settings_updated');
                    flash('user_message', 'settings', 'homepage_settings_updated');
                } else {
                    flash('user_message', 'settings', 'homepage_settings_update_failed', 'danger');
                }
                redirect('settings/homepage_settings');
                die();
            }
            $this->view('settings/homepage_settings');
        }
        
        public function testimonials_heading()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'company_id' => 1,
                    'company_testimonials_heading' => cleanString($_POST['company_testimonials_heading']),
                    'company_testimonials_subheading' => cleanString($_POST['company_testimonials_subheading'])
                ];
                if ($this->companyModel->updateCompanyHomepage($data)) {
                    addActivityLog('user', user_id(), 'homepage_settings_updated');
                    flash('user_message', 'settings', 'homepage_settings_updated');
                } else {
                    flash('user_message', 'settings', 'homepage_settings_update_failed', 'danger');
                }
                redirect('settings/homepage_settings');
                die();
            }
            $this->view('settings/homepage_settings');
        }
        
        public function update_website_colors()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'company_primary_colour' => cleanString($_POST['primary_colour']),
                    'company_primary_colour_rgb' => cleanString($_POST['primary_colour_rgb']),
                    'company_id' => 1
                ];
                if ($this->companyModel->updateCompanyHomepage($data)) {
                    addActivityLog('user', user_id(), 'website_colors_updated');
                    flash('user_message', 'settings', 'website_colors_updated');
                } else {
                    flash('user_message', 'settings', 'website_colors_update_failed', 'danger');
                }
            }
            redirect('settings/homepage_settings');
            die();
        }
        
        public function update_theme_selector()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'company_theme_selector' => cleanString($_POST['company_theme_selector']),
                    'company_id' => 1
                ];
                if ($this->companyModel->updateCompanyHomepage($data)) {
                    addActivityLog('user', user_id(), 'theme_selector_updated');
                    flash('user_message', 'settings', 'theme_selector_updated');
                } else {
                    flash('user_message', 'settings', 'theme_selector_update_failed', 'danger');
                }
            }
            redirect('settings/homepage_settings');
            die();
        }
        
        public function company()
        {
            $this->view('settings/company');
        }
        
        public function update_company_logo()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'image' => fileExists(APPROOT . COMPANY_FOLDER, trim($_FILES['image']['name'])),
                    'current_logo' => company(1)->company_logo,
                    'company_id' => 1
                ];
                if (upload_image($data['image'], 'company', $_FILES['image']['tmp_name'])) {
                    $this->companyModel->updateCompanyLogo($data);
                    unlinkUploads('company', $data['current_logo']);
                    addActivityLog('user', user_id(), 'company_logo_updated');
                    flash('user_message', 'settings', 'company logo_updated');
                } else {
                    flash('user_message', 'settings', 'update_failed', 'danger');
                }
            }
            redirect('settings/company');
            die();
        }
        
        public function update_company_profile()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'company_name' => cleanString($_POST['company_name']),
                    'company_street' => cleanString($_POST['company_street']),
                    'company_city' => cleanString($_POST['company_city']),
                    'company_state' => cleanString($_POST['company_state']),
                    'company_zip' => cleanString($_POST['company_zip']),
                    'company_website' => cleanString($_POST['company_website']),
                    'company_email' => cleanString($_POST['company_email']),
                    'company_phone' => cleanString($_POST['company_phone']),
                    'company_country_id' => cleanString($_POST['company_country_id']),
                    'company_tax' => cleanString($_POST['company_tax']),
                    'company_title' => NULL,
                    'company_subtitle' => NULL,
                    'company_website_title' => cleanString($_POST['company_website_title']),
                    'company_website_description' => cleanString($_POST['company_website_description']),
                    'company_website_keywords' => cleanString($_POST['company_website_keywords']),
                    'company_id' => 1
                ];
                if ($this->companyModel->updateCompany($data)) {
                    addActivityLog('user', user_id(), 'company_profile_updated');
                    flash('user_message', 'settings', 'company_profile_updated');
                } else {
                    flash('user_message', 'settings', 'company_profile_update_failed', 'danger');
                }
            }
            redirect('settings/company');
            die();
        }
        
        public function update_company_website_logo()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'image' => fileExists(APPROOT . COMPANY_FOLDER, trim($_FILES['image']['name'])),
                    'company_id' => 1,
                    'current_logo' => company(1)->company_website_logo
                ];
                if (upload_image($data['image'], 'company', $_FILES['image']['tmp_name'])) {
                    $this->companyModel->updateCompanyWebsiteLogo($data);
                    unlinkUploads('company', $data['current_logo']);
                    addActivityLog('user', user_id(), 'company_logo_updated');
                    flash('user_message', 'settings', 'company logo_updated');
                } else {
                    flash('user_message', 'settings', 'update_failed', 'danger');
                }
            }
            redirect('settings/company');
            die();
        }
        
        public function update_company_website_favicon()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'image' => fileExists(APPROOT . COMPANY_FOLDER, trim($_FILES['image']['name'])),
                    'company_id' => 1,
                    'current_favicon' => company(1)->company_website_favicon
                ];
                if (upload_image($data['image'], 'company', $_FILES['image']['tmp_name'])) {
                    $this->companyModel->updateCompanyWebsiteFavicon($data);
                    unlinkUploads('company', $data['current_favicon']);
                    addActivityLog('user', user_id(), 'favicon_updated');
                    flash('user_message', 'settings', 'favicon_updated');
                } else {
                    flash('user_message', 'settings', 'favicon_update_failed', 'danger');
                }
            }
            redirect('settings/company');
            die();
        }
        
        public function update_system_logo()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'option_name' => 'default_system_logo',
                    'option_value' => fileExists(APPROOT . COMPANY_FOLDER, trim($_FILES['image']['name'])),
                    'current_system' => getOption('default_system_logo')
                ];
                if (upload_image($data['option_value'], 'company', $_FILES['image']['tmp_name'])) {
                    $this->settingModel->updateOptions($data);
                    unlinkUploads('company', $data['current_system']);
                    addActivityLog('user', user_id(), 'system_logo_updated');
                    flash('user_message', 'settings', 'system_logo_updated');
                } else {
                    flash('user_message', 'settings', 'system_logo_update_failed', 'danger');
                }
            }
            redirect('settings/company');
            die();
        }
        
        public function delete_system_logo()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                $_GET = sanitize_get();
                $data = [
                    'option_name' => 'default_system_logo',
                    'option_value' => 'default_logo.png'
                ];
                if ($this->settingModel->updateOptions($data)) {
                    if ($this->settingModel->getOptions('default_system_logo')->option_value != 'default_logo.png') {
                        unlinkUploads('company', $this->settingModel->getOptions('default_system_logo')->option_value);
                    }
                    addActivityLog('user', user_id(), 'system_logo_deleted');
                    flash('user_message', 'settings', 'system_logo_deleted');
                } else {
                    flash('user_message', 'settings', 'system_logo_delete_failed', 'danger');
                }
            }
            redirect('settings/company');
            die();
        }
        
        public function delete_system_favicon()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                $_GET = sanitize_get();
                $data = [
                    'option_name' => 'default_system_favicon',
                    'option_value' => 'default_favicon.png'
                ];
                if ($this->settingModel->updateOptions($data)) {
                    if ($this->settingModel->getOptions('default_system_favicon')->option_value != 'default_favicon.png') {
                        unlinkUploads('company', $this->settingModel->getOptions('default_system_favicon')->option_value);
                    }
                    addActivityLog('user', user_id(), 'favicon_deleted');
                    flash('user_message', 'settings', 'favicon_deleted');
                } else {
                    flash('user_message', 'settings', 'favicon_delete_failed', 'danger');
                }
            }
            redirect('settings/company');
            die();
        }
        
        public function delete_company_logo()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                $_GET = sanitize_get();
                if ($this->settingModel->deleteCompanyLogo()) {
                    if (company(1)->company_logo != 'default_company.png') {
                        unlinkUploads('company', company(1)->company_logo);
                    }
                    addActivityLog('user', user_id(), 'company_logo_deleted');
                    flash('user_message', 'settings', 'company_logo_deleted');
                } else {
                    flash('user_message', 'settings', 'company_logo_delete_failed', 'danger');
                }
            }
            redirect('settings/company');
            die();
        }
        
        public function update_social_profiles()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                for ($i = 0; $i <= count(array_filter($_POST['social_profile_link'])); $i++) {
                    $data = [
                        'social_profile_id' => !empty($_POST['social_profile_id'][$i]) ? cleanString($_POST['social_profile_id'][$i]) : '',
                        'social_profile_name' => cleanString($_POST['social_profile_name'][$i]),
                        'social_profile_link' => cleanString($_POST['social_profile_link'][$i]),
                        'social_profile_icon' => cleanString($_POST['social_profile_icon'][$i], 'ignore_tags'),
                        'social_profile_added_by' => user_id(),
                        'social_profile_status_id' => 2,
                    ];
                    if (empty($data['social_profile_id']) && !empty($data['social_profile_link'])) {
                        $insert = $this->settingModel->addSocialProfile($data);
                    } elseif (!empty($data['social_profile_id']) && !empty($data['social_profile_link'])) {
                        $insert = $this->settingModel->updateSocialProfile($data);
                    }
                }
                if ($insert) {
                    addActivityLog('user', user_id(), 'social_profiles_updated');
                    flash('user_message', 'settings', 'social_profiles_updated');
                } else {
                    flash('user_message', 'settings', 'social_profiles_update_failed', 'danger');
                }
            }
            redirect('settings/company');
            die();
        }
        
        public function delete_social_profile($social_profile_id)
        {
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                $_GET = sanitize_get();
                if ($this->settingModel->deleteSocialProfile($social_profile_id)) {
                    addActivityLog('user', user_id(), 'social_profile_deleted');
                    flash('user_message', 'settings', 'social_profile_deleted');
                } else {
                    flash('user_message', 'settings', 'social_profile_delete_failed', 'danger');
                }
            }
            redirect('settings/company');
            die();
        }
        
        public function modal_contents($homepage_part_id)
        {
            $data = [
                'modal' => homepage_part($homepage_part_id)
            ];
            $this->view('settings/modal_contents', $data);
        }
        
        public function delete_homepage_part($id)
        {
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                $_GET = sanitize_get();
                if ($this->homepageModel->deleteHomepagePart($id)) {
                    addActivityLog('user', user_id(), 'homepage_part_deleted');
                    flash('user_message', 'settings', 'homepage_part_deleted');
                } else {
                    flash('user_message', 'settings', 'homepage_part_delete_failed', 'danger');
                }
            }
            redirect('settings/homepage_settings');
            die();
        }
        
        public function delete_homepage_feature($id)
        {
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                $_GET = sanitize_get();
                if ($this->homepageModel->deleteHomepageFeature($id)) {
                    addActivityLog('user', user_id(), 'homepage_feature_deleted');
                    flash('user_message', 'settings', 'homepage_feature_deleted');
                } else {
                    flash('user_message', 'settings', 'homepage_feature_delete_failed', 'danger');
                }
            }
            redirect('settings/homepage_settings');
            die();
        }
        
        public function delete_homepage_testimonial($id)
        {
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                $_GET = sanitize_get();
                if ($this->homepageModel->deleteHomepageTestimonial($id)) {
                    addActivityLog('user', user_id(), 'homepage_testimonial_deleted');
                    flash('user_message', 'settings', 'homepage_testimonial_deleted');
                } else {
                    flash('user_message', 'settings', 'homepage_testimonial_delete_failed', 'danger');
                }
            }
            redirect('settings/homepage_settings');
            die();
        }
        
        public function ai_settings()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'openai_api_key' => cleanString($_POST['openai_api_key']),
                    'gemini_api_key' => cleanString($_POST['gemini_api_key']),
                    'deepseek_api_key' => cleanString($_POST['deepseek_api_key']),
                    'xai_api_key' => cleanString($_POST['xai_api_key']),
                    'anthropic_api_key' => cleanString($_POST['anthropic_api_key']),
                    'anthropic_version' => cleanString($_POST['anthropic_version']),
                    'stable_diffusion_api_key' => cleanString($_POST['stable_diffusion_api_key'])
                ];
                foreach ($data as $keys => $options) {
                    $data = [
                        'option_name' => $keys,
                        'option_value' => $options
                    ];
                    $insert = $this->settingModel->updateOptions($data);
                }
                if ($insert) {
                    addActivityLog('user', user_id(), 'ai_settings_updated');
                    flash('user_message', 'settings', 'ai_settings_updated');
                } else {
                    flash('user_message', 'settings', 'ai_settings_update_failed', 'danger');
                }
                redirect('settings/ai_settings');
                die();
            }
            $this->view('settings/ai_settings');
        }
        
        
    }
