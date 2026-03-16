<?php include("header.php"); ?>

<body class="box-login">
<?php include("nav.php"); ?>
<div class="box-login">
<?php
if(isset($_POST['update'])){ ?>
<?php
require_once '../config/config.php';

// Create connection
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$import_tables = TRUE;
if($import_tables){
$sql = "UPDATE options SET option_value = '2.1 build 20250517' WHERE option_name = 'system_version';";

$sql .= "UPDATE options SET option_value = '2.1 build 20250517' WHERE option_name = 'database_version';";
//1.1
$query111 = mysqli_query($conn, "SHOW TABLES LIKE 'post_comments'");
if (mysqli_num_rows($query111) == 0) {
	$sql .= "CREATE TABLE post_comments (
	post_comment_id INT(11) NOT NULL AUTO_INCREMENT,
	post_comment_added_by INT(11) NOT NULL,
	post_id INT(11) NOT NULL,
	is_customer INT(11) NULL DEFAULT NULL,
	post_comment_parent_id INT(11) NULL DEFAULT NULL,
	post_comment LONGTEXT NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
	post_comment_status_id INT(11) NOT NULL DEFAULT '1',
	post_comment_date_added DATETIME NULL DEFAULT NULL,
	PRIMARY KEY (post_comment_id));";
}
$query112 = mysqli_query($conn, "SHOW TABLES LIKE 'post_categories'");
if (mysqli_num_rows($query112) == 0) {
	$sql .= "CREATE TABLE post_categories (
	post_category_id INT(11) NOT NULL AUTO_INCREMENT,
	post_category_added_by INT(11) NOT NULL,
	post_category_name VARCHAR(255) NOT NULL COLLATE 'latin1_swedish_ci',
	post_category_slug LONGTEXT NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
	post_category_status_id INT(11) NOT NULL DEFAULT '1',
	post_category_date_added DATETIME NULL DEFAULT NULL,
	PRIMARY KEY (post_category_id));";
}
$query113 = mysqli_query($conn, "SHOW TABLES LIKE 'posts'");
if (mysqli_num_rows($query113) == 0) {
	$sql .= "CREATE TABLE posts (
	post_id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
	post_added_by BIGINT(20) UNSIGNED NOT NULL DEFAULT '1',
	post_date_added DATETIME NULL DEFAULT NULL,
	post_description LONGTEXT NOT NULL COLLATE 'utf8_general_ci',
	post_title VARCHAR(50) NOT NULL DEFAULT '' COLLATE 'utf8_general_ci',
	post_slug VARCHAR(50) NULL DEFAULT NULL COLLATE 'utf8_general_ci',
	post_status_id INT(11) NOT NULL DEFAULT '1',
	comment_status VARCHAR(20) NOT NULL DEFAULT 'open' COLLATE 'utf8_general_ci',
	post_category_id INT(11) NULL DEFAULT NULL,
	post_password VARCHAR(20) NOT NULL DEFAULT '' COLLATE 'utf8_general_ci',
	post_featured_image VARCHAR(200) NOT NULL DEFAULT '' COLLATE 'utf8_general_ci',
	to_ping TEXT NULL DEFAULT NULL COLLATE 'utf8_general_ci',
	pinged TEXT NULL DEFAULT NULL COLLATE 'utf8_general_ci',
	post_modified DATETIME NULL DEFAULT NULL,
	post_modified_gmt DATETIME NULL DEFAULT NULL,
	post_content_filtered LONGTEXT NULL DEFAULT NULL COLLATE 'utf8_general_ci',
	post_parent BIGINT(20) UNSIGNED NOT NULL DEFAULT '0',
	guid VARCHAR(255) NOT NULL DEFAULT '' COLLATE 'utf8_general_ci',
	menu_order INT(11) NOT NULL DEFAULT '0',
	post_type VARCHAR(20) NOT NULL DEFAULT 'post' COLLATE 'utf8_general_ci',
	post_mime_type VARCHAR(100) NOT NULL DEFAULT '' COLLATE 'utf8_general_ci',
	comment_count BIGINT(20) NOT NULL DEFAULT '0',
	PRIMARY KEY (post_id));";
}
$query114 = mysqli_query($conn, "SELECT * FROM navigation WHERE navigation_name = 'blog'");
if (mysqli_num_rows($query114) == 0) {
	$sql .= "INSERT INTO navigation (navigation_name, navigation_icon, navigation_order, navigation_date_added) VALUES ('blog', '<i class=\"fa-solid fa-blog\"></i>', NULL, '2023-06-12 11:03:05');";
}
$query115 = mysqli_query($conn, "SELECT * FROM payment_options WHERE payment_option = 'payhere'");
if (mysqli_num_rows($query115) == 0) {
	$sql .= "INSERT INTO payment_options (payment_option, payment_option_name, payment_option_description, payment_option_currencies, payment_option_zero_decimal_currencies, payment_option_online, payment_option_added_by, payment_option_status_id, payment_option_date_added) VALUES ('payhere', 'Payhere', NULL, 'LKR', NULL, 1, 1, 1, '2022-05-25 11:39:49');";
}
$query116 = mysqli_query($conn, "SELECT * FROM payment_options WHERE payment_option = 'paygate'");
if (mysqli_num_rows($query116) == 0) {
	$sql .= "INSERT INTO payment_options (payment_option, payment_option_name, payment_option_description, payment_option_currencies, payment_option_zero_decimal_currencies, payment_option_online, payment_option_added_by, payment_option_status_id, payment_option_date_added) VALUES ('paygate', 'Paygate', NULL, 'ZAR,EUR,USD', NULL, 1, 1, 1, '2022-05-25 11:39:49');";
}

