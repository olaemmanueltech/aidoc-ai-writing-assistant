<?php $page = 'pay_with_toyyibpay'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
<?php include 'inc_payment_form.php'; ?>
<form method="post" id="finalForm" action="<?php echo URLROOT; ?>/pmt_toyyibpay/topup" autocomplete="off"
      enctype="multipart/form-data">
    <input value="<?php echo $data['topup_cost']; ?>" name="billAmount" type="hidden"/>
    <input type="submit" class="btn btn-primary float-end"
           value="<?php echo getOption($_POST['payment_option'] . '_label'); ?>"/>
    <?php require APPROOT . '/views/inc/footer.php'; ?>
