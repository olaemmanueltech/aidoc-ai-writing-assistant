<?php include("header.php"); ?>
    <body class="box-login">
    <?php include("nav.php"); ?>
    <?php if (!isset($_GET['step']) || ($_GET['step'] == 2)) {
//Get protocol
        if (isset($_SERVER['HTTPS']) &&
            ($_SERVER['HTTPS'] == 'on' || $_SERVER['HTTPS'] == 1) ||
            isset($_SERVER['HTTP_X_FORWARDED_PROTO']) &&
            $_SERVER['HTTP_X_FORWARDED_PROTO'] == 'https') {
            $protocol = 'https://';
        } else {
            $protocol = 'http://';
        }
        $url = $protocol . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
        $urlroot = str_replace("/app/install/setup_config.php?step=2", "", "$url");
        ?>
        <?php
        require_once '../config/config.php';
        
        if (DB_HOST == 'YOUR_DATABASE_HOST') {
            ?>
            <form method="post" action="company_profile.php?step=3" autocomplete="off">
                <div class="box-login">
<span class="">
<p><?php echo('Welcome to Venture. Before getting started, we need some information on the database. You will need to know the following items before proceeding.') ?></p>
<ol>
<li><?php echo('Database name'); ?></li>
<li><?php echo('Database username'); ?></li>
<li><?php echo('Database password'); ?></li>
<li><?php echo('Database host'); ?></li>
</ol>
<p>
<?php echo('We&#8217;re going to use this information to create a <code>config.php</code> file.'); ?>
<strong><?php echo("If for any reason this automatic file creation doesn&#8217;t work, don&#8217;t worry. All this does is fill in the database information to a configuration file. You may also simply open <code>config-sample.php</code> in a text editor, fill in your information, and save it as <code>config.php</code>."); ?></strong>
<?php echo("Need more help? <a href='http://help.mybizcms.com/editing-config'>We got it</a>."); ?>
</p>
<p><?php echo("In all likelihood, these items were supplied to you by your Web Host. If you do not have this information, then you will need to contact them before you can continue. If you&#8217;re all ready&hellip;"); ?></p>
</span>
                    <span class="margin-left-15">
<p><?php echo("Below you should enter your database connection details. If you&#8217;re not sure about these, contact your host."); ?></p>
<table class="form-table">
<tr>
<th scope="row"><label for="dbname"><?php echo('Database Name'); ?></label></th>
<td><input name="dbname" id="dbname" type="text" size="25" value=""/></td>
<td><?php echo('The name of the database you want to run Famazing in.'); ?></td>
</tr>
<tr>
<th scope="row"><label for="uname"><?php echo('User Name'); ?></label></th>
<td><input name="uname" id="uname" type="text" size="25" value=""/></td>
<td><?php echo('Your MySQL username'); ?></td>
</tr>
<tr>
<th scope="row"><label for="pwd"><?php echo('Password'); ?></label></th>
<td><input name="pwd" id="pwd" type="text" size="25" value="" autocomplete="off"/></td>
<td><?php echo('&hellip;and your MySQL password.'); ?></td>
</tr>
<tr>
<th scope="row"><label for="dbhost"><?php echo('Database Host'); ?></label></th>
<td><input name="dbhost" id="dbhost" type="text" size="25" value="localhost"/><input name="urlroot" id="urlroot"
                                                                                     type="hidden" size="25"
                                                                                     value="<?php echo $urlroot; ?>"/></td>
<td><?php echo('You should be able to get this info from your web host, if <code>localhost</code> does not work.'); ?></td>
</tr>
</table>
</span>
                </div>
                <div class="box-login">
                    <a href="requirements.php?step=1">
                        <button class="btn btn-primary btn-o next-step btn-wide pull-left"><?php echo('Start Over'); ?></button>
                    </a>
                    <button class="btn btn-primary btn-o next-step btn-wide pull-right"><?php echo('Install & Proceed to Company Profile'); ?></button>
                </div>
            </form>
        <?php }
    } ?>
    </body>
<?php include("footer.php"); ?>