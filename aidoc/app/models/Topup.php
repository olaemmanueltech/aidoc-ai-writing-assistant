<?php
    
    class Topup
    {
        private $db;
        
        public function __construct()
        {
            $this->db = new Database;
        }
        
        public function getTopupPlans($type = NULL)
        {
            $query = "SELECT * FROM topup_plans ";
            if (isset($type)) {
                $query .= " WHERE topup_plan_type = :topup_plan_type ";
            }
            $query .= " ORDER BY topup_plan_cost Asc";
            $this->db->query($query);
            if (isset($type)) {
                $this->db->bind(':topup_plan_type', $type);
            }
            $results = $this->db->resultSet();
            return $results;
        }
        
        public function addTopupPlan($data)
        {
            $this->db->query('INSERT INTO topup_plans (topup_plan_type, topup_plan_cost, topup_plan_quantity) VALUES(:topup_plan_type, :topup_plan_cost, :topup_plan_quantity)');
// Bind values
            $this->db->bind(':topup_plan_type', $data['topup_plan_type']);
            $this->db->bind(':topup_plan_cost', $data['topup_plan_cost']);
            $this->db->bind(':topup_plan_quantity', $data['topup_plan_quantity']);
// Execute
            if ($this->db->execute()) {
                return $this->db->lastInsertId();
            } else {
                return false;
            }
        }
        
        public function updateTopupPlan($data)
        {
            $this->db->query('UPDATE topup_plans SET topup_plan_type = :topup_plan_type, topup_plan_quantity = :topup_plan_quantity, topup_plan_cost = :topup_plan_cost WHERE topup_plan_id = :topup_plan_id');
// Bind values
            $this->db->bind(':topup_plan_type', $data['topup_plan_type']);
            $this->db->bind(':topup_plan_quantity', $data['topup_plan_quantity']);
            $this->db->bind(':topup_plan_cost', $data['topup_plan_cost']);
            $this->db->bind(':topup_plan_id', $data['topup_plan_id']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function updateTopupPlanFeatured($data)
        {
            $this->db->query('UPDATE topup_plans SET topup_plan_featured = :topup_plan_featured WHERE topup_plan_id = :topup_plan_id');
// Bind values
            $this->db->bind(':topup_plan_featured', $data['topup_plan_featured']);
            $this->db->bind(':topup_plan_id', $data['topup_plan_id']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getTopupPlanById($id)
        {
            $this->db->query('SELECT * FROM topup_plans
WHERE topup_plan_id = :topup_plan_id');
            $this->db->bind(':topup_plan_id', $id);
            $row = $this->db->single();
            return $row;
        }
        
        public function deleteTopupPlan($id)
        {
            $this->db->query('DELETE FROM topup_plans WHERE topup_plan_id = :topup_plan_id');
// Bind values
            $this->db->bind(':topup_plan_id', $id);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function addTopupPayment($data)
        {
            if (getOption('approve_subscription_automatically') && payment_option($data['payment_option_id'])->payment_option_online == 1) {
                $is_approve_topup_automatically_enabled = 2;
                $topup_date_activated = now();
            } else {
                $is_approve_topup_automatically_enabled = 1;
                $topup_date_activated = NULL;
            }
            $next_topup_name = getOption('topup_prefix') . '-' . time();
            $this->db->query('INSERT INTO topups (topup_uid, user_id, topup_added_by, topup_name, topup_plan_id, payment_option_id, transaction_id, transaction_reference, topup_items, topup_cost, topup_status_id, topup_date_activated,topup_date_added) VALUES(:topup_uid, :user_id, :topup_added_by, :topup_name, :topup_plan_id, :payment_option_id, :transaction_id, :transaction_reference, :topup_items, :topup_cost, :topup_status_id, :topup_date_activated, :topup_date_added)');
// Bind values
            $this->db->bind(':topup_uid', $data['topup_uid']);
            $this->db->bind(':user_id', isset($data['user_id']) ? $data['user_id'] : $data['topup_added_by']);
            $this->db->bind(':topup_added_by', $data['topup_added_by']);
            $this->db->bind(':topup_name', $next_topup_name);
            $this->db->bind(':topup_plan_id', $data['topup_plan_id']);
            $this->db->bind(':payment_option_id', $data['payment_option_id']);
            $this->db->bind(':transaction_id', $data['transaction_id']);
            $this->db->bind(':transaction_reference', $data['transaction_reference']);
            $this->db->bind(':topup_items', $data['topup_items']);
            $this->db->bind(':topup_cost', $data['topup_cost']);
            $this->db->bind(':topup_status_id', $is_approve_topup_automatically_enabled);
            $this->db->bind(':topup_date_activated', $topup_date_activated);
            $this->db->bind(':topup_date_added', now());
// Execute
            if ($this->db->execute()) {
                return $this->db->lastInsertId();
            } else {
                return false;
            }
        }
        
        public function updateTopupStatus($data)
        {
            $this->db->query('UPDATE topups SET topup_status_id = :topup_status_id WHERE topup_id = :topup_id');
// Bind values
            $this->db->bind(':topup_status_id', $data['topup_status_id']);
            $this->db->bind(':topup_id', $data['topup_id']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getTopups($user_id = NULL)
        {
            $query = "SELECT * FROM topups ";
            if (isset($user_id)) {
                $query .= " WHERE user_id = :user_id";
            }
            $query .= " ORDER BY topup_id Desc";
            $this->db->query($query);
            if (isset($user_id)) {
// Bind values
                $this->db->bind(':user_id', $user_id);
            }
            return $this->db->resultSet();
        }
        
        public function getTopupById($id)
        {
            $this->db->query('SELECT * FROM topups WHERE topup_id = :topup_id');
            $this->db->bind(':topup_id', $id);
            return $this->db->single();
        }
        
        public function getTopupPaymentByTransactionId($id)
        {
            $this->db->query('SELECT * FROM topups WHERE transaction_id = :transaction_id');
            $this->db->bind(':transaction_id', $id);
            return $this->db->single();
        }
        
        public function getTopupPaymentByTransactionReference($id)
        {
            $this->db->query('SELECT * FROM topups WHERE transaction_reference = :transaction_reference');
            $this->db->bind(':transaction_reference', $id);
            return $this->db->single();
        }
        
    }