//1.2
//SQL
$query122 = mysqli_query($conn, "SHOW COLUMNS FROM users LIKE 'user_remaining_images'");
if(!mysqli_num_rows($query122)) {
	$sql .= "ALTER TABLE users ADD COLUMN user_remaining_images INT(11) NULL DEFAULT NULL AFTER user_remaining_words;";
}
$query122 = mysqli_query($conn, "SHOW COLUMNS FROM packages LIKE 'package_images'");
if(!mysqli_num_rows($query122)) {
	$sql .= "ALTER TABLE packages ADD COLUMN package_images INT(11) NULL DEFAULT NULL AFTER package_words;";
	$sql .= "UPDATE packages SET package_images='0';";
}
$query123 = mysqli_query($conn, "SHOW COLUMNS FROM packages LIKE 'accept_images_topup'");
if(!mysqli_num_rows($query123)) {
	$sql .= "ALTER TABLE packages ADD COLUMN accept_images_topup INT(11) NULL DEFAULT NULL AFTER accept_words_topup;";
}
$query124 = mysqli_query($conn, "SHOW COLUMNS FROM topup_plans LIKE 'topup_plan_images'");
if(!mysqli_num_rows($query124)) {
	$sql .= "ALTER TABLE topup_plans ADD COLUMN topup_plan_images INT(11) NULL DEFAULT NULL AFTER topup_plan_words;";
}
$query125 = mysqli_query($conn, "SELECT * FROM navigation WHERE navigation_name = 'blog'");
if (mysqli_num_rows($query125) == 0) {
	$sql .= "INSERT INTO navigation (navigation_name, navigation_icon, navigation_order, navigation_date_added) VALUES ('images', '<i class=\"fa-solid fa-file-image\"></i>', NULL, '2023-06-30 11:37:40');";
}
$query126 = mysqli_query($conn, "SELECT * FROM openai_models WHERE openai_model = 'dall_e'");
if (mysqli_num_rows($query126) == 0) {
	$sql .= "INSERT INTO openai_models (openai_model_type, openai_model, openai_model_endpoint, openai_model_description, openai_model_tokens, openai_model_status_id) VALUES ('DALL·E', 'dall_e', '/v1/images/generations', 'A model that can generate and edit images given a natural language prompt', NULL, 1);";
}
$query127 = mysqli_query($conn, "SHOW TABLES LIKE 'images'");
if (mysqli_num_rows($query127) == 0) {
	$sql .= "CREATE TABLE images (
	image_id INT(11) NOT NULL AUTO_INCREMENT,
	image VARCHAR(255) NOT NULL COLLATE 'latin1_swedish_ci',
	image_title VARCHAR(255) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
	image_description LONGTEXT NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
	image_resolution VARCHAR(100) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
	image_added_by INT(11) NULL DEFAULT NULL,
	image_date_added DATETIME NULL DEFAULT NULL,
	PRIMARY KEY (image_id));";
}

