<?php
    
    #[AllowDynamicProperties]
    class Affiliates extends Controller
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
            $data = [
                'affiliates' => affiliates()
            ];
            $this->view('affiliates/index', $data);
        }
        
        public function overview()
        {
            $this->view('affiliates/overview');
        }
        
        public function payouts()
        {
            $data = [
                'payouts' => payouts()
            ];
            $this->view('affiliates/payouts', $data);
        }
        
        public function pay($id)
        {
            if (!issuperAdmin()) {
                redirect(404);
                die();
            }
            $payout = payout($id);
            if (empty($payout)) {
                redirect(404);
                die();
            }
            if (payout($payout->payout_id)->payout_status_id != '1') {
                flash('user_message', 'payouts', 'payout_already_processed', 'danger');
                redirect('affiliates/payouts');
                die();
            }
            if ($payout->user_id == user_id()) {
                flash('user_message', 'payouts', 'you_cannot_do_self_payment', 'danger');
                redirect('affiliates/payouts');
                die();
            }
            
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'payout_id' => $id,
                    'user_id' => $payout->user_id,
                    'payout_amount' => cleanString($_POST['payout_amount']),
                    'payout_transaction_id' => cleanString($_POST['payout_transaction_id']),
                    'payout_note' => isset($_POST['payout_note']) ? cleanString($_POST['payout_note']) : NULL,
                    'payout_status_id' => 2,
                    'total_earnings' => user_payouts_total($payout->user_id)->payout_amount,
                    'payout' => $payout
                ];
                if (empty($data['payout_amount'])) {
                    $data['input_error'][] = 'please_enter_payout_amount';
                }
                if ($data['payout_amount'] != $data['payout']->payout_amount) {
                    $data['input_error'][] = 'payout_amount_should_be_equal_to_requested_amount';
                }
                if (empty($data['payout_transaction_id'])) {
                    $data['input_error'][] = 'please_enter_payout_transaction_id';
                }
                if (payout_transaction_id_exists($data['payout_transaction_id'])) {
                    $data['input_error'][] = 'payout_transaction_id_already_exists';
                }
                if (empty($data['input_error'])) {
                    if ($this->payoutModel->payRequestedPayout($data)) {
                        sendEmail('PayoutSent', user($payout->user_id)->email, 'payouts', $id);
                        notificationToUser('requested_payout_paid', $payout->user_id, 'affiliates/payouts');
                        addActivityLog('payout', $id, 'requested_payout_paid');
                        flash('user_message', 'payouts', 'requested_payout_paid');
                        redirect('affiliates/payouts');
                    } else {
                        flash('user_message', 'payouts', 'paying_requested_payout_failed', 'danger');
                        redirect('affiliates/pay');
                    }
                    die();
                }
                $this->view('affiliates/pay', $data);
            }
            $data = [
                'user_id' => $payout->user_id,
                'total_earnings' => user_payouts_total($payout->user_id)->payout_amount,
                'payout' => $payout
            ];
            $this->view('affiliates/pay', $data);
        }
        
        public function request_payout()
        {
            $user = $this->userModel->getUserById(user_id());
            if (empty($user->payout_mode_id) || empty($user->payout_address)) {
                flash('user_message', 'payouts', 'set_payout_mode_and_payout_address_to_request_payout', 'danger');
                redirect('users/profile');
                die();
            }
            
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = sanitize_post();
                $data = [
                    'payout_name' => getOption('payout_prefix') . '-' . str_pad(next_payout_id(), 5, "0", STR_PAD_LEFT),
                    'user_id' => user_id(),
                    'payout_mode_id' => user(user_id())->payout_mode_id,
                    'payout_address' => user(user_id())->payout_address,
                    'payout_amount' => cleanString($_POST['payout_amount']),
                    'total_earnings' => affiliates_total()-user_payouts_total(user_id())->payout_amount-user_payouts_total(user_id(), '1')->payout_amount - user_payouts_total(user_id(), '2')->payout_amount
                ];
                if (empty($data['payout_mode_id']) || empty($data['payout_address'])) {
                    $data['input_error'] = 'please_set_your_payout_mode_and_address_under_profile_page';
                }
                if (empty($data['payout_amount'])) {
                    $data['input_error'] = 'please_enter_payout_amount';
                }
                if (!empty($data['payout_mode_id']) && !empty($data['payout_address'])) {
                    if ($data['payout_amount'] < payout_mode($data['payout_mode_id'])->payout_mode_minimum) {
                        $data['input_error'] = 'your_due_earnings_are_below_minimum_payout_limit';
                    }
                }
                if ($data['payout_amount'] > $data['total_earnings']) {
                    $data['input_error'] = 'payout_amount_cannot_be_greater_than_due_earnings';
                }
                if (user_payouts_total($data['user_id'], 1)->payout_amount > 0) {
                    $data['input_error'] = 'you_have_another_pending_payout';
                }
                if (empty($data['input_error'])) {
                    if ($id = $this->payoutModel->requestPayout($data)) {
                        sendEmail('PayoutRequestedForAdmin', user('1')->email, 'payouts', $id);
                        notificationToUser('payout_requested', '1', 'payouts');
                        addActivityLog('payout', $id, 'payout_requested');
                        flash('user_message', 'payouts', 'payout_requested');
                    } else {
                        flash('user_message', 'payouts', 'requesting_payout_failed', 'danger');
                    }
                }else{
                        flash('user_message', 'payouts', $data['input_error'], 'danger');
				}
                        redirect('affiliates/payouts');
                    die();
            }
            $data = [
                'user_id' => user_id(),
                'total_earnings' => affiliates_total()-user_payouts_total(user_id())->payout_amount-user_payouts_total(user_id(), '1')->payout_amount - user_payouts_total(user_id(), '2')->payout_amount
            ];
            $this->view('affiliates/payouts', $data);
        }
        
        public function decline($id = NULL)
        {
            if (!isSuperAdmin()) {
                redirect(404);
                die();
            }
            $payout = payout($id);
            if (empty($payout)) {
                redirect(404);
            }
            if (payout($payout->payout_id)->payout_status_id != '1') {
                flash('user_message', 'payouts', 'payout_already_processed', 'danger');
                redirect('affiliates/payouts');
                die();
            }
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                if (empty($payout)) {
                    redirect(404);
                }
                $data = [
                    'payout_id' => $id,
                    'payout_status_id' => '3',
                    'payout' => $payout
                ];
                if ($this->payoutModel->updatePayoutStatus($data)) {
                    sendEmail('PayoutDeclined', user($payout->user_id)->email, 'payouts', $id);
                    notificationToUser('payout_declined', $payout->user_id, 'affiliates/payouts');
                    addActivityLog('user', $id, 'payout_declined');
                    flash('user_message', 'payouts', 'payout_declined');
                } else {
                    flash('user_message', 'payouts', 'payout_declining_failed', 'danger');
                }
                redirect('affiliates/payouts');
                die();
            } else {
                redirect('affiliates/payouts');
            }
        }
        
        public function cancel($id=NULL){
	$payout = payout($id);
	if(empty($payout)){ redirect(404); }
	if(payout($payout->payout_id)->payout_status_id!='1'){
		flash('user_message', 'payouts', 'payout_already_processed', 'danger');
		redirect('affiliates/payouts');
		die();
	}
	if(payout($payout->payout_id)->user_id!=user_id()){
		flash('user_message', 'payouts', 'you_can_only_cancel_your_own_payout_request', 'danger');
		redirect('affiliates/payouts');
		die();	
	}
	if($_SERVER['REQUEST_METHOD'] == 'GET'){
		$data = [
			'payout_id' => $id,
			'payout_status_id' => '4',
			'payout' => $payout
		];
		if($this->payoutModel->updatePayoutStatus($data)){
			notificationToUser('payout_cancelled', $payout->user_id, '/affiliates/payouts');
			addActivityLog('user', $id, 'payout_cancelled');
			flash('user_message', 'payouts', 'payout_cancelled');
		}else{
			flash('user_message', 'payouts', 'payout_cancelling_failed', 'danger');
		}
		redirect('affiliates/payouts');
		die();
	}else{
		redirect('affiliates/payouts');
	}
}
        
        public function add_payout_mode(){
	if(!isSuperAdmin()){
		redirect(404);
	}
	if($_SERVER['REQUEST_METHOD'] == 'POST'){
		$_POST = sanitize_post();
		$data = [
			'payout_mode_name' => cleanString($_POST['payout_mode_name']),
			'payout_mode_minimum' => cleanString($_POST['payout_mode_minimum'])
		];
		if(empty($data['payout_mode_name'])){
			$data['input_error'] = 'please_enter_payout_mode_name';
		}
		if(payout_mode_exists($data['payout_mode_name'])){
			$data['input_error'] = 'payout_mode_already_exists';
		}
		if(!is_numeric($data['payout_mode_minimum'])){
			$data['input_error'] = 'payout_mode_minimum_must_be_a_number';
		}
		if(empty($data['input_error'])){
			if($id = $this->payoutModel->addPayoutMode($data)){
				addActivityLog('payout_mode', $id, 'payout_mode_added');
				flash('user_message', 'payout_modes', 'payout_mode_added');
				redirect('affiliates/payout_modes');
			}else{
				flash('user_message', 'payout_modes', 'adding_new_payout_mode_failed', 'danger');
				redirect('affiliates/add_payout_mode');
			}
			die();
		}
		$this->view('affiliates/add_payout_mode', $data);
	}
	$this->view('affiliates/add_payout_mode');
}

