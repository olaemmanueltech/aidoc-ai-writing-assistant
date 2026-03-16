<?php include("header.php"); ?>

    <body class="box-login">
    <?php include("nav.php"); ?>
    <div class="box-login">
        <?php
            if (isset($_GET['step']) && ($_GET['step'] == 1 || $_GET['step'] == 'start_over')){
        ?>
        <?php
            $error = false;
            if (phpversion() < "7.0") {
                $error = true;
                $requirement1 = "<span class='label label-warning'>Your PHP version is " . phpversion() . "</span>";
            } else {
                $requirement1 = "<span class='label label-success'>v." . phpversion() . "</span>";
            }
            
            if (!extension_loaded('mysqli')) {
                $error = true;
                $requirement3 = "<span class='label label-warning'>Not enabled</span>";
            } else {
                $requirement3 = "<span class='label label-success'>Enabled</span>";
            }
            
            if (!extension_loaded('pdo')) {
                $error = true;
                $requirement4 = "<span class='label label-warning'>Not enabled</span>";
            } else {
                $requirement4 = "<span class='label label-success'>Enabled</span>";
            }
            
            if (!extension_loaded('curl')) {
                $error = true;
                $requirement6 = "<span class='label label-warning'>Not enabled</span>";
            } else {
                $requirement6 = "<span class='label label-success'>Enabled</span>";
            }
            
            if (!extension_loaded('zip')) {
                $error = true;
                $requirement5 = "<span class='label label-warning'>Zip Extension is not enabled</span>";
            } else {
                $requirement5 = "<span class='label label-success'>Enabled</span>";
            }
            
            if (!is_writable('../../app/config/config.php')) {
                $error = true;
                $requirement7 = "<span class='label label-warning'>Not writable!</span>";
            } else {
                $requirement7 = "<span class='label label-success'>Writable</span>";
            }
            if (!is_writable('../../app/uploads')) {
                $error = true;
                $requirement8 = "<span class='label label-warning'>Not writable!</span>";
            } else {
                $requirement8 = "<span class='label label-success'>Writable</span>";
            }
        
        ?>
        <table class="table table-hover">
            <thead>
            <tr>
                <th>Requirements</th>
                <th>Result</th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <td>PHP 5.5+</td>
                <td><?php echo $requirement1; ?></td>
            </tr>
            <tr>
                <td>MySQLi PHP Extension</td>
                <td><?php echo $requirement3; ?></td>
            </tr>
            <tr>
                <td>PDO PHP Extension</td>
                <td><?php echo $requirement4; ?></td>
            </tr>
            </tr>
            <td>Zip PHP Extension</td>
            <td><?php echo $requirement5; ?></td>
            </tr>
            <tr>
                <td>cURL PHP Extension</td>
                <td><?php echo $requirement6; ?></td>
            </tr>
            <tr>
                <td>config.php writable</td>
                <td><?php echo $requirement7; ?></td>
            </tr>
            <tr>
                <td>Uploads Folder writable</td>
                <td><?php echo $requirement8; ?></td>
            </tr>
            </tbody>
        </table>
    </div>
        <div class="box-login">
            <?php if (!$error) { ?>
                <a href="setup_config.php?step=2">
                    <button class="btn btn-primary btn-o next-step btn-wide pull-right"><?php echo('Proceed to Database Setup'); ?>
                        <i class="fa fa-arrow-circle-right"></i></button>
                </a>
            <?php } else { ?>
                <span class="btn btn-danger btn-o pull-right"><span class="text-danger text-large text-bold">Make sure all the requirements and permissions are met</span></span>
            <?php } ?>
        </div>
    <?php
        } else {
        header("Location:requirements.php?step=1");
    }
    ?>
    </body>
<?php include("footer.php"); ?>