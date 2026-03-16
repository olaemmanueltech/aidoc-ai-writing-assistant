<?php $page = 'pay_with_payhere'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
<?php include 'inc_payment_form.php'; ?>
<form method="post" id="finalForm" class="float_end"
                                                          action="<?php echo payment_option_settings('payhere')['settings']->payhere_url; ?>"
                                                          enctype="multipart/form-data">  
                                                    
                                                        <input type="hidden" name="merchant_id"
                                                               value="<?php echo payment_option_settings('payhere')['settings']->payhere_merchant_id; ?>">
                                                        <!-- Replace your Merchant ID -->
                                                        <?php $custom_2 = strtoupper(uid(10)); ?>
                                                        <input type="hidden" name="return_url"
                                                               value="<?php echo URLROOT . '/pmt_payhere/payhere_return/' . $custom_2; ?>">
                                                        <input type="hidden" name="cancel_url"
                                                               value="<?php echo URLROOT . '/pmt_payhere/payhere_cancel'; ?>">
                                                        <input type="hidden" name="notify_url"
                                                               value="<?php echo URLROOT . '/listeners/payhere_notify'; ?>">
                                                        <input type="hidden" name="order_id"
                                                               value="<?php echo uid(); ?>">
                                                        <input type="hidden" name="items" value="">
                                                        <input type="hidden" name="currency"
                                                               value="<?php echo getOption('default_currency'); ?>">
                                                        <input type="hidden" name="amount"
                                                               value="<?php echo package($data['package_id'])->package_cost; ?>">
                                                        <input type="hidden" name="first_name"
                                                               value="<?php echo user(user_id())->firstname; ?>">
                                                        <input type="hidden" name="last_name"
                                                               value="<?php echo user(user_id())->lastname; ?>">
                                                        <input type="hidden" name="email"
                                                               value="<?php echo user(user_id())->email; ?>">
                                                        <input type="hidden" name="phone"
                                                               value="<?php echo user(user_id())->calling_code; ?><?php echo user(user_id())->phone; ?>">
                                                        <input type="hidden" name="address"
                                                               value="<?php echo user(user_id())->street; ?>">
                                                        <input type="hidden" name="city"
                                                               value="<?php echo user(user_id())->city; ?>">
                                                        <input type="hidden" name="country"
                                                               value="<?php echo country(user(user_id())->country_id)->short_name; ?>">
                                                        <input type="hidden" name="custom_1"
                                                               value="<?php echo user_id() . '|' . $data['package_id']; ?>">
                                                        <input type="hidden" name="custom_2"
                                                               value="<?php echo $custom_2; ?>">
                                                               <input type="submit" class="btn btn-primary float-end"
                               value="<?php echo getOption('payhere_label'); ?>"/>
</form>
<?php require APPROOT . '/views/inc/footer.php'; ?>
