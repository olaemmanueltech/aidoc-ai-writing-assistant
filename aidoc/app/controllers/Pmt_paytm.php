<?php
    
    #[AllowDynamicProperties]
    class Pmt_paytm extends Controller
    {
        public function __construct()
        {
            if (!isLoggedIn()) {
                logout();
            }
            require APPROOT . '/views/inc/load_models.php';
        }
        
        public function paytm_process()
        {
            $paytm_live_enabled = $this->settingModel->getOptions('paytm_live_enabled');
            $paytm_settings = $this->settingModel->getPayTMSettings($paytm_live_enabled->option_value);
            // following files need to be included
            require_once(APPROOT . "/views/gateways/paytm/lib/encdec_paytm.php");
            $checkSum = "";
            $paramList = array();
            $ORDER_ID = $_POST["ORDER_ID"];
            $CUST_ID = $_POST["CUST_ID"];
            $INDUSTRY_TYPE_ID = $_POST["INDUSTRY_TYPE_ID"];
            $CHANNEL_ID = $_POST["CHANNEL_ID"];
            $TXN_AMOUNT = $_POST["TXN_AMOUNT"];
            // Create an array having all required parameters for creating checksum.
            $paramList["MID"] = $paytm_settings->paytm_merchant_mid;
            $paramList["ORDER_ID"] = $ORDER_ID;
            $paramList["CUST_ID"] = $CUST_ID;
            $paramList["INDUSTRY_TYPE_ID"] = $INDUSTRY_TYPE_ID;
            $paramList["CHANNEL_ID"] = $CHANNEL_ID;
            $paramList["TXN_AMOUNT"] = $TXN_AMOUNT;
            $paramList["WEBSITE"] = $paytm_settings->paytm_merchant_website;
            // additional param
            //$paramList["CALLBACK_URL"] = URLROOT . '/subscriptions';
            $paramList["MSISDN"] = user(user_id())->calling_code . user(user_id())->phone; //Mobile number of customer
            $paramList["EMAIL"] = user(user_id())->email; //Email ID of customer
            $paramList["VERIFIED_BY"] = "EMAIL"; //
            $paramList["IS_USER_VERIFIED"] = "YES"; //
            //Here checksum string will return by getChecksumFromArray() function.
            $checkSum = getChecksumFromArray($paramList, $paytm_settings->paytm_merchant_key);
            $data = [
                'paytm_settings' => $paytm_settings,
                'param_list' => $paramList,
                'check_sum' => $checkSum
            ];
            $this->view('gateways/paytm/paytm_process', $data);
        }
        
        public function topup_process()
        {
            $paytm_live_enabled = $this->settingModel->getOptions('paytm_live_enabled');
            $paytm_settings = $this->settingModel->getPayTMSettings($paytm_live_enabled->option_value);
            // following files need to be included
            require_once(APPROOT . "/views/gateways/paytm/lib/encdec_paytm.php");
            $checkSum = "";
            $paramList = array();
            $ORDER_ID = $_POST["ORDER_ID"];
            $CUST_ID = $_POST["CUST_ID"];
            $INDUSTRY_TYPE_ID = $_POST["INDUSTRY_TYPE_ID"];
            $CHANNEL_ID = $_POST["CHANNEL_ID"];
            $TXN_AMOUNT = $_POST["TXN_AMOUNT"];
            // Create an array having all required parameters for creating checksum.
            $paramList["MID"] = $paytm_settings->paytm_merchant_mid;
            $paramList["ORDER_ID"] = $ORDER_ID;
            $paramList["CUST_ID"] = $CUST_ID;
            $paramList["INDUSTRY_TYPE_ID"] = $INDUSTRY_TYPE_ID;
            $paramList["CHANNEL_ID"] = $CHANNEL_ID;
            $paramList["TXN_AMOUNT"] = $TXN_AMOUNT;
            $paramList["WEBSITE"] = $paytm_settings->paytm_merchant_website;
            // additional param
            //$paramList["CALLBACK_URL"] = URLROOT . '/subscriptions';
            $paramList["MSISDN"] = user(user_id())->calling_code . user(user_id())->phone; //Mobile number of customer
            $paramList["EMAIL"] = user(user_id())->email; //Email ID of customer
            $paramList["VERIFIED_BY"] = "EMAIL"; //
            $paramList["IS_USER_VERIFIED"] = "YES"; //
            //Here checksum string will return by getChecksumFromArray() function.
            $checkSum = getChecksumFromArray($paramList, $paytm_settings->paytm_merchant_key);
            $data = [
                'paytm_settings' => $paytm_settings,
                'param_list' => $paramList,
                'check_sum' => $checkSum
            ];
            $this->view('topup_gateways/paytm/paytm_process', $data);
        }
        
        public function paytm_success()
        {
            $paytm_live_enabled = $this->settingModel->getOptions('paytm_live_enabled');
            $paytm_settings = $this->settingModel->getPayTMSettings($paytm_live_enabled->option_value);
            // following files need to be included
            require_once(APPROOT . "/views/gateways/paytm/lib/encdec_paytm.php");
            
            $paytmChecksum = "";
            $paramList = array();
            $isValidChecksum = "FALSE";
            
            $paramList = $_POST;
            $paytmChecksum = isset($_POST["CHECKSUMHASH"]) ? $_POST["CHECKSUMHASH"] : ""; //Sent by Paytm pg
            
            //Verify all parameters received from Paytm pg to your application. Like MID received from paytm pg is same as your application’s MID, TXN_AMOUNT and ORDER_ID are same as what was sent by you to Paytm PG for initiating transaction etc.
            $isValidChecksum = verifychecksum_e($paramList, $paytm_settings->paytm_merchant_key, $paytmChecksum); //will return TRUE or FALSE string.
            
            if ($isValidChecksum == "TRUE") {
                if ($_POST["STATUS"] == "TXN_SUCCESS") {
                    $data = [
                        'topup_cost' => $_POST['TXNAMOUNT'],
                        'topup_uid' => uid(),
                        'transaction_id' => $_POST['TXNID'],
                        'payment_option_id' => payment_option_slug('paytm')->payment_option_id,
                        'topup_added_by' => $explode[0],
                        'transaction_reference' => $_POST['ORDERID'],
                        'topup_plan_id' => $explode[1],
                        'topup_items' => json_encode(topup_plan($explode[1]))
                    ];
                    if ($topup_id = $this->topupModel->addTopupPayment($data)) {
                        if (getOption('approve_subscription_automatically') && payment_option($data['payment_option_id'])->payment_option_online == 1) {
                            $dataw = [
                                'user_id' => $explode[0],
                                'type' => 'words',
                                'transaction_type' => 'topup',
                                'package_id' => has_valid_subscription($explode[0])->package_id,
                                'old' => (int)user($explode[0])->user_remaining_words,
                                'current' => (int)user($explode[0])->user_remaining_words + (int)topup_plan($data['topup_plan_id'])->topup_plan_words,
                                'user_package_history_comment' => json_encode(topup_plan($data['topup_plan_id'])),
                                'user_package_history_added_by' => $explode[0]
                            ];
                            $this->userModel->editUserRemainingWords($dataw);
                        }
                        sendEmail('TopupPaid', user($explode[0])->email, 'topups', $topup_id, $explode[0]);
                        addActivityLog('topup', $topup_id, 'paytm_payment_added');
                        flash('user_message', 'topups', 'paytm_payment_added');
                    } else {
                        flash('user_message', 'topups', 'adding_paytm_payment_failed', 'danger');
                    }
                }
            }
            redirect('topups');
            die();
            
            
        }
        
        
    }
