<?php $page = 'payment_option'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
<?php include 'inc_payment_form.php'; ?>
    <div class="card mb-3">
        <div class="card-header">
            <?php echo label('instructions'); ?>
        </div>
        <div class="card-body">
            <?php echo payment_option_slug($_POST['payment_option'])->payment_option_description; ?>
        </div>
    </div>
<form method="post" id="finalForm"
      action="<?php echo URLROOT; ?>/pmt_cash_on_delivery/pay" autocomplete="off" enctype="multipart/form-data">
    <input value="<?php echo $data['subscription_cost']; ?>" name="subscription_cost" type="hidden"/>
    <input value="<?php echo $data['payment_option_id']; ?>" name="payment_option_id" type="hidden"/>
    <input value="<?php echo $data['package_id']; ?>" name="package_id" type="hidden"/>
    <input type="submit" class="btn btn-primary float-end"
           value="<?php echo payment_option_slug($_POST['payment_option'])->payment_option_name; ?>"/>
<?php require APPROOT . '/views/inc/footer.php'; ?>