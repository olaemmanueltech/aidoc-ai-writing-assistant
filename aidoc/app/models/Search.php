<?php
    
    class Search
    {
        private $db;
        
        public function __construct()
        {
            $this->db = new Database;
        }
        
        public function searchFrom($search, $search_from)
        {
            $table = $search_from;
            $searchfx = 'search' . ucwords($search_from);
            return $this->$searchfx($search);
        }
        
        
        public function searchCustomers($search_term)
        {
            $this->db->query("SELECT * FROM customers WHERE username LIKE '%" . $search_term . "%'");
            
            return $this->db->resultSet();
        }
        
        public function searchQuotations($search_term)
        {
            $this->db->query("SELECT * FROM quotations WHERE quotation_subject LIKE '%" . $search_term . "%'");
            return $this->db->resultSet();
        }
        
        public function searchOrders($search_term)
        {
            $this->db->query("SELECT * FROM orders WHERE order_subject LIKE '%" . $search_term . "%'");
            return $this->db->resultSet();
        }
        
        public function searchInvoices($search_term)
        {
            $this->db->query("SELECT * FROM invoices WHERE invoice_number LIKE '%" . $search_term . "%'");
            return $this->db->resultSet();
        }
        
        public function searchProducts($search_term)
        {
            $this->db->query("SELECT * FROM products WHERE product_name LIKE '%" . $search_term . "%'");
            return $this->db->resultSet();
        }
        
        public function searchUsers($search_term)
        {
            $this->db->query("SELECT * FROM users WHERE username LIKE '%" . $search_term . "%'");
            return $this->db->resultSet();
        }
        
        
    }