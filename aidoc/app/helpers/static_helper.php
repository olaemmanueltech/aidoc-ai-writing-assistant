<?php
// Unique id generator (uid) 8 alpha-numeric characters
    function uid($no_of_characters = NULL)
    {
        if (isset($no_of_characters)) {
            return substr(base_convert(sha1(uniqid(mt_rand())), 16, 36), 0, $no_of_characters);
        } else {
            return substr(base_convert(sha1(uniqid(mt_rand())), 16, 36), 0, 8);
        }
    }
    
    function generate_key_string()
    {
        $tokens = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $segment_chars = 5;
        $num_segments = 4;
        $key_string = '';
        for ($i = 0; $i < $num_segments; $i++) {
            $segment = '';
            
            for ($j = 0; $j < $segment_chars; $j++) {
                $segment .= $tokens[rand(0, 35)];
            }
            $key_string .= $segment;
            if ($i < ($num_segments - 1)) {
                $key_string .= '-';
            }
        }
        return $key_string;
    }
    
    function generate_otp($length = 4)
    {
        $alphabet = "0123456789";
        $otp = "";
        for ($i = 0; $i < $length; $i++) {
            $otp .= $alphabet[rand(0, strlen($alphabet) - 1)];
        }
        return $otp;
    }

//IP address
    function ip_address()
    {
        $ip_address = '';
        if (getenv('HTTP_CLIENT_IP')) {
            $ip_address = getenv('HTTP_CLIENT_IP');
        } elseif (getenv('HTTP_X_FORWARDED_FOR')) {
            $ip_address = getenv('HTTP_X_FORWARDED_FOR');
        } elseif (getenv('HTTP_X_FORWARDED')) {
            $ip_address = getenv('HTTP_X_FORWARDED');
        } elseif (getenv('HTTP_FORWARDED_FOR')) {
            $ip_address = getenv('HTTP_FORWARDED_FOR');
        } elseif (getenv('HTTP_FORWARDED')) {
            $ip_address = getenv('HTTP_FORWARDED');
        } elseif (getenv('REMOTE_ADDR')) {
            $ip_address = getenv('REMOTE_ADDR');
        } else {
            $ip_address = 'UNKNOWN';
        }
        return $ip_address;
    }

//Get protocol
    function protocol()
    {
        if (isset($_SERVER['HTTPS']) &&
            ($_SERVER['HTTPS'] == 'on' || $_SERVER['HTTPS'] == 1) ||
            isset($_SERVER['HTTP_X_FORWARDED_PROTO']) &&
            $_SERVER['HTTP_X_FORWARDED_PROTO'] == 'https') {
            $protocol = 'https://';
        } else {
            $protocol = 'http://';
        }
        return $protocol;
    }

//Get complete Url
    function completeUrl()
    {
        return protocol() . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
    }
    
    function url_without_urlroot($url = NULL)
    {
        if (isset($url)) {
            return str_replace(URLROOT . '/', '', $url);
        } else {
            return str_replace(URLROOT . '/', '', completeUrl());
        }
    }
    
    function getExplodedUrl()
    {
        if (isset($_GET['url'])) {
            $url = rtrim($_GET['url'], '/');
            $url = filter_var($url, FILTER_SANITIZE_URL);
            $url = explode('/', $url);
            return $url;
        }
    }
    
    function itemsPrefixed()
    {
        return array('subscription', 'topup');
    }
    
    function empty_stdclass($item)
    {
        $row = new stdClass;
        $row->$item = '-';
        return $row;
    }
    
    /*function to_stdclass($array){
        $object = new stdClass;
        foreach($array as $key=>$value){
            if(is_array($value)){
                $value = toObject($value);
            }
            $object->$key = $value;
        }
        return $value;
    }*/
    
    function to_stdclass($array)
    {
        $value = json_decode(json_encode($array), FALSE);
        return $value;
    }
    
    function text_number_only($string)
    {
        if (preg_match('/^[a-zA-Z\d]+$/', $string)) {
            return $string;
        } else {
            return '';
        }
    }
    
    function html_decode($string)
    {
        if (getOption('htmlentities_decode_enabled')) {
            $string = $string;
        } else {
            $string = htmlentities($string);
        }
        return $string;
    }
    
    function decode_text($string, $language)
    {
        if ($language == 'arabic') {
            $string = preg_replace('/\\\u([0-9a-z]{4})/i', '&#x$1;', str_replace('%u', '\u', $string));
        } else {
            $string = html_decode($string);
        }
        return $string;
    }

