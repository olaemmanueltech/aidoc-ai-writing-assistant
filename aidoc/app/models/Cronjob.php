<?php
    
    class Cronjob
    {
        private $db;
        
        public function __construct()
        {
            $this->db = new Database;
        }
        
        public function getCronjobs()
        {
            $this->db->query("SELECT * FROM cronjobs ORDER BY cronjob_id Desc");
            $results = $this->db->resultSet();
            if ($this->db->rowCount() != 0) {
                return $results;
            }
        }
        
        public function getLastCronjob()
        {
            $this->db->query("SELECT * FROM cronjobs ORDER BY cronjob_id Desc LIMIT 1");
            $row = $this->db->single();
            if ($this->db->rowCount() != 0) {
                return $row;
            }
        }
        
        public function getCronjobSettings()
        {
            $this->db->query("SELECT * FROM cronjob_settings");
            $row = $this->db->single();
            if ($this->db->rowCount() != 0) {
                return $row;
            }
        }
        
        public function updateCronjobSettings($data)
        {
            $this->db->query('UPDATE cronjob_settings SET cronjob_after=:cronjob_after, start_quotations=:start_quotations, stop_quotations=:stop_quotations, start_invoices=:start_invoices, stop_invoices=:stop_invoices WHERE cronjob_settings_id=:cronjob_settings_id');
// Bind values
            $this->db->bind(':cronjob_after', $data['cronjob_after']);
            $this->db->bind(':start_quotations', $data['start_quotations']);
            $this->db->bind(':stop_quotations', $data['stop_quotations']);
            $this->db->bind(':start_invoices', $data['start_invoices']);
            $this->db->bind(':stop_invoices', $data['stop_invoices']);
            $this->db->bind(':cronjob_settings_id', 1);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function addCron($to_customer, $cronjob_message)
        {
            $this->db->query('INSERT INTO cronjobs(from_user_id, to_customer_id, cronjob_message, cronjob_date_added) VALUES(:from_user_id, :to_customer_id, :cronjob_message, :cronjob_date_added)');
// Bind values
            $this->db->bind(':from_user_id', user_id());
            $this->db->bind(':to_customer_id', $to_customer);
            $this->db->bind(':cronjob_message', $cronjob_message);
            $this->db->bind(':cronjob_date_added', now());
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function addUserCron($to_user, $cronjob_message)
        {
            $this->db->query('INSERT INTO cronjobs(from_user_id, to_user_id, cronjob_message, cronjob_date_added) VALUES(:from_user_id, :to_user_id, :cronjob_message, :cronjob_date_added)');
// Bind values
            $this->db->bind(':from_user_id', user_id());
            $this->db->bind(':to_user_id', $to_user);
            $this->db->bind(':cronjob_message', $cronjob_message);
            $this->db->bind(':cronjob_date_added', now());

// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
    }