public function edit_payout_mode($id=NULL){
	if(!isSuperAdmin()){
		redirect(404);
	}
	$payout_mode = $this->payoutModel->getPayoutModeById($id);
	if(empty($payout_mode)){ redirect(404); }
	if($_SERVER['REQUEST_METHOD'] == 'POST'){
		$_POST = sanitize_post();
		$data = [
			'payout_mode_id' => $id,
			'payout_mode_name' => cleanString($_POST['payout_mode_name']),
			'payout_mode_minimum' => cleanString($_POST['payout_mode_minimum']),
			'payout_mode' => $payout_mode
		];
		if(empty($data['payout_mode_name'])){
			$data['input_error'][] = 'please_enter_payout_mode_name';
		}
		if(empty($data['input_error'])){
			if($this->payoutModel->updatePayoutMode($data)){
				addActivityLog('payout_mode', $id, 'payout_mode_updated');
				flash('user_message', 'payout_modes', 'payout_mode_updated');
			}else{
				flash('user_message', 'payout_modes', 'updating_payout_mode_failed', 'danger');
			}
			redirect('affiliates/payout_modes');
			die();
		}
		$this->view('affiliates/edit_payout_mode', $data);
	}
	$data = [
		'payout_mode' => $payout_mode
	];
	$this->view('affiliates/edit_payout_mode', $data);
}

