<?php $page = 'payment_method'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
    <div class="main-card mb-3 card">
        <div class="card-header"><?php echo label('payment_method'); ?></div>
        <div class="card-body">
            <form name="payment_method" id="payment_method" action="<?php echo URLROOT; ?>/gateways/choose"
                  method="post" autocomplete="off" enctype="multipart/form-data">
                <div class="card card-transparent">
                    <div class="card-body">
                        <?php foreach (payment_options() as $payment_option) {
                            if (payment_option_slug($payment_option->payment_option)->payment_option_online) {
                                $isPaymentGatewayActive = isPaymentGatewayActive($payment_option->payment_option . '_live_enabled');
                                $accepted_currencies_array = array_map('trim', explode(',', payment_option_slug($payment_option->payment_option)->payment_option_currencies));
                                $landing = $payment_option->payment_option . '.php';
                            } elseif (!payment_option_slug($payment_option->payment_option)->payment_option_online) {
                                $isPaymentGatewayActive = payment_option_slug($payment_option->payment_option)->payment_option_status_id;
                                $accepted_currencies_array = array(getOption('default_currency'));
                                $landing = 'cash_on_delivery.php';
                            }
                            $accepted_currencies = "accepted_" . $payment_option->payment_option . "_currencies";
                            if ($isPaymentGatewayActive && in_array(getOption('default_currency'), $accepted_currencies_array)) { ?>
                                    <div class="form-check">
                                        <input class="form-check-input"
                                               id="<?php echo $payment_option->payment_option; ?>"
                                               name="payment_option"
                                               value="<?php echo $payment_option->payment_option; ?>"
                                               type="radio" required>
                                        <label for="<?php echo $payment_option->payment_option; ?>"><?php echo $payment_option->payment_option_name; ?></label>
                                    </div>
                                <?php } ?>
                        <?php } ?>
                        <button type="submit" class="btn btn-primary float-end">
                            <?php echo label('next'); ?>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
<?php require APPROOT . '/views/inc/footer.php'; ?>