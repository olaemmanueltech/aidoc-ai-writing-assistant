<?php $page = 'pay_with_2checkout'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
<?php include 'inc_payment_form.php'; ?>
<form id="myCCForm" action="<?php echo URLROOT; ?>/pmt_twocheckout/topup" method="post" autocomplete="off"
      enctype="multipart/form-data">
    <?php include 'inc_payment_form_two.php'; ?>
</form>
<?php require APPROOT . '/views/inc/footer.php'; ?>
<script src="https://www.2checkout.com/checkout/api/2co.min.js"></script>
<script>
    var successCallback = function (data) {
        var myForm = document.getElementById('myCCForm');
        myForm.token.value = data.response.token.token;
        myForm.submit();
    };

    var errorCallback = function (data) {
        if (data.errorCode === 200) ;
        else alert(data.errorMsg);
    };

    var tokenRequest = function () {
        var args = {
            sellerId: "<?php echo $data['twocheckout_settings']->twocheckout_account_number; ?>",
            publishableKey: "<?php echo $data['twocheckout_settings']->twocheckout_publishable_key; ?>",
            ccNo: $("#credit_card").val(),
            cvv: $("#cvv").val(),
            expMonth: $("#expiration_month").val(),
            expYear: $("#expiration_year").val()
        };
        TCO.requestToken(successCallback, errorCallback, args);
    };

    $(function () {
        TCO.loadPubKey('sandbox');
        $("#myCCForm").submit(function (e) {
            tokenRequest();
            return false;
        });
    });

</script>