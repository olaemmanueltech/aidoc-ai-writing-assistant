<?php
    
    #[AllowDynamicProperties]
    class Cronjobs extends Controller
    {
        public function __construct()
        {
            require APPROOT . '/views/inc/load_models.php';
        }
        
        public function index()
        {
                if (isset($_GET['option']) && ($_GET['option']) == "run_cronjob") {
                    if (getOption('backup_database_automatically') == '1') {
                        $Tables_in_mybizcmsthree = 'Tables_in_' . DB_NAME;
                        $all_tables = $this->utilityModel->getAllTables();
                        $data = [
                            'all_tables' => $all_tables
                        ];
                        foreach ($data['all_tables'] as $table) {
                            $tables[] = $table->$Tables_in_mybizcmsthree;
                        }
                        $data = [
                            'all_tables' => $tables
                        ];
                        $this->utilityModel->backupDatabase($data);
                    }

//Delete backups
                    $dir = APPROOT . DATABASE_FOLDER;
                    if (is_dir($dir)) {
                        if ($dh = opendir($dir)) {
                            while (($file = readdir($dh)) !== false) {
                                if (($file == '.') || ($file == '..')) {
                                
                                } else {
                                    $delete_database_backups_older_than = $this->settingModel->getOptions('delete_database_backups_older_than');
                                    if ($delete_database_backups_older_than->option_value != 0) {
                                        if (((strtotime(now()) - strtotime(date("Y-m-d H:i:s", filemtime($dir . $file)))) / 86400) > $delete_database_backups_older_than->option_value) {
                                            unlink($dir . $file);
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
                $dataX = [
                    'option_name' => 'last_cronjob',
                    'option_value' => now()
                ];
                $this->settingModel->updateOptions($dataX);
            $this->view('cronjobs/index');
        }
        
        
    }