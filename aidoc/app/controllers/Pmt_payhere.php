<?php
    
    #[AllowDynamicProperties]
    class Pmt_payhere extends Controller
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
        
        }
        
        public function payhere_return($custom_2)
        {
            $payhere_live_enabled = $this->settingModel->getOptions('payhere_live_enabled');
            $payhere_settings = $this->settingModel->getPayhereSettings($payhere_live_enabled->option_value);
            
            if (!empty(subscription_payment_by_transaction_reference($custom_2)->transaction_reference)) {
                flash('user_message', 'subscriptions', 'payhere_payment_added');
            	redirect('subscriptions/show/' . subscription_payment_by_transaction_reference($custom_2)->subscription_id);
            } else {
                flash('user_message', 'subscriptions', 'adding_payhere_payment_failed', 'danger');
        		redirect('subscriptions');
            }
        	die();
        }
        
        public function payhere_cancel()
        {
            flash('user_message', 'subscriptions', 'payhere_payment_transaction_failed', 'danger');
            redirect('subscriptions');
            die();
        }
        
        public function topup_return($custom_2)
        {
            $payhere_live_enabled = $this->settingModel->getOptions('payhere_live_enabled');
            $payhere_settings = $this->settingModel->getPayhereSettings($payhere_live_enabled->option_value);
            
            if (!empty(topup_payment_by_transaction_reference($custom_2)->transaction_reference)) {
                flash('user_message', 'topups', 'payhere_payment_added');
            	redirect('topups/show/' . topup_payment_by_transaction_reference($custom_2)->topup_id);
            } else {
                flash('user_message', 'topups', 'adding_payhere_payment_failed', 'danger');
        		redirect('topups');
            }
        	die();
        }
        
        public function payhere_cancel()
        {
            flash('user_message', 'topups', 'payhere_payment_transaction_failed', 'danger');
            redirect('topups');
            die();
        }
    }
