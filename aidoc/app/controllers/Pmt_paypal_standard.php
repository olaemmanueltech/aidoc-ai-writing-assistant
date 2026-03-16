<?php
    
    #[AllowDynamicProperties]
    class Pmt_paypal_standard extends Controller
    {
        public function __construct()
        {
            if (!isLoggedIn()) {
                logout();
            }
            require APPROOT . '/views/inc/load_models.php';
        }
        
        public function index($silence = NULL)
        {
//silence
        }
        
        public function paypal_standard_success()
        {
            $payment = subscription_payment_by_transaction_id($_GET['tx']);
            if ($payment) {
                if ($payment->subscription_cost == $_GET['amt']) {
                    flash('user_message', 'subscriptions', 'paypal_standard_payment_added');
                }
            } else {
                flash('user_message', 'subscriptions', 'paypal_standard_payment_transaction_failed', 'danger');
            }
            redirect('subscriptions');
            die();
        }
        
        public function topup_success()
        {
            $payment = topup_payment_by_transaction_id($_GET['tx']);
            if ($payment) {
                if ($payment->topup_cost == $_GET['amt']) {
                    flash('user_message', 'topups', 'paypal_standard_payment_added');
                }
            } else {
                flash('user_message', 'topups', 'paypal_standard_payment_transaction_failed', 'danger');
            }
            redirect('topups');
            die();
        }
        
    }
