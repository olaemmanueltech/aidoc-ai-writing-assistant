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
                                if ($payment_option->company_id == invoice($data['invoice_id'])->company_id) {
                                    $isPaymentGatewayActive = payment_option_slug($payment_option->payment_option)->payment_option_status_id;
                                    $accepted_currencies_array = array(getOption('default_currency'));
                                    $landing = 'cash_on_delivery.php';
                                }
                            }
                            $accepted_currencies = "accepted_" . $payment_option->payment_option . "_currencies";
                            if ($isPaymentGatewayActive && in_array(getOption('default_currency'), $accepted_currencies_array)) {
                                if (is_null(payment_option_slug($payment_option->payment_option)->company_id) || payment_option_slug($payment_option->payment_option)->company_id == invoice($data['invoice_id'])->company_id) {
                                    ?>
                                    <div class="form-check">
                                        <input class="form-check-input"
                                               id="<?php echo $payment_option->payment_option; ?>"
                                               name="payment_option"
                                               value="<?php echo $payment_option->payment_option; ?>"
                                               type="radio" required>
                                        <label for="<?php echo $payment_option->payment_option; ?>"><?php echo $payment_option->payment_option_name; ?></label>
                                    </div>
                                <?php }
                            } ?>
                        <?php } ?>
                        <?php if (getOption('allow_customer_to_modify_the_amount_to_pay') == 1) { ?>
                            <div class="form-group mb-3">
                                <label class="control-label"><?php echo label('amount_to_pay'); ?> <span
                                            class="symbol required"></span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span
                                                class="input-group-text"><?php echo useCurrency(); ?></span></div>
                                    <input type="text" name="invoice_balance"
                                           value="<?php echo $data['invoice_balance']; ?>" class="form-control"
                                           required>
                                </div>
                            </div>
                        <?php } else { ?>
                            <input type="hidden" class="form-control" id="invoice_balance" name="invoice_balance"
                                   value="<?php echo $data['invoice_balance']; ?>">
                        <?php } ?>
                        <input type="hidden" class="form-control" value="1" name="quantity">
                        <input type="hidden" class="form-control" value="<?php echo $data['invoice_id']; ?>"
                               name="invoice_id">
                        <button type="submit" class="btn btn-primary float-end">
                            <?php echo label('next'); ?>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
<?php require APPROOT . '/views/inc/footer.php'; ?>