<?php
    function notification_model()
    {
        return new Notification;
    }
    
    function notificationToUser($notification, $to_user, $link)
    {
        $model = notification_model();
        $insert = $model->addNotification($notification, $to_user, $link);
        if ($insert) {
            return true;
        }
    }
    
    function addNotification($notification, $to_customer, $link)
    {
        $model = notification_model();
        $insert = $model->addClientNotification($notification, $to_customer, $link);
        if ($insert) {
            return true;
        }
    }
    
    function getUnreadNotifications()
    {
        $model = notification_model();
        $results = !empty(user_id()) ? $model->getUnreadNotifications() : $model->getUnreadClientNotifications();
        return $results;
    }
    
    function mark_notification_as_read($notification_id)
    {
        $model = notification_model();
        $result = !empty(user_id()) ? $model->markNotificationAsRead($notification_id) : $model->markClientNotificationAsRead($notification_id);
        return $result;
    }