//1.4
//SQL
$query141 = mysqli_query($conn, "SHOW COLUMNS FROM topup_plans LIKE 'topup_plan_type'");
if(!mysqli_num_rows($query141)) {
	$sql .= "ALTER TABLE topup_plans ADD COLUMN topup_plan_type VARCHAR(50) NULL DEFAULT NULL AFTER topup_plan_id, ADD COLUMN topup_plan_quantity INT NULL DEFAULT NULL AFTER topup_plan_type;";

$query142 = mysqli_query($conn, "SELECT * FROM topup_plans");
if (mysqli_num_rows($query142) > 0) {
	while($row = mysqli_fetch_assoc($query142)) {
		if(!empty($row["topup_plan_words"])){
			$topup_plan_quantity = $row["topup_plan_words"];
			$sql .= "UPDATE topup_plans SET topup_plan_type='words', topup_plan_quantity = $topup_plan_quantity;";
		}
		if(!empty($row["topup_plan_images"])){
			$topup_plan_quantity = $row["topup_plan_images"];
			$sql .= "UPDATE topup_plans SET topup_plan_type='images', topup_plan_quantity = $topup_plan_quantity;";
		}
	}
}
}
//ALTER TABLE topup_plans	DROP COLUMN topup_plan_words,	DROP COLUMN topup_plan_images;

//1.5
//SQL
$query152 = mysqli_query($conn, "SHOW COLUMNS FROM packages LIKE 'openai_images_model'");
if(!mysqli_num_rows($query152)) {
	$sql .= "ALTER TABLE packages ADD COLUMN openai_images_model VARCHAR(100) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci' AFTER openai_model;";
}

//1.6
//SQL
$query161 = mysqli_query($conn, "SHOW COLUMNS FROM subscriptions LIKE 'subscription_date_cancelled'");
if(!mysqli_num_rows($query161)) {
	$sql .= "ALTER TABLE subscriptions ADD COLUMN subscription_date_cancelled DATETIME NULL DEFAULT NULL AFTER subscription_date_activated;";
}
$query162 = mysqli_query($conn, "SHOW TABLES LIKE 'image_types'");
if (mysqli_num_rows($query162) == 0) {
	$sql .= "CREATE TABLE image_types (
	image_type_id INT(11) NOT NULL AUTO_INCREMENT,
	image_type VARCHAR(255) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
	PRIMARY KEY (image_type_id));";
	$sql .= "INSERT INTO image_types (image_type) VALUES ('png');";
	$sql .= "INSERT INTO image_types (image_type) VALUES ('jpeg');";
	$sql .= "INSERT INTO image_types (image_type) VALUES ('tiff');";
	$sql .= "INSERT INTO image_types (image_type) VALUES ('gif');";
	$sql .= "INSERT INTO image_types (image_type) VALUES ('webp');";
	$sql .= "INSERT INTO image_types (image_type) VALUES ('heif');";
	$sql .= "INSERT INTO image_types (image_type) VALUES ('bmp');";
	$sql .= "INSERT INTO image_types (image_type) VALUES ('avif');";
}
$query163 = mysqli_query($conn, "SELECT * FROM options WHERE option_name = 'payout_prefix'");
if (mysqli_num_rows($query163) == 0) {
	$sql .= "INSERT INTO options (option_name, option_value, option_autoload) VALUES ('payout_prefix','PYT', 1);";
}


