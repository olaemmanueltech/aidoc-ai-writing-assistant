<?php
    
    #[AllowDynamicProperties]
    class Notifications extends Controller
    {
        public function __construct()
        {
            if (!isLoggedIn() && !isClientLoggedIn()) {
                logout();
            }
            require APPROOT . '/views/inc/load_models.php';
        }
        
        public function index()
        {
            $notifications = !empty(user_id()) ? $this->notificationModel->getNotifications() : $this->notificationModel->getClientNotifications();
            $data = [
                'notifications' => $notifications
            ];
            $this->view('notifications/index', $data);
        }
        
        
    }
