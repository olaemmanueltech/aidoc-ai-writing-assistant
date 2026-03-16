<?php include("header.php"); ?>

    <body class="box-login">
    <?php include("nav.php"); ?>

    <div class="box-login">
        <?php
            if (isset($_POST['companyProfile'])) {
                include("config.php");
                $company_name = htmlentities(trim($_POST['company_name']));
                $company_phone = htmlentities(trim($_POST['company_phone']));
                $company_email = htmlentities(trim($_POST['company_email']));
                $company_website = htmlentities(trim($_POST['company_website']));
                $company_street = htmlentities(trim($_POST['company_street']));
                $company_city = htmlentities(trim($_POST['company_city']));
                $company_state = htmlentities(trim($_POST['company_state']));
                $company_zip = htmlentities(trim($_POST['company_zip']));
                $company_country = htmlentities(trim($_POST['company_country']));
                $company_tax = htmlentities(trim($_POST['company_tax']));
                $default_currency = explode('|', htmlentities(trim($_POST['default_currency'])));
                $currency_iso = $default_currency[0];
                $currency_symbol = $default_currency[1];
                $now = date('Y-m-d H:i:s');
                
                $sql = "UPDATE company SET company_name='$company_name', company_street='$company_street', company_city='$company_city', company_state='$company_state', company_zip='$company_zip', company_website='$company_website', company_email='$company_email', company_phone='$company_phone', company_country_id='$company_country', company_tax='$company_tax', company_date_added='$now' WHERE company_id='1';";
                
                if (isset($_POST['company_website_title'])) {
                    $company_website_title = !empty($_POST['company_website_title']) ? htmlentities(trim($_POST['company_website_title'])) : '';
                    $sql .= "UPDATE options SET option_value = '$company_website_title' WHERE option_name = 'website_title';";
                }
                
                if (isset($_POST['company_website_description'])) {
                    $company_website_description = !empty($_POST['company_website_description']) ? htmlentities(trim($_POST['company_website_description'])) : '';
                    $sql .= "UPDATE options SET option_value = '$company_website_description' WHERE option_name = 'website_description';";
                }
                
                if (isset($_POST['company_website_keywords'])) {
                    $company_website_keywords = !empty($_POST['company_website_keywords']) ? htmlentities(trim($_POST['company_website_keywords'])) : '';
                    $sql .= "UPDATE options SET option_value = '$company_website_keywords' WHERE option_name = 'website_keywords';";
                }
                
                $sql .= "UPDATE options SET option_value = '$currency_iso' WHERE option_name = 'default_currency';";
                
                $sql .= "UPDATE options SET option_value = '$currency_symbol' WHERE option_name = 'currency_symbol';";
                
                if (mysqli_multi_query($connect, $sql)) {
                    ?>
                    <h5>
                        Your are almost done!
                    </h5>
                    <hr>
                    <p>
                        Just fill in the information below and you�ll be on your way to using the most powerful SAAS
                        platform in the world.
                    </p>
                    <hr>
                    <h4>Super Admin Information Needed</h4>
                    <hr>
                    <form class="form-horizontal" method="post" action="complete.php?step=5"
                          enctype="multipart/form-data" autocomplete="Off">
                        <div class="form-group">
                            <label class="col-md-2 control-label">
                                First Name
                            </label>
                            <div class="col-md-10">
                                <input type="text" class="form-control" name="firstname" placeholder="Your First Name"
                                       required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-2 control-label">
                                Last Name
                            </label>
                            <div class="col-md-10">
                                <input type="text" class="form-control" name="lastname" placeholder="Your Last Name"
                                       required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-2 control-label">
                                Username
                            </label>
                            <div class="col-md-10">
                                <input type="text" class="form-control" name="username" placeholder="Your Username"
                                       required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-2 control-label">
                                Email Address
                            </label>
                            <div class="col-md-10">
                                <input type="email" class="form-control" name="email" placeholder="Your Email Address"
                                       required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-2 control-label">
                                Password
                            </label>
                            <div class="col-md-10">
                                <input type="password" class="form-control" id="password" name="password"
                                       placeholder="Password" required onkeyup="confirmPassword();">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-2 control-label">
                                Confirm Password
                            </label>
                            <div class="col-md-10">
                                <input type="password" class="form-control" id="confirm_password"
                                       name="confirm_password" placeholder="Confirm Password" required
                                       onkeyup="confirmPassword();">
                                <div id="confirm_password_err"></div>
                            </div>
                        </div>
                        <div>
                            <input type="submit" name="yourProfile" class="btn btn-primary pull-right"
                                   value="Complete Installation" id="complete">
                        </div>
                    </form>
                    <hr>
                    <?php
                } else { ?>
                    <div class="alert alert-danger"><strong>Company Profile setup failed!</strong> Change a few things
                        up and try submitting again.
                    </div>
                    <div class="box-login">
                        <a href="requirements.php?step=1">
                            <button class="btn btn-primary btn-o next-step btn-wide pull-left"><?php echo('Start Over'); ?></button>
                        </a>
                    </div>
                <?php }
            } else {
                header("Location:requirements.php?step=1");
            }
        ?>
    </body>
<?php include("footer.php"); ?>