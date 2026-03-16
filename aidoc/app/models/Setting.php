<?php
    
    class Setting
    {
        private $db;
        
        public function __construct()
        {
            $this->db = new Database;
        }
        
        public function getOptions($option_name)
        {
            $this->db->query('SELECT * FROM options WHERE option_name = :option_name');
            $this->db->bind(':option_name', $option_name);
            return $this->db->single();
        }
        
        public function updateOptions($data)
        {
            $this->db->query("UPDATE options SET option_value = :option_value WHERE option_name = :option_name");
// Bind values
            $this->db->bind(':option_value', $data['option_value']);
            $this->db->bind(':option_name', $data['option_name']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getItemStatuses()
        {
            $this->db->query("SELECT * FROM item_status WHERE item_status_id != :item_status_id ORDER BY item_status_id Desc");
            $this->db->bind(':item_status_id', 0);
            return $this->db->resultSet();
        }
        
        public function getItemStatusById($id)
        {
            $this->db->query('SELECT * FROM item_status WHERE item_status_id = :item_status_id');
            $this->db->bind(':item_status_id', $id);
            return $this->db->single();
        }
        
        public function getNavigationByName($navigation_name)
        {
            $this->db->query('SELECT * FROM navigation WHERE navigation_name = :navigation_name');
            $this->db->bind(':navigation_name', $navigation_name);
            return $this->db->single();
        }
        
        public function updateOptionsAutoload($data)
        {
            $this->db->query("UPDATE options SET option_autoload = :option_autoload WHERE option_name = :option_name");
// Bind values
            $this->db->bind(':option_autoload', $data['option_autoload']);
            $this->db->bind(':option_name', $data['option_name']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getPaypalStandardSettings($status)
        {
            $this->db->query('SELECT * FROM paypal_standard_settings WHERE paypal_standard_status = :paypal_standard_status');
            $this->db->bind(':paypal_standard_status', $status);
            return $this->db->single();
        }
        
        public function updatePaypalStandardSettings($data)
        {
            $this->db->query("UPDATE paypal_standard_settings SET paypal_standard_email = :paypal_standard_email WHERE paypal_standard_status = :paypal_standard_status");
// Bind values
            $this->db->bind(':paypal_standard_email', $data['paypal_standard_email']);
            $this->db->bind(':paypal_standard_status', $data['option_value']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getPaypalProSettings($status)
        {
            $this->db->query('SELECT * FROM paypal_pro_settings WHERE paypal_pro_status = :paypal_pro_status');
            $this->db->bind(':paypal_pro_status', $status);
            return $this->db->single();
        }
        
        public function updatePaypalProSettings($data)
        {
            $this->db->query("UPDATE paypal_pro_settings SET paypal_pro_username = :paypal_pro_username, paypal_pro_password = :paypal_pro_password, paypal_pro_signature = :paypal_pro_signature WHERE paypal_pro_status = :paypal_pro_status");
// Bind values
            $this->db->bind(':paypal_pro_username', $data['paypal_pro_username']);
            $this->db->bind(':paypal_pro_password', $data['paypal_pro_password']);
            $this->db->bind(':paypal_pro_signature', $data['paypal_pro_signature']);
            $this->db->bind(':paypal_pro_status', $data['option_value']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getStripeSettings($status)
        {
            $this->db->query('SELECT * FROM stripe_settings WHERE stripe_status = :stripe_status');
            $this->db->bind(':stripe_status', $status);
            return $this->db->single();
        }
        
        public function updateStripeSettings($data)
        {
            $this->db->query("UPDATE stripe_settings SET stripe_secret_key = :stripe_secret_key, stripe_publishable_key = :stripe_publishable_key WHERE stripe_status = :stripe_status");
// Bind values
            $this->db->bind(':stripe_secret_key', $data['stripe_secret_key']);
            $this->db->bind(':stripe_publishable_key', $data['stripe_publishable_key']);
            $this->db->bind(':stripe_status', $data['option_value']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getAuthorizeNetSettings($status)
        {
            $this->db->query('SELECT * FROM authorize_net_settings WHERE authorize_net_status = :authorize_net_status');
            $this->db->bind(':authorize_net_status', $status);
            return $this->db->single();
        }
        
        public function updateAuthorizeNetSettings($data)
        {
            $this->db->query("UPDATE authorize_net_settings SET authorize_net_login_id = :authorize_net_login_id, authorize_net_transaction_key = :authorize_net_transaction_key WHERE authorize_net_status = :authorize_net_status");
// Bind values
            $this->db->bind(':authorize_net_login_id', $data['authorize_net_login_id']);
            $this->db->bind(':authorize_net_transaction_key', $data['authorize_net_transaction_key']);
            $this->db->bind(':authorize_net_status', $data['option_value']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getTwoCheckoutSettings($status)
        {
            $this->db->query('SELECT * FROM twocheckout_settings WHERE twocheckout_status = :twocheckout_status');
            $this->db->bind(':twocheckout_status', $status);
            return $this->db->single();
        }
        
        public function updateTwoCheckoutSettings($data)
        {
            $this->db->query("UPDATE twocheckout_settings SET twocheckout_publishable_key = :twocheckout_publishable_key, twocheckout_private_key = :twocheckout_private_key, twocheckout_account_number = :twocheckout_account_number WHERE twocheckout_status = :twocheckout_status");
// Bind values
            $this->db->bind(':twocheckout_publishable_key', $data['twocheckout_publishable_key']);
            $this->db->bind(':twocheckout_private_key', $data['twocheckout_private_key']);
            $this->db->bind(':twocheckout_account_number', $data['twocheckout_account_number']);
            $this->db->bind(':twocheckout_status', $data['option_value']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getPesapalSettings($status)
        {
            $this->db->query('SELECT * FROM pesapal_settings WHERE pesapal_status = :pesapal_status');
            $this->db->bind(':pesapal_status', $status);
            return $this->db->single();
        }
        
        public function updatePesapalSettings($data)
        {
            $this->db->query("UPDATE pesapal_settings SET pesapal_consumer_key = :pesapal_consumer_key, pesapal_consumer_secret = :pesapal_consumer_secret WHERE pesapal_status = :pesapal_status");
// Bind values
            $this->db->bind(':pesapal_consumer_key', $data['pesapal_consumer_key']);
            $this->db->bind(':pesapal_consumer_secret', $data['pesapal_consumer_secret']);
            $this->db->bind(':pesapal_status', $data['option_value']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getPayTMSettings($status)
        {
            $this->db->query('SELECT * FROM paytm_settings WHERE paytm_status = :paytm_status');
            $this->db->bind(':paytm_status', $status);
            return $this->db->single();
        }
        
        public function updatePayTMSettings($data)
        {
            $this->db->query("UPDATE paytm_settings SET paytm_merchant_key = :paytm_merchant_key, paytm_merchant_mid = :paytm_merchant_mid, paytm_merchant_website = :paytm_merchant_website WHERE paytm_status = :paytm_status");
// Bind values
            $this->db->bind(':paytm_merchant_key', $data['paytm_merchant_key']);
            $this->db->bind(':paytm_merchant_mid', $data['paytm_merchant_mid']);
            $this->db->bind(':paytm_merchant_website', $data['paytm_merchant_website']);
            $this->db->bind(':paytm_status', $data['option_value']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getPayUMoneySettings($status)
        {
            $this->db->query('SELECT * FROM payu_money_settings WHERE payu_money_status = :payu_money_status');
            $this->db->bind(':payu_money_status', $status);
            return $this->db->single();
        }
        
        public function updatePayUMoneySettings($data)
        {
            $this->db->query("UPDATE payu_money_settings SET payu_money_merchant_key = :payu_money_merchant_key, payu_money_merchant_id = :payu_money_merchant_id, payu_money_merchant_salt = :payu_money_merchant_salt WHERE payu_money_status = :payu_money_status");
// Bind values
            $this->db->bind(':payu_money_merchant_key', $data['payu_money_merchant_key']);
            $this->db->bind(':payu_money_merchant_id', $data['payu_money_merchant_id']);
            $this->db->bind(':payu_money_merchant_salt', $data['payu_money_merchant_salt']);
            $this->db->bind(':payu_money_status', $data['option_value']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getMpesaSettings($status)
        {
            $this->db->query('SELECT * FROM mpesa_settings WHERE mpesa_status = :mpesa_status');
            $this->db->bind(':mpesa_status', $status);
            return $this->db->single();
        }
        
        public function getMpesaExpressSettings($status)
        {
            $this->db->query('SELECT * FROM mpesa_settings WHERE mpesa_status = :mpesa_status');
            $this->db->bind(':mpesa_status', $status);
            return $this->db->single();
        }
        
        public function updateMpesaSettings($data)
        {
            $this->db->query("UPDATE mpesa_settings SET mpesa_short_code = :mpesa_short_code, mpesa_consumer_key = :mpesa_consumer_key, mpesa_consumer_secret = :mpesa_consumer_secret, mpesa_secret_token = :mpesa_secret_token WHERE mpesa_status = :mpesa_status");
// Bind values
            $this->db->bind(':mpesa_short_code', $data['mpesa_short_code']);
            $this->db->bind(':mpesa_consumer_key', $data['mpesa_consumer_key']);
            $this->db->bind(':mpesa_consumer_secret', $data['mpesa_consumer_secret']);
            $this->db->bind(':mpesa_secret_token', $data['mpesa_secret_token']);
            $this->db->bind(':mpesa_status', $data['option_value']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getFlutterwaveSettings($status)
        {
            $this->db->query('SELECT * FROM flutterwave_settings WHERE flutterwave_status = :flutterwave_status');
            $this->db->bind(':flutterwave_status', $status);
            return $this->db->single();
        }
        
        public function updateFlutterwaveSettings($data)
        {
            $this->db->query("UPDATE flutterwave_settings SET flutterwave_public_key = :flutterwave_public_key, flutterwave_secret_key = :flutterwave_secret_key, flutterwave_encryption_key = :flutterwave_encryption_key WHERE flutterwave_status = :flutterwave_status");
// Bind values
            $this->db->bind(':flutterwave_public_key', $data['flutterwave_public_key']);
            $this->db->bind(':flutterwave_secret_key', $data['flutterwave_secret_key']);
            $this->db->bind(':flutterwave_encryption_key', $data['flutterwave_encryption_key']);
            $this->db->bind(':flutterwave_status', $data['option_value']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getSslcommerzSettings($status)
        {
            $this->db->query('SELECT * FROM sslcommerz_settings WHERE sslcommerz_status = :sslcommerz_status');
            $this->db->bind(':sslcommerz_status', $status);
            return $this->db->single();
        }
        
        public function updateSslcommerzSettings($data)
        {
            $this->db->query("UPDATE sslcommerz_settings SET sslcommerz_store_id = :sslcommerz_store_id, sslcommerz_password = :sslcommerz_password WHERE sslcommerz_status = :sslcommerz_status");
// Bind values
            $this->db->bind(':sslcommerz_store_id', $data['sslcommerz_store_id']);
            $this->db->bind(':sslcommerz_password', $data['sslcommerz_password']);
            $this->db->bind(':sslcommerz_status', $data['option_value']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getVoguepaySettings($status)
        {
            $this->db->query('SELECT * FROM voguepay_settings WHERE voguepay_status = :voguepay_status');
            $this->db->bind(':voguepay_status', $status);
            return $this->db->single();
        }
        
        public function updateVoguepaySettings($data)
        {
            $this->db->query("UPDATE voguepay_settings SET voguepay_merchant_id = :voguepay_merchant_id, voguepay_developer_code = :voguepay_developer_code WHERE voguepay_status = :voguepay_status");
// Bind values
            $this->db->bind(':voguepay_merchant_id', $data['voguepay_merchant_id']);
            $this->db->bind(':voguepay_developer_code', $data['voguepay_developer_code']);
            $this->db->bind(':voguepay_status', $data['option_value']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getCashfreeSettings($status)
        {
            $this->db->query('SELECT * FROM cashfree_settings WHERE cashfree_status = :cashfree_status');
            $this->db->bind(':cashfree_status', $status);
            return $this->db->single();
        }
        
        public function updateCashfreeSettings($data)
        {
            $this->db->query("UPDATE cashfree_settings SET cashfree_app_id = :cashfree_app_id, cashfree_secret_key = :cashfree_secret_key WHERE cashfree_status = :cashfree_status");
// Bind values
            $this->db->bind(':cashfree_app_id', $data['cashfree_app_id']);
            $this->db->bind(':cashfree_secret_key', $data['cashfree_secret_key']);
            $this->db->bind(':cashfree_status', $data['option_value']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getEsewaSettings($status)
        {
            $this->db->query('SELECT * FROM esewa_settings WHERE esewa_status = :esewa_status');
            $this->db->bind(':esewa_status', $status);
            return $this->db->single();
        }
        
        public function updateEsewaSettings($data)
        {
            $this->db->query("UPDATE esewa_settings SET esewa_merchant_code = :esewa_merchant_code WHERE esewa_status = :esewa_status");
// Bind values
            $this->db->bind(':esewa_merchant_code', $data['esewa_merchant_code']);
            $this->db->bind(':esewa_status', $data['option_value']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getInstamojoSettings($status)
        {
            $this->db->query('SELECT * FROM instamojo_settings WHERE instamojo_status = :instamojo_status');
            $this->db->bind(':instamojo_status', $status);
            return $this->db->single();
        }
        
        public function updateInstamojoSettings($data)
        {
            $this->db->query("UPDATE instamojo_settings SET instamojo_api_key = :instamojo_api_key, instamojo_auth_token = :instamojo_auth_token WHERE instamojo_status = :instamojo_status");
// Bind values
            $this->db->bind(':instamojo_api_key', $data['instamojo_api_key']);
            $this->db->bind(':instamojo_auth_token', $data['instamojo_auth_token']);
            $this->db->bind(':instamojo_status', $data['option_value']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getRazorpaySettings($status)
        {
            $this->db->query('SELECT * FROM razorpay_settings WHERE razorpay_status = :razorpay_status');
            $this->db->bind(':razorpay_status', $status);
            return $this->db->single();
        }
        
        public function updateRazorpaySettings($data)
        {
            $this->db->query("UPDATE razorpay_settings SET razorpay_key_id = :razorpay_key_id, razorpay_secret_key = :razorpay_secret_key WHERE razorpay_status = :razorpay_status");
// Bind values
            $this->db->bind(':razorpay_key_id', $data['razorpay_key_id']);
            $this->db->bind(':razorpay_secret_key', $data['razorpay_secret_key']);
            $this->db->bind(':razorpay_status', $data['option_value']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getPaystackSettings($status)
        {
            $this->db->query('SELECT * FROM paystack_settings WHERE paystack_status = :paystack_status');
            $this->db->bind(':paystack_status', $status);
            return $this->db->single();
        }
        
        public function updatePaystackSettings($data)
        {
            $this->db->query("UPDATE paystack_settings SET paystack_secret_key = :paystack_secret_key, paystack_public_key = :paystack_public_key WHERE paystack_status = :paystack_status");
// Bind values
            $this->db->bind(':paystack_secret_key', $data['paystack_secret_key']);
            $this->db->bind(':paystack_public_key', $data['paystack_public_key']);
            $this->db->bind(':paystack_status', $data['option_value']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getMercadopagoSettings($status)
        {
            $this->db->query('SELECT * FROM mercadopago_settings WHERE mercadopago_status = :mercadopago_status');
            $this->db->bind(':mercadopago_status', $status);
            return $this->db->single();
        }
        
        public function updateMercadopagoSettings($data)
        {
            $this->db->query("UPDATE mercadopago_settings SET mercadopago_merchant_key = :mercadopago_merchant_key, mercadopago_merchant_id = :mercadopago_merchant_id, mercadopago_merchant_salt = :mercadopago_merchant_salt WHERE mercadopago_status = :mercadopago_status");
// Bind values
            $this->db->bind(':mercadopago_merchant_key', $data['mercadopago_merchant_key']);
            $this->db->bind(':mercadopago_merchant_id', $data['mercadopago_merchant_id']);
            $this->db->bind(':mercadopago_merchant_salt', $data['mercadopago_merchant_salt']);
            $this->db->bind(':mercadopago_status', $data['option_value']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getpayfastSettings($status)
        {
            $this->db->query('SELECT * FROM payfast_settings WHERE payfast_status = :payfast_status');
            $this->db->bind(':payfast_status', $status);
            return $this->db->single();
        }
        
        public function updatepayfastSettings($data)
        {
            $this->db->query("UPDATE payfast_settings SET payfast_merchant_key = :payfast_merchant_key, payfast_merchant_id = :payfast_merchant_id, payfast_merchant_salt = :payfast_merchant_salt WHERE payfast_status = :payfast_status");
// Bind values
            $this->db->bind(':payfast_merchant_key', $data['payfast_merchant_key']);
            $this->db->bind(':payfast_merchant_id', $data['payfast_merchant_id']);
            $this->db->bind(':payfast_merchant_salt', $data['payfast_merchant_salt']);
            $this->db->bind(':payfast_status', $data['option_value']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getPayhereSettings($status)
        {
            $this->db->query('SELECT * FROM payhere_settings WHERE payhere_status = :payhere_status');
            $this->db->bind(':payhere_status', $status);
            return $this->db->single();
        }
        
        public function updatePayhereSettings($data)
        {
            $this->db->query("UPDATE payhere_settings SET payhere_merchant_id = :payhere_merchant_id, payhere_secret = :payhere_secret WHERE payhere_status = :payhere_status");
// Bind values
            $this->db->bind(':payhere_merchant_id', $data['payhere_merchant_id']);
            $this->db->bind(':payhere_secret', $data['payhere_secret']);
            $this->db->bind(':payhere_status', $data['option_value']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getiyzicoSettings($status)
        {
            $this->db->query('SELECT * FROM iyzico_settings WHERE iyzico_status = :iyzico_status');
            $this->db->bind(':iyzico_status', $status);
            return $this->db->single();
        }
        
        public function updateiyzicoSettings($data)
        {
            $this->db->query("UPDATE iyzico_settings SET iyzico_merchant_key = :iyzico_merchant_key, iyzico_merchant_id = :iyzico_merchant_id, iyzico_merchant_salt = :iyzico_merchant_salt WHERE iyzico_status = :iyzico_status");
// Bind values
            $this->db->bind(':iyzico_merchant_key', $data['iyzico_merchant_key']);
            $this->db->bind(':iyzico_merchant_id', $data['iyzico_merchant_id']);
            $this->db->bind(':iyzico_merchant_salt', $data['iyzico_merchant_salt']);
            $this->db->bind(':iyzico_status', $data['option_value']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getbkashSettings($status)
        {
            $this->db->query('SELECT * FROM bkash_settings WHERE bkash_status = :bkash_status');
            $this->db->bind(':bkash_status', $status);
            return $this->db->single();
        }
        
        public function updatebkashSettings($data)
        {
            $this->db->query("UPDATE bkash_settings SET bkash_merchant_key = :bkash_merchant_key, bkash_merchant_id = :bkash_merchant_id, bkash_merchant_salt = :bkash_merchant_salt WHERE bkash_status = :bkash_status");
// Bind values
            $this->db->bind(':bkash_merchant_key', $data['bkash_merchant_key']);
            $this->db->bind(':bkash_merchant_id', $data['bkash_merchant_id']);
            $this->db->bind(':bkash_merchant_salt', $data['bkash_merchant_salt']);
            $this->db->bind(':bkash_status', $data['option_value']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getpaykuSettings($status)
        {
            $this->db->query('SELECT * FROM payku_settings WHERE payku_status = :payku_status');
            $this->db->bind(':payku_status', $status);
            return $this->db->single();
        }
        
        public function updatepaykuSettings($data)
        {
            $this->db->query("UPDATE payku_settings SET payku_merchant_key = :payku_merchant_key, payku_merchant_id = :payku_merchant_id, payku_merchant_salt = :payku_merchant_salt WHERE payku_status = :payku_status");
// Bind values
            $this->db->bind(':payku_merchant_key', $data['payku_merchant_key']);
            $this->db->bind(':payku_merchant_id', $data['payku_merchant_id']);
            $this->db->bind(':payku_merchant_salt', $data['payku_merchant_salt']);
            $this->db->bind(':payku_status', $data['option_value']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getngeniusSettings($status)
        {
            $this->db->query('SELECT * FROM ngenius_settings WHERE ngenius_status = :ngenius_status');
            $this->db->bind(':ngenius_status', $status);
            return $this->db->single();
        }
        
        public function updatengeniusSettings($data)
        {
            $this->db->query("UPDATE ngenius_settings SET nagad_account = :nagad_account, nagad_merchantid = :nagad_merchantid, nagad_merchant_private_key = :nagad_merchant_private_key, nagad_merchant_pg_public_key = :nagad_merchant_pg_public_key WHERE ngenius_status = :ngenius_status");
// Bind values
            $this->db->bind(':nagad_account', $data['nagad_account']);
            $this->db->bind(':nagad_merchantid', $data['nagad_merchantid']);
            $this->db->bind(':nagad_merchant_private_key', $data['nagad_merchant_private_key']);
            $this->db->bind(':nagad_merchant_pg_public_key', $data['nagad_merchant_pg_public_key']);
            $this->db->bind(':ngenius_status', $data['option_value']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getNagadSettings($status)
        {
            $this->db->query('SELECT * FROM nagad_settings WHERE nagad_status = :nagad_status');
            $this->db->bind(':nagad_status', $status);
            return $this->db->single();
        }
        
        public function updateNagadSettings($data)
        {
            $this->db->query("UPDATE nagad_settings SET nagad_account = :nagad_account, nagad_merchantid = :nagad_merchantid, nagad_merchant_private_key = :nagad_merchant_private_key, nagad_merchant_pg_public_key = :nagad_merchant_pg_public_key WHERE nagad_status = :nagad_status");
// Bind values
            $this->db->bind(':nagad_account', $data['nagad_account']);
            $this->db->bind(':nagad_merchantid', $data['nagad_merchantid']);
            $this->db->bind(':nagad_merchant_private_key', $data['nagad_merchant_private_key']);
            $this->db->bind(':nagad_merchant_pg_public_key', $data['nagad_merchant_pg_public_key']);
            $this->db->bind(':nagad_status', $data['option_value']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getAamarpaySettings($status)
        {
            $this->db->query('SELECT * FROM aamarpay_settings WHERE aamarpay_status = :aamarpay_status');
            $this->db->bind(':aamarpay_status', $status);
            return $this->db->single();
        }
        
        public function updateAamarpaySettings($data)
        {
            $this->db->query("UPDATE aamarpay_settings SET aamarpay_store_id = :aamarpay_store_id, aamarpay_signature_key = :aamarpay_signature_key WHERE aamarpay_status = :aamarpay_status");
// Bind values
            $this->db->bind(':aamarpay_store_id', $data['aamarpay_store_id']);
            $this->db->bind(':aamarpay_signature_key', $data['aamarpay_signature_key']);
            $this->db->bind(':aamarpay_status', $data['option_value']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getpaykunSettings($status)
        {
            $this->db->query('SELECT * FROM paykun_settings WHERE paykun_status = :paykun_status');
            $this->db->bind(':paykun_status', $status);
            return $this->db->single();
        }
        
        public function updatepaykunSettings($data)
        {
            $this->db->query("UPDATE paykun_settings SET paykun_merchant_key = :paykun_merchant_key, paykun_merchant_id = :paykun_merchant_id, paykun_merchant_salt = :paykun_merchant_salt WHERE paykun_status = :paykun_status");
// Bind values
            $this->db->bind(':paykun_merchant_key', $data['paykun_merchant_key']);
            $this->db->bind(':paykun_merchant_id', $data['paykun_merchant_id']);
            $this->db->bind(':paykun_merchant_salt', $data['paykun_merchant_salt']);
            $this->db->bind(':paykun_status', $data['option_value']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getToyyibpaySettings($status)
        {
            $this->db->query('SELECT * FROM toyyibpay_settings WHERE toyyibpay_status = :toyyibpay_status');
            $this->db->bind(':toyyibpay_status', $status);
            return $this->db->single();
        }
        
        public function updateToyyibpaySettings($data)
        {
            $this->db->query("UPDATE toyyibpay_settings SET toyyibpay_secret_key = :toyyibpay_secret_key, toyyibpay_category = :toyyibpay_category WHERE toyyibpay_status = :toyyibpay_status");
// Bind values
            $this->db->bind(':toyyibpay_secret_key', $data['toyyibpay_secret_key']);
            $this->db->bind(':toyyibpay_category', $data['toyyibpay_category']);
            $this->db->bind(':toyyibpay_status', $data['option_value']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getHyperpaySettings($status)
        {
            $this->db->query('SELECT * FROM hyperpay_settings WHERE hyperpay_status = :hyperpay_status');
            $this->db->bind(':hyperpay_status', $status);
            return $this->db->single();
        }
        
        public function updateHyperpaySettings($data)
        {
            $this->db->query("UPDATE hyperpay_settings SET hyperpay_access_token = :hyperpay_access_token, hyperpay_entity_id = :hyperpay_entity_id, hyperpay_brands = :hyperpay_brands WHERE hyperpay_status = :hyperpay_status");
// Bind values
            $this->db->bind(':hyperpay_access_token', $data['hyperpay_access_token']);
            $this->db->bind(':hyperpay_entity_id', $data['hyperpay_entity_id']);
            $this->db->bind(':hyperpay_brands', $data['hyperpay_brands']);
            $this->db->bind(':hyperpay_status', $data['option_value']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getPaygateSettings($status)
        {
            $this->db->query('SELECT * FROM paygate_settings WHERE paygate_status = :paygate_status');
            $this->db->bind(':paygate_status', $status);
            return $this->db->single();
        }
        
        public function updatePaygateSettings($data)
        {
            $this->db->query("UPDATE paygate_settings SET paygate_paygate_id = :paygate_paygate_id, paygate_encryption_key = :paygate_encryption_key WHERE paygate_status = :paygate_status");
// Bind values
            $this->db->bind(':paygate_paygate_id', $data['paygate_paygate_id']);
            $this->db->bind(':paygate_encryption_key', $data['paygate_encryption_key']);
            $this->db->bind(':paygate_status', $data['option_value']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getPaiementProSettings($status)
        {
            $this->db->query('SELECT * FROM paiementpro_settings WHERE paiementpro_status = :paiementpro_status');
            $this->db->bind(':paiementpro_status', $status);
            return $this->db->single();
        }
        
        public function updatePaiementProSettings($data)
        {
            $this->db->query("UPDATE paiementpro_settings SET paiementpro_merchantid = :paiementpro_merchantid, paiementpro_apicredid = :paiementpro_apicredid WHERE paiementpro_status = :paiementpro_status");
// Bind values
            $this->db->bind(':paiementpro_merchantid', $data['paiementpro_merchantid']);
            $this->db->bind(':paiementpro_apicredid', $data['paiementpro_apicredid']);
            $this->db->bind(':paiementpro_status', $data['option_value']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getCoinbaseSettings($status)
        {
            $this->db->query('SELECT * FROM coinbase_settings WHERE coinbase_status = :coinbase_status');
            $this->db->bind(':coinbase_status', $status);
            return $this->db->single();
        }
        
        public function updateCoinbaseSettings($data)
        {
            $this->db->query("UPDATE coinbase_settings SET coinbase_api_key = :coinbase_api_key WHERE coinbase_status = :coinbase_status");
// Bind values
            $this->db->bind(':coinbase_api_key', $data['coinbase_api_key']);
            $this->db->bind(':coinbase_status', $data['option_value']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getClickatellSettings($status)
        {
            $this->db->query('SELECT * FROM clickatell_settings WHERE clickatell_status = :clickatell_status');
            $this->db->bind(':clickatell_status', $status);
            return $this->db->single();
        }
        
        public function updateClickatellSettings($data)
        {
            $this->db->query("UPDATE clickatell_settings SET clickatell_api_key = :clickatell_api_key WHERE clickatell_status = :clickatell_status");
// Bind values
            $this->db->bind(':clickatell_api_key', $data['clickatell_api_key']);
            $this->db->bind(':clickatell_status', $data['option_value']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getTwilioSettings($status)
        {
            $this->db->query('SELECT * FROM twilio_settings WHERE twilio_status = :twilio_status');
            $this->db->bind(':twilio_status', $status);
            return $this->db->single();
        }
        
        public function updateTwilioSettings($data)
        {
            $this->db->query("UPDATE twilio_settings SET twilio_account_sid = :twilio_account_sid, twilio_auth_token = :twilio_auth_token, twilio_phone_number = :twilio_phone_number WHERE twilio_status = :twilio_status");
// Bind values
            $this->db->bind(':twilio_account_sid', $data['twilio_account_sid']);
            $this->db->bind(':twilio_auth_token', $data['twilio_auth_token']);
            $this->db->bind(':twilio_phone_number', $data['twilio_phone_number']);
            $this->db->bind(':twilio_status', $data['option_value']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getMovesmsSettings($status)
        {
            $this->db->query('SELECT * FROM movesms_settings WHERE movesms_status = :movesms_status');
            $this->db->bind(':movesms_status', $status);
            return $this->db->single();
        }
        
        public function updateMovesmsSettings($data)
        {
            $this->db->query("UPDATE movesms_settings SET movesms_username = :movesms_username, movesms_api_key = :movesms_api_key, movesms_sender_id = :movesms_sender_id WHERE movesms_status = :movesms_status");
// Bind values
            $this->db->bind(':movesms_username', $data['movesms_username']);
            $this->db->bind(':movesms_api_key', $data['movesms_api_key']);
            $this->db->bind(':movesms_sender_id', $data['movesms_sender_id']);
            $this->db->bind(':movesms_status', $data['option_value']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getMsg91Settings($status)
        {
            $this->db->query('SELECT * FROM msg91_settings WHERE msg91_status = :msg91_status');
            $this->db->bind(':msg91_status', $status);
            return $this->db->single();
        }
        
        public function updateMsg91Settings($data)
        {
            $this->db->query("UPDATE msg91_settings SET msg91_auth_key = :msg91_auth_key, msg91_sender_id = :msg91_sender_id WHERE msg91_status = :msg91_status");
// Bind values
            $this->db->bind(':msg91_auth_key', $data['msg91_auth_key']);
            $this->db->bind(':msg91_sender_id', $data['msg91_sender_id']);
            $this->db->bind(':msg91_status', $data['option_value']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getBulksmsSettings($status)
        {
            $this->db->query('SELECT * FROM bulksms_settings WHERE bulksms_status = :bulksms_status');
            $this->db->bind(':bulksms_status', $status);
            return $this->db->single();
        }
        
        public function updateBulksmsSettings($data)
        {
            $this->db->query("UPDATE bulksms_settings SET bulksms_username = :bulksms_username, bulksms_password = :bulksms_password WHERE bulksms_status = :bulksms_status");
// Bind values
            $this->db->bind(':bulksms_username', $data['bulksms_username']);
            $this->db->bind(':bulksms_password', $data['bulksms_password']);
            $this->db->bind(':bulksms_status', $data['option_value']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getPlivoSettings($status)
        {
            $this->db->query('SELECT * FROM plivo_settings WHERE plivo_status = :plivo_status');
            $this->db->bind(':plivo_status', $status);
            return $this->db->single();
        }
        
        public function updatePlivoSettings($data)
        {
            $this->db->query("UPDATE plivo_settings SET plivo_auth_id = :plivo_auth_id, plivo_auth_token = :plivo_auth_token, plivo_phone_number = :plivo_phone_number WHERE plivo_status = :plivo_status");
// Bind values
            $this->db->bind(':plivo_auth_id', $data['plivo_auth_id']);
            $this->db->bind(':plivo_auth_token', $data['plivo_auth_token']);
            $this->db->bind(':plivo_phone_number', $data['plivo_phone_number']);
            $this->db->bind(':plivo_status', $data['option_value']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getSmsclusterSettings($status)
        {
            $this->db->query('SELECT * FROM smscluster_settings WHERE smscluster_status = :smscluster_status');
            $this->db->bind(':smscluster_status', $status);
            return $this->db->single();
        }
        
        public function updateSmsclusterSettings($data)
        {
            $this->db->query("UPDATE smscluster_settings SET smscluster_auth_key = :smscluster_auth_key, smscluster_sender_id = :smscluster_sender_id WHERE smscluster_status = :smscluster_status");
// Bind values
            $this->db->bind(':smscluster_auth_key', $data['smscluster_auth_key']);
            $this->db->bind(':smscluster_sender_id', $data['smscluster_sender_id']);
            $this->db->bind(':smscluster_status', $data['option_value']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getCelcomSettings($status)
        {
            $this->db->query('SELECT * FROM celcom_settings WHERE celcom_status = :celcom_status');
            $this->db->bind(':celcom_status', $status);
            return $this->db->single();
        }
        
        public function updateCelcomSettings($data)
        {
            $this->db->query("UPDATE celcom_settings SET celcom_username = :celcom_username, celcom_password = :celcom_password, celcom_sender_id = :celcom_sender_id WHERE celcom_status = :celcom_status");
// Bind values
            $this->db->bind(':celcom_username', $data['celcom_username']);
            $this->db->bind(':celcom_password', $data['celcom_password']);
            $this->db->bind(':celcom_sender_id', $data['celcom_sender_id']);
            $this->db->bind(':celcom_status', $data['option_value']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getSmsgatewayhubSettings($status)
        {
            $this->db->query('SELECT * FROM smsgatewayhub_settings WHERE smsgatewayhub_status = :smsgatewayhub_status');
            $this->db->bind(':smsgatewayhub_status', $status);
            return $this->db->single();
        }
        
        public function updateSmsgatewayhubSettings($data)
        {
            $this->db->query("UPDATE smsgatewayhub_settings SET smsgatewayhub_api_key = :smsgatewayhub_api_key, smsgatewayhub_route = :smsgatewayhub_route, smsgatewayhub_sender_id = :smsgatewayhub_sender_id WHERE smsgatewayhub_status = :smsgatewayhub_status");
// Bind values
            $this->db->bind(':smsgatewayhub_api_key', $data['smsgatewayhub_api_key']);
            $this->db->bind(':smsgatewayhub_route', $data['smsgatewayhub_route']);
            $this->db->bind(':smsgatewayhub_sender_id', $data['smsgatewayhub_sender_id']);
            $this->db->bind(':smsgatewayhub_status', $data['option_value']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getEasySendSmsSettings($status)
        {
            $this->db->query('SELECT * FROM easysendsms_settings WHERE easysendsms_status = :easysendsms_status');
            $this->db->bind(':easysendsms_status', $status);
            return $this->db->single();
        }
        
        public function updateEasySendSmsSettings($data)
        {
            $this->db->query("UPDATE easysendsms_settings SET easysendsms_username = :easysendsms_username, easysendsms_password = :easysendsms_password, easysendsms_sender_id = :easysendsms_sender_id WHERE easysendsms_status = :easysendsms_status");
// Bind values
            $this->db->bind(':easysendsms_username', $data['easysendsms_username']);
            $this->db->bind(':easysendsms_password', $data['easysendsms_password']);
            $this->db->bind(':easysendsms_sender_id', $data['easysendsms_sender_id']);
            $this->db->bind(':easysendsms_status', $data['option_value']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getInfobipSettings($status)
        {
            $this->db->query('SELECT * FROM infobip_settings WHERE infobip_status = :infobip_status');
            $this->db->bind(':infobip_status', $status);
            return $this->db->single();
        }
        
        public function updateInfobipSettings($data)
        {
            $this->db->query("UPDATE infobip_settings SET infobip_sender_id = :infobip_sender_id, infobip_api_key = :infobip_api_key WHERE infobip_status = :infobip_status");
// Bind values
            $this->db->bind(':infobip_sender_id', $data['infobip_sender_id']);
            $this->db->bind(':infobip_api_key', $data['infobip_api_key']);
            $this->db->bind(':infobip_status', $data['option_value']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getSMTPSettings($status)
        {
            $this->db->query('SELECT * FROM smtp_settings WHERE smtp_id = :smtp_id');
            $this->db->bind(':smtp_id', 1);
            $row = $this->db->single();
            return $row;
        }
        
        public function updateSMTPSettings($data)
        {
            $this->db->query("UPDATE smtp_settings SET smtp_host = :smtp_host, smtp_encryption = :smtp_encryption, smtp_username = :smtp_username, smtp_password = :smtp_password, smtp_port = :smtp_port WHERE smtp_id = :smtp_id");
// Bind values
            $this->db->bind(':smtp_host', $data['smtp_host']);
            $this->db->bind(':smtp_encryption', $data['smtp_encryption']);
            $this->db->bind(':smtp_username', $data['smtp_username']);
            $this->db->bind(':smtp_password', $data['smtp_password']);
            $this->db->bind(':smtp_port', $data['smtp_port']);
            $this->db->bind(':smtp_id', 1);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getMailchimpSettings($status)
        {
            $this->db->query('SELECT * FROM mailchimp_settings WHERE mailchimp_id = :mailchimp_id');
            $this->db->bind(':mailchimp_id', 1);
            $row = $this->db->single();
            return $row;
        }
        
        public function updateMailchimpSettings($data)
        {
            $this->db->query("UPDATE mailchimp_settings SET mailchimp_api_key = :mailchimp_api_key, mailchimp_list_id = :mailchimp_list_id WHERE mailchimp_id = :mailchimp_id");
// Bind values
            $this->db->bind(':mailchimp_api_key', $data['mailchimp_api_key']);
            $this->db->bind(':mailchimp_list_id', $data['mailchimp_list_id']);
            $this->db->bind(':mailchimp_id', 1);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getSendgridSettings($status)
        {
            $this->db->query('SELECT * FROM sendgrid_settings WHERE sendgrid_id = :sendgrid_id');
            $this->db->bind(':sendgrid_id', 1);
            $row = $this->db->single();
            return $row;
        }
        
        public function updateSendgridSettings($data)
        {
            $this->db->query("UPDATE sendgrid_settings SET sendgrid_api_key = :sendgrid_api_key WHERE sendgrid_id = :sendgrid_id");
// Bind values
            $this->db->bind(':sendgrid_api_key', $data['sendgrid_api_key']);
            $this->db->bind(':sendgrid_id', 1);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getGoogleRecaptchaSettings()
        {
            $this->db->query('SELECT * FROM google_recaptcha_settings WHERE google_recaptcha_id = :google_recaptcha_id');
            $this->db->bind(':google_recaptcha_id', 1);
            $row = $this->db->single();
            return $row;
        }
        
        public function updateGoogleRecaptchaSettings($data)
        {
            $this->db->query("UPDATE google_recaptcha_settings SET google_recaptcha_site_key = :google_recaptcha_site_key, google_recaptcha_secret_key = :google_recaptcha_secret_key WHERE google_recaptcha_id = :google_recaptcha_id");
// Bind values
            $this->db->bind(':google_recaptcha_site_key', $data['google_recaptcha_site_key']);
            $this->db->bind(':google_recaptcha_secret_key', $data['google_recaptcha_secret_key']);
            $this->db->bind(':google_recaptcha_id', 1);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getLanguages()
        {
            $this->db->query("SELECT * FROM languages");
            return $this->db->resultSet();
        }
        
        public function getActiveLanguages()
        {
            $this->db->query("SELECT * FROM languages WHERE is_active = :is_active");
            $this->db->bind(':is_active', 1);
            return $this->db->resultSet();
        }
        
        public function getLanguageById($id)
        {
            $this->db->query("SELECT * FROM languages WHERE language_id = :language_id");
            $this->db->bind(':language_id', $id);
            return $this->db->single();
        }
        
        public function getLanguageByIso($iso)
        {
            $this->db->query("SELECT * FROM languages WHERE language_iso = :language_iso");
            $this->db->bind(':language_iso', $iso);
            return $this->db->single();
        }
        
        public function getSupportedCurrencies()
        {
            $this->db->query("SELECT * FROM supported_currencies");
            return $this->db->resultSet();
        }
        
        public function getSupportedCurrencyByIso($iso)
        {
            $this->db->query('SELECT * FROM supported_currencies WHERE supported_currency_iso = :supported_currency_iso');
            $this->db->bind(':supported_currency_iso', $iso);
            return $this->db->single();
        }
        
        public function getEmailTemplateById($email_template_id)
        {
            $this->db->query('SELECT * FROM email_templates WHERE email_template_id = :email_template_id');
            $this->db->bind(':email_template_id', $email_template_id);
            return $this->db->single();
        }
        
        public function getEmailTemplateByType($email_type)
        {
            $this->db->query('SELECT * FROM email_templates WHERE email_type = :email_type');
            $this->db->bind(':email_type', $email_type);
            $row = $this->db->single();
            return $row;
        }
        
        public function getEmailTemplates()
        {
            $this->db->query("SELECT * FROM email_templates");
            return $this->db->resultSet();
        }
        
        public function getEmailTemplatesByItem($item)
        {
            $this->db->query("SELECT * FROM email_templates WHERE item = :item");
            $this->db->bind(':item', $item);
            return $this->db->resultSet();
        }
        
        public function updateEmailTemplate($data)
        {
            $this->db->query('UPDATE email_templates SET email_subject=:email_subject, email_message=:email_message WHERE email_template_id = :email_template_id');
// Bind values
            $this->db->bind(':email_subject', $data['email_subject']);
            $this->db->bind(':email_message', $data['email_message']);
            $this->db->bind(':email_template_id', $data['email_template_id']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function enableTemplate($id)
        {
            $this->db->query('UPDATE email_templates SET email_template_status=:email_template_status WHERE email_template_id = :email_template_id');
// Bind values
            $this->db->bind(':email_template_status', 1);
            $this->db->bind(':email_template_id', $id);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function disableTemplate($id)
        {
            $this->db->query('UPDATE email_templates SET email_template_status=:email_template_status WHERE email_template_id = :email_template_id');
// Bind values
            $this->db->bind(':email_template_status', 0);
            $this->db->bind(':email_template_id', $id);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function updateSmsTemplate($data)
        {
            $this->db->query('UPDATE email_templates SET sms_message=:sms_message WHERE email_template_id = :email_template_id');
// Bind values
            $this->db->bind(':sms_message', $data['sms_message']);
            $this->db->bind(':email_template_id', $data['email_template_id']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function enableSmsTemplate($id)
        {
            $this->db->query('UPDATE email_templates SET sms_template_status=:sms_template_status WHERE email_template_id = :email_template_id');
// Bind values
            $this->db->bind(':sms_template_status', 1);
            $this->db->bind(':email_template_id', $id);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function disableSmsTemplate($id)
        {
            $this->db->query('UPDATE email_templates SET sms_template_status=:sms_template_status WHERE email_template_id = :email_template_id');
// Bind values
            $this->db->bind(':sms_template_status', 0);
            $this->db->bind(':email_template_id', $id);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function addToSmsGateways($data)
        {
            $this->db->query('INSERT INTO sms_gateways (sms_gateway_name, sms_gateway_slug, is_custom) VALUES(:sms_gateway_name, :sms_gateway_slug, :is_custom)');
// Bind values
            $this->db->bind(':sms_gateway_name', $data['sms_gateway_name']);
            $this->db->bind(':sms_gateway_slug', $data['sms_gateway_slug']);
            $this->db->bind(':is_custom', 1);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function removeFromSmsGateways($data)
        {
            $this->db->query('DELETE FROM sms_gateways WHERE sms_gateway_slug = :sms_gateway_slug');
// Bind values
            $this->db->bind(':sms_gateway_slug', $data['sms_gateway_slug']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getSmsGateways($is_custom = NULL)
        {
            $query = "SELECT * FROM sms_gateways ";
            if (isset($is_custom)) {
                $query .= " WHERE is_custom = :is_custom";
            }
            $this->db->query($query);
            if (isset($is_custom)) {
                $this->db->bind(':is_custom', $is_custom);
            }
            return $this->db->resultSet();
        }
        
        public function getSmsGatewayById($sms_gateway_id)
        {
            $this->db->query("SELECT * FROM sms_gateways WHERE sms_gateway_id = :sms_gateway_id");
            $this->db->bind(':sms_gateway_id', $sms_gateway_id);
            return $this->db->single();
        }
        
        public function getEmailGateways()
        {
            $this->db->query("SELECT * FROM email_gateways");
            return $this->db->resultSet();
        }
        
        public function getEmailGatewayById($email_gateway_id)
        {
            $this->db->query("SELECT * FROM email_gateways WHERE email_gateway_id = :email_gateway_id");
            $this->db->bind(':email_gateway_id', $email_gateway_id);
            return $this->db->single();
        }
        
        public function getPaymentGateways()
        {
            $this->db->query("SELECT * FROM payment_gateways");
            return $this->db->resultSet();
        }
        
        public function getPaymentGatewayById($payment_gateway_id)
        {
            $this->db->query("SELECT * FROM payment_gateways WHERE payment_gateway_id = :payment_gateway_id");
            $this->db->bind(':payment_gateway_id', $payment_gateway_id);
            return $this->db->single();
        }
        
        public function getCountries()
        {
            $this->db->query('SELECT * FROM countries');
            return $this->db->resultSet();
        }
        
        public function getCountryById($country_id)
        {
            $this->db->query('SELECT * FROM countries WHERE country_id=:country_id');
            $this->db->bind(':country_id', $country_id);
            return $this->db->single();
        }
        
        public function getCountryByName($country_name)
        {
            $this->db->query('SELECT * FROM countries WHERE short_name=:short_name');
            $this->db->bind(':short_name', $country_name);
            return $this->db->single();
        }
        
        public function getCurrencies()
        {
            $this->db->query('SELECT * FROM currencies');
            return $this->db->resultSet();
        }
        
        public function getCurrencyById($currency_id)
        {
            $this->db->query('SELECT * FROM currencies WHERE currency_id=:currency_id');
            $this->db->bind(':currency_id', $currency_id);
            return $this->db->single();
        }
        
        public function getCompanyCurrencyId($currency_iso)
        {
            $this->db->query('SELECT * FROM currencies WHERE currency_iso=:currency_iso');
            $this->db->bind(':currency_iso', $currency_iso);
            return $this->db->single();
        }
        
        public function getCreditCardTypes()
        {
            $this->db->query('SELECT * FROM credit_card_types');
            return $this->db->resultSet();
        }
        
        public function getSupportedDateTimeFormats()
        {
            $this->db->query('SELECT * FROM supported_datetime_formats');
            return $this->db->resultSet();
        }
        
        public function getSupportedDateTimeFormatById($id)
        {
            $this->db->query('SELECT * FROM supported_datetime_formats WHERE supported_datetime_format_id=:supported_datetime_format_id');
            $this->db->bind(':supported_datetime_format_id', $id);
            return $this->db->single();
        }
        
        public function getSupportedDateFormats()
        {
            $this->db->query('SELECT * FROM supported_date_formats');
            return $this->db->resultSet();
        }
        
        public function getSupportedDateFormatById($id)
        {
            $this->db->query('SELECT * FROM supported_date_formats WHERE supported_date_format_id=:supported_date_format_id');
            $this->db->bind(':supported_date_format_id', $id);
            return $this->db->single();
        }
        
        public function getTCPFFonts()
        {
            $this->db->query("SELECT * FROM tcpdf_fonts");
            return $this->db->resultSet();
        }
        
        public function getTimezones()
        {
            $this->db->query("SELECT * FROM timezones");
            return $this->db->resultSet();
        }
        
        public function addTempData($data)
        {
            $this->db->query('INSERT INTO temp_data (temp_data_name,temp_data_action,temp_data_added_by,temp_data_date_added) VALUES(:temp_data_name, :temp_data_action, :temp_data_added_by, :temp_data_date_added)');
            $this->db->bind(':temp_data_name', isset($data['temp_data_name']) ? $data['temp_data_name'] : NULL);
            $this->db->bind(':temp_data_action', isset($data['temp_data_action']) ? $data['temp_data_action'] : NULL);
            $this->db->bind(':temp_data_added_by', isset($data['temp_data_added_by']) ? $data['temp_data_added_by'] : NULL);
            $this->db->bind(':temp_data_date_added', now());
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getTempData($temp_data_name)
        {
            $this->db->query('SELECT * FROM temp_data WHERE temp_data_name=:temp_data_name');
            $this->db->bind(':temp_data_name', $temp_data_name);
            return $this->db->single();
        }
        
        public function deleteTempData($temp_data_name)
        {
            $this->db->query('DELETE FROM temp_data WHERE temp_data_name = :temp_data_name');
            $this->db->bind(':temp_data_name', $temp_data_name);
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getSocialProfiles()
        {
            $this->db->query('SELECT * FROM social_profiles ORDER BY social_profile_id Desc');
            return $this->db->resultSet();
        }
        
        public function addSocialProfile($data)
        {
            $this->db->query('INSERT INTO social_profiles (social_profile_added_by, social_profile_name, social_profile_link, social_profile_icon, social_profile_status_id, social_profile_date_added) VALUES(:social_profile_added_by, :social_profile_name, :social_profile_link, :social_profile_icon, :social_profile_status_id, :social_profile_date_added)');
            $this->db->bind(':social_profile_added_by', $data['social_profile_added_by']);
            $this->db->bind(':social_profile_name', $data['social_profile_name']);
            $this->db->bind(':social_profile_link', $data['social_profile_link']);
            $this->db->bind(':social_profile_icon', $data['social_profile_icon']);
            $this->db->bind(':social_profile_status_id', $data['social_profile_status_id']);
            $this->db->bind(':social_profile_date_added', now());
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function updateSocialProfile($data)
        {
            $this->db->query('UPDATE social_profiles SET social_profile_name = :social_profile_name, social_profile_link = :social_profile_link, social_profile_icon = :social_profile_icon, social_profile_status_id = :social_profile_status_id WHERE social_profile_id = :social_profile_id');
// Bind values
            $this->db->bind(':social_profile_name', $data['social_profile_name']);
            $this->db->bind(':social_profile_link', $data['social_profile_link']);
            $this->db->bind(':social_profile_icon', $data['social_profile_icon']);
            $this->db->bind(':social_profile_status_id', $data['social_profile_status_id']);
            $this->db->bind(':social_profile_id', $data['social_profile_id']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function deleteSocialProfile($social_profile_id)
        {
            $this->db->query('DELETE FROM social_profiles WHERE social_profile_id = :social_profile_id');
            $this->db->bind(':social_profile_id', $social_profile_id);
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getStableDiffusionEngines()
        {
            $this->db->query('SELECT * FROM stable_diffusion_engines ORDER BY stable_diffusion_engine_id Desc');
            return $this->db->resultSet();
        }
        
    }