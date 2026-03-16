<?php
    header("Pragma: no-cache");
    header("Cache-Control: no-cache");
    header("Expires: 0");
?>
<?php $page = 'pay_with_paytm'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
    <form method="post" action="<?php echo URLROOT; ?>/pmt_paytm/topup_process">
        <input id="ORDER_ID" tabindex="1" maxlength="20" size="20" type="hidden" name="ORDER_ID" autocomplete="off"
               value="<?php echo "ORDS" . rand(10000, 99999999) ?>">
        <input id="CUST_ID" tabindex="2" maxlength="12" size="12" type="hidden" name="CUST_ID" autocomplete="off"
               value="<?php echo user_id(); ?>">
        <input id="INDUSTRY_TYPE_ID" tabindex="4" maxlength="12" size="12" type="hidden" name="INDUSTRY_TYPE_ID"
               autocomplete="off" value="Retail">
        <input id="CHANNEL_ID" tabindex="4" maxlength="12" size="12" type="hidden" name="CHANNEL_ID" autocomplete="off"
               value="WEB">
        <input title="TXN_AMOUNT" tabindex="10" type="hidden" name="TXN_AMOUNT"
               value="<?php echo topup_plan($data['topup_plan_id'])->topup_plan_cost; ?>">
        <input title="custom" tabindex="10" type="hidden" name="custom"
               value="<?php echo user_id() . '|' . $data['topup_plan_id']; ?>">
        <input type="hidden" class="form-control" id="topup_cost" name="topup_cost"
               value="<?php echo minimum_payment_acceptable($data['topup_cost']); ?>">
        <input type="hidden" class="form-control" id="subscription_uid" name="subscription_uid"
               value="<?php echo $data['subscription_uid']; ?>">
        <input type="hidden" class="form-control" id="topup_plan_id" name="topup_plan_id"
               value="<?php echo $data['topup_plan_id']; ?>">
        <input type="submit" class="btn btn-primary float-end"
               value="<?php echo getOption($_POST['payment_option'] . '_label'); ?>"/>
    </form>
<?php require APPROOT . '/views/inc/footer.php'; ?>