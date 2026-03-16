<?php $page = 'pay_with_paystack'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
<?php include 'inc_payment_form.php'; ?>
<form method="post" id="finalForm" action="<?php echo URLROOT; ?>/pmt_paystack/topup"
      autocomplete="off"
      enctype="multipart/form-data">
    <input value="<?php echo $data['topup_cost']; ?>" name="topup_cost" type="hidden"/>
    <input value="<?php echo getOption('default_currency'); ?>" name="order_currency" type="hidden"/>
    <input value="<?php echo $data['payment_option_id']; ?>" name="payment_option_id" type="hidden"/>
    <input value="<?php echo $data['topup_plan_id']; ?>" name="topup_plan_id" type="hidden"/>
    <input type="submit" class="btn btn-primary float-end"
           value="<?php echo getOption($_POST['payment_option'] . '_label'); ?>"/>
    <?php require APPROOT . '/views/inc/footer.php'; ?>
