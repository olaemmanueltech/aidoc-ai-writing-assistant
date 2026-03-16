<?php $page = 'pay_with_paypal_pro'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
<?php include 'inc_payment_form.php'; ?>
<form method="post" action="<?php echo URLROOT; ?>/pmt_paypal_pro/paypal_pro" id="paymentForm" autocomplete="off"
      enctype="multipart/form-data">
    <?php include 'inc_payment_form_two.php'; ?>
</form>
<?php require APPROOT . '/views/inc/footer.php'; ?>
