<?php $page = 'pay_with_voguepay'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
<?php include 'inc_payment_form.php'; ?>
<form method="post" id="finalForm" action="<?php echo $data['voguepay_settings']->voguepay_url; ?>" autocomplete="off"
      enctype="multipart/form-data">
    <input type="hidden" name='v_merchant_id' value='<?php echo $data['voguepay_settings']->voguepay_merchant_id; ?>'/>
    <input type="hidden" name='merchant_ref'
           value='<?php echo $data['payment_option_id'] . '|' . $data['subscription_cost'] . '|' . user_id(); ?>'/>
    <input type="hidden" name='memo' value='<?php echo company(1)->company_name; ?>'/>
    <input type="hidden" name='cur' value='<?php echo getOption('default_currency'); ?>'/>
    <input type="hidden" name='developer_code'
           value='<?php echo $data['voguepay_settings']->voguepay_developer_code; ?>'/>
    <input type="hidden" name='total' value='<?php echo $data['subscription_cost']; ?>'/>
    <input type="hidden" name='name'
           value='<?php echo user(user_id())->firstname; ?> <?php echo user(user_id())->lastname; ?>'/>
    <input type="hidden" name='address' value='<?php echo user(user_id())->street; ?>'/>
    <input type="hidden" name='city' value='<?php echo user(user_id())->city; ?>'/>
    <input type="hidden" name='state' value='<?php echo user(user_id())->state; ?>'/>
    <input type="hidden" name='zipcode' value='<?php echo user(user_id())->zip_code; ?>'/>
    <input type="hidden" name='email' value='<?php echo user(user_id())->email; ?>'/>
    <input type="hidden" name='phone'
           value='<?php echo user(user_id())->calling_code; ?><?php echo user(user_id())->phone; ?>'/>
    <input type="hidden" name='notify_url' value='<?php echo URLROOT . '/pmt_voguepay/voguepay_callback'; ?>'/>
    <input type="hidden" name='fail_url' value='<?php echo URLROOT . '/pmt_voguepay/voguepay_callback'; ?>'/>
    <input type="hidden" name='success_url' value='<?php echo URLROOT . '/pmt_voguepay/voguepay_callback'; ?>'/>
    <input type="submit" class="btn btn-primary float-end"
           value="<?php echo getOption($_POST['payment_option'] . '_label'); ?>"/>
    <?php require APPROOT . '/views/inc/footer.php'; ?>
