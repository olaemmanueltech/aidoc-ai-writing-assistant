<?php $page = 'pay_with_paypal_standard'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
<?php include 'inc_payment_form.php'; ?>
    <form method="post" action="<?php echo $data['paypal_standard_settings']->paypal_standard_url; ?>" id="paymentForm"
          autocomplete="off" enctype="multipart/form-data">
        <!-- Identify your business so that you can collect the payments. -->
        <input type="hidden" name="business"
               value="<?php echo $data['paypal_standard_settings']->paypal_standard_email; ?>">
        <!-- Specify a Buy Now button. -->
        <input type="hidden" name="cmd" value="_xclick">
        <!-- Specify details about the item that buyers will purchase. -->
        <input type="hidden" name="item_number" value="<?php echo $data['subscription_uid']; ?>">
        <input type="hidden" name="payer_email" value="<?php echo user(user_id())->email; ?>">
        <input type="hidden" name="currency_code" value="<?php echo getOption('default_currency'); ?>">
        <input type="hidden" name="amount"
               value="<?php echo minimum_payment_acceptable($data['subscription_cost']); ?>">
        <input type="hidden" name="custom"
               value="<?php echo user_id() . '|' . $data['package_id']; ?>">
        <input type="hidden" name="cancel_return" value="<?php echo URLROOT . '/plans'; ?>">
        <input type="hidden" name="return"
               value="<?php echo URLROOT . '/pmt_paypal_standard/paypal_standard_success'; ?>">
        <input type="hidden" name="notify_url" value="<?php echo URLROOT . '/listeners/paypal_ipn_listener'; ?>">
        <!-- Display the payment button. -->
        <input type="submit" class="btn btn-primary float-end"
               value="<?php echo getOption($_POST['payment_option'] . '_label'); ?>"/>
    </form>
<?php require APPROOT . '/views/inc/footer.php'; ?>