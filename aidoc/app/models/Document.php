<?php
    
    class Document
    {
        private $db;
        
        public function __construct()
        {
            $this->db = new Database;
        }
        
        public function getDocuments($user_id = NULL)
        {
            $query = "SELECT * FROM documents ";
            if (isset($user_id)) {
                $query .= " WHERE document_added_by = :document_added_by ";
            }
            $query .= " ORDER BY document_id Desc";
            $this->db->query($query);
            if (isset($user_id)) {
                $this->db->bind(':document_added_by', $user_id);
            }
            $results = $this->db->resultSet();
            return $results;
        }
        
        public function addDocument($data)
        {
            $this->db->query('INSERT INTO documents (document_language, document_subject, document_description, document_added_by, document_date_added) VALUES(:document_language, :document_subject, :document_description, :document_added_by, :document_date_added)');
// Bind values
            $this->db->bind(':document_language', $data['document_language']);
            $this->db->bind(':document_subject', $data['document_subject']);
            $this->db->bind(':document_description', $data['document_description']);
            $this->db->bind(':document_added_by', user_id());
            $this->db->bind(':document_date_added', now());
// Execute
            if ($this->db->execute()) {
                return $this->db->lastInsertId();
            } else {
                return false;
            }
        }
        
        public function updateDocument($data)
        {
            $this->db->query('UPDATE documents SET document_subject = :document_subject, document_description = :document_description WHERE document_id = :document_id');
// Bind values
            $this->db->bind(':document_subject', $data['document_subject']);
            $this->db->bind(':document_description', $data['document_description']);
            $this->db->bind(':document_id', $data['document_id']);

// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getDocumentById($id)
        {
            $this->db->query('SELECT * FROM documents
WHERE document_id = :document_id');
            $this->db->bind(':document_id', $id);
            
            $row = $this->db->single();
            
            return $row;
            
        }
        
        public function getDocumentBySubject($document_subject, $user_id)
        {
            $this->db->query('SELECT * FROM documents WHERE document_subject = :document_subject AND document_added_by = :document_added_by');
            $this->db->bind(':document_subject', $document_subject);
            $this->db->bind(':document_added_by', $user_id);
            $row = $this->db->single();
            return $row;
        }
        
        public function getDocumentsBetweenDates($from_date, $to_date, $user_id = NULL)
        {
            $query = "SELECT * FROM documents WHERE document_date_added BETWEEN :from_date AND :to_date";
            if (isset($user_id)) {
                $query .= " AND document_added_by = :document_added_by";
            }
            $query .= " ORDER BY document_id Desc";
            $this->db->query($query);
// Bind values
            $this->db->bind(':from_date', $from_date);
            $this->db->bind(':to_date', $to_date);
            if (isset($user_id)) {
                $this->db->bind(':document_added_by', $user_id);
            }
            $results = $this->db->resultSet();
            return $results;
        }
        
        public function deleteDocument($id)
        {
            $this->db->query('DELETE FROM documents WHERE document_id = :document_id');
// Bind values
            $this->db->bind(':document_id', $id);

// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        
    }