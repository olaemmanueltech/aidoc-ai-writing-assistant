<?php
    
    class Image
    {
        private $db;
        
        public function __construct()
        {
            $this->db = new Database;
        }
        
        public function getImages($user_id = NULL)
        {
            $query = "SELECT * FROM images ";
            if (isset($user_id)) {
                $query .= " WHERE image_added_by = :image_added_by ";
            }
            $query .= " ORDER BY image_id Desc";
            $this->db->query($query);
            if (isset($user_id)) {
                $this->db->bind(':image_added_by', $user_id);
            }
            $results = $this->db->resultSet();
            return $results;
        }
        
        public function addImage($data)
        {
            $this->db->query('INSERT INTO images (image, image_title, image_description, image_resolution, image_added_by, image_date_added) VALUES(:image, :image_title, :image_description, :image_resolution, :image_added_by, :image_date_added)');
// Bind values
            $this->db->bind(':image', $data['image']);
            $this->db->bind(':image_title', $data['image_title']);
            $this->db->bind(':image_description', $data['image_description']);
            $this->db->bind(':image_resolution', $data['image_resolution']);
            $this->db->bind(':image_added_by', user_id());
            $this->db->bind(':image_date_added', now());
// Execute
            if ($this->db->execute()) {
                return $this->db->lastInsertId();
            } else {
                return false;
            }
        }
        
        public function updateImage($data)
        {
            $this->db->query('UPDATE images SET image_subject = :image_subject, image_description = :image_description WHERE image_id = :image_id');
// Bind values
            $this->db->bind(':image_subject', $data['image_subject']);
            $this->db->bind(':image_description', $data['image_description']);
            $this->db->bind(':image_id', $data['image_id']);

// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getImageById($id)
        {
            $this->db->query('SELECT * FROM images
WHERE image_id = :image_id');
            $this->db->bind(':image_id', $id);
            
            $row = $this->db->single();
            
            return $row;
            
        }
        
        public function getImageBySubject($image_subject, $user_id)
        {
            $this->db->query('SELECT * FROM images WHERE image_subject = :image_subject AND image_added_by = :image_added_by');
            $this->db->bind(':image_subject', $image_subject);
            $this->db->bind(':image_added_by', $user_id);
            $row = $this->db->single();
            return $row;
        }
        
        public function getImagesBetweenDates($from_date, $to_date, $user_id = NULL)
        {
            $query = "SELECT * FROM images WHERE image_date_added BETWEEN :from_date AND :to_date";
            if (isset($user_id)) {
                $query .= " AND image_added_by = :image_added_by";
            }
            $query .= " ORDER BY image_id Desc";
            $this->db->query($query);
// Bind values
            $this->db->bind(':from_date', $from_date);
            $this->db->bind(':to_date', $to_date);
            if (isset($user_id)) {
                $this->db->bind(':image_added_by', $user_id);
            }
            $results = $this->db->resultSet();
            return $results;
        }
        
        public function deleteImage($id)
        {
            $this->db->query('DELETE FROM images WHERE image_id = :image_id');
// Bind values
            $this->db->bind(':image_id', $id);

// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getImageTypes()
        {
            $query = "SELECT * FROM image_types ";
            $query .= " ORDER BY image_type_id Desc";
            $this->db->query($query);
            $results = $this->db->resultSet();
            return $results;
        }
        
        
    }