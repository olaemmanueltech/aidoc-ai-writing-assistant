<?php
    
    class Favourite
    {
        private $db;
        
        public function __construct()
        {
            $this->db = new Database;
        }
        
        public function getFavourites($user_id)
        {
            $this->db->query("SELECT * FROM favourites
WHERE favourite_added_by = :favourite_added_by ORDER BY favourite_id Desc");
            $this->db->bind(':favourite_added_by', $user_id);
            $results = $this->db->resultSet();
            return $results;
        }
        
        
        public function addFavourite($data)
        {
            $this->db->query('INSERT INTO favourites (favourite_added_by, openai_template_id, favourite_date_added) VALUES(:favourite_added_by, :openai_template_id, :favourite_date_added)');
// Bind values
            $this->db->bind(':favourite_added_by', user_id());
            $this->db->bind(':openai_template_id', $data['openai_template_id']);
            $this->db->bind(':favourite_date_added', now());
// Execute
            if ($this->db->execute()) {
                return $this->db->lastInsertId();
            } else {
                return false;
            }
        }
        
        public function getFavouriteById($id)
        {
            $this->db->query('SELECT * FROM favourites
WHERE favourite_id = :favourite_id');
            $this->db->bind(':favourite_id', $id);
            $row = $this->db->single();
            return $row;
        }
        
        public function getFavouriteByTemplateId($openai_template_id, $user_id)
        {
            $this->db->query('SELECT * FROM favourites
WHERE openai_template_id = :openai_template_id AND favourite_added_by = :favourite_added_by');
            $this->db->bind(':openai_template_id', $openai_template_id);
            $this->db->bind(':favourite_added_by', $user_id);
            $row = $this->db->single();
            return $row;
        }
        
        public function deleteFavourite($id)
        {
            $this->db->query('DELETE FROM favourites WHERE favourite_id = :favourite_id');
// Bind values
            $this->db->bind(':favourite_id', $id);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function addFavouriteDetails($data)
        {
            $this->db->query('INSERT INTO favourite_details (favourite_id, favourite_email, favourite_phone) VALUES(:favourite_id, :favourite_email, :favourite_phone)');
// Bind values
            $this->db->bind(':favourite_id', $data['favourite_id']);
            $this->db->bind(':favourite_email', $data['favourite_email']);
            $this->db->bind(':favourite_phone', $data['favourite_phone']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function updateFavouriteDetails($data)
        {
            $this->db->query('UPDATE favourite_details SET favourite_email=:favourite_email, favourite_phone=:favourite_phone WHERE favourite_detail_id=:favourite_detail_id');
// Bind values
            $this->db->bind(':favourite_email', $data['favourite_email']);
            $this->db->bind(':favourite_phone', $data['favourite_phone']);
            $this->db->bind(':favourite_detail_id', $data['favourite_detail_id']);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getFavouriteDetails($favourite_id)
        {
            $this->db->query("SELECT * FROM favourite_details WHERE favourite_id = :favourite_id ORDER BY favourite_detail_id Desc");
            $this->db->bind(':favourite_id', $favourite_id);
            $results = $this->db->resultSet();
            return $results;
        }
        
        public function getFavouriteDetailById($id)
        {
            $this->db->query('SELECT * FROM favourite_details
WHERE favourite_detail_id = :favourite_detail_id');
            $this->db->bind(':favourite_detail_id', $id);
            $row = $this->db->single();
            return $row;
        }
        
        public function deleteFavouriteDetail($id)
        {
            $this->db->query('DELETE FROM favourite_details WHERE favourite_detail_id = :favourite_detail_id');
// Bind values
            $this->db->bind(':favourite_detail_id', $id);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        
    }