public function activate_payout_mode($id=NULL){
	if(!isSuperAdmin()){
		redirect(404);
	}
	$payout_mode = $this->payoutModel->getPayoutModeById($id);
	if(empty($payout_mode)){ redirect(404); }
	if($_SERVER['REQUEST_METHOD'] == 'GET'){
		$data = [
			'payout_mode_id' => $id,
			'payout_mode_status' => '1',
			'payout_mode' => $payout_mode
		];
		if($this->payoutModel->updatePayoutModeStatus($data)){
			addActivityLog('user', $id, 'payout_mode_activated');
			flash('user_message', 'payout_modes', 'payout_mode_activated');
		}else{
			flash('user_message', 'payout_modes', 'activating_payout_mode_failed', 'danger');
		}
		redirect('affiliates/payout_modes');
		die();
	}else{
		redirect('affiliates/payout_modes');
	}
}

public function deactivate_payout_mode($id=NULL){
	if(!isSuperAdmin()){
		redirect(404);
	}
	$payout_mode = $this->payoutModel->getPayoutModeById($id);
	if(empty($payout_mode)){ redirect(404); }
	if($_SERVER['REQUEST_METHOD'] == 'GET'){
		$data = [
			'payout_mode_id' => $id,
			'payout_mode_status' => '0',
			'payout_mode' => $payout_mode
		];
		if($this->payoutModel->updatePayoutModeStatus($data)){
			addActivityLog('user', $id, 'payout_mode_deactivated');
			flash('user_message', 'payout_modes', 'payout_mode_deactivated');
		}else{
			flash('user_message', 'payout_modes', 'deactivating_payout_mode_failed', 'danger');
		}
		redirect('affiliates/payout_modes');
		die();
	}else{
		redirect('affiliates/payout_modes');
	}
}

public function payout_modes(){
	$data = [
		'payout_modes' => payout_modes()
	];
	$this->view('affiliates/payout_modes', $data);
}

public function delete_payout_mode($id=NULL){
	if(!isSuperAdmin()){
		redirect(404);
	}
	$payout_mode = $this->payoutModel->getPayoutModeById($id);
	if(empty($payout_mode)){ redirect(404); }
	if($_SERVER['REQUEST_METHOD'] == 'GET'){
		if($this->payoutModel->deletePayoutMode($id)){
			addActivityLog('payout_mode', $id, 'payout_mode_deleted');
			flash('user_message', 'payout_modes', 'payout_mode_deleted');
		}else{
			flash('user_message', 'payout_modes', 'payout_mode_delete_failed', 'danger');
		}
	}
	redirect('affiliates/payout_modes');
	die();
}
        
    }