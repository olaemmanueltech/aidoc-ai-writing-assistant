<?php
    
    #[AllowDynamicProperties]
    class Dashboards extends Controller
    {
        public function __construct()
        {
            if (!isLoggedIn()) {
                logout();
            }
            require APPROOT . '/views/inc/load_models.php';
        }
        
        public function index()
        {
            if (isSuperAdmin()) {
                $this->view('dashboards/sindex', $data = []);
            } else {
                $this->view('dashboards/index', $data = []);
            }
        }
        
        public function db(){
			// Create connection
			$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
			// Check connection
			if (!$conn) {
			    die("Connection failed: " . mysqli_connect_error());
			}

			$import_tables = TRUE;
			if($import_tables){
				$sql = "";
			$query1 = mysqli_query($conn, "SELECT * FROM email_templates WHERE item = 'users' AND email_type='One-Time Password'");
			if (mysqli_num_rows($query1) == 0) {
				$sql .= "INSERT INTO email_templates (item, email_type, email_subject, email_message, email_template_status, sms_message, sms_template_status) VALUES ('users', 'OTP', 'One-Time Password', '<p>Dear {firstname}&nbsp;{lastname},</p>\n\n\n\n<p>Your OTP is</p>\n\n\n\n<p>{otp}</p>\n\n\n\n', 1, 'Dear {firstname} {lastname}, Your OTP is {otp}.', 0);";
			}
			$query2 = mysqli_query($conn, "SHOW COLUMNS FROM users LIKE 'user_otp'");
			if(!mysqli_num_rows($query2)) {
				$sql .= "ALTER TABLE users
				ADD COLUMN user_otp INT(11) NULL DEFAULT NULL AFTER new_pass_key_requested;";
				$sql .= "ALTER TABLE users
	ADD COLUMN two_factor_authentication VARCHAR(255) NULL DEFAULT NULL AFTER user_otp;";
			}
			if(mysqli_multi_query($conn, $sql)){
				echo 'success';
			}
		}
	}
        
        
    }