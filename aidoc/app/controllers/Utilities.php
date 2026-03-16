<?php
    
    #[AllowDynamicProperties]
    class Utilities extends Controller
    {
        public function __construct()
        {
            if (!isLoggedIn()) {
                redirect('users/login');
            }
            if (!isSuperAdmin()) {
                redirect(404);
                die();
            }
            require APPROOT . '/views/inc/load_models.php';
        }
        
        public function index()
        {
            redirect('dashboards');
        }
        
        public function logs()
        {
            $data = [
                'activity_logs' => out_activities()
            ];
            $this->view('utilities/logs', $data);
        }
        
        public function backup()
        {
            $all_tables = $this->utilityModel->getAllTables();
            if (isset($_POST["table"])) {
                $data = [
                    'all_tables' => $_POST["table"]
                ];
                if ($file_name = $this->utilityModel->backupDatabase($data)) {
                    force_download($file_name);
                    redirect('utilities/backup');
                    die();
                }
            } else {
                $data = [
                    'all_tables' => $all_tables
                ];
            }
            $this->view('utilities/backup', $data);
        }
        
        public function backup_uploads()
        {
            $all_tables = $this->utilityModel->getAllTables();
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                ini_set('max_execution_time', 600);
                ini_set('memory_limit', '1024M');
                if (zip_app(APPROOT . '/uploads/', $file_name = APPROOT . "/uploads_backup_on_" . date('y-m-d_H-i-s') . ".zip")) {
                    force_download($file_name);
                    unlink($file_name);
                }
                redirect('utilities/backup');
                die();
            } else {
                $data = [
                    'all_tables' => $all_tables
                ];
            }
            $this->view('utilities/backup', $data);
        }
        
        public function backup_settings()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);
                $data = [
                    'backup_database_automatically' => trim($_POST['backup_database_automatically']),
                    'delete_database_backups_older_than' => trim($_POST['delete_database_backups_older_than'])
                ];
                foreach ($data as $keys => $options) {
                    $data = [
                        'option_name' => $keys,
                        'option_value' => $options
                    ];
                    $insert = $this->settingModel->updateOptions($data);
                }
                if ($insert) {
                    addActivityLog('user', user_id(), 'backup settings_updated');
                    flash('user_message', 'settings', 'backup_settings_updated');
                } else {
                    flash('user_message', 'settings', 'backup_settings_update_failed', 'danger');
                }
                redirect('utilities/backup');
                die();
            }
            $this->view('utilities/backup', $data);
        }
        
        public function delete_db_backup()
        {
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                if (unlink(APPROOT . DATABASE_FOLDER . $_GET['backup'])) {
                    flash('user_message', 'settings', 'database_backup_deleted');
                } else {
                    flash('user_message', 'settings', 'delete_failed', 'danger');
                }
            }
            redirect('utilities/backup');
        }
        
        
    }