//1.7
//moved to 2.0

//1.8
$query181 = mysqli_query($conn, "SHOW TABLES LIKE 'coinbase_settings'");
if (mysqli_num_rows($query181) == 0) {
$sql .= "CREATE TABLE coinbase_settings (
	coinbase_id INT(11) NOT NULL AUTO_INCREMENT,
	coinbase_status INT(11) NULL DEFAULT NULL,
	coinbase_url VARCHAR(255) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
	coinbase_api_key VARCHAR(255) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
	PRIMARY KEY (coinbase_id));";
$sql .= "INSERT INTO coinbase_settings (coinbase_status, coinbase_url, coinbase_api_key) VALUES (1, 'https://api.commerce.coinbase.com', NULL);";
$sql .= "INSERT INTO coinbase_settings (coinbase_status, coinbase_url, coinbase_api_key) VALUES (0, 'https://api.commerce.coinbase.com', NULL);";

}
$query182 = mysqli_query($conn, "SHOW TABLES LIKE 'stable_diffusion_engines'");
if (mysqli_num_rows($query182) == 0) {
$sql .= "CREATE TABLE stable_diffusion_engines (
	stable_diffusion_engine_id INT(11) NOT NULL AUTO_INCREMENT,
	stable_diffusion_engine VARCHAR(255) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
	stable_diffusion_engine_slug VARCHAR(255) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
	PRIMARY KEY (stable_diffusion_engine_id));";
}
$query183 = mysqli_query($conn, "SHOW COLUMNS FROM users LIKE 'two_factor_authentication'");
if(!mysqli_num_rows($query183)) {
	$sql .= "ALTER TABLE users
	ADD COLUMN user_otp INT NULL DEFAULT NULL AFTER new_pass_key_requested,
	ADD COLUMN two_factor_authentication VARCHAR(255) NULL DEFAULT NULL AFTER user_otp;";
}
$query184 = mysqli_query($conn, "SELECT * FROM options WHERE option_name = 'stable_diffusion_engine_slug'");
if (mysqli_num_rows($query184) == 0) {
	$sql .= "INSERT INTO options (option_name, option_value, option_autoload) VALUES ('stable_diffusion_engine_slug', 'stable-diffusion-xl-1024-v1-0', 1);";
}
$query185 = mysqli_query($conn, "SELECT * FROM options WHERE option_name = 'stable_diffusion_api_key'");
if (mysqli_num_rows($query185) == 0) {
	$sql .= "INSERT INTO options (option_name, option_value, option_autoload) VALUES ('stable_diffusion_api_key', 'API KEY', 1);";
}
$query186 = mysqli_query($conn, "SELECT * FROM options WHERE option_name = 'coinbase_live_enabled'");
if (mysqli_num_rows($query186) == 0) {
	$sql .= "INSERT INTO options (option_name, option_value, option_autoload) VALUES ('coinbase_live_enabled', '0', 1);";
}
$query187 = mysqli_query($conn, "SELECT * FROM options WHERE option_name = 'coinbase_label'");
if (mysqli_num_rows($query187) == 0) {
	$sql .= "INSERT INTO options (option_name, option_value, option_autoload) VALUES ('coinbase_label', 'Pay with Coinbase', 1);";
}
$query188 = mysqli_query($conn, "SELECT * FROM payment_options WHERE payment_option = 'coinbase'");
if (mysqli_num_rows($query188) == 0) {
	$sql .= "INSERT INTO payment_options (payment_option, payment_option_name, payment_option_description, payment_option_currencies, payment_option_zero_decimal_currencies, payment_option_online, payment_option_added_by, payment_option_status_id, payment_option_date_added) VALUES ('coinbase', 'Coinbase', NULL, 'USD', NULL, 1, 1, 1, '2022-05-25 11:39:49');";
}

