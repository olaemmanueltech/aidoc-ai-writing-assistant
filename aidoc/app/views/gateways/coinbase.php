<?php $page = 'pay_with_coinbase'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
<?php include 'inc_payment_form.php'; ?>
<form method="post" id="finalForm" action="<?php echo URLROOT; ?>/pmt_coinbase"
      autocomplete="off" enctype="multipart/form-data">
    <input type="hidden" class="form-control" id="package_id" name="package_id"
           value="<?php echo $data['package_id']; ?>">
    <input type="hidden" class="form-control" id="payment_option_id" name="payment_option_id"
           value="<?php echo $data['payment_option_id']; ?>">
    <input type="hidden" name="order_currency" value="<?php echo getOption('default_currency'); ?>"/>
    <input type="hidden" class="form-control" id="subscription_cost" name="subscription_cost"
           value="<?php echo $data['subscription_cost']; ?>">
    <input type="submit" class="btn btn-primary" value="<?php echo getOption($_POST['payment_option'] . '_label'); ?>"/>
<?php require APPROOT . '/views/inc/footer.php'; ?>