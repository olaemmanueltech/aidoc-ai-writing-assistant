<?php include("header.php"); ?>

    <body class="box-login">
    
    <?php include("nav.php"); ?>

    <div class="box-login">
        <?php
            if (isset($_POST['yourProfile'])){
            include("config.php");
            $firstname = htmlentities(trim($_POST['firstname']));
            $lastname = htmlentities(trim($_POST['lastname']));
            $username = htmlentities(trim($_POST['username']));
            $email = htmlentities(trim($_POST['email']));
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            
            $now = date('Y-m-d H:i:s');
            $uniqid = md5($now);
            
            $sql = " INSERT INTO users (role_id, user_uid, firstname, lastname, username, email, password, passkey, date_added) VALUES ('1', 'sUpErAdMiN', '$firstname', '$lastname', '$username', '$email', '$password', '$uniqid', '$now')";
            if (mysqli_query($connect, $sql)) {
            echo "<div class='text-center'><h1 class='ti-check block text-primary'>Congratulations!</h1></div> <hr><h3>Your installation is complete.</h3>";
            echo "<h4>Delete the folder named <code>install</code> from the system <i><u>manually</u></i> for security purposes</h4>";
            echo "<hr>";
            ?>
            <a href="<?php echo $urlroot; ?>/users/login">
                <button class="btn btn-primary btn-o next-step btn-wide pull-right"><?php echo('Login'); ?> <i
                            class="fa fa-arrow-circle-right"></i></button>
            </a>
        <?php }else{ ?>
        <div class="alert alert-danger"><strong>Your Profile setup failed!</strong> Change a few things up and try
            submitting again.
            <?php }
                } else {
                header("Location:requirements.php?step=1");
                die();
            } ?>
        </div>
    </body>
<?php include("footer.php"); ?>