$query191 = mysqli_query($conn, "SHOW COLUMNS FROM packages LIKE 'accept_words_model_selection'");
if(!mysqli_num_rows($query191)) {
	$sql .= "ALTER TABLE packages ADD COLUMN accept_words_model_selection INT(11) NULL DEFAULT NULL AFTER accept_images_topup;";
}
$query192 = mysqli_query($conn, "SHOW COLUMNS FROM packages LIKE 'accept_images_model_selection'");
if(!mysqli_num_rows($query192)) {
	$sql .= "ALTER TABLE packages ADD COLUMN accept_images_model_selection INT(11) NULL DEFAULT NULL AFTER accept_words_model_selection;";
}

//2.0
$query201 = mysqli_query($conn, "SELECT openai_model_id FROM openai_models");
if(mysqli_num_rows($query201)) {
	$sql .= "DROP TABLE openai_models;";
	$sql .= "CREATE TABLE openai_models (
	openai_model_id INT(10) NOT NULL AUTO_INCREMENT,
	openai_model_vendor VARCHAR(255) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
	openai_model_type VARCHAR(255) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
	openai_model_usage_type VARCHAR(255) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
	openai_model VARCHAR(255) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
	openai_model_endpoint VARCHAR(255) NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
	openai_model_description LONGTEXT NULL DEFAULT NULL COLLATE 'latin1_swedish_ci',
	openai_model_tokens INT(10) NULL DEFAULT NULL,
	openai_model_status_id INT(10) NULL DEFAULT NULL,
	PRIMARY KEY (openai_model_id));";
	
	$sql .= "INSERT INTO openai_models (openai_model_vendor, openai_model_type, openai_model_usage_type, openai_model, openai_model_endpoint, openai_model_description, openai_model_tokens, openai_model_status_id) VALUES ('openai', 'GPT-3.5', 'chat', 'gpt-3.5-turbo', '/v1/chat/completions', 'The latest GPT-3.5 Turbo model with higher accuracy at responding in requested formats and a fix for a bug which caused a text encoding issue for non-English language function calls.', 4096, 1);";
	$sql .= "INSERT INTO openai_models (openai_model_vendor, openai_model_type, openai_model_usage_type, openai_model, openai_model_endpoint, openai_model_description, openai_model_tokens, openai_model_status_id) VALUES ('openai', 'GPT-4', 'chat', 'gpt-4', '/v1/chat/completions', 'More capable than any GPT-3.5 model, able to do more complex tasks, and optimized for chat. Will be updated with our latest model iteration.', 8192, 1);";
	$sql .= "INSERT INTO openai_models (openai_model_vendor, openai_model_type, openai_model_usage_type, openai_model, openai_model_endpoint, openai_model_description, openai_model_tokens, openai_model_status_id) VALUES ('openai', 'GPT-4', 'chat', 'gpt-4-turbo', '/v1/chat/completions', 'The latest GPT-4 Turbo model with vision capabilities. Vision requests can now use JSON mode and function calling. Currently points to gpt-4-turbo-2024-04-09', 32768, 1);";
	$sql .= "INSERT INTO openai_models (openai_model_vendor, openai_model_type, openai_model_usage_type, openai_model, openai_model_endpoint, openai_model_description, openai_model_tokens, openai_model_status_id) VALUES ('openai', 'DALL·E', 'images', 'dall-e', '/v1/images/generations', 'A model that can generate and edit images given a natural language prompt', NULL, 1);";
	$sql .= "INSERT INTO openai_models (openai_model_vendor, openai_model_type, openai_model_usage_type, openai_model, openai_model_endpoint, openai_model_description, openai_model_tokens, openai_model_status_id) VALUES ('openai', 'DALL·E 2', 'images', 'dall-e-2', '/v1/images/generations', 'The previous DALL·E model released in Nov 2022. The 2nd iteration of DALL·E with more realistic, accurate, and 4x greater resolution images than the original model.', NULL, 1);";
	$sql .= "INSERT INTO openai_models (openai_model_vendor, openai_model_type, openai_model_usage_type, openai_model, openai_model_endpoint, openai_model_description, openai_model_tokens, openai_model_status_id) VALUES ('openai', 'DALL·E 3', 'images', 'dall-e-3', '/v1/images/generations', 'The latest DALL·E model released in Nov 2023.', NULL, 1);";
	$sql .= "INSERT INTO openai_models (openai_model_vendor, openai_model_type, openai_model_usage_type, openai_model, openai_model_endpoint, openai_model_description, openai_model_tokens, openai_model_status_id) VALUES ('openai', 'GPT-4o', 'chat', 'gpt-4o', '/v1/chat/completions', 'Our high-intelligence flagship model for complex, multi-step tasks. GPT-4o is cheaper and faster than GPT-4 Turbo.', 128000, 1);";
	$sql .= "INSERT INTO openai_models (openai_model_vendor, openai_model_type, openai_model_usage_type, openai_model, openai_model_endpoint, openai_model_description, openai_model_tokens, openai_model_status_id) VALUES ('openai', 'GPT-4o-mini', 'chat', 'gpt-4o-mini', '/v1/chat/completions', 'Our affordable and intelligent small model for fast, lightweight tasks. GPT-4o mini is cheaper and more capable than GPT-3.5 Turbo. Currently points to gpt-4o-mini-2024-07-18.', 128000, 1);";
	$sql .= "INSERT INTO openai_models (openai_model_vendor, openai_model_type, openai_model_usage_type, openai_model, openai_model_endpoint, openai_model_description, openai_model_tokens, openai_model_status_id) VALUES ('deepseek', 'DeepSeek Chat', 'chat', 'deepseek-chat', 'https://api.deepseek.com/chat/completions', NULL, 8000, 1);";
	$sql .= "INSERT INTO openai_models (openai_model_vendor, openai_model_type, openai_model_usage_type, openai_model, openai_model_endpoint, openai_model_description, openai_model_tokens, openai_model_status_id) VALUES ('deepseek', 'DeepSeek Reasoner', 'chat', 'deepseek-reasoner', 'https://api.deepseek.com/chat/completions', NULL, 8000, 1);";
	$sql .= "INSERT INTO openai_models (openai_model_vendor, openai_model_type, openai_model_usage_type, openai_model, openai_model_endpoint, openai_model_description, openai_model_tokens, openai_model_status_id) VALUES ('gemini', 'Gemini 2.0 flash', 'chat', 'gemini-2.0-flash', 'https://generativelanguage.googleapis.com/v1beta/models', NULL, 8000, 1);";
	$sql .= "INSERT INTO openai_models (openai_model_vendor, openai_model_type, openai_model_usage_type, openai_model, openai_model_endpoint, openai_model_description, openai_model_tokens, openai_model_status_id) VALUES ('gemini', 'Gemini 2.0 flash exp image generation', 'images', 'gemini-2.0-flash-exp-image-generation', 'https://generativelanguage.googleapis.com/v1beta/models', NULL, 8000, 1);";
	$sql .= "INSERT INTO openai_models (openai_model_vendor, openai_model_type, openai_model_usage_type, openai_model, openai_model_endpoint, openai_model_description, openai_model_tokens, openai_model_status_id) VALUES ('xai', 'Grok 2', 'chat', 'grok-2-1212', 'https://api.x.ai', NULL, 8000, 1);";
	$sql .= "INSERT INTO openai_models (openai_model_vendor, openai_model_type, openai_model_usage_type, openai_model, openai_model_endpoint, openai_model_description, openai_model_tokens, openai_model_status_id) VALUES ('anthropic', 'Claude 3.7 Sonnet', 'chat', 'claude-3-7-sonnet-latest', 'https://api.anthropic.com', NULL, 8000, 1);";
	$sql .= "INSERT INTO openai_models (openai_model_vendor, openai_model_type, openai_model_usage_type, openai_model, openai_model_endpoint, openai_model_description, openai_model_tokens, openai_model_status_id) VALUES ('anthropic', 'Claude 3.5 Haiku', 'chat', 'claude-3-5-haiku-latest', 'https://api.anthropic.com', NULL, 8000, 1);";
	$sql .= "INSERT INTO openai_models (openai_model_vendor, openai_model_type, openai_model_usage_type, openai_model, openai_model_endpoint, openai_model_description, openai_model_tokens, openai_model_status_id) VALUES ('gemini_imagen', 'Imagen 3.0', 'images', 'imagen-3.0-generate-002', 'https://generativelanguage.googleapis.com/v1beta/models', NULL, 8000, 1);";
	$sql .= "INSERT INTO openai_models (openai_model_vendor, openai_model_type, openai_model_usage_type, openai_model, openai_model_endpoint, openai_model_description, openai_model_tokens, openai_model_status_id) VALUES ('xai', 'Grok 2 Image', 'images', 'grok-2-image', 'https://api.x.ai/v1/images/generations', NULL, 8000, 1);";
}

