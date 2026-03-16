<?php $page = 'pay_with_sslcommerz'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
<?php include 'inc_payment_form.php'; ?>
<form method="post" action="<?php echo URLROOT; ?>/pmt_sslcommerz/topup" id="paymentForm">
    <?php include 'inc_payment_form_two.php'; ?>
</form>
<?php require APPROOT . '/views/inc/footer.php'; ?>
