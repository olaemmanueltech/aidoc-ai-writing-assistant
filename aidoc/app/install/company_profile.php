<?php include("header.php"); ?>

    <body class="box-login">
    <?php include("nav.php"); ?>

    <div class="box-login">
        <?php
            if (isset($_POST['dbhost']) && isset($_POST['uname']) && isset($_POST['pwd']) && isset($_POST['dbname'])){
            $servername = htmlentities(trim($_POST['dbhost']));
            $username = htmlentities(trim($_POST['uname']));
            $password = htmlentities(trim($_POST['pwd']));
            $dbname = htmlentities(trim($_POST['dbname']));
            $urlroot = htmlentities(trim($_POST['urlroot']));
            
            $myfilea = fopen("config.php", "w") or die("Error creating <code>config.php</code> file");
            $txta = "<?php\n";
            $txta .= "$" . "servername = ";
            $txta .= '"';
            $txta .= "$servername";
            $txta .= '";';
            $txta .= "\n";
            
            $txta .= "$" . "username = ";
            $txta .= '"';
            $txta .= "$username";
            $txta .= '";';
            $txta .= "\n";
            
            $txta .= "$" . "password = ";
            $txta .= '"';
            $txta .= "$password";
            $txta .= '";';
            $txta .= "\n";
            
            $txta .= "$" . "dbname = ";
            $txta .= '"';
            $txta .= "$dbname";
            $txta .= '";';
            $txta .= "\n";
            
            $txta .= "$" . "urlroot = ";
            $txta .= '"';
            $txta .= "$urlroot";
            $txta .= '";';
            $txta .= "\n";
            
            $txta .= "$" . "connect = mysqli_connect(";
            $txta .= '$';
            $txta .= "servername,";
            $txta .= '$';
            $txta .= "username,";
            $txta .= '$';
            $txta .= "password,";
            $txta .= '$';
            $txta .= "dbname";
            $txta .= ');';
            $txta .= "\n";
            
            $txta .= "if (!$";
            $txta .= "connect) { \n die(";
            $txta .= '"Connection failed: " . mysqli_connect_error());';
            $txta .= "\n";
            $txta .= "}\n";
            
            $txta .= "?>";
            
            fwrite($myfilea, $txta);
            fclose($myfilea);
            
			try {
			    $connect = mysqli_connect($servername, $username, $password, $dbname);
	            //Edit system config
	            $path_to_file = '../config/config.php';
	            $file_contents = file_get_contents($path_to_file);
	            $file_contents = str_replace(
	            array("YOUR_DATABASE_HOST", "YOUR_DATABASE_USER", "YOUR_DATABASE_PASSWORD", "YOUR_DATABASE_NAME", "YOUR_URLROOT"),
	            array("$servername", "$username", "$password", "$dbname", "$urlroot"), $file_contents);
            	file_put_contents($path_to_file, $file_contents);
            
			} catch (mysqli_sql_exception $e) {
			    die("Failed to connect to MySQL: " . $e->getMessage());
			}
            
            $val = mysqli_query($connect, 'SHOW TABLES LIKE "users"');
            
            if($connect && (mysqli_select_db($connect, $dbname)===true) && mysqli_num_rows($val) == 0){            
            if (file_exists("config.php")){
            
            // sql to create table
            include("config.php");
            
            // Name of the file
            $filename = 'aidoc.sql';
            
            // Temporary variable, used to store current query
            $templine = '';
            // Read in entire file
            $lines = file($filename);
            // Loop through each line
            foreach ($lines as $line) {
// Skip it if it's a comment
                if (substr($line, 0, 2) == '--' || $line == '')
                    continue;

// Add this line to the current segment
                $templine .= $line;
// If it has a semicolon at the end, it's the end of the query
                if (substr(trim($line), -1, 1) == ';') {
// Perform the query
                    mysqli_query($connect, $templine) or die('Database already installed.<br/>Error performing query \'<strong>' . $templine . '\': ' . mysqli_error($connect) . '<br /><br />');
// Reset temp variable to empty
                    $templine = '';
                }
            }
            $import_tables = "Tables imported successfully";
            
            
            if ($import_tables){
            
            include("config.php");
            $query_countries_sql = "SELECT * FROM countries";
            $query_supported_currencies_sql = "SELECT * FROM supported_currencies";
            
            $query_countries = mysqli_query($connect, $query_countries_sql);
            $query_supported_currencies = mysqli_query($connect, $query_supported_currencies_sql);
        ?>

        <h4>Company Information Needed</h4>

        <form class="form-horizontal" method="post" action="your_profile.php?step=4" enctype="multipart/form-data"
              autocomplete="Off">
            <div class="form-group">
                <label class="col-md-2 control-label">
                    Company Name
                </label>
                <div class="col-md-10">
                    <input type="text" class="form-control" name="company_name" placeholder="Company Name" required>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-2 control-label">
                    Company Phone
                </label>
                <div class="col-md-10">
                    <input type="number" class="form-control" name="company_phone" placeholder="Company Phone" required>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-2 control-label">
                    Company Email
                </label>
                <div class="col-md-10">
                    <input type="email" class="form-control" name="company_email" placeholder="Company Email" required>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-2 control-label">
                    Company Website
                </label>
                <div class="col-md-10">
                    <input type="url" class="form-control" name="company_website" placeholder="Company Website"
                           required>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-2 control-label">
                    Company Street
                </label>
                <div class="col-md-10">
                    <input type="text" class="form-control" name="company_street" placeholder="Company Street" required>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-2 control-label">
                    Company City
                </label>
                <div class="col-md-10">
                    <input type="text" class="form-control" name="company_city" placeholder="Company City" required>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-2 control-label">
                    Company State
                </label>
                <div class="col-md-10">
                    <input type="text" class="form-control" name="company_state" placeholder="Company State" required>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-2 control-label">
                    Company Zip Code
                </label>
                <div class="col-md-10">
                    <input type="text" class="form-control" name="company_zip" placeholder="Company Zip" required>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-2 control-label">
                    Company Country
                </label>
                <div class="col-md-10">
                    <select class="form-control" id="company_country" name="company_country" required="true">
                        <option value="">Select your country</option>
                        <?php foreach ($query_countries as $countries) { ?>
                            <option value="<?php echo $countries['country_id']; ?>"><?php echo $countries['short_name']; ?></option>
                        <?php } ?>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-2 control-label">
                    Company Tax
                </label>
                <div class="col-md-10">
                    <input type="number" class="form-control" name="company_tax" placeholder="Company Tax Rate"
                           required>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-2 control-label">
                    Default Currency <i>(Will be the system's base currency to process payments)</i>
                </label>
                <div class="col-md-10">
                    <select class="form-control" id="default_currency" name="default_currency" required="true">
                        <option value="">Select your default currency</option>
                        <?php foreach ($query_supported_currencies as $supported_currency) { ?>
                            <option value="<?php echo $supported_currency['supported_currency_iso']; ?>|<?php echo $supported_currency['supported_currency_symbol']; ?>"><?php echo $supported_currency['supported_currency_iso']; ?></option>
                        <?php } ?>
                    </select>
                </div>
            </div>

            <h4>Additional Company Information (Optional)</h4>
            <div class="form-group">
                <label class="col-md-2 control-label">
                    Website Title
                </label>
                <div class="col-md-10">
                    <input type="text" class="form-control" name="company_website_title" placeholder="Website Title">
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-2 control-label">
                    Website Description
                </label>
                <div class="col-md-10">
                    <input type="text" class="form-control" name="company_website_description"
                           placeholder="Website Description">
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-2 control-label">
                    Website Keywords
                </label>
                <div class="col-md-10">
                    <input type="text" class="form-control" name="company_website_keywords"
                           placeholder="Website Keywords">
                </div>
            </div>

            <div>
            </div>
            <hr>
            <?php
                }
                else {
                    ?>
                    <div class="alert alert-danger">
                        <strong>Ooops! Seems system already exists but setup is not complete. "Truncate/Empty" the
                            database and then Click start over button to install correctly.</strong>
                    </div>
                    <?php
                }
            ?>
            <div>
                <a href="requirements.php?step=1">
                    <button class="btn btn-primary btn-o next-step btn-wide pull-left"><?php echo('Start Over'); ?></button>
                </a>
                <button class="btn btn-primary btn-o next-step btn-wide pull-right"
                        name="companyProfile"><?php echo('Save & Proceed to Your Profile'); ?></button>
            </div>
            <?php }
                } elseif($connect && mysqli_num_rows($val) > 0) {
                	
            $sql = "SELECT * FROM users";
            $users_result = mysqli_query($connect, $sql);
                if( mysqli_num_rows($users_result) > 0) { ?>
                <div class="box-login">
                    <div class="col-md-6">
                        <fieldset>
                            <legend>Installed</legend>
                            <?php
                                require_once '../config/config.php';
                                
                                $sql = "SELECT * FROM options WHERE option_name= 'system_version'";
                                $result = mysqli_query($connect, $sql);
                                if (mysqli_num_rows($result) > 0) {
                                    // output data of each row
                                    while ($row = mysqli_fetch_assoc($result)) {
                                        $installed = $row["option_value"];
                                        echo "<p class='text-large text-success'>System version: " . $row["option_value"] . "</p>";
                                    }
                                } else {
                                    echo "0 results";
                                }
                                
                                $sql = "SELECT * FROM options WHERE option_name= 'database_version'";
                                $result = mysqli_query($connect, $sql);
                                if (mysqli_num_rows($result) > 0) {
                                    // output data of each row
                                    while ($row = mysqli_fetch_assoc($result)) {
                                        echo "<p class='text-large text-success'>Database version: " . $row["option_value"] . "</p>";
                                    }
                                } else {
                                    echo "0 results";
                                }
                                
                                mysqli_close($connect);
                            ?>
                        </fieldset>
                    </div>
                    <div class="col-md-6">
                        <fieldset>
                            <legend>New</legend>
                            <?php
                                if ($file = fopen(APPROOT . UPDATES_FOLDER . 'aidoc.txt', 'r')) {
                                    while (!feof($file)) {
                                        $line = fgets($file);
                                        $exp = (explode(':', $line));
                                        $data = [
                                            'option_name' => $exp[0],
                                            'option_value' => $exp[1]
                                        ];
                                        $new = $data["option_value"];
                                        echo "<p class='text-large text-success'>" . ucfirst($data['option_name']) . " version: " . $data["option_value"] . "</p>";
                                    }
                                    fclose($file);
                                }
                            ?>
                        </fieldset>
                    </div>
                    <?php
                        if (trim($installed) == trim($new)) { ?>
                            <h2 class="text-success">Congratulations. Your system is upto date</h2>
                            <a href="<?php echo $urlroot; ?>/users/login">
                                <button class="btn btn-primary btn-o next-step btn-wide pull-right"><?php echo('Login'); ?>
                                    <i class="fa fa-arrow-circle-right"></i></button>
                            </a>
                        <?php } else { ?>
                            <form action="update.php?step=2" method="post" enctype="multipart/form-data">
                                <button class="btn btn-danger btn-o next-step btn-wide pull-right" type="submit"
                                        name="update"><?php echo('Update Database'); ?> <i
                                            class="fa fa-arrow-circle-right"></i></button>
                            </form
                        <?php } ?>
                </div>
            <?php } } else {
                ?>
                <div class="alert alert-danger"><strong>Database connection failed!</strong> Change a few things up and
                    try submitting again.
                </div>
                <p>
                <h3>Error establishing a database connection</h3>
                <hr>
                This either means that the username and password information in your
                <code>config.php</code> file is incorrect or we can't contact the database server at
                <code>localhost</code>. This could mean your host's database server is down.</p>
                <ul>
                    <li>Are you sure you have the correct username and password?</li>
                    <li>Are you sure that you have typed the correct hostname?</li>
                    <li>Are you sure that the database server is running?</li>
                </ul>
                <p>If you're unsure what these terms mean you should probably contact your host. If you still need help
                    you can always visit the <a href="http://help.mybizcms.com">MyBizCMS Support Forum</a>.</p>
                <a href="requirements.php?step=1">
                    <button class="btn btn-primary btn-o next-step btn-wide pull-left"><?php echo('Start Over'); ?></button>
                </a>
                <?php
            }
            ?>
        </form>
    </div>
    <?php
        } else {
        header("Location:requirements.php?step=1");
    }
    ?>
    </body>
<?php include("footer.php"); ?>