$query202 = mysqli_query($conn, "SELECT * FROM options WHERE option_name = 'gemini_api_key'");
if (mysqli_num_rows($query202) == 0) {
	$sql .= "INSERT INTO options (option_name, option_value, option_autoload) VALUES ('gemini_api_key', 'API KEY', 1);";
}
$query203 = mysqli_query($conn, "SELECT * FROM options WHERE option_name = 'deepseek_api_key'");
if (mysqli_num_rows($query203) == 0) {
	$sql .= "INSERT INTO options (option_name, option_value, option_autoload) VALUES ('deepseek_api_key', 'API KEY', 1);";
}
$query204 = mysqli_query($conn, "SELECT * FROM options WHERE option_name = 'xai_api_key'");
if (mysqli_num_rows($query204) == 0) {
	$sql .= "INSERT INTO options (option_name, option_value, option_autoload) VALUES ('xai_api_key', 'API KEY', 1);";
}
$query205 = mysqli_query($conn, "SELECT * FROM options WHERE option_name = 'anthropic_api_key'");
if (mysqli_num_rows($query205) == 0) {
	$sql .= "INSERT INTO options (option_name, option_value, option_autoload) VALUES ('anthropic_api_key', 'API KEY', 1);";
}
$query206 = mysqli_query($conn, "SELECT * FROM options WHERE option_name = 'anthropic_version'");
if (mysqli_num_rows($query206) == 0) {
	$sql .= "INSERT INTO options (option_name, option_value, option_autoload) VALUES ('anthropic_version', '2023-06-01', 1);";
}

