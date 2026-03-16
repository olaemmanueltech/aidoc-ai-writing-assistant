<?php
    
    #[AllowDynamicProperties]
    class Gateways extends Controller
    {
        public function __construct()
        {
            if (!isClientLoggedIn()) {
                logout();
            }
            require APPROOT . '/views/inc/load_models.php';
        }
        
        public function index()
        {
            redirect('dashboards');
        }
        
        public function choose()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                if (isset($_POST['choosePayment'])) {
                    $data = [
                        'invoice_balance' => cleanString($_POST['invoice_balance']),
                        'invoice_id' => cleanString($_POST['invoice_id']),
                    ];
                    $this->view('gateways/choose', $data);
                } elseif (isset($_POST['payment_option'])) {
                    $datax = [
                        'invoice_balance' => cleanString($_POST['invoice_balance']),
                        'invoice_id' => cleanString($_POST['invoice_id'])
                    ];
                    if ($_POST['payment_option'] == "stripe") {
                        $stripe_live_enabled = $this->settingModel->getOptions('stripe_live_enabled');
                        $stripe_settings = $this->settingModel->getStripeSettings($stripe_live_enabled->option_value);
                        require_once APPROOT . '/third_party/stripe/config.php';
                        $datay = [
                            'stripe_live_enabled' => $stripe_live_enabled,
                            'stripe_settings' => $stripe_settings
                        ];
                        $_SESSION['invoice_balance'] = $datax['invoice_balance'];
                        $_SESSION['custom'] = $datax['invoice_id'];
                        $this->view('gateways/stripe', $data = array_merge($datax, $datay));
                    } elseif ($_POST['payment_option'] == "authorize_net") {
                        $authorize_net_live_enabled = $this->settingModel->getOptions('authorize_net_live_enabled');
                        $authorize_net_settings = $this->settingModel->getAuthorizeNetSettings($authorize_net_live_enabled->option_value);
                        $datay = [
                            'authorize_net_live_enabled' => $authorize_net_live_enabled,
                            'authorize_net_settings' => $authorize_net_settings,
                        ];
                        $this->view('gateways/authorize_net', $data = array_merge($datax, $datay));
                    } elseif ($_POST['payment_option'] == "pesapal") {
                        $pesapal_live_enabled = $this->settingModel->getOptions('pesapal_live_enabled');
                        $pesapal_settings = $this->settingModel->getPesapalSettings($pesapal_live_enabled->option_value);
                        if (empty($pesapal_settings->pesapal_consumer_key) || empty($pesapal_settings->pesapal_consumer_secret)) {
                            flash('user_message', 'invoices', 'pesapal_parameters_have_not_been_set', 'danger');
                            redirect('invoices/show/' . $datax['invoice_id']);
                        } else {
                            $reference = substr(number_format(time() * mt_rand(), 0, '', ''), 0, 10);
                            //Prepare pesapal payment
                            include_once(APPROOT . '/third_party/pesapal/OAuth.php');
                            $token = $params = NULL;
                            $signature_method = new OAuthSignatureMethod_HMAC_SHA1();
                            $iframelink = $pesapal_settings->pesapal_url;
                            $desc = invoice($datax['invoice_id'])->invoice_number;
                            $type = "MERCHANT";
                            $_SESSION['invoice_balance'] = $datax['invoice_balance'];
                            $_SESSION['invoice_id'] = $datax['invoice_id'];
                            $_SESSION['reference'] = $reference;
                            
                            $callback_url = '' . URLROOT . '/gateways/pesapal?amount=' . $datax['invoice_balance'] . '&&reference=' . $reference . '&&invoice_id=' . $datax['invoice_id'] . ''; //redirect url, the page that will handle the response from pesapal.
                            
                            $post_xml = "<?xml version=\"1.0\" encoding=\"utf-8\"?><PesapalDirectOrderInfo xmlns:xsi=\"http://www.w3.org/2001/XMLSchema-instance\" xmlns:xsd=\"http://www.w3.org/2001/XMLSchema\" Currency=\"" . getOption('default_currency') . "\" Amount=\"" . $datax['invoice_balance'] . "\" Description=\"" . $desc . "\" Type=\"" . $type . "\" Reference=\"" . $reference . "\" FirstName=\"" . customer(customer_id())->firstname . "\" LastName=\"" . customer(customer_id())->lastname . "\" Email=\"" . customer(customer_id())->email . "\" PhoneNumber=\"" . customer(customer_id())->calling_code . customer(customer_id())->phone . "\" Address=\"" . billing_details(customer(customer_id())->default_billing)->billing_street . "\" xmlns=\"http://www.pesapal.com\" />";
                            $post_xml = htmlentities($post_xml);
                            
                            $consumer = new OAuthConsumer($pesapal_settings->pesapal_consumer_key, $pesapal_settings->pesapal_consumer_secret);
                            
                            //post transaction to pesapal
                            $iframe_src = OAuthRequest::from_consumer_and_token($consumer, $token, "GET", $iframelink, $params);
                            $iframe_src->set_parameter("oauth_callback", $callback_url);
                            $iframe_src->set_parameter("pesapal_request_data", $post_xml);
                            $iframe_src->sign_request($signature_method, $consumer, $token);
                            
                            //display pesapal - iframe and pass iframe_src
                            $data = '<iframe src="' . $iframe_src . '" width="100%" height="650px"  scrolling="no" frameBorder="0">
								<p>Browser unable to load iFrame</p>
							</iframe>';
                            $this->view('gateways/pesapal', $data);
                        }
                    } elseif ($_POST['payment_option'] == "paytm") {
                        $paytm_live_enabled = $this->settingModel->getOptions('paytm_live_enabled');
                        $paytm_settings = $this->settingModel->getPayTMSettings($paytm_live_enabled->option_value);
                        $datay = [
                            'paytm_enabled' => $paytm_live_enabled,
                            'paytm_settings' => $paytm_settings,
                            'timestamp' => time()
                        ];
                        $this->view('gateways/paytm/paytm', $data = array_merge($datax, $datay));
                    } elseif ($_POST['payment_option'] == "payu_money") {
                        $invoice_id = !empty($datax['invoice_id']) ? invoice($datax['invoice_id'])->invoice_id : '';
                        $invoice_number = !empty($datax['invoice_id']) ? invoice($datax['invoice_id'])->invoice_number : 'shopping';
                        $payu_money_live_enabled = $this->settingModel->getOptions('payu_money_live_enabled');
                        $payu_money_settings = $this->settingModel->getPayuMoneySettings($payu_money_live_enabled->option_value);
                        $txnid = customer(customer_id())->firstname . '_' . substr(hash('sha256', mt_rand() . microtime()), 0, 20);
                        $hash_string = $payu_money_settings->payu_money_merchant_key . '|' . $txnid . '|' . $datax['invoice_balance'] . '|' . $invoice_number . '|' . customer(customer_id())->firstname . '|' . customer(customer_id())->email . '|||||||||||' . $payu_money_settings->payu_money_merchant_salt;
                        $hash = strtolower(hash('sha512', $hash_string));
                        
                        $datay = [
                            'payu_money_enabled' => $payu_money_live_enabled,
                            'payu_money_settings' => $payu_money_settings,
                            'form' =>
                                '<form action="' . $payu_money_settings->payu_money_url . '" method="post" name="pay_form_name">
                          <input type="hidden" name="key" value="' . $payu_money_settings->payu_money_merchant_key . '" />
                          <input type="hidden" name="hash" value="' . $hash . '"/>
                          <input type="hidden" name="txnid" value="' . $txnid . '" />
                          <input type="hidden" name="amount" value="' . $datax['invoice_balance'] . '" />
                          <input type="hidden" name="firstname" id="firstname" value="' . customer(customer_id())->firstname . '" />
                          <input type="hidden" name="email" id="email" value="' . customer(customer_id())->email . '" />
                          <input type="hidden" name="phone" value="' . customer(customer_id())->phone . '" />
                          <input type="hidden" name="productinfo" value="' . $invoice_id . '" />
                          <input type="hidden" name="surl" value="' . URLROOT . '/gateways/payu_invoice_success/' . $invoice_id . '">
                          <input type="hidden" name="furl" value="' . URLROOT . '/gateways/payu_invoice_failed">
                          <input type="hidden" name="curl" value="' . URLROOT . '/gateways/payu_invoice_cancelled">
                          <input type="submit" class="btn btn-primary" value="' . getOption($_POST['payment_option'] . '_label') . '" />
                         </form>'
                        ];
                        $this->view('gateways/payu_money', $data = array_merge($datax, $datay));
                    } elseif (in_array($_POST['payment_option'], array("paypal_standard", "paypal_pro", "authorize_net", "twocheckout", "voguepay", "paiementpro", "flutterwave", "paystack", "cashfree", "sslcommerz", "instamojo", "aamarpay", "hyperpay", "toyyibpay", "esewa"))) {
                        $_SESSION['custom'] = $datax['invoice_id'] . '|' . customer_id();
                        $getPaymentSettings = str_replace("_", "", "get" . ucfirst($_POST['payment_option']) . "Settings");
                        $live_enabled = $_POST['payment_option'] . "_live_enabled";
                        $out_live_enabled = $this->settingModel->getOptions($live_enabled);
                        $payment_settings = $this->settingModel->$getPaymentSettings($out_live_enabled->option_value);
                        $datay = [
                            $live_enabled => $out_live_enabled,
                            $_POST['payment_option'] . '_settings' => $payment_settings,
                        ];
                        $this->view('gateways/' . $_POST['payment_option'], $data = array_merge($datax, $datay));
                    } elseif (in_array($_POST['payment_option'], company_payment_options_slugs(invoice($datax['invoice_id'])->company_id))) {
                        $datay = [
                            'payment_option_id' => payment_option_slug($_POST['payment_option'])->payment_option_id
                        ];
                        $this->view('gateways/cash_on_delivery', $data = array_merge($datax, $datay));
                    } else {
                        flash('user_message', 'invoices', 'invalid_payment_option', 'danger');
                        redirect('invoices/show/' . $datax['invoice_id']);
                    }
                }
            } else {
                redirect('dashboards');
            }
        }
        
        
    }