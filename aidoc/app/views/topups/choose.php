<?php $page = 'payment_method'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
    <div class="col-md-12">
        <div class="card mb-3">
            <div class="card-body">
                <?php echo label('amount_to_pay') . ' : ' . bold_currency_format($data['topup_plan']->topup_plan_cost); ?>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="card mb-3">
                <div class="card-header"><?php echo label('payment_method'); ?></div>
                <div class="card-body">
                    <form name="payment_method" id="payment_method"
                          action="<?php echo URLROOT; ?>/topups/choosen/<?php echo $data['topup_plan_id']; ?>"
                          method="post"
                          autocomplete="off"
                          enctype="multipart/form-data">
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
                                    <?php if ($data['topup_plan']->topup_plan_cost == 0 && $payment_option->payment_option == 'free-trial') { ?>
                                        <div class="form-check">
                                            <input class="form-check-input"
                                                   id="<?php echo $payment_option->payment_option; ?>"
                                                   name="payment_option"
                                                   value="<?php echo $payment_option->payment_option; ?>" type="radio"
                                                   required>
                                            <label for="<?php echo $payment_option->payment_option; ?>"><?php echo $payment_option->payment_option_name; ?></label>
                                        </div>
                                    <?php } elseif ($data['topup_plan']->topup_plan_cost > 0 && $payment_option->payment_option != 'free-trial') { ?>
                                        <div class="form-check">
                                            <input class="form-check-input"
                                                   id="<?php echo $payment_option->payment_option; ?>"
                                                   name="payment_option"
                                                   value="<?php echo $payment_option->payment_option; ?>" type="radio"
                                                   required>
                                            <label for="<?php echo $payment_option->payment_option; ?>"><?php echo $payment_option->payment_option_name; ?></label>
                                        </div>
                                    <?php } ?>
                                <?php } ?>
                            <?php } ?>
                            <input type="hidden" class="form-control" id="topup_plan_id" name="topup_plan_id"
                                   value="<?php echo $data['topup_plan_id']; ?>">
                            <input type="hidden" class="form-control" value="<?php echo uid(8); ?>"
                                   name="subscription_uid">
                        </div>
                        <button type="submit" class="btn btn-primary float-end mt-3">
                            <?php echo label('next'); ?>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <?php if (isSuperAdmin()) { ?>
            <div class="col-md-6">
                <div class="main-card mb-3 card">
                    <div class="card-header"><?php echo label('offline_payment'); ?></div>
                    <div class="card-body">
                        <div class="col-md-12">
                            <form action="<?php echo URLROOT; ?>/topups/record_payment/<?php echo $data['topup_plan_id']; ?>"
                                  method="post" autocomplete="off" enctype="multipart/form-data">
                                <div class="form-group mb-3">
                                    <label><?php echo label('user'); ?> <span class="symbol required"></span></label>
                                    <select data-show-subtext="true" data-live-search="true"
                                            class="form-control <?php echo selectpicker(); ?>" id="user_id"
                                            name="user_id"
                                            required>
                                        <option value=""></option>
                                        <?php foreach (users() as $user) { ?>
                                            <?php if (!$user->role_id) { ?>
                                                <option value="<?php echo $user->user_id; ?>"><?php echo $user->username; ?> </option>
                                            <?php } ?>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="form-group mb-3">
                                    <label><?php echo label('payment_option'); ?> <span class="symbol required"></span></label>
                                    <select data-show-subtext="true" data-live-search="true"
                                            class="form-control <?php echo selectpicker(); ?>" id="payment_option_id"
                                            name="payment_option_id" required>
                                        <option value=""></option>
                                        <?php foreach (payment_options(0) as $payment_option) { ?>
                                            <option value="<?php echo $payment_option->payment_option_id; ?>"><?php echo $payment_option->payment_option_name; ?> </option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="form-group mb-3">
                                    <label><?php echo label('unique_number'); ?> <span
                                                class="symbol required"></span></label>
                                    <input type="text"
                                           value="<?php echo !empty($data['transaction_id']) ? $data['transaction_id'] : ''; ?>"
                                           class="form-control" id="transaction_id" name="transaction_id" required>
                                </div>
                                <div class="form-group mb-3">
                                    <label><?php echo label('amount_paid'); ?> <span
                                                class="symbol required"></span></label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span
                                                    class="input-group-text"><?php echo useCurrency(); ?></span></div>
                                        <input type="text"
                                               value="<?php echo !empty($data['amount_added']) ? $data['amount_added'] : ''; ?>"
                                               name="amount_added" class="form-control" required>
                                    </div>
                                </div>
                                <div class="form-group mb-3">
                                    <button class="btn btn-primary btn-wide float-end" type="submit">
                                        <input type="hidden" class="form-control" value="<?php echo uid(8); ?>"
                                               name="subscription_uid">
                                        <input type="hidden" class="form-control" id="topup_plan_id"
                                               name="topup_plan_id"
                                               value="<?php echo $data['topup_plan_id']; ?>">
                                        <textarea class="form-control" name="subscription_items"
                                                  style="display:none;"><?php echo $data['subscription_items']; ?></textarea>
                                        <?php echo label('add_payment'); ?>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
<?php require APPROOT . '/views/inc/footer.php'; ?>