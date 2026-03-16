<?php
    header("Pragma: no-cache");
    header("Cache-Control: no-cache");
    header("Expires: 0");
    // following files need to be included
    //require_once("./lib/config_paytm.php");
    require_once("lib/encdec_paytm.php");
?>
<html>
<head>
    <title>Merchant Check Out Page</title>
</head>
<body>
<center><h1>Please do not refresh this page...</h1></center>
<form method="post" action="<?php echo $data['paytm_settings']->paytm_transaction_url ?>" name="f1">
    <table border="1">
        <tbody>
        <?php
            foreach ($data['param_list'] as $name => $value) {
                echo '<input type="hidden" name="' . $name . '" value="' . $value . '">';
            }
        ?>
        <input type="hidden" name="CHECKSUMHASH" value="<?php echo $data['check_sum'] ?>">
        </tbody>
    </table>
    <script type="text/javascript">
        document.f1.submit();
    </script>
</form>
</body>
</html>