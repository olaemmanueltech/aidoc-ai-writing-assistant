<?php
    
    class Notification
    {
        private $db;
        
        public function __construct()
        {
            $this->db = new Database;
        }
        
        public function getNotifications()
        {
            $query = "SELECT * FROM notifications";
            $query .= " WHERE to_user_id = :to_user_id";
            $query .= " ORDER BY notification_id Desc";
            $this->db->query($query);
// Bind values
            $this->db->bind(':to_user_id', user_id());
            $results = $this->db->resultSet();
            return $results;
        }
        
        public function getClientNotifications()
        {
            $query = "SELECT * FROM notifications";
            $query .= " WHERE to_customer_id = :to_customer_id";
            $query .= " ORDER BY notification_id Desc";
            $this->db->query($query);
// Bind values
            $this->db->bind(':to_customer_id', customer_id());
            $results = $this->db->resultSet();
            return $results;
        }
        
        public function getNotificationById($id)
        {
            $this->db->query('SELECT * FROM notifications WHERE notification_id = :notification_id');
            $this->db->bind(':notification_id', $id);
            $row = $this->db->single();
            return $row;
        }
        
        public function addNotification($notification, $to_user, $link)
        {
            $this->db->query('INSERT INTO notifications (notification_uid, notification_date_added, notification_description, notification_added_by, to_user_id, link) VALUES(:notification_uid, :notification_date_added, :notification_description, :notification_added_by, :to_user_id, :link)');
// Bind values
            $this->db->bind(':notification_uid', uid());
            $this->db->bind(':notification_date_added', now());
            $this->db->bind(':notification_description', $notification);
            $this->db->bind(':notification_added_by', !empty(user_id()) ? user_id() : NULL);
            $this->db->bind(':to_user_id', $to_user);
            $this->db->bind(':link', $link);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function addClientNotification($notification, $to_customer, $link)
        {
            $this->db->query('INSERT INTO notifications (notification_uid, notification_date_added, notification_description, notification_added_by, to_customer_id, link) VALUES(:notification_uid, :notification_date_added, :notification_description, :notification_added_by, :to_customer_id, :link)');
// Bind values
            $this->db->bind(':notification_uid', uid());
            $this->db->bind(':notification_date_added', now());
            $this->db->bind(':notification_description', $notification);
            $this->db->bind(':notification_added_by', !empty(user_id()) ? user_id() : NULL);
            $this->db->bind(':to_customer_id', $to_customer);
            $this->db->bind(':link', $link);
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function getUnreadNotifications()
        {
            $this->db->query("SELECT * FROM notifications
WHERE to_user_id = :to_user_id 
AND is_notification_read = :is_notification_read 
ORDER BY notification_id Desc");
//Bind values
            $this->db->bind(':to_user_id', user_id());
            $this->db->bind(':is_notification_read', 0);
            $results = $this->db->resultSet();
            return $results;
        }
        
        public function getUnreadClientNotifications()
        {
            $this->db->query("SELECT * FROM notifications
WHERE to_customer_id = :to_customer_id 
AND is_notification_read = :is_notification_read 
ORDER BY notification_id Desc");
//Bind values
            $this->db->bind(':to_customer_id', customer_id());
            $this->db->bind(':is_notification_read', 0);
            $results = $this->db->resultSet();
            return $results;
        }
        
        public function markNotificationAsRead($notification_id)
        {
            $this->db->query('UPDATE notifications SET is_notification_read = :is_notification_read WHERE notification_id = :notification_id AND to_user_id = :to_user_id');
// Bind values
            $this->db->bind(':is_notification_read', 1);
            $this->db->bind(':notification_id', $notification_id);
            $this->db->bind(':to_user_id', user_id());
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        public function markClientNotificationAsRead($notification_id)
        {
            $this->db->query('UPDATE notifications SET is_notification_read = :is_notification_read WHERE notification_id = :notification_id AND to_customer_id = :to_customer_id');
// Bind values
            $this->db->bind(':is_notification_read', 1);
            $this->db->bind(':notification_id', $notification_id);
            $this->db->bind(':to_customer_id', customer_id());
// Execute
            if ($this->db->execute()) {
                return true;
            } else {
                return false;
            }
        }
        
        
    }