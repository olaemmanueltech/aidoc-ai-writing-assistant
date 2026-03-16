<?php
    
    #[AllowDynamicProperties]
    class Packages extends Controller
    {
        private $selected_package;
        
        public function __construct()
        {
            if (!isLoggedIn() && isset($_POST['package_id'])) {
                $_SESSION['selected_package'] = array($_POST['package_id']);
                redirect('users/login');
            }
            require APPROOT . '/views/inc/load_models.php';
        }
        
        public function index($package_slug = NULL)
        {
            if (!empty($package_slug)) {
                if ($package_slug == 'faqs_answers') {
                    $data = [
                        'faqs' => faqs()
                    ];
                    $this->view('packages/faq', $data);
                } elseif ($package_slug == 'use-cases') {
                    $data = [];
                    $this->view('packages/use_cases', $data);
                } elseif ($package_slug == 'all') {
                    $data = [
                        'packages' => packages()
                    ];
                    if (isSuperAdmin()) {
                        $this->view('packages/all', $data);
                    } else {
                        $this->view('packages/plans', $data);
                    }
                } else {
                    $page = page_by_slug($package_slug);
                    if (empty($page)) {
                        redirect(404);
                    }
                    if ($page->page_status_id != 2) {
                        redirect(404);
                    }
                    $data = [
                        'page' => $page,
                        'seo' => TRUE
                    ];
                    $this->view('packages/page', $data);
                }
            } else {
                $this->view('packages/index');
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
                $data = [
                    'openai_model' => cleanString($_POST['openai_model']),
                    'package_name' => cleanString($_POST['package_name']),
                    'package_duration' => cleanString($_POST['package_duration']),
                    'package_duration_type' => cleanString($_POST['package_duration_type']),
                    'package_words' => cleanString($_POST['package_words']),
                    'accept_words_topup' => isset($_POST['accept_words_topup']) ? cleanString($_POST['accept_words_topup']) : 0,
                    'openai_images_model' => cleanString($_POST['openai_images_model']),
                    'package_images' => cleanString($_POST['package_images']),
                    'accept_images_topup' => isset($_POST['accept_images_topup']) ? cleanString($_POST['accept_images_topup']) : 0,
                    'accept_words_model_selection' => isset($_POST['accept_words_model_selection']) ? cleanString($_POST['accept_words_model_selection']) : 0,
                    'accept_images_model_selection' => isset($_POST['accept_images_model_selection']) ? cleanString($_POST['accept_images_model_selection']) : 0,
                    'package_maximum_result_length' => cleanString($_POST['package_maximum_result_length']),
                    'package_cost' => cleanString($_POST['package_cost'])
                ];
                if (empty($data['openai_model'])) {
                    $data['input_error'][] = 'please_select_ai_model';
                }
                if (empty($data['package_name'])) {
                    $data['input_error'][] = 'please_enter_package_name';
                }
                if (!is_numeric($data['package_duration'])) {
                    $data['input_error'][] = 'please_enter_package_duration';
                }
                if (!is_numeric($data['package_words'])) {
                    $data['input_error'][] = 'please_enter_package_words';
                }
                if (empty($data['package_duration_type'])) {
                    $data['input_error'][] = 'please_enter_package_duration_type';
                }
                if (!is_numeric($data['package_cost'])) {
                    $data['input_error'][] = 'please_enter_package_cost';
                }
                if (empty($data['input_error'])) {
                    if ($id = $this->packageModel->addPackage($data)) {
                    	if(isset($_POST['features'])){
	                        for ($i = 0; $i < count($_POST['features']); $i++) {
	                            $dataf = [
	                                'package_id' => $id,
	                                'package_feature_id' => cleanString($_POST['features'][$i])
	                            ];
	                            $this->packageModel->addPackageItem($dataf);
	                        }
						}
	                    if(isset($_POST['templates'])){
	                        for ($i = 0; $i < count($_POST['templates']); $i++) {
	                            $datat = [
	                                'package_id' => $id,
	                                'openai_template_id' => cleanString($_POST['templates'][$i])
	                            ];
	                            $this->packageModel->addPackageTemplate($datat);
	                        }
	                    }
	                    if(isset($_POST['languages'])){
	                        for ($i = 0; $i < count($_POST['languages']); $i++) {
	                            $datal = [
	                                'package_id' => $id,
	                                'openai_language_id' => cleanString($_POST['languages'][$i])
	                            ];
	                            $this->packageModel->addPackageLanguage($datal);
	                        }
	                    }
                        addActivityLog('package', $id, 'package_added');
                        flash('user_message', 'packages', 'package_added');
                    } else {
                        flash('user_message', 'packages', 'adding_new_package_failed', 'danger');
                    }
                    redirect('packages/all');
                    die();
                }
                $this->view('packages/add', $data);
            }
            $this->view('packages/add');
        }
        
        public function edit($id = NULL)
        {
            if (!isSuperAdmin()) {
                redirect(404);
                die();
            }
            $package = package($id);
            if (empty($package)) {
                redirect(404);
            }
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'package_id' => $id,
                    'openai_model' => cleanString($_POST['openai_model']),
                    'package_name' => cleanString($_POST['package_name']),
                    'package_duration' => cleanString($_POST['package_duration']),
                    'package_duration_type' => cleanString($_POST['package_duration_type']),
                    'package_words' => cleanString($_POST['package_words']),
                    'accept_words_topup' => isset($_POST['accept_words_topup']) ? cleanString($_POST['accept_words_topup']) : 0,
                    'openai_images_model' => cleanString($_POST['openai_images_model']),
                    'package_images' => cleanString($_POST['package_images']),
                    'accept_images_topup' => isset($_POST['accept_images_topup']) ? cleanString($_POST['accept_images_topup']) : 0,
                    'accept_words_model_selection' => isset($_POST['accept_words_model_selection']) ? cleanString($_POST['accept_words_model_selection']) : 0,
                    'accept_images_model_selection' => isset($_POST['accept_images_model_selection']) ? cleanString($_POST['accept_images_model_selection']) : 0,
                    'package_maximum_result_length' => cleanString($_POST['package_maximum_result_length']),
                    'package_cost' => cleanString($_POST['package_cost'])
                ];
                if (empty($data['package_name'])) {
                    $data['input_error'][] = 'please_enter_package_name';
                }
                if (!is_numeric($data['package_duration'])) {
                    $data['input_error'][] = 'please_enter_package_duration';
                }
                if (empty($data['package_duration_type'])) {
                    $data['input_error'][] = 'please_enter_package_duration_type';
                }
                if (!is_numeric($data['package_cost'])) {
                    $data['input_error'][] = 'please_enter_package_cost';
                }
                if (empty($data['input_error'])) {
                    if ($this->packageModel->updatePackage($data)) {
                        addActivityLog('package', $id, 'package_updated');
                        flash('user_message', 'packages', 'package_updated');
                    } else {
                        flash('user_message', 'packages', 'updating_package_failed', 'danger');
                    }
                    redirect('packages/show/' . $id);
                    die();
                }
                $this->view('packages/edit', $data);
            }
            $data = [
                'package' => $package
            ];
            $this->view('packages/edit', $data);
        }
        
        public function make_package_featured($id = NULL)
        {
            if (!isSuperAdmin()) {
                redirect(404);
                die();
            }
            $package = package($id);
            if (empty($package)) {
                redirect(404);
            }
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                $data = [
                    'package_id' => $id,
                    'package_featured' => '1'
                ];
                if ($this->packageModel->updatePackageFeatured($data)) {
                    addActivityLog('plan', $id, 'package_made_featured');
                    flash('user_message', 'plans', 'package_made_featured');
                } else {
                    flash('user_message', 'plan', 'making_package_featured_failed', 'danger');
                }
            }
            redirect('packages/all');
            die();
        }
        
        public function make_package_not_featured($id = NULL)
        {
            if (!isSuperAdmin()) {
                redirect(404);
                die();
            }
            $package = package($id);
            if (empty($package)) {
                redirect(404);
            }
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                $data = [
                    'package_id' => $id,
                    'package_featured' => '0'
                ];
                if ($this->packageModel->updatePackageFeatured($data)) {
                    addActivityLog('plan', $id, 'package_made_not_featured');
                    flash('user_message', 'plans', 'package_made_not_featured');
                } else {
                    flash('user_message', 'plan', 'making_package_not_featured_failed', 'danger');
                }
            }
            redirect('packages/all');
            die();
        }
        
        public function add_package_template($id)
        {
            if (!isSuperAdmin()) {
                redirect(404);
                die();
            }
            $package = package($id);
            if (empty($package)) {
                redirect(404);
            }
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                if (empty($data['input_error'])) {
                	if (empty($_POST['templates'])) {
	                    for ($i = 0; $i < count($_POST['templates']); $i++) {
	                        $datat = [
	                            'package_id' => $id,
	                            'openai_template_id' => cleanString($_POST['templates'][$i])
	                        ];
	                        $result = $this->packageModel->addPackageTemplate($datat);
	                    }
					}
                    if ($result) {
                        addActivityLog('package', $id, 'package_template_added');
                        flash('user_message', 'packages', 'package_template_added');
                    } else {
                        flash('user_message', 'packages', 'adding_package_template_failed', 'danger');
                    }
                }
            }
            redirect('packages/show/' . $id);
            die();
        }
        
        public function add_package_language($id)
        {
            if (!isSuperAdmin()) {
                redirect(404);
                die();
            }
            $package = package($id);
            if (empty($package)) {
                redirect(404);
            }
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                if (empty($data['input_error'])) {
                	if (empty($_POST['languages'])) {
	                    for ($i = 0; $i < count($_POST['languages']); $i++) {
	                        $datat = [
	                            'package_id' => $id,
	                            'openai_language_id' => cleanString($_POST['languages'][$i])
	                        ];
	                        $result = $this->packageModel->addPackageLanguage($datat);
	                    }
					}
                    if ($result) {
                        addActivityLog('package', $id, 'package_language_added');
                        flash('user_message', 'packages', 'package_language_added');
                    } else {
                        flash('user_message', 'packages', 'adding_package_language_failed', 'danger');
                    }
                }
            }
            redirect('packages/show/' . $id);
            die();
        }
        
        public function show($id = NULL)
        {
            if (!isSuperAdmin()) {
                redirect(404);
                die();
            }
            $package = package($id);
            if (empty($package)) {
                redirect(404);
            }
            $data = [
                'package' => $package
            ];
            $this->view('packages/show', $data);
        }
        
        public function delete($id = NULL)
        {
            if (!isSuperAdmin()) {
                redirect(404);
                die();
            }
            $package = package($id);
            if (empty($package)) {
                redirect(404);
            }
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                if ($this->packageModel->deletePackage($id)) {
                    addActivityLog('package', $id, 'package_deleted');
                    flash('user_message', 'packages', 'package_deleted');
                } else {
                    flash('user_message', 'package', 'package_delete_failed', 'danger');
                }
            }
            redirect('packages/all');
            die();
        }
        
        
        public function features($id = NULL)
        {
            if (!isSuperAdmin()) {
                redirect(404);
                die();
            }
            $data = [
                'package_features' => package_features()
            ];
            $this->view('packages/features', $data);
        }
        
        public function add_package_item()
        {
            if (!isSuperAdmin()) {
                redirect(404);
                die();
            }
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'package_id' => cleanString($_POST['package_id']),
                    'package_feature_id' => cleanString($_POST['package_feature_id'])
                ];
                if (empty($data['input_error'])) {
                    if ($id = $this->packageModel->addPackageItem($data)) {
                        addActivityLog('package', $id, 'package_item_added');
                        $status = 'success';
                        $message = 'package_item_added';
                    } else {
                        $status = 'error';
                        $message = 'adding_package_item_failed';
                    }
                }
            }
            
            $result = array(
                "status" => $status,
                "message" => $message
            );
            
            echo json_encode($result);
        }
        
        public function delete_package_item()
        {
            if (!isSuperAdmin()) {
                redirect(404);
                die();
            }
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'package_id' => cleanString($_POST['package_id']),
                    'package_feature_id' => cleanString($_POST['package_feature_id'])
                ];
                if (empty($data['input_error'])) {
                    if ($id = $this->packageModel->deletePackageItem($data)) {
                        addActivityLog('package', $id, 'package_item_deleted');
                        $status = 'success';
                        $message = 'package_item_deleted';
                    } else {
                        $status = 'error';
                        $message = 'deleting_package_item_failed';
                    }
                }
            }
            
            $result = array(
                "status" => $status,
                "message" => $message
            );
            
            echo json_encode($result);
        }
        
        public function add_feature()
        {
            if (!isSuperAdmin()) {
                redirect(404);
                die();
            }
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'package_feature_description' => cleanString($_POST['package_feature_description'])
                ];
                if (empty($data['package_feature_description'])) {
                    $data['input_error'][] = 'please_enter_package_feature_description';
                }
                if (empty($data['input_error'])) {
                    if ($id = $this->packageModel->addPackageFeature($data)) {
                        addActivityLog('package', $id, 'package_feature_added');
                        flash('user_message', 'packages', 'package_feature_added');
                    } else {
                        flash('user_message', 'packages', 'adding_new_package_feature_failed', 'danger');
                    }
                    redirect('packages/features');
                    die();
                }
                $this->view('packages/features', $data);
            }
            $this->view('packages/features');
        }
        
        public function edit_feature($id = NULL)
        {
            if (!isSuperAdmin()) {
                redirect(404);
                die();
            }
            $package_feature = package_feature($id);
            if (empty($package_feature)) {
                redirect(404);
            }
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'package_feature_id' => $id,
                    'package_feature_description' => cleanString($_POST['package_feature_description'])
                ];
                if (empty($data['package_feature_description'])) {
                    $data['input_error'][] = 'please_enter_package_feature_description';
                }
                if (empty($data['input_error'])) {
                    if ($this->packageModel->updatePackageFeature($data)) {
                        addActivityLog('package_feature', $id, 'package_feature_updated');
                        flash('user_message', 'packages', 'package_feature_updated');
                    } else {
                        flash('user_message', 'packages', 'updating_package_feature_failed', 'danger');
                    }
                    redirect('packages/features');
                    die();
                }
                $this->view('packages/edit_feature', $data);
            }
            $data = [
                'package_feature' => $package_feature
            ];
            $this->view('packages/edit_feature', $data);
        }
        
        public function delete_feature($id = NULL)
        {
            if (!isSuperAdmin()) {
                redirect(404);
                die();
            }
            $package_feature = package_feature($id);
            if (empty($package_feature)) {
                redirect(404);
            }
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                if ($this->packageModel->deletePackageFeature($id)) {
                    addActivityLog('package', $id, 'package_feature_deleted');
                    flash('user_message', 'packages', 'package_feature_deleted');
                } else {
                    flash('user_message', 'package', 'package_feature_delete_failed', 'danger');
                }
            }
            redirect('packages/features');
            die();
        }
        
        public function delete_language($id = NULL)
        {
            if (!isSuperAdmin()) {
                redirect(404);
                die();
            }
            $package_language = package_language($id);
            if (empty($package_language)) {
                redirect(404);
            }
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                if ($this->packageModel->deletePackageLanguage($id)) {
                    addActivityLog('package', $package_language->package_id, 'package_language_deleted');
                    flash('user_message', 'packages', 'package_language_deleted');
                } else {
                    flash('user_message', 'package', 'package_language_delete_failed', 'danger');
                }
            }
            redirect('packages/show/' . $package_language->package_id);
            die();
        }
        
        public function delete_template($id = NULL)
        {
            if (!isSuperAdmin()) {
                redirect(404);
                die();
            }
            $package_template = package_template($id);
            if (empty($package_template)) {
                redirect(404);
            }
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                if ($this->packageModel->deletePackageTemplate($id)) {
                    addActivityLog('package', $package_template->package_id, 'package_template_deleted');
                    flash('user_message', 'packages', 'package_template_deleted');
                } else {
                    flash('user_message', 'package', 'package_template_delete_failed', 'danger');
                }
            }
            redirect('packages/show/' . $package_template->package_id);
            die();
        }
        
        public function choose($id = NULL)
        {
            $package = package($id);
            if (empty($package)) {
                redirect(404);
            }
            $free_trial_subscription = free_trial_subscription(user_id(), payment_option_slug('free-trial')->payment_option_id);
            $trial_used = FALSE;
            if ($free_trial_subscription) {
                if ($free_trial_subscription->user_id == user_id() && $free_trial_subscription->package_id == $id && $free_trial_subscription->payment_option_id == payment_option_slug('free-trial')->payment_option_id) {
                    $trial_used = TRUE;
                }
            }
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                if ($trial_used) {
                    flash('user_message', 'subscriptions', 'you_have_already_subscribed_to_free_trial_package', 'danger');
                    redirect('subscriptions');
                    die();
                }
                $_POST = sanitize_post();
                $data = [
                    'package_id' => $id,
                    'subscription_items' => json_encode($package),
                    'package' => $package
                ];
                if (empty($data['input_error'])) {
                    $this->view('packages/choose', $data);
                } else {
                    $this->view('packages/choose', $data);
                }
            } elseif (isset($_SESSION['selected_package']) && is_array($_SESSION['selected_package'])) {
                $package = $this->packageModel->getPackageById($id);
                if (empty($package)) {
                    redirect(404);
                }
                $data = [
                    'package_id' => $_SESSION['selected_package'][0],
                    'subscription_items' => json_encode($package),
                    'package' => $package
                ];
            } else {
                $data = [
                    'package' => $package
                ];
            }
            $this->view('packages/choose', $data);
        }
        
        public function choosen($id = NULL)
        {
            $package = package($id);
            if (empty($package)) {
                redirect(404);
            }
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                
                $subscription_items = json_encode($package);
                if (isset($_POST['payment_option'])) {
                    $datax = [
                        'package_id' => $id,
                        'subscription_uid' => cleanString($_POST['subscription_uid']),
                        'subscription_cost' => package($id)->package_cost,
                        'payment_option_id' => payment_option_slug(cleanString($_POST['payment_option']))->payment_option_id,
                        'subscription_items' => $subscription_items,
                        'package' => $package
                    ];
                    if ($_POST['payment_option'] == "stripe") {
                        $stripe_live_enabled = $this->settingModel->getOptions('stripe_live_enabled');
                        $stripe_settings = $this->settingModel->getStripeSettings($stripe_live_enabled->option_value);
                        require_once APPROOT . '/third_party/stripe/config.php';
                        $datay = [
                            'stripe_live_enabled' => $stripe_live_enabled,
                            'stripe_settings' => $stripe_settings
                        ];
                        $_SESSION['subscription_cost'] = $datax['subscription_cost'];
                        $_SESSION['package_id'] = $datax['package_id'];
                        $_SESSION['subscription_items'] = $datax['subscription_items'];
                        $_SESSION['package'] = $datax['package'];
                        $_SESSION['custom'] = user_id() . '|' . $datax['package_id'];
                        $this->view('gateways/stripe', $data = array_merge($datax, $datay));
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
                        $payu_money_live_enabled = $this->settingModel->getOptions('payu_money_live_enabled');
                        $payu_money_settings = $this->settingModel->getPayuMoneySettings($payu_money_live_enabled->option_value);
                        $txnid = user(user_id())->firstname . '_' . substr(hash('sha256', mt_rand() . microtime()), 0, 20);
                        $hash_string = $payu_money_settings->payu_money_merchant_key . '|' . $txnid . '|' . package($datax['package_id'])->package_cost . '|' . $datax['package_id'] . '|' . user(user_id())->firstname . '|' . user(user_id())->email . '|||||||||||' . $payu_money_settings->payu_money_merchant_salt;
                        $hash = strtolower(hash('sha512', $hash_string));
                        
                        $datay = [
                            'payu_money_enabled' => $payu_money_live_enabled,
                            'payu_money_settings' => $payu_money_settings,
                            'form' =>
                                '<form action="' . $payu_money_settings->payu_money_url . '" method="post" name="pay_form_name">
                          <input type="hidden" name="key" value="' . $payu_money_settings->payu_money_merchant_key . '" />
                          <input type="hidden" name="hash" value="' . $hash . '"/>
                          <input type="hidden" name="txnid" value="' . $txnid . '" />
                          <input type="hidden" name="amount" value="' . package($datax['package_id'])->package_cost . '" />
                          <input type="hidden" name="firstname" id="firstname" value="' . user(user_id())->firstname . '" />
                          <input type="hidden" name="email" id="email" value="' . user(user_id())->email . '" />
                          <input type="hidden" name="phone" value="' . user(user_id())->phone . '" />
                          <input type="hidden" name="productinfo" value="' . user_id() . '|' . $datax['package_id'] . '" />
                          <input type="hidden" name="surl" value="' . URLROOT . '/pmt_payu/payu_success">
                          <input type="hidden" name="furl" value="' . URLROOT . '/pmt_payu/payu_failed">
                          <input type="hidden" name="curl" value="' . URLROOT . '/pmt_payu/payu_cancelled">
                          <input type="submit" class="btn btn-primary" value="' . getOption($_POST['payment_option'] . '_label') . '" />
                         </form>'
                        ];
                        $this->view('gateways/payu_money', $data = array_merge($datax, $datay));
                    } elseif (in_array($_POST['payment_option'], array("paypal_standard", "paypal_pro", "authorize_net", "twocheckout", "voguepay", "razorpay", "paiementpro", "flutterwave", "paystack", "cashfree", "sslcommerz", "instamojo", "aamarpay", "hyperpay", "toyyibpay", "esewa", "pesapal", "paygate", "payhere", "coinbase"))) {
                        $_SESSION['custom'] = user_id() . '|' . $datax['package_id'];
                        $getPaymentSettings = str_replace("_", "", "get" . ucfirst($_POST['payment_option']) . "Settings");
                        $live_enabled = $_POST['payment_option'] . "_live_enabled";
                        $out_live_enabled = $this->settingModel->getOptions($live_enabled);
                        $payment_settings = $this->settingModel->$getPaymentSettings($out_live_enabled->option_value);
                        $datay = [
                            $live_enabled => $out_live_enabled,
                            $_POST['payment_option'] . '_settings' => $payment_settings,
                        ];
                        $this->view('gateways/' . $_POST['payment_option'], $data = array_merge($datax, $datay));
                    } elseif (in_array($_POST['payment_option'], array('free-trial'))) {
                        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                            $data = [
                                'subscription_cost' => '0.00',
                                'subscription_uid' => uid(),
                                'transaction_id' => time() . user_id(),
                                'payment_option_id' => payment_option_slug($_POST['payment_option'])->payment_option_id,
                                'subscription_added_by' => user_id(),
                                'transaction_reference' => NULL,
                                'package_id' => $datax['package_id'],
                                'subscription_items' => json_encode(package($id))
                            ];
                            if ($subscription_id = $this->subscriptionModel->addSubscriptionPayment($data)) {
                                sendEmail('SubscriptionPaid', user(user_id())->email, 'subscriptions', $subscription_id, user_id());
                                addActivityLog('subscription', $subscription_id, 'free_trial_payment_added');
                                flash('user_message', 'subscriptions', 'free_trial_payment_added');
                            } else {
                                flash('user_message', 'subscriptions', 'adding_free_trial_payment_failed', 'danger');
                            }
                        } else {
                            flash('user_message', 'subscriptions', 'adding_free_trial_payment_failed', 'danger');
                        }
                        redirect('subscriptions/show/' . $subscription_id);
                        die();
                    } else {
                        $datay = [
                            'payment_option_id' => payment_option_slug($_POST['payment_option'])->payment_option_id
                        ];
                        $this->view('gateways/cash_on_delivery', $data = array_merge($datax, $datay));
                    }
                }
            } else {
                redirect('subscriptions');
            }
        }
        
        public function subscribe()
        {
            $this->view('packages/subscribe');
        }
        
        public function change_language()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                
                $_SESSION['language'] = $_POST['language'];
            }
            redirect(isset($_SERVER['HTTP_REFERER']) ? referrer_without_urlroot($_SERVER['HTTP_REFERER']) : '');
        }
        
        public function change_theme($theme)
        {
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                $_GET = sanitize_get();
                
                $_SESSION['theme'] = $theme;
            }
            redirect(isset($_SERVER['HTTP_REFERER']) ? referrer_without_urlroot($_SERVER['HTTP_REFERER']) : '');
        }
        
        public function accept_cookies()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                setcookie("accept_cookies", 1, time() + (10 * 365 * 24 * 60 * 60), '/');
            }
            redirect(isset($_SERVER['HTTP_REFERER']) ? referrer_without_urlroot($_SERVER['HTTP_REFERER']) : '');
        }
        
        public function openai_model($openai_model_id = NULL)
        {
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                $result = array(
                    "openai_model_tokens" => openai_model_by_id($openai_model_id)->openai_model_tokens
                );
                echo json_encode($result);
            }
        }
        
        
    }