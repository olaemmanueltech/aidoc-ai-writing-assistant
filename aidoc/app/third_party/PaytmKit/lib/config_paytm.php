<?php
/*
- Use PAYTM_ENVIRONMENT as 'PROD' if you wanted to do transaction in production environment else 'TEST' for doing transaction in testing environment.
- Change the value of PAYTM_MERCHANT_KEY constant with details received from Paytm.
- Change the value of PAYTM_MERCHANT_MID constant with details received from Paytm.
- Change the value of PAYTM_MERCHANT_WEBSITE constant with details received from Paytm.
- Above details will be different for testing and production environment.
*/

define('PAYTM_MERCHANT_KEY', $paytm_settings->paytm_merchant_key); //Change this constant's value with Merchant key received from Paytm.
define('PAYTM_MERCHANT_MID', $paytm_settings->paytm_merchant_mid); //Change this constant's value with MID (Merchant ID) received from Paytm.
define('PAYTM_MERCHANT_WEBSITE', $paytm_settings->paytm_merchant_website); //Change this constant's value with Website name received from Paytm.
define('PAYTM_REFUND_URL', '');
define('PAYTM_STATUS_QUERY_URL', $paytm_settings->paytm_status_url);
define('PAYTM_STATUS_QUERY_NEW_URL', $paytm_settings->paytm_status_url);
define('PAYTM_TXN_URL', $paytm_settings->paytm_transaction_url);
?>