$query207 = mysqli_query($conn, "SELECT * FROM email_templates WHERE email_type = 'OTP'");
if (mysqli_num_rows($query207) == 0) {
	$sql .= "INSERT INTO email_templates (item, email_type, email_subject, email_message, email_template_status, sms_message, sms_template_status) VALUES ('users', 'OTP', 'One-Time Password', '<p>Dear {firstname}&nbsp;{lastname},</p> Your OTP is {otp}', 1, 'Your OTP is {otp}', 0);";
}

if(mysqli_multi_query($conn, $sql)){
$myfilea = fopen(APPROOT.UPDATES_FOLDER."aidoc.txt", "w") or die("Error creating <code>aidoc.txt</code> file");
$txt = "system:2.1 build 20250517";
$txt .= "\r\n";
$txt .="database:2.1 build 20250517";
fwrite($myfilea, $txt);
fclose($myfilea);
echo "<div class='text-center'><h1 class='ti-check block text-primary'>Congratulations!</h1></div> <hr><h3>System update is complete.</h3>";
echo "<h4>Delete the folder named <code>install</code> from the system <i><u>manually</u></i> for security purposes</h4>";
echo "<hr>";
?>
<a href="<?php echo URLROOT; ?>/users/login"><button class="btn btn-primary btn-o next-step btn-wide pull-right"><?php echo( 'Login' ); ?> <i class="fa fa-arrow-circle-right"></i></button></a>

<?php
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}

mysqli_close($conn);
?>
</div>
<?php
}else{
header("Location:requirements.php?step=1");
}
}
?>
</body>
?>