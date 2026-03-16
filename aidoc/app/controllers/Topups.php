<?php
    
    #[AllowDynamicProperties]
    class Topups extends Controller
    {
        private $selected_topup;
        
        public function __construct()
        {
            if (!isLoggedIn()) {
                logout();
            }
            require APPROOT . '/views/inc/load_models.php';
        }
        
        public function index()
        {
            $data = [
                'topups' => topups()
            ];
            $this->view('topups/index', $data);
        }
        
        public function plans($type = NULL)
        {
            if (in_array($type, array('words', 'images'))) {
                $topup_plans = topup_plans($type);
            } else {
                $topup_plans = topup_plans();
            }
            $data = [
                'topup_plans' => $topup_plans
            ];
            if (isSuperAdmin()) {
                $this->view('topups/splans', $data);
            } else {
                $this->view('topups/plans', $data);
            }
        }
        
        public function add()
        {
            if (!isSuperAdmin()) {
                redirect(404);
                die();
            }
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                if ($_POST['topup_plan_type'] == 'words') {
                    $topup_plan_quantity = cleanString($_POST['topup_plan_words']);
                }
                if ($_POST['topup_plan_type'] == 'images') {
                    $topup_plan_quantity = cleanString($_POST['topup_plan_images']);
                }
                $data = [
                    'topup_plan_type' => cleanString($_POST['topup_plan_type']),
                    'topup_plan_quantity' => $topup_plan_quantity,
                    'topup_plan_cost' => cleanString($_POST['topup_plan_cost'])
                ];
                if (empty($data['topup_plan_type'])) {
                    $data['input_error'][] = 'please_select_topup_type';
                }
                if ($data['topup_plan_type'] == 'words' && empty($data['topup_plan_quantity'])) {
                    $data['input_error'][] = 'please_enter_number_of_words';
                }
                if ($data['topup_plan_type'] == 'images' && empty($data['topup_plan_quantity'])) {
                    $data['input_error'][] = 'please_enter_number_of_images';
                }
                if ($data['topup_plan_type'] == 'words' && !is_numeric($data['topup_plan_quantity'])) {
                    $data['input_error'][] = 'number_of_words_must_be_numeric';
                }
                if ($data['topup_plan_type'] == 'images' && !is_numeric($data['topup_plan_quantity'])) {
                    $data['input_error'][] = 'number_of_images_must_be_numeric';
                }
                if (!is_numeric($data['topup_plan_cost'])) {
                    $data['input_error'][] = 'please_enter_topup_plan_cost';
                }
                if (empty($data['input_error'])) {
                    if ($id = $this->topupModel->addTopupPlan($data)) {
                        addActivityLog('topup', $id, 'topup_added');
                        flash('user_message', 'topups', 'topup_added');
                    } else {
                        flash('user_message', 'topups', 'adding_new_topup_failed', 'danger');
                    }
                    redirect('topups/plans');
                    die();
                }
                $this->view('topups/add', $data);
            }
            $this->view('topups/add');
        }
        
        public function edit($id = NULL)
        {
            if (!isSuperAdmin()) {
                redirect(404);
                die();
            }
            $topup_plan = topup_plan($id);
            if (empty($topup_plan)) {
                redirect(404);
            }
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                if ($_POST['topup_plan_type'] == 'words') {
                    $topup_plan_quantity = cleanString($_POST['topup_plan_words']);
                }
                if ($_POST['topup_plan_type'] == 'images') {
                    $topup_plan_quantity = cleanString($_POST['topup_plan_images']);
                }
                $data = [
                    'topup_plan_id' => $id,
                    'topup_plan_type' => cleanString($_POST['topup_plan_type']),
                    'topup_plan_quantity' => $topup_plan_quantity,
                    'topup_plan_cost' => cleanString($_POST['topup_plan_cost'])
                ];
                if (empty($data['topup_plan_type'])) {
                    $data['input_error'][] = 'please_select_topup_type';
                }
                if ($data['topup_plan_type'] == 'words' && empty($data['topup_plan_quantity'])) {
                    $data['input_error'][] = 'please_enter_number_of_words';
                }
                if ($data['topup_plan_type'] == 'images' && empty($data['topup_plan_quantity'])) {
                    $data['input_error'][] = 'please_enter_number_of_images';
                }
                if ($data['topup_plan_type'] == 'words' && !is_numeric($data['topup_plan_quantity'])) {
                    $data['input_error'][] = 'number_of_words_must_be_numeric';
                }
                if ($data['topup_plan_type'] == 'images' && !is_numeric($data['topup_plan_quantity'])) {
                    $data['input_error'][] = 'number_of_images_must_be_numeric';
                }
                if (!is_numeric($data['topup_plan_cost'])) {
                    $data['input_error'][] = 'please_enter_topup_plan_cost';
                }
                if (empty($data['input_error'])) {
                    if ($this->topupModel->updateTopupPlan($data)) {
                        addActivityLog('topup', $id, 'topup_plan_updated');
                        flash('user_message', 'topups', 'topup_plan_updated');
                    } else {
                        flash('user_message', 'topups', 'updating_topup_plan_failed', 'danger');
                    }
                    redirect('topups/show/' . $id);
                    die();
                }
                $this->view('topups/edit', $data);
            }
            $data = [
                'topup_plan' => $topup_plan
            ];
            $this->view('topups/edit', $data);
        }
        
        public function make_topup_featured($id = NULL)
        {
            if (!isSuperAdmin()) {
                redirect(404);
                die();
            }
            $topup_plan = topup_plan($id);
            if (empty($topup_plan)) {
                redirect(404);
            }
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                $data = [
                    'topup_plan_id' => $id,
                    'topup_plan_featured' => '1'
                ];
                if ($this->topupModel->updateTopupPlanFeatured($data)) {
                    addActivityLog('plan', $id, 'topup_plan_made_featured');
                    flash('user_message', 'plans', 'topup_plan_made_featured');
                } else {
                    flash('user_message', 'plan', 'making_topup_plan_featured_failed', 'danger');
                }
            }
            redirect('topups/plans');
            die();
        }
        
        public function make_topup_not_featured($id = NULL)
        {
            if (!isSuperAdmin()) {
                redirect(404);
                die();
            }
            $topup_plan = topup_plan($id);
            if (empty($topup_plan)) {
                redirect(404);
            }
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                $data = [
                    'topup_plan_id' => $id,
                    'topup_plan_featured' => '0'
                ];
                if ($this->topupModel->updateTopupPlanFeatured($data)) {
                    addActivityLog('plan', $id, 'topup_plan_made_not_featured');
                    flash('user_message', 'plans', 'topup_plan_made_not_featured');
                } else {
                    flash('user_message', 'plan', 'making_topup_plan_not_featured_failed', 'danger');
                }
            }
            redirect('topups/plans');
            die();
        }
        
        public function show($id = NULL)
        {
            if (!isSuperAdmin()) {
                redirect(404);
                die();
            }
            $topup_plan = topup_plan($id);
            if (empty($topup_plan)) {
                redirect(404);
            }
            $data = [
                'topup_plan' => $topup_plan
            ];
            $this->view('topups/show', $data);
        }
        
        public function approve($id = NULL)
        {
            if (!isSuperAdmin()) {
                redirect(404);
                die();
            }
            $topup = topup($id);
            if (empty($topup)) {
                redirect(404);
            }
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                $_GET = sanitize_get();
                if (in_array($topup->topup_status_id, array('2', '3'))) {
                    flash('user_message', 'topups', 'topup_already_processed', 'danger');
                    redirect('topups/show_topup/' . $id);
                    die();
                } else {
                    $data = [
                        'topup_id' => $id,
                        'topup_status_id' => '2',
                        'topup' => $topup
                    ];
                    if ($this->topupModel->updateTopupStatus($data)) {
                        $out_type = 'user_remaining_' . topup_plan($topup->topup_plan_id)->topup_plan_type;
                        if (topup_plan($topup->topup_plan_id)->topup_plan_type == 'seconds') {
                            $out_type = 'user_remaining_seconds';
                        }
                        $dataw = [
                            'user_id' => $topup->topup_added_by,
                            'user_remaining_words' => (int)user($topup->topup_added_by)->user_remaining_words + topup_items_quantities($topup->topup_plan_id)->package_words,
                            'user_remaining_images' => (int)user($topup->topup_added_by)->user_remaining_images + topup_items_quantities($topup->topup_plan_id)->package_images,
                            'user_remaining_seconds' => (int)user($topup->topup_added_by)->user_remaining_seconds + topup_items_quantities($topup->topup_plan_id)->package_seconds,
                            'user_remaining_characters' => (int)user($topup->topup_added_by)->user_remaining_characters + topup_items_quantities($topup->topup_plan_id)->package_characters
                        ];
                        $dataz = [
                            'user_id' => $topup->topup_added_by,
                            'type' => topup_plan($topup->topup_plan_id)->topup_plan_type,
                            'transaction_type' => 'topup',
                            'package_id' => has_valid_subscription($topup->topup_added_by)->package_id,
                            'old' => (int)user($topup->topup_added_by)->$out_type,
                            'current' => (int)user($topup->topup_added_by)->$out_type + (int)topup_plan($topup->topup_plan_id)->topup_plan_quantity,
                            'user_package_history_comment' => json_encode(topup_plan($topup->topup_plan_id)),
                            'user_package_history_added_by' => $topup->topup_added_by
                        ];
                        $this->userModel->addUserPackageHistory($dataz);
                        $this->userModel->editUserRemaining($dataw);
                        sendEmail('topupApproved', user($data['topup']->topup_added_by)->email, 'topups', $id);
                        addActivityLog('topup', $id, 'topup_approved');
                        flash('user_message', 'topups', 'topup_approved');
                    } else {
                        flash('user_message', 'topups', 'approving_topup_failed', 'danger');
                    }
                }
            }
            redirect('topups/show_topup/' . $id);
            die();
        }
        
        public function cancel($id = NULL)
        {
            if (!isSuperAdmin()) {
                redirect(404);
                die();
            }
            $topup = topup($id);
            if (empty($topup)) {
                redirect(404);
            }
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                $_GET = sanitize_get();
                if (in_array($topup->topup_status_id, array('2', '3'))) {
                    flash('user_message', 'topups', 'topup_already_processed', 'danger');
                    redirect('topups/show_topup/' . $id);
                    die();
                } else {
                    $data = [
                        'topup_id' => $id,
                        'topup_status_id' => '3',
                        'topup' => $topup
                    ];
                    if ($this->topupModel->updateTopupStatus($data)) {
                        sendEmail('topupCancelled', user($data['topup']->topup_added_by)->email, 'topups', $id);
                        addActivityLog('topup', $id, 'topup_cancelled');
                        flash('user_message', 'topups', 'topup_cancelled');
                    } else {
                        flash('user_message', 'topups', 'cancelling_topup_failed', 'danger');
                    }
                }
            }
            redirect('topups/show_topup/' . $id);
            die();
        }
        
        public function delete($id = NULL)
        {
            if (!isSuperAdmin()) {
                redirect(404);
                die();
            }
            $topup_plan = topup_plan($id);
            if (empty($topup_plan)) {
                redirect(404);
            }
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                if ($this->topupModel->deleteTopupPlan($id)) {
                    addActivityLog('topup', $id, 'topup_plan_deleted');
                    flash('user_message', 'topups', 'topup_plan_deleted');
                } else {
                    flash('user_message', 'topup', 'topup_plan_delete_failed', 'danger');
                }
            }
            redirect('topups/plans');
            die();
        }
        
        public function choose($id = NULL)
        {
            $topup_plan = topup_plan($id);
            if (empty($topup_plan)) {
                redirect(404);
            }
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'topup_plan_id' => $id,
                    'subscription_items' => json_encode($topup_plan),
                    'topup_plan' => $topup_plan
                ];
                if (empty($data['input_error'])) {
                    $this->view('topups/choose', $data);
                } else {
                    $this->view('topups/choose', $data);
                }
            } else {
                $data = [
                    'topup_plan' => $topup_plan
                ];
            }
            $this->view('topups/choose', $data);
        }
        
        public function choosen($id = NULL)
        {
            $topup_plan = topup_plan($id);
            if (empty($topup_plan)) {
                redirect(404);
            }
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                
                $topup_items = json_encode($topup_plan);
                if (isset($_POST['payment_option'])) {
                    $datax = [
                        'topup_plan_id' => $id,
                        'topup_uid' => cleanString($_POST['subscription_uid']),
                        'topup_cost' => $topup_plan->topup_plan_cost,
                        'payment_option_id' => payment_option_slug(cleanString($_POST['payment_option']))->payment_option_id,
                        'topup_items' => $topup_items,
                        'topup_plan' => $topup_plan
                    ];
                    if ($_POST['payment_option'] == "stripe") {
                        $stripe_live_enabled = $this->settingModel->getOptions('stripe_live_enabled');
                        $stripe_settings = $this->settingModel->getStripeSettings($stripe_live_enabled->option_value);
                        require_once APPROOT . '/third_party/stripe/config.php';
                        $datay = [
                            'stripe_live_enabled' => $stripe_live_enabled,
                            'stripe_settings' => $stripe_settings
                        ];
                        $_SESSION['topup_cost'] = $datax['topup_cost'];
                        $_SESSION['topup_plan_id'] = $datax['topup_plan_id'];
                        $_SESSION['topup_items'] = $datax['topup_items'];
                        $_SESSION['topup_plan'] = $datax['topup_plan'];
                        $_SESSION['custom'] = user_id() . '|' . $datax['topup_plan_id'];
                        $this->view('topup_gateways/stripe', $data = array_merge($datax, $datay));
                    } elseif ($_POST['payment_option'] == "paytm") {
                        $paytm_live_enabled = $this->settingModel->getOptions('paytm_live_enabled');
                        $paytm_settings = $this->settingModel->getPayTMSettings($paytm_live_enabled->option_value);
                        $datay = [
                            'paytm_enabled' => $paytm_live_enabled,
                            'paytm_settings' => $paytm_settings,
                            'timestamp' => time()
                        ];
                        $this->view('topup_gateways/paytm/paytm', $data = array_merge($datax, $datay));
                    } elseif ($_POST['payment_option'] == "payu_money") {
                        $payu_money_live_enabled = $this->settingModel->getOptions('payu_money_live_enabled');
                        $payu_money_settings = $this->settingModel->getPayuMoneySettings($payu_money_live_enabled->option_value);
                        $txnid = user(user_id())->firstname . '_' . substr(hash('sha256', mt_rand() . microtime()), 0, 20);
                        $hash_string = $payu_money_settings->payu_money_merchant_key . '|' . $txnid . '|' . topup_plan($datax['topup_plan_id'])->topup_plan_cost . '|' . $datax['topup_plan_id'] . '|' . user(user_id())->firstname . '|' . user(user_id())->email . '|||||||||||' . $payu_money_settings->payu_money_merchant_salt;
                        $hash = strtolower(hash('sha512', $hash_string));
                        
                        $datay = [
                            'payu_money_enabled' => $payu_money_live_enabled,
                            'payu_money_settings' => $payu_money_settings,
                            'form' =>
                                '<form action="' . $payu_money_settings->payu_money_url . '" method="post" name="pay_form_name">
                          <input type="hidden" name="key" value="' . $payu_money_settings->payu_money_merchant_key . '" />
                          <input type="hidden" name="hash" value="' . $hash . '"/>
                          <input type="hidden" name="txnid" value="' . $txnid . '" />
                          <input type="hidden" name="amount" value="' . topup_plan($datax['topup_plan_id'])->topup_plan_cost . '" />
                          <input type="hidden" name="firstname" id="firstname" value="' . user(user_id())->firstname . '" />
                          <input type="hidden" name="email" id="email" value="' . user(user_id())->email . '" />
                          <input type="hidden" name="phone" value="' . user(user_id())->phone . '" />
                          <input type="hidden" name="productinfo" value="' . user_id() . '|' . $datax['topup_plan_id'] . '" />
                          <input type="hidden" name="surl" value="' . URLROOT . '/pmt_payu/topup_success">
                          <input type="hidden" name="furl" value="' . URLROOT . '/pmt_payu/topup_failed">
                          <input type="hidden" name="curl" value="' . URLROOT . '/pmt_payu/topup_cancelled">
                          <input type="submit" class="btn btn-primary" value="' . getOption($_POST['payment_option'] . '_label') . '" />
                         </form>'
                        ];
                        $this->view('topup_gateways/payu_money', $data = array_merge($datax, $datay));
                    } elseif (in_array($_POST['payment_option'], array("paypal_standard", "paypal_pro", "authorize_net", "twocheckout", "voguepay", "razorpay", "paiementpro", "flutterwave", "paystack", "cashfree", "sslcommerz", "instamojo", "aamarpay", "hyperpay", "toyyibpay", "esewa", "pesapal", "paygate", "payhere", "coinbase"))) {
                        $_SESSION['custom'] = user_id() . '|' . $datax['topup_plan_id'];
                        $getPaymentSettings = str_replace("_", "", "get" . ucfirst($_POST['payment_option']) . "Settings");
                        $live_enabled = $_POST['payment_option'] . "_live_enabled";
                        $out_live_enabled = $this->settingModel->getOptions($live_enabled);
                        $payment_settings = $this->settingModel->$getPaymentSettings($out_live_enabled->option_value);
                        $datay = [
                            $live_enabled => $out_live_enabled,
                            $_POST['payment_option'] . '_settings' => $payment_settings,
                        ];
                        $this->view('topup_gateways/' . $_POST['payment_option'], $data = array_merge($datax, $datay));
                    } else {
                        $datay = [
                            'payment_option_id' => payment_option_slug($_POST['payment_option'])->payment_option_id
                        ];
                        $this->view('topup_gateways/cash_on_delivery', $data = array_merge($datax, $datay));
                    }
                }
            } else {
                redirect('subscriptions');
            }
        }
        
        
    }