//Time now
    function now()
    {
        return date('Y-m-d H:i:s');
    }

//Today
    function today()
    {
        return date('Y-m-d');
    }

//Year
    function year()
    {
        return date('Y');
    }

//Today start
    function today_start()
    {
        return date("Y-m-d") . ' 00:00:00';
    }

//Today end
    function today_end()
    {
        return date("Y-m-d") . ' 23:59:59';
    }

//Yesterday start
    function yesterday_start()
    {
        return date("Y-m-d", strtotime('-1 days')) . ' 00:00:00';
    }

//Yesterday end
    function yesterday_end()
    {
        return date("Y-m-d", strtotime('-1 days')) . ' 23:59:59';
    }

//Week start
    function week_start()
    {
        return date("Y-m-d", strtotime('monday this week'));
    }

//Week end
    function week_end()
    {
        return date("Y-m-d", strtotime("sunday this week"));
    }

//Last Week start
    function last_week_start()
    {
        return date("Y-m-d", strtotime('monday last week'));
    }

//Week end
    function last_week_end()
    {
        return date("Y-m-d", strtotime("sunday last week"));
    }

//Month start
    function month_start()
    {
        return date("Y-m-d", strtotime('first day of this month'));
    }

//Month end
    function month_end()
    {
        return date("Y-m-d", strtotime("last day of this month"));
    }

//Last Month start
    function last_month_start()
    {
        return date("Y-m-d", strtotime('first day of last month'));
    }

//Last Month end
    function last_month_end()
    {
        return date("Y-m-d", strtotime("last day of last month"));
    }

//Year start
    function year_start()
    {
        return date("Y-m-d", strtotime('first day of January'));
    }

//Year end
    function year_end()
    {
        return date("Y-m-d", strtotime("last day of December"));
    }

//Number of seconds in a day
    function no_of_seconds_in_a_day()
    {
        return 24 * 60 * 60;
    }

//Is date valid
    function is_date_valid($date)
    {
        $out = "Valid";
//Check the length of the entered Date value
        if ((strlen($date) < 10) or (strlen($date) > 10)) {
            $out = "Enter the date in 'yyyy-mm-dd' format 1";
        } else {
//The entered value is checked for proper Date format
            if ((substr_count($date, "-")) <> 2) {
                $out = "Enter the date in 'yyyy-mm-dd' format 2";
            } else {
                $pos = strpos($date, "-");
                $year = substr($date, 0, ($pos));
                $result = preg_match("/^[0-9]+$/", $year, $trashed);
                if (!($result)) {
                    $out = "Enter a Valid year";
                } else {
                    if (($year < 1900) or ($year > 2200)) {
                        $out = "Enter a year between 1900-2200";
                    }
                }
                $month = substr($date, ($pos + 1), ($pos - 2));
                if (($month <= 0) or ($month > 12)) {
                    $out = "Enter a Valid Month";
                } else {
                    $result = preg_match("/^[0-9]+$/", $month, $trashed);
                    if (!($result)) {
                        $out = "Enter a Valid Month";
                    }
                }
                $date = substr($date, ($pos - 6), ($pos));
                $result = preg_match("/^[0-9]+$/", $date, $trashed);
                if (!($result)) {
                    $out = "Enter a Valid Date";
                } else {
                    if (($date <= 0) or ($date > 31)) {
                        $out = "Enter a Valid Date";
                    }
                }
            }
        }
        if ($out == "Valid") {
            return true;
        } else {
            return false;
        }
    }
    
    function item_slug($text)
    {
        $divider = '_';
        // replace non letter or digits by divider
        $text = preg_replace('~[^\pL\d]+~u', $divider, $text);
        
        // transliterate
        $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
        
        // remove unwanted characters
        $text = preg_replace('~[^-\w]+~', '', $text);
        
        // trim
        $text = trim($text, $divider);
        
        // remove duplicate divider
        $text = preg_replace('~-+~', $divider, $text);
        
        // lowercase
        $text = strtolower($text);
        
        if (empty($text)) {
            return 'n-a';
        }
        
        return $text;
    }
    
    function month_names()
    {
        return array('January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December');
    }
    
    function month_short_names()
    {
        return array('Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec');
    }
    
    function week_names()
    {
        return array('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday');
    }
    
    function week_short_names()
    {
        return array('Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun');
    }

//Default date format
    function dateFormat($date)
    {
        $date = date(getOption('default_date_format'), strtotime($date));
        if (!function_exists('use_db')) {
            $date = str_replace(array_merge(month_names(), month_short_names(), week_names(), week_short_names()), array_merge(label('month_names'), label('month_short_names'), label('week_names'), label('week_short_names')), $date);
        }
        return $date;
    }

//Valid date format characters
    function validDateFormatCharacters()
    {
        return array('d', 'j', 'D', 'l', 'm', 'n', 'M', 'F', 'y', 'Y');
    }

//Default datetime format
    function dateTimeFormat($datetime)
    {
        $datetime = date(getOption('default_datetime_format'), strtotime($datetime));
        if (!function_exists('use_db')) {
            $datetime = str_replace(array_merge(month_names(), month_short_names(), week_names(), week_short_names()), array_merge(label('month_names'), label('month_short_names'), label('week_names'), label('week_short_names')), $datetime);
        }
        return $datetime;
    }

//Valid datetime format characters
    function validDateTimeFormatCharacters()
    {
        return array('g', 'h', 'G', 'H', 'a', 'A', 'i', 's');
    }
    
    function onlyLetters($string)
    {
        return preg_replace('/[^a-z]/i', '', $string);
    }

//File size
    function customFileSize($filesize)
    {
        if ($filesize >= 1073741824) {
            $size = number_format($filesize / 1073741824) . " GB";
        } elseif ($filesize >= 1048576) {
            $size = number_format($filesize / 1048576) . " MB";
        } elseif ($filesize >= 1024) {
            $size = number_format($filesize / 1024) . " KB";
        } else {
            $size = number_format($filesize) . " B";
        }
        return $size;
    }
    
    function percentage($amount, $total, $decimals = NULL)
    {
        if ($total == 0) {
            $count = 100;
        } else {
            $count1 = $amount / $total;
            $count2 = $count1 * 100;
            $count = number_format($count2, $decimals);
        }
        return $count;
    }
    
    function no_records($controller)
    {
        return label('no') . ' ' . label(strtolower($controller)) . ' ' . label('found');
    }
    
    function last_day($duration, $duration_type)
    {
        $last_day = date("Y-m-d H:i:s", strtotime('+' . $duration . ' ' . $duration_type));
        return $last_day;
    }
    
    function dueDateMessage($end_date)
    {
        $from_now = (strtotime($end_date) - strtotime(now())) / 86400;
        if ($end_date == today()) {
            $msg = 'due date is today';
        } elseif ($end_date < today() && $end_date != today()) {
            $msg = 'due date was ' . $end_date . ' ' . round(abs($from_now)) . ' days ago';
        } elseif ($end_date > today() && $end_date != today()) {
            $msg = 'due date is ' . $end_date . ' ' . round($from_now) . ' days to go';
        }
        return $msg;
    }
    
    function dueDateCalc($end_date)
    {
        $from_now = (strtotime($end_date) - strtotime(now())) / 86400;
        if ($from_now == 0) {
            $from_now = 0;
        } elseif ($from_now < 0) {
            $from_now = $from_now;
        } elseif ($from_now > 0) {
            $from_now = $from_now;
        }
        return $from_now;
    }
    
    function unlinkUploads($folder, $file)
    {
        if (unlink(APPROOT . UPLOADS_FOLDER . $folder . '/' . $file)) {
            return true;
        } else {
            return false;
        }
    }
    
    function companyPath($company_logo)
    {
        if (($company_logo != 'default_company.png') && (file_exists(APPROOT . COMPANY_FOLDER . $company_logo))) {
            $profilePath = URLROOT . "/app" . COMPANY_FOLDER . $company_logo;
        } else {
            $profilePath = URLROOT . DEFAULT_IMAGES_FOLDER . 'default_company.png';
        }
        return $profilePath;
    }
    
    function systemPath($system_logo)
    {
        if (($system_logo != 'default_logo.png') && (file_exists(APPROOT . COMPANY_FOLDER . $system_logo))) {
            $profilePath = URLROOT . "/app" . COMPANY_FOLDER . $system_logo;
        } else {
            $profilePath = URLROOT . DEFAULT_IMAGES_FOLDER . 'default_logo.png';
        }
        return $profilePath;
    }
    
    function faviconPath($system_favicon)
    {
        if (($system_favicon != 'default_favicon.png') && (file_exists(APPROOT . COMPANY_FOLDER . $system_favicon))) {
            $profilePath = URLROOT . "/app" . COMPANY_FOLDER . $system_favicon;
        } else {
            $profilePath = URLROOT . DEFAULT_IMAGES_FOLDER . 'default_favicon.png';
        }
        return $profilePath;
    }
    
    function profilePath($profile_image, $url = NULL)
    {
        if (isset($url) && $profile_image != 'default_customer.png') {
            $profilePath = $url . '/app' . PROFILES_FOLDER . $profile_image;
        } elseif (($profile_image != 'default_user.png') && ($profile_image != 'default_customer.png') && (file_exists(APPROOT . PROFILES_FOLDER . $profile_image))) {
            $profilePath = URLROOT . '/app' . PROFILES_FOLDER . $profile_image;
        } elseif (($profile_image == 'default_user.png') || ($profile_image != 'default_user.png') && ($profile_image != 'default_customer.png') && (!file_exists(APPROOT . PROFILES_FOLDER . $profile_image))) {
            $profilePath = URLROOT . DEFAULT_IMAGES_FOLDER . 'default_user.png';
        } elseif (($profile_image == 'default_customer.png') || ($profile_image != 'default_user.png') && ($profile_image != 'default_customer.png') && (!file_exists(APPROOT . PROFILES_FOLDER . $profile_image))) {
            $profilePath = URLROOT . DEFAULT_IMAGES_FOLDER . 'default_customer.png';
        }
        return $profilePath;
    }
    
    function fileExists($path, $filename)
    {
        if ($pos = strrpos($filename, '.')) {
            $name = substr($filename, 0, $pos);
            $ext = substr($filename, $pos);
        } else {
            $name = $filename;
        }
        $newpath = $path . '/' . $filename;
        $newname = str_replace(' ', '_', $filename);
        $counter = 0;
        while (file_exists($newpath)) {
            $newname = str_replace(' ', '_', $name . '_' . $counter . $ext);
            $newpath = $path . '/' . $newname;
            $counter++;
        }
        return $newname;
    }
    
    function is_image($file, $sub_dir, $temp_file)
    {
        $file = str_replace(' ', '_', $file);
//Allow certain file formats
        $target_dir = APPROOT . "/uploads/" . $sub_dir . "/";
        $target_file = $target_dir . basename($file);
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
            && $imageFileType != "gif") {
            return false;
        } else {
            return true;
        }
    }
    
    function upload_image($file, $sub_dir, $temp_file)
    {
        if (!is_image($file, $sub_dir, $temp_file)) {
            return false;
        } else {
            $target_dir = APPROOT . "/uploads/" . $sub_dir . "/";
            if (move_uploaded_file($temp_file, $target_dir . $file)) {
                return true;
            }
        }
    }
    
    function image_size($image, $required_width, $required_height)
    {
        $imagesize = getimagesize($image);
        $width = $imagesize[0];
        $height = $imagesize[1];
        if (($width == $required_width) && ($height == $required_height)) {
            return true;
        } else {
            return false;
        }
    }
    
    function load_image($source, $height, $width)
    {
        return '<img src=' . $source . ' class="img-rounded" height=' . $height . ' width=' . $width . ' alt=""/>';
    }
    
    function any_file($file, $sub_dir, $temp_file)
    {
        $file = str_replace(' ', '_', $file);
//Allow certain file formats
        $target_dir = APPROOT . "/uploads/" . $sub_dir . "/";
        if (move_uploaded_file($temp_file, $target_dir . $file)) {
            return true;
        }
    }
    
    function isValidCSV($file_name, $file)
    {
        $csvMimes = array('text/x-comma-separated-values', 'text/comma-separated-values', 'application/octet-stream', 'application/vnd.ms-excel', 'application/x-csv', 'text/x-csv', 'text/csv', 'application/csv', 'application/excel', 'application/vnd.msexcel', 'text/plain');
        if (!empty($file_name) && in_array($file, $csvMimes)) {
            return true;
        } else {
            return false;
        }
    }
    
    function zip_app($source, $destination)
    {
        if (extension_loaded('zip')) {
            if (file_exists($source)) {
                $zip = new ZipArchive();
                if ($zip->open($destination, ZIPARCHIVE::CREATE)) {
                    $source = realpath($source);
                    if (is_dir($source)) {
                        $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($source, RecursiveDirectoryIterator::SKIP_DOTS), RecursiveIteratorIterator::SELF_FIRST);
                        foreach ($files as $file) {
                            $file = realpath($file);
                            if (is_dir($file)) {
                                if (DIRECTORY_SEPARATOR == '/') {
                                    $zip->addEmptyDir(str_replace($source . '/', '', $file . '/'));
                                } else {
                                    $zip->addEmptyDir(str_replace($source . '', '', $file . ''));
                                }
                            } else if (is_file($file)) {
                                if (DIRECTORY_SEPARATOR == '/') {
                                    $zip->addFromString(str_replace($source . '/', '', $file), file_get_contents($file));
                                } else {
                                    $zip->addFromString(str_replace($source . '', '', $file), file_get_contents($file));
                                }
                            }
                        }
                    } else if (is_file($source)) {
                        $zip->addFromString(basename($source), file_get_contents($source));
                    }
                }
                return $zip->close();
            }
        }
        return false;
    }
    
    function force_download($file_name)
    {
        header('Content-Description: File Transfer');
		header('Content-Type: application/octet-stream');
		header('Content-Disposition: attachment; filename="' . basename($file_name) . '"');
		header('Expires: 0');
		header('Cache-Control: must-revalidate');
		header('Pragma: public');
		readfile($file_name);
		exit;
    }
    
    function days_left($start_date, $end_date)
    {
        if ($start_date > date('Y-m-d')) {
            $start_date = strtotime($start_date);
        } else {
            $start_date = strtotime(date('Y-m-d'));
        }
        $end_date = strtotime($end_date);
        $days_left = round(($end_date - $start_date) / (60 * 60 * 24));
        return $days_left;
        
        
    }
    
    function total_days($start_date, $end_date)
    {
        $start_date = strtotime($start_date);
        $end_date = strtotime($end_date);
        $total_days = ($end_date - $start_date) / (60 * 60 * 24);
        if ($total_days == 0) {
            $total_days = 1;
        }
        return $total_days;
    }
    
    function shorten_string($string, $length = NULL)
    {
        if (isset($length)) {
            return $out = strlen($string) > $length ? substr($string, 0, $length) . "..." : $string;
        } else {
            return $out = strlen($string) > 25 ? substr($string, 0, 25) . "..." : $string;
        }
    }
    
    function isEmail($email)
    {
        return (preg_match("/^[-_.[:alnum:]]+@((([[:alnum:]]|[[:alnum:]][[:alnum:]-]*[[:alnum:]])\.)+(ad|ae|aero|af|ag|ai|al|am|an|ao|aq|ar|arpa|as|at|au|aw|az|ba|bb|bd|be|bf|bg|bh|bi|biz|bj|bm|bn|bo|br|bs|bt|bv|bw|by|bz|ca|cc|cd|cf|cg|ch|ci|ck|cl|cm|cn|co|com|coop|cr|cs|cu|cv|cx|cy|cz|de|dj|dk|dm|do|dz|ec|edu|ee|eg|eh|er|es|et|eu|fi|fj|fk|fm|fo|fr|ga|gb|gd|ge|gf|gh|gi|gl|gm|gn|gov|gp|gq|gr|gs|gt|gu|gw|gy|hk|hm|hn|hr|ht|hu|id|ie|il|in|info|int|io|iq|ir|is|it|jm|jo|jp|ke|kg|kh|ki|km|kn|kp|kr|kw|ky|kz|la|lb|lc|li|lk|lr|ls|lt|lu|lv|ly|ma|mc|md|mg|mh|mil|mk|ml|mm|mn|mo|mp|mq|mr|ms|mt|mu|museum|mv|mw|mx|my|mz|na|name|nc|ne|net|nf|ng|ni|nl|no|np|nr|nt|nu|nz|om|org|pa|pe|pf|pg|ph|pk|pl|pm|pn|pr|pro|ps|pt|pw|py|qa|re|ro|ru|rw|sa|sb|sc|sd|se|sg|sh|si|sj|sk|sl|sm|sn|so|sr|st|su|sv|sy|sz|tc|td|tf|tg|th|tj|tk|tm|tn|to|tp|tr|tt|tv|tw|tz|ua|ug|uk|um|us|uy|uz|va|vc|ve|vg|vi|vn|vu|wf|ws|ye|yt|yu|za|zm|zw)$|(([0-9][0-9]?|[0-1][0-9][0-9]|[2][0-4][0-9]|[2][5][0-5])\.){3}([0-9][0-9]?|[0-1][0-9][0-9]|[2][0-4][0-9]|[2][5][0-5]))$/i", $email));
    }
    
    function validate_input($input)
    {
        $input = trim($input);
        $input = stripslashes($input);
        $input = htmlspecialchars($input);
        return $input;
    }
    
    function validate_email($email)
    {
        $email = validate_input($email);
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return true;
        } else {
            return false;
        }
    }
    
    function validate_url($url)
    {
        if (!preg_match("/\b(?:(?:https?|ftp):\/\/|www\.)[-a-z0-9+&@#\/%?=~_|!:,.;]*[-a-z0-9+&@#\/%=~_|]/i", $url)) {
            return false;
        } else {
            return true;
        }
    }
    
    function required_twocheckout_zip()
    {
        return array('ARG', 'AUS', 'BGR', 'CAN', 'CHN', 'CYP', 'EGY', 'FRA', 'IND', 'IDN', 'ITA', 'JPN', 'MYS', 'MEX', 'NLD', 'PAN', 'PHL', 'POL', 'ROU', 'RUS', 'SRB', 'SGP', 'ZAF', 'ESP', 'SWE', 'THA', 'TUR', 'GBR', 'USA');
    }
    
    function required_twocheckout_state()
    {
        return array('ARG', 'AUS', 'BGR', 'CAN', 'CHN', 'CYP', 'EGY', 'FRA', 'IND', 'IDN', 'ITA', 'JPN', 'MYS', 'MEX', 'NLD', 'PAN', 'PHL', 'POL', 'ROU', 'RUS', 'SRB', 'SGP', 'ZAF', 'ESP', 'SWE', 'THA', 'TUR', 'GBR', 'USA');
    }
    
    function required_twocheckout_street_address2()
    {
        return array('CHN', 'JPN', 'RUS');
    }
    