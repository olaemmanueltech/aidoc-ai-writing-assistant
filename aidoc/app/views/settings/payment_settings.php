<?php $page = 'payment_settings'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
    <div class="col-md-12">
    <div class="main-card mb-3 card">
    <div class="card-body">
        <ul class="nav nav-tabs nav-justified">
            <li class="nav-item"><a data-bs-toggle="tab" href="#panel_payment_settings_overview"
                                    class="active nav-link"><?php echo label('overview'); ?></a></li>
            <?php foreach (payment_options(1) as $payment_option) { ?>
                <?php $payment_option_slug = $payment_option->payment_option; ?>
                <li class="nav-item"><a data-bs-toggle="tab" href="#panel_<?php echo $payment_option_slug; ?>_settings"
                                        class="nav-link text-nowrap"><?php echo $payment_option->payment_option_name; ?></a>
                </li>
            <?php } ?>
        </ul>
        <div class="tab-content">
            <div id="panel_payment_settings_overview" class="tab-pane active" role="tabpanel"
                 aria-labelledby="panel_paypal_standard_settings_tab">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card bg-transparent mt-3">
                            <div class="card-header">
                                <?php echo label('payment_settings_overview'); ?>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead>
                                        <tr>
                                            <th><?php echo label('payment_gateway'); ?></th>
                                            <th><?php echo label('is_sandbox_or_live'); ?>?</th>
                                            <th><?php echo label('is_active'); ?>?</th>
                                            <th>
                                                <?php echo label('is'); ?> <?php echo getOption('default_currency'); ?> <?php echo label('accepted'); ?>
                                                ?
                                                <a href="javascript:void(0)"
                                                   data-content="<?php echo label('payment_settings_desc_5'); ?>."
                                                   data-title="<?php echo label('accepted_currencies'); ?>"
                                                   data-placement="bottom" data-toggle="popover">
                                                    <i class="ti-help-alt text-large text-primary"></i>
                                                </a>
                                            </th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php foreach (payment_options(1) as $payment_option) { ?>
                                            <?php if ($payment_option->payment_option != 'wallet') { ?>
                                                <tr>
                                                    <td><?php echo $payment_option->payment_option_name; ?></td>
                                                    <td><?php if (payment_option_settings($payment_option->payment_option)['live_enabled']->option_value == '1') {
                                                            echo '<span class="label label-success">' . label('live') . '</span>';
                                                        } else {
                                                            echo '<span class="label label-warning">' . label('sandbox_demo') . '</span>';
                                                        } ?></td>
                                                    <td><?php echo yes_no_label(payment_option_settings($payment_option->payment_option)['live_enabled']->option_autoload); ?></td>
                                                    <td><?php 
                                                    $currencies = explode(',', $payment_option->payment_option_currencies);
                                                    $currencies = array_map('trim', $currencies);
                                                    if (!in_array(getOption('default_currency'), $currencies)) {
                                                            echo yes_no_label(0);
                                                        } else {
                                                            echo yes_no_label(1);
                                                        } ?></td>
                                                </tr>
                                            <?php } ?>
                                        <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="panel_paypal_standard_settings" class="tab-pane fade">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card bg-transparent mt-3">
                            <div class="card-header">
                                <?php echo label('paypal_standard_settings'); ?>
                            </div>
                            <div class="card-body">
                                <form action="<?php echo URLROOT; ?>/settings/update_paypal_standard_settings"
                                      method="post" autocomplete="off" enctype="multipart/form-data">
                                    
                                    <div class="mb-3">
                                        <label for="input-form-control"><?php echo label('paypal_standard_active'); ?>
                                            ?</label>
                                        <div class="mb-3">
                                            <div class="radio mybizcms-radio radio-lg radio-primary radio-inline">
                                                <input id="paypal_standard11" class="option_autoload"
                                                       name="option_autoload"
                                                       value="1" <?php if (payment_option_settings('paypal_standard')['live_enabled']->option_autoload == '1') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="paypal_standard11"><?php echo label('yes'); ?></label>
                                                <input id="paypal_standard00" class="option_autoload"
                                                       name="option_autoload"
                                                       value="0" <?php if (payment_option_settings('paypal_standard')['live_enabled']->option_autoload == '0') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="paypal_standard00"><?php echo label('no'); ?></label>
                                            </div>
                                        </div>
                                        <label for="input-form-control"><?php echo label('paypal_standard_status'); ?></label>
                                        <div class="mb-3">
                                            <div class="radio mybizcms-radio radio-lg radio-primary radio-inline">
                                                <input id="paypal_standard0" class="paypal_standard_status"
                                                       name="paypal_standard_status"
                                                       value="0" <?php if (payment_option_settings('paypal_standard')['live_enabled']->option_value == '0') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="paypal_standard0"><?php echo label('sandbox_demo'); ?></label>
                                                <input id="paypal_standard1" class="paypal_standard_status"
                                                       name="paypal_standard_status"
                                                       value="1" <?php if (payment_option_settings('paypal_standard')['live_enabled']->option_value == '1') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="paypal_standard1"><?php echo label('live'); ?></label>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('paypal_standard_label'); ?></label>
                                            <input type="text" id="paypal_standard_label" name="paypal_standard_label"
                                                   class="form-control"
                                                   value="<?php echo getOption('paypal_standard_label'); ?>"/>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('paypal_standard_email'); ?></label>
                                            <input type="text" id="paypal_standard_email" name="paypal_standard_email"
                                                   class="form-control"
                                                   value="<?php echo payment_option_settings('paypal_standard')['settings']->paypal_standard_email; ?>"/>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('accepted_currencies'); ?></label>
                                            <textarea id="payment_option_currencies" name="payment_option_currencies"
                                                      class="form-control"><?php echo payment_option_slug('paypal_standard')->payment_option_currencies; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <button class="btn btn-primary btn-wide float-end" type="submit">
                                            <?php echo label('update_paypal_standard_settings'); ?>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="panel_paypal_pro_settings" class="tab-pane fade">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card bg-transparent mt-3">
                            <div class="card-header">
                                <?php echo label('paypal_pro_settings'); ?>
                            </div>
                            <div class="card-body">
                                <form action="<?php echo URLROOT; ?>/settings/update_paypal_pro_settings" method="post"
                                      autocomplete="off"
                                      enctype="multipart/form-data">
                                    
                                    <label for="input-form-control"><?php echo label('paypal_pro_active'); ?>?</label>
                                    <div class="mb-3">
                                        <div class="radio mybizcms-radio radio-lg radio-primary radio-inline">
                                            <input id="paypal_pro11" class="option_autoload" name="option_autoload"
                                                   value="1" <?php if (payment_option_settings('paypal_pro')['live_enabled']->option_autoload == '1') {
                                                echo 'checked';
                                            } ?> type="radio">
                                            <label for="paypal_pro11"><?php echo label('yes'); ?></label>
                                            <input id="paypal_pro00" class="option_autoload" name="option_autoload"
                                                   value="0" <?php if (payment_option_settings('paypal_pro')['live_enabled']->option_autoload == '0') {
                                                echo 'checked';
                                            } ?> type="radio">
                                            <label for="paypal_pro00"><?php echo label('no'); ?></label>
                                        </div>
                                    </div>
                                    <label for="input-form-control"><?php echo label('paypal_pro_status'); ?></label>
                                    <div class="mb-3">
                                        <div class="radio mybizcms-radio radio-lg radio-primary radio-inline">
                                            <input id="paypal_pro0" class="paypal_pro_status" name="paypal_pro_status"
                                                   value="0" <?php if (payment_option_settings('paypal_pro')['live_enabled']->option_value == '0') {
                                                echo 'checked';
                                            } ?> type="radio">
                                            <label for="paypal_pro0"><?php echo label('sandbox_demo'); ?></label>
                                            <input id="paypal_pro1" class="paypal_pro_status" name="paypal_pro_status"
                                                   value="1" <?php if (payment_option_settings('paypal_pro')['live_enabled']->option_value == '1') {
                                                echo 'checked';
                                            } ?> type="radio">
                                            <label for="paypal_pro1"><?php echo label('live'); ?></label>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label><?php echo label('paypal_pro_label'); ?></label>
                                        <input type="text" id="paypal_pro_label" name="paypal_pro_label"
                                               class="form-control"
                                               value="<?php echo getOption('paypal_pro_label'); ?>"/>
                                    </div>
                                    <div class="mb-3">
                                        <label><?php echo label('paypal_pro_username'); ?></label>
                                        <input type="text" id="paypal_pro_username" name="paypal_pro_username"
                                               class="form-control"
                                               value="<?php echo payment_option_settings('paypal_pro')['settings']->paypal_pro_username; ?>"/>
                                    </div>
                                    <div class="mb-3">
                                        <label><?php echo label('paypal_pro_password'); ?></label>
                                        <input type="text" id="paypal_pro_password" name="paypal_pro_password"
                                               class="form-control"
                                               value="<?php echo payment_option_settings('paypal_pro')['settings']->paypal_pro_password; ?>"/>
                                    </div>
                                    <div class="mb-3">
                                        <label><?php echo label('paypal_pro_signature'); ?></label>
                                        <input type="text" id="paypal_pro_signature" name="paypal_pro_signature"
                                               class="form-control"
                                               value="<?php echo payment_option_settings('paypal_pro')['settings']->paypal_pro_signature; ?>"/>
                                    </div>
                                    <div class="mb-3">
                                        <label><?php echo label('accepted_currencies'); ?></label>
                                        <textarea id="payment_option_currencies" name="payment_option_currencies"
                                                  class="form-control"><?php echo payment_option_slug('paypal_pro')->payment_option_currencies; ?></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <button class="btn btn-primary btn-wide float-end" type="submit">
                                            <?php echo label('update_paypal_pro_settings'); ?>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="panel_stripe_settings" class="tab-pane fade">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card bg-transparent mt-3">
                            <div class="card-header">
                                <?php echo label('stripe_settings'); ?>
                            </div>
                            <div class="card-body">
                                <form action="<?php echo URLROOT; ?>/settings/update_stripe_settings" method="post"
                                      autocomplete="off"
                                      enctype="multipart/form-data">
                                    
                                    <div class="mb-3">
                                        <label for="input-form-control"><?php echo label('stripe_active'); ?>?</label>
                                        <div class="mb-3">
                                            <div class="radio mybizcms-radio radio-lg radio-primary radio-inline">
                                                <input id="stripe11" class="option_autoload" name="option_autoload"
                                                       value="1" <?php if (payment_option_settings('stripe')['live_enabled']->option_autoload == '1') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="stripe11"><?php echo label('yes'); ?></label>
                                                <input id="stripe00" class="option_autoload" name="option_autoload"
                                                       value="0" <?php if (payment_option_settings('stripe')['live_enabled']->option_autoload == '0') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="stripe00"><?php echo label('no'); ?></label>
                                            </div>
                                        </div>
                                        <label for="input-form-control"><?php echo label('stripe_status'); ?></label>
                                        <div class="mb-3">
                                            <div class="radio mybizcms-radio radio-lg radio-primary radio-inline">
                                                <input id="stripe0" class="stripe_status" name="stripe_status"
                                                       value="0" <?php if (payment_option_settings('stripe')['live_enabled']->option_value == '0') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="stripe0"><?php echo label('sandbox_demo'); ?></label>
                                                <input id="stripe1" class="stripe_status" name="stripe_status"
                                                       value="1" <?php if (payment_option_settings('stripe')['live_enabled']->option_value == '1') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="stripe1"><?php echo label('live'); ?></label>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('stripe_label'); ?></label>
                                            <input type="text" id="stripe_label" name="stripe_label"
                                                   class="form-control"
                                                   value="<?php echo getOption('stripe_label'); ?>"/>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('stripe_secret_key'); ?></label>
                                            <input type="text" id="stripe_secret_key" name="stripe_secret_key"
                                                   class="form-control"
                                                   value="<?php echo payment_option_settings('stripe')['settings']->stripe_secret_key; ?>"/>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('stripe_publishable_key'); ?></label>
                                            <input type="text" id="stripe_publishable_key" name="stripe_publishable_key"
                                                   class="form-control"
                                                   value="<?php echo payment_option_settings('stripe')['settings']->stripe_publishable_key; ?>"/>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('accepted_currencies'); ?></label>
                                            <textarea id="payment_option_currencies" name="payment_option_currencies"
                                                      class="form-control"><?php echo payment_option_slug('stripe')->payment_option_currencies; ?></textarea>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('accepted_zero_decimal_currencies'); ?></label>
                                            <textarea id="payment_option_zero_decimal_currencies"
                                                      name="payment_option_zero_decimal_currencies"
                                                      class="form-control"><?php echo payment_option_slug('stripe')->payment_option_zero_decimal_currencies; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <button class="btn btn-primary btn-wide float-end" type="submit">
                                            <?php echo label('update_stripe_settings'); ?>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="panel_authorize_net_settings" class="tab-pane fade">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card bg-transparent mt-3">
                            <div class="card-header">
                                <?php echo label('authorize_net_settings'); ?>
                            </div>
                            <div class="card-body">
                                <form action="<?php echo URLROOT; ?>/settings/update_authorize_net_settings"
                                      autocomplete="off"
                                      method="post" enctype="multipart/form-data">
                                    
                                    <div class="mb-3">
                                        <label for="input-form-control"><?php echo label('authorize_net_active'); ?>
                                            ?</label>
                                        <div class="mb-3">
                                            <div class="radio mybizcms-radio radio-lg radio-primary radio-inline">
                                                <input id="authorize_net11" class="option_autoload"
                                                       name="option_autoload"
                                                       value="1" <?php if (payment_option_settings('authorize_net')['live_enabled']->option_autoload == '1') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="authorize_net11"><?php echo label('yes'); ?></label>
                                                <input id="authorize_net00" class="option_autoload"
                                                       name="option_autoload"
                                                       value="0" <?php if (payment_option_settings('authorize_net')['live_enabled']->option_autoload == '0') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="authorize_net00"><?php echo label('no'); ?></label>
                                            </div>
                                        </div>
                                        <label for="input-form-control"><?php echo label('authorize_net_status'); ?></label>
                                        <div class="mb-3">
                                            <div class="radio mybizcms-radio radio-lg radio-primary radio-inline">
                                                <input id="authorize_net0" class="authorize_net_status"
                                                       name="authorize_net_status"
                                                       value="0" <?php if (payment_option_settings('authorize_net')['live_enabled']->option_value == '0') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="authorize_net0"><?php echo label('sandbox_demo'); ?></label>
                                                <input id="authorize_net1" class="authorize_net_status"
                                                       name="authorize_net_status"
                                                       value="1" <?php if (payment_option_settings('authorize_net')['live_enabled']->option_value == '1') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="authorize_net1"><?php echo label('live'); ?></label>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('authorize_net_label'); ?></label>
                                            <input type="text" id="authorize_net_label" name="authorize_net_label"
                                                   class="form-control"
                                                   value="<?php echo getOption('authorize_net_label'); ?>"/>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('authorize_net_login_id'); ?></label>
                                            <input type="text" id="authorize_net_login_id" name="authorize_net_login_id"
                                                   class="form-control"
                                                   value="<?php echo payment_option_settings('authorize_net')['settings']->authorize_net_login_id; ?>"/>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('authorize_net_transaction_key'); ?></label>
                                            <input type="text" id="authorize_net_transaction_key"
                                                   name="authorize_net_transaction_key" class="form-control"
                                                   value="<?php echo payment_option_settings('authorize_net')['settings']->authorize_net_transaction_key; ?>"/>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('accepted_currencies'); ?></label>
                                            <textarea id="payment_option_currencies" name="payment_option_currencies"
                                                      class="form-control"><?php echo payment_option_slug('authorize_net')->payment_option_currencies; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <button class="btn btn-primary btn-wide float-end" type="submit">
                                            <?php echo label('update_authorize_net_settings'); ?>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="panel_twocheckout_settings" class="tab-pane fade">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card bg-transparent mt-3">
                            <div class="card-header">
                                <?php echo label('2checkout_settings'); ?>
                            </div>
                            <div class="card-body">
                                <form action="<?php echo URLROOT; ?>/settings/update_two_checkout_settings"
                                      autocomplete="off"
                                      method="post" enctype="multipart/form-data">
                                    
                                    <div class="mb-3">
                                        <label for="input-form-control"><?php echo label('2checkout'); ?> <?php echo label('active'); ?>
                                            ?</label>
                                        <div class="mb-3">
                                            <div class="radio mybizcms-radio radio-lg radio-primary radio-inline">
                                                <input id="twocheckout11" class="option_autoload" name="option_autoload"
                                                       value="1" <?php if (payment_option_settings('twocheckout')['live_enabled']->option_autoload == '1') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="twocheckout11"><?php echo label('yes'); ?></label>
                                                <input id="twocheckout00" class="option_autoload" name="option_autoload"
                                                       value="0" <?php if (payment_option_settings('twocheckout')['live_enabled']->option_autoload == '0') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="twocheckout00"><?php echo label('no'); ?></label>
                                            </div>
                                        </div>
                                        <label for="input-form-control"><?php echo label('2checkout'); ?><?php echo label('status'); ?></label>
                                        <div class="mb-3">
                                            <div class="radio mybizcms-radio radio-lg radio-primary radio-inline">
                                                <input id="twocheckout0" class="twocheckout_status"
                                                       name="twocheckout_status"
                                                       value="0" <?php if (payment_option_settings('twocheckout')['live_enabled']->option_value == '0') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="twocheckout0"><?php echo label('sandbox_demo'); ?></label>
                                                <input id="twocheckout1" class="twocheckout_status"
                                                       name="twocheckout_status"
                                                       value="1" <?php if (payment_option_settings('twocheckout')['live_enabled']->option_value == '1') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="twocheckout1"><?php echo label('live'); ?></label>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('2checkout'); ?><?php echo label('label'); ?></label>
                                            <input type="text" id="twocheckout_label" name="twocheckout_label"
                                                   class="form-control"
                                                   value="<?php echo getOption('twocheckout_label'); ?>"/>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('2checkout'); ?><?php echo label('publishable_key'); ?></label>
                                            <input type="text" id="twocheckout_publishable_key"
                                                   name="twocheckout_publishable_key" class="form-control"
                                                   value="<?php echo payment_option_settings('twocheckout')['settings']->twocheckout_publishable_key; ?>"/>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('2checkout'); ?><?php echo label('private_key'); ?></label>
                                            <input type="text" id="twocheckout_private_key"
                                                   name="twocheckout_private_key" class="form-control"
                                                   value="<?php echo payment_option_settings('twocheckout')['settings']->twocheckout_private_key; ?>"/>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('2checkout'); ?><?php echo label('account_number'); ?></label>
                                            <input type="text" id="twocheckout_account_number"
                                                   name="twocheckout_account_number" class="form-control"
                                                   value="<?php echo payment_option_settings('twocheckout')['settings']->twocheckout_account_number; ?>"/>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label><?php echo label('accepted_currencies'); ?></label>
                                        <textarea id="payment_option_currencies" name="payment_option_currencies"
                                                  class="form-control"><?php echo payment_option_slug('twocheckout')->payment_option_currencies; ?></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <button class="btn btn-primary btn-wide float-end" type="submit">
                                            <?php echo label('update_2checkout_settings'); ?>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="panel_paytm_settings" class="tab-pane fade">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card bg-transparent mt-3">
                            <div class="card-header">
                                <?php echo label('paytm_settings'); ?>
                            </div>
                            <div class="card-body">
                                <form action="<?php echo URLROOT; ?>/settings/update_paytm_settings" method="post"
                                      autocomplete="off"
                                      enctype="multipart/form-data">
                                    
                                    <div class="mb-3">
                                        <label for="input-form-control"><?php echo label('paytm_active'); ?>?</label>
                                        <div class="mb-3">
                                            <div class="radio mybizcms-radio radio-lg radio-primary radio-inline">
                                                <input id="paytm11" class="option_autoload" name="option_autoload"
                                                       value="1" <?php if (payment_option_settings('paytm')['live_enabled']->option_autoload == '1') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="paytm11"><?php echo label('yes'); ?></label>
                                                <input id="paytm00" class="option_autoload" name="option_autoload"
                                                       value="0" <?php if (payment_option_settings('paytm')['live_enabled']->option_autoload == '0') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="paytm00"><?php echo label('no'); ?></label>
                                            </div>
                                        </div>
                                        <label for="input-form-control"><?php echo label('paytm_status'); ?></label>
                                        <div class="mb-3">
                                            <div class="radio mybizcms-radio radio-lg radio-primary radio-inline">
                                                <input id="paytm0" class="paytm_status" name="paytm_status"
                                                       value="0" <?php if (payment_option_settings('paytm')['live_enabled']->option_value == '0') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="paytm0"><?php echo label('sandbox_demo'); ?></label>
                                                <input id="paytm1" class="paytm_status" name="paytm_status"
                                                       value="1" <?php if (payment_option_settings('paytm')['live_enabled']->option_value == '1') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="paytm1"><?php echo label('live'); ?></label>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('paytm_label'); ?></label>
                                            <input type="text" id="paytm_label" name="paytm_label" class="form-control"
                                                   value="<?php echo getOption('paytm_label'); ?>"/>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('paytm_merchant_key'); ?></label>
                                            <input type="text" id="paytm_merchant_key" name="paytm_merchant_key"
                                                   class="form-control"
                                                   value="<?php echo payment_option_settings('paytm')['settings']->paytm_merchant_key; ?>"/>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('paytm_merchant_mid'); ?></label>
                                            <input type="text" id="paytm_merchant_mid" name="paytm_merchant_mid"
                                                   class="form-control"
                                                   value="<?php echo payment_option_settings('paytm')['settings']->paytm_merchant_mid; ?>"/>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('paytm_merchant_website'); ?></label>
                                            <input type="text" id="paytm_merchant_website" name="paytm_merchant_website"
                                                   class="form-control"
                                                   value="<?php echo payment_option_settings('paytm')['settings']->paytm_merchant_website; ?>"/>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('accepted_currencies'); ?></label>
                                            <textarea id="payment_option_currencies" name="payment_option_currencies"
                                                      class="form-control"><?php echo payment_option_slug('paytm')->payment_option_currencies; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <button class="btn btn-primary btn-wide float-end" type="submit">
                                            <?php echo label('update_paytm_settings'); ?>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="panel_payu_money_settings" class="tab-pane fade">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card bg-transparent mt-3">
                            <div class="card-header">
                                <?php echo label('payu_money_settings'); ?>
                            </div>
                            <div class="card-body">
                                <form action="<?php echo URLROOT; ?>/settings/update_payu_money_settings" method="post"
                                      autocomplete="off"
                                      enctype="multipart/form-data">
                                    
                                    <div class="mb-3">
                                        <label for="input-form-control"><?php echo label('payu_money_active'); ?>
                                            ?</label>
                                        <div class="mb-3">
                                            <div class="radio mybizcms-radio radio-lg radio-primary radio-inline">
                                                <input id="payu_money11" class="option_autoload" name="option_autoload"
                                                       value="1" <?php if (payment_option_settings('payu_money')['live_enabled']->option_autoload == '1') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="payu_money11"><?php echo label('yes'); ?></label>
                                                <input id="payu_money00" class="option_autoload" name="option_autoload"
                                                       value="0" <?php if (payment_option_settings('payu_money')['live_enabled']->option_autoload == '0') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="payu_money00"><?php echo label('no'); ?></label>
                                            </div>
                                        </div>
                                        <label for="input-form-control"><?php echo label('payu_money_status'); ?></label>
                                        <div class="mb-3">
                                            <div class="radio mybizcms-radio radio-lg radio-primary radio-inline">
                                                <input id="payu_money0" class="payu_money_status"
                                                       name="payu_money_status"
                                                       value="0" <?php if (payment_option_settings('payu_money')['live_enabled']->option_value == '0') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="payu_money0"><?php echo label('sandbox_demo'); ?></label>
                                                <input id="payu_money1" class="payu_money_status"
                                                       name="payu_money_status"
                                                       value="1" <?php if (payment_option_settings('payu_money')['live_enabled']->option_value == '1') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="payu_money1"><?php echo label('live'); ?></label>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('payu_money_label'); ?></label>
                                            <input type="text" id="payu_money_label" name="payu_money_label"
                                                   class="form-control"
                                                   value="<?php echo getOption('payu_money_label'); ?>"/>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('payu_money_merchant_id'); ?></label>
                                            <input type="text" id="payu_money_merchant_id" name="payu_money_merchant_id"
                                                   class="form-control"
                                                   value="<?php echo payment_option_settings('payu_money')['settings']->payu_money_merchant_id; ?>"/>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('payu_money_merchant_key'); ?></label>
                                            <input type="text" id="payu_money_merchant_key"
                                                   name="payu_money_merchant_key" class="form-control"
                                                   value="<?php echo payment_option_settings('payu_money')['settings']->payu_money_merchant_key; ?>"/>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('payu_money_merchant_salt'); ?></label>
                                            <input type="text" id="payu_money_merchant_salt"
                                                   name="payu_money_merchant_salt" class="form-control"
                                                   value="<?php echo payment_option_settings('payu_money')['settings']->payu_money_merchant_salt; ?>"/>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('accepted_currencies'); ?></label>
                                            <textarea id="payment_option_currencies" name="payment_option_currencies"
                                                      class="form-control"><?php echo payment_option_slug('payu_money')->payment_option_currencies; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <button class="btn btn-primary btn-wide float-end" type="submit">
                                            <?php echo label('update_payu_money_settings'); ?>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="panel_flutterwave_settings" class="tab-pane fade">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card bg-transparent mt-3">
                            <div class="card-header">
                                <?php echo label('flutterwave_settings'); ?>
                            </div>
                            <div class="card-body">
                                <form action="<?php echo URLROOT; ?>/settings/update_flutterwave_settings" method="post"
                                      autocomplete="off"
                                      enctype="multipart/form-data">
                                    
                                    <div class="mb-3">
                                        <label for="input-form-control"><?php echo label('flutterwave_active'); ?>
                                            ?</label>
                                        <div class="mb-3">
                                            <div class="radio mybizcms-radio radio-lg radio-primary radio-inline">
                                                <input id="flutterwave11" class="option_autoload" name="option_autoload"
                                                       value="1" <?php if (payment_option_settings('flutterwave')['live_enabled']->option_autoload == '1') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="flutterwave11"><?php echo label('yes'); ?></label>
                                                <input id="flutterwave00" class="option_autoload" name="option_autoload"
                                                       value="0" <?php if (payment_option_settings('flutterwave')['live_enabled']->option_autoload == '0') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="flutterwave00"><?php echo label('no'); ?></label>
                                            </div>
                                        </div>
                                        <label for="input-form-control"><?php echo label('flutterwave_status'); ?></label>
                                        <div class="mb-3">
                                            <div class="radio mybizcms-radio radio-lg radio-primary radio-inline">
                                                <input id="flutterwave0" class="flutterwave_status"
                                                       name="flutterwave_status"
                                                       value="0" <?php if (payment_option_settings('flutterwave')['live_enabled']->option_value == '0') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="flutterwave0"><?php echo label('sandbox_demo'); ?></label>
                                                <input id="flutterwave1" class="flutterwave_status"
                                                       name="flutterwave_status"
                                                       value="1" <?php if (payment_option_settings('flutterwave')['live_enabled']->option_value == '1') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="flutterwave1"><?php echo label('live'); ?></label>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('flutterwave_label'); ?></label>
                                            <input type="text" id="flutterwave_label" name="flutterwave_label"
                                                   class="form-control"
                                                   value="<?php echo getOption('flutterwave_label'); ?>"/>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('flutterwave_public_key'); ?></label>
                                            <input type="text" id="flutterwave_public_key" name="flutterwave_public_key"
                                                   class="form-control"
                                                   value="<?php echo payment_option_settings('flutterwave')['settings']->flutterwave_public_key; ?>"/>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('flutterwave_secret_key'); ?></label>
                                            <input type="text" id="flutterwave_secret_key" name="flutterwave_secret_key"
                                                   class="form-control"
                                                   value="<?php echo payment_option_settings('flutterwave')['settings']->flutterwave_secret_key; ?>"/>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('flutterwave_encryption_key'); ?></label>
                                            <input type="text" id="flutterwave_encryption_key"
                                                   name="flutterwave_encryption_key" class="form-control"
                                                   value="<?php echo payment_option_settings('flutterwave')['settings']->flutterwave_encryption_key; ?>"/>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('accepted_currencies'); ?></label>
                                            <textarea id="payment_option_currencies" name="payment_option_currencies"
                                                      class="form-control"><?php echo payment_option_slug('flutterwave')->payment_option_currencies; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <button class="btn btn-primary btn-wide float-end" type="submit">
                                            <?php echo label('update_flutterwave_settings'); ?>
                                        </button>
                                    </div>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <div id="panel_sslcommerz_settings" class="tab-pane fade">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card bg-transparent mt-3">
                            <div class="card-header">
                                <?php echo label('sslcommerz_settings'); ?>
                            </div>
                            <div class="card-body">
                                <form action="<?php echo URLROOT; ?>/settings/update_sslcommerz_settings" method="post"
                                      autocomplete="off"
                                      enctype="multipart/form-data">
                                    
                                    <div class="mb-3">
                                        <label for="input-form-control"><?php echo label('sslcommerz_active'); ?>
                                            ?</label>
                                        <div class="mb-3">
                                            <div class="radio mybizcms-radio radio-lg radio-primary radio-inline">
                                                <input id="sslcommerz11" class="option_autoload" name="option_autoload"
                                                       value="1" <?php if (payment_option_settings('sslcommerz')['live_enabled']->option_autoload == '1') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="sslcommerz11"><?php echo label('yes'); ?></label>
                                                <input id="sslcommerz00" class="option_autoload" name="option_autoload"
                                                       value="0" <?php if (payment_option_settings('sslcommerz')['live_enabled']->option_autoload == '0') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="sslcommerz00"><?php echo label('no'); ?></label>
                                            </div>
                                        </div>
                                        <label for="input-form-control"><?php echo label('sslcommerz_status'); ?></label>
                                        <div class="mb-3">
                                            <div class="radio mybizcms-radio radio-lg radio-primary radio-inline">
                                                <input id="sslcommerz0" class="sslcommerz_status"
                                                       name="sslcommerz_status"
                                                       value="0" <?php if (payment_option_settings('sslcommerz')['live_enabled']->option_value == '0') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="sslcommerz0"><?php echo label('sandbox_demo'); ?></label>
                                                <input id="sslcommerz1" class="sslcommerz_status"
                                                       name="sslcommerz_status"
                                                       value="1" <?php if (payment_option_settings('sslcommerz')['live_enabled']->option_value == '1') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="sslcommerz1"><?php echo label('live'); ?></label>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('sslcommerz_label'); ?></label>
                                            <input type="text" id="sslcommerz_label" name="sslcommerz_label"
                                                   class="form-control"
                                                   value="<?php echo getOption('sslcommerz_label'); ?>"/>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('sslcommerz_store_id'); ?></label>
                                            <input type="text" id="sslcommerz_store_id" name="sslcommerz_store_id"
                                                   class="form-control"
                                                   value="<?php echo payment_option_settings('sslcommerz')['settings']->sslcommerz_store_id; ?>"/>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('sslcommerz_password'); ?></label>
                                            <input type="text" id="sslcommerz_password" name="sslcommerz_password"
                                                   class="form-control"
                                                   value="<?php echo payment_option_settings('sslcommerz')['settings']->sslcommerz_password; ?>"/>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('accepted_currencies'); ?></label>
                                            <textarea id="payment_option_currencies" name="payment_option_currencies"
                                                      class="form-control"><?php echo payment_option_slug('sslcommerz')->payment_option_currencies; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <button class="btn btn-primary btn-wide float-end" type="submit">
                                            <?php echo label('update_sslcommerz_settings'); ?>
                                        </button>
                                    </div>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <div id="panel_voguepay_settings" class="tab-pane fade">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card bg-transparent mt-3">
                            <div class="card-header">
                                <?php echo label('voguepay_settings'); ?>
                            </div>
                            <div class="card-body">
                                <form action="<?php echo URLROOT; ?>/settings/update_voguepay_settings" method="post"
                                      autocomplete="off"
                                      enctype="multipart/form-data">
                                    
                                    <div class="mb-3">
                                        <label for="input-form-control"><?php echo label('voguepay_active'); ?>?</label>
                                        <div class="mb-3">
                                            <div class="radio mybizcms-radio radio-lg radio-primary radio-inline">
                                                <input id="voguepay11" class="option_autoload" name="option_autoload"
                                                       value="1" <?php if (payment_option_settings('voguepay')['live_enabled']->option_autoload == '1') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="voguepay11"><?php echo label('yes'); ?></label>
                                                <input id="voguepay00" class="option_autoload" name="option_autoload"
                                                       value="0" <?php if (payment_option_settings('voguepay')['live_enabled']->option_autoload == '0') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="voguepay00"><?php echo label('no'); ?></label>
                                            </div>
                                        </div>
                                        <label for="input-form-control"><?php echo label('voguepay_status'); ?></label>
                                        <div class="mb-3">
                                            <div class="radio mybizcms-radio radio-lg radio-primary radio-inline">
                                                <input id="voguepay0" class="voguepay_status" name="voguepay_status"
                                                       value="0" <?php if (payment_option_settings('voguepay')['live_enabled']->option_value == '0') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="voguepay0"><?php echo label('sandbox_demo'); ?></label>
                                                <input id="voguepay1" class="voguepay_status" name="voguepay_status"
                                                       value="1" <?php if (payment_option_settings('voguepay')['live_enabled']->option_value == '1') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="voguepay1"><?php echo label('live'); ?></label>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('voguepay_label'); ?></label>
                                            <input type="text" id="voguepay_label" name="voguepay_label"
                                                   class="form-control"
                                                   value="<?php echo getOption('voguepay_label'); ?>"/>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('voguepay_merchant_id'); ?></label>
                                            <input type="text" id="voguepay_merchant_id" name="voguepay_merchant_id"
                                                   class="form-control"
                                                   value="<?php echo payment_option_settings('voguepay')['settings']->voguepay_merchant_id; ?>"/>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('voguepay_developer_code'); ?></label>
                                            <input type="text" id="voguepay_developer_code"
                                                   name="voguepay_developer_code" class="form-control"
                                                   value="<?php echo payment_option_settings('voguepay')['settings']->voguepay_developer_code; ?>"/>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('accepted_currencies'); ?></label>
                                            <textarea id="payment_option_currencies" name="payment_option_currencies"
                                                      class="form-control"><?php echo payment_option_slug('voguepay')->payment_option_currencies; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <button class="btn btn-primary btn-wide float-end" type="submit">
                                            <?php echo label('update_voguepay_settings'); ?>
                                        </button>
                                    </div>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <div id="panel_esewa_settings" class="tab-pane fade">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card bg-transparent mt-3">
                            <div class="card-header">
                                <?php echo label('esewa_settings'); ?>
                            </div>
                            <div class="card-body">
                                <form action="<?php echo URLROOT; ?>/settings/update_esewa_settings" method="post"
                                      autocomplete="off"
                                      enctype="multipart/form-data">
                                    
                                    <div class="mb-3">
                                        <label for="input-form-control"><?php echo label('esewa_active'); ?>?</label>
                                        <div class="mb-3">
                                            <div class="radio mybizcms-radio radio-lg radio-primary radio-inline">
                                                <input id="esewa11" class="option_autoload" name="option_autoload"
                                                       value="1" <?php if (payment_option_settings('esewa')['live_enabled']->option_autoload == '1') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="esewa11"><?php echo label('yes'); ?></label>
                                                <input id="esewa00" class="option_autoload" name="option_autoload"
                                                       value="0" <?php if (payment_option_settings('esewa')['live_enabled']->option_autoload == '0') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="esewa00"><?php echo label('no'); ?></label>
                                            </div>
                                        </div>
                                        <label for="input-form-control"><?php echo label('esewa_status'); ?></label>
                                        <div class="mb-3">
                                            <div class="radio mybizcms-radio radio-lg radio-primary radio-inline">
                                                <input id="esewa0" class="esewa_status" name="esewa_status"
                                                       value="0" <?php if (payment_option_settings('esewa')['live_enabled']->option_value == '0') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="esewa0"><?php echo label('sandbox_demo'); ?></label>
                                                <input id="esewa1" class="esewa_status" name="esewa_status"
                                                       value="1" <?php if (payment_option_settings('esewa')['live_enabled']->option_value == '1') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="esewa1"><?php echo label('live'); ?></label>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('esewa_label'); ?></label>
                                            <input type="text" id="esewa_label" name="esewa_label" class="form-control"
                                                   value="<?php echo getOption('esewa_label'); ?>"/>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('esewa_merchant_code'); ?></label>
                                            <input type="text" id="esewa_merchant_code" name="esewa_merchant_code"
                                                   class="form-control"
                                                   value="<?php echo payment_option_settings('esewa')['settings']->esewa_merchant_code; ?>"/>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('accepted_currencies'); ?></label>
                                            <textarea id="payment_option_currencies" name="payment_option_currencies"
                                                      class="form-control"><?php echo payment_option_slug('esewa')->payment_option_currencies; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <button class="btn btn-primary btn-wide float-end" type="submit">
                                            <?php echo label('update_esewa_settings'); ?>
                                        </button>
                                    </div>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <div id="panel_instamojo_settings" class="tab-pane fade">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card bg-transparent mt-3">
                            <div class="card-header">
                                <?php echo label('instamojo_settings'); ?>
                            </div>
                            <div class="card-body">
                                <form action="<?php echo URLROOT; ?>/settings/update_instamojo_settings" method="post"
                                      autocomplete="off"
                                      enctype="multipart/form-data">
                                    
                                    <div class="mb-3">
                                        <label for="input-form-control"><?php echo label('instamojo_active'); ?>
                                            ?</label>
                                        <div class="mb-3">
                                            <div class="radio mybizcms-radio radio-lg radio-primary radio-inline">
                                                <input id="instamojo11" class="option_autoload" name="option_autoload"
                                                       value="1" <?php if (payment_option_settings('instamojo')['live_enabled']->option_autoload == '1') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="instamojo11"><?php echo label('yes'); ?></label>
                                                <input id="instamojo00" class="option_autoload" name="option_autoload"
                                                       value="0" <?php if (payment_option_settings('instamojo')['live_enabled']->option_autoload == '0') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="instamojo00"><?php echo label('no'); ?></label>
                                            </div>
                                        </div>
                                        <label for="input-form-control"><?php echo label('instamojo_status'); ?></label>
                                        <div class="mb-3">
                                            <div class="radio mybizcms-radio radio-lg radio-primary radio-inline">
                                                <input id="instamojo0" class="instamojo_status" name="instamojo_status"
                                                       value="0" <?php if (payment_option_settings('instamojo')['live_enabled']->option_value == '0') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="instamojo0"><?php echo label('sandbox_demo'); ?></label>
                                                <input id="instamojo1" class="instamojo_status" name="instamojo_status"
                                                       value="1" <?php if (payment_option_settings('instamojo')['live_enabled']->option_value == '1') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="instamojo1"><?php echo label('live'); ?></label>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('instamojo_label'); ?></label>
                                            <input type="text" id="instamojo_label" name="instamojo_label"
                                                   class="form-control"
                                                   value="<?php echo getOption('instamojo_label'); ?>"/>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('instamojo_api_key'); ?></label>
                                            <input type="text" id="instamojo_api_key" name="instamojo_api_key"
                                                   class="form-control"
                                                   value="<?php echo payment_option_settings('instamojo')['settings']->instamojo_api_key; ?>"/>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('instamojo_auth_token'); ?></label>
                                            <input type="text" id="instamojo_auth_token" name="instamojo_auth_token"
                                                   class="form-control"
                                                   value="<?php echo payment_option_settings('instamojo')['settings']->instamojo_auth_token; ?>"/>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('accepted_currencies'); ?></label>
                                            <textarea id="payment_option_currencies" name="payment_option_currencies"
                                                      class="form-control"><?php echo payment_option_slug('instamojo')->payment_option_currencies; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <button class="btn btn-primary btn-wide float-end" type="submit">
                                            <?php echo label('update_instamojo_settings'); ?>
                                        </button>
                                    </div>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <div id="panel_paystack_settings" class="tab-pane fade">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card bg-transparent mt-3">
                            <div class="card-header">
                                <?php echo label('paystack_settings'); ?>
                            </div>
                            <div class="card-body">
                                <form action="<?php echo URLROOT; ?>/settings/update_paystack_settings" method="post"
                                      autocomplete="off"
                                      enctype="multipart/form-data">
                                    
                                    <div class="mb-3">
                                        <label for="input-form-control"><?php echo label('paystack_active'); ?>?</label>
                                        <div class="mb-3">
                                            <div class="radio mybizcms-radio radio-lg radio-primary radio-inline">
                                                <input id="paystack11" class="option_autoload" name="option_autoload"
                                                       value="1" <?php if (payment_option_settings('paystack')['live_enabled']->option_autoload == '1') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="paystack11"><?php echo label('yes'); ?></label>
                                                <input id="paystack00" class="option_autoload" name="option_autoload"
                                                       value="0" <?php if (payment_option_settings('paystack')['live_enabled']->option_autoload == '0') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="paystack00"><?php echo label('no'); ?></label>
                                            </div>
                                        </div>
                                        <label for="input-form-control"><?php echo label('paystack_status'); ?></label>
                                        <div class="mb-3">
                                            <div class="radio mybizcms-radio radio-lg radio-primary radio-inline">
                                                <input id="paystack0" class="paystack_status" name="paystack_status"
                                                       value="0" <?php if (payment_option_settings('paystack')['live_enabled']->option_value == '0') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="paystack0"><?php echo label('sandbox_demo'); ?></label>
                                                <input id="paystack1" class="paystack_status" name="paystack_status"
                                                       value="1" <?php if (payment_option_settings('paystack')['live_enabled']->option_value == '1') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="paystack1"><?php echo label('live'); ?></label>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('paystack_label'); ?></label>
                                            <input type="text" id="paystack_label" name="paystack_label"
                                                   class="form-control"
                                                   value="<?php echo getOption('paystack_label'); ?>"/>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('paystack_secret_key'); ?></label>
                                            <input type="text" id="paystack_secret_key" name="paystack_secret_key"
                                                   class="form-control"
                                                   value="<?php echo payment_option_settings('paystack')['settings']->paystack_secret_key; ?>"/>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('paystack_public_key'); ?></label>
                                            <input type="text" id="paystack_public_key" name="paystack_public_key"
                                                   class="form-control"
                                                   value="<?php echo payment_option_settings('paystack')['settings']->paystack_public_key; ?>"/>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('accepted_currencies'); ?></label>
                                            <textarea id="payment_option_currencies" name="payment_option_currencies"
                                                      class="form-control"><?php echo payment_option_slug('paystack')->payment_option_currencies; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <button class="btn btn-primary btn-wide float-end" type="submit">
                                            <?php echo label('update_paystack_settings'); ?>
                                        </button>
                                    </div>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <div id="panel_aamarpay_settings" class="tab-pane fade">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card bg-transparent mt-3">
                            <div class="card-header">
                                <?php echo label('aamarpay_settings'); ?>
                            </div>
                            <div class="card-body">
                                <form action="<?php echo URLROOT; ?>/settings/update_aamarpay_settings" method="post"
                                      autocomplete="off"
                                      enctype="multipart/form-data">
                                    
                                    <div class="mb-3">
                                        <label for="input-form-control"><?php echo label('aamarpay_active'); ?>?</label>
                                        <div class="mb-3">
                                            <div class="radio mybizcms-radio radio-lg radio-primary radio-inline">
                                                <input id="aamarpay11" class="option_autoload" name="option_autoload"
                                                       value="1" <?php if (payment_option_settings('aamarpay')['live_enabled']->option_autoload == '1') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="aamarpay11"><?php echo label('yes'); ?></label>
                                                <input id="aamarpay00" class="option_autoload" name="option_autoload"
                                                       value="0" <?php if (payment_option_settings('aamarpay')['live_enabled']->option_autoload == '0') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="aamarpay00"><?php echo label('no'); ?></label>
                                            </div>
                                        </div>
                                        <label for="input-form-control"><?php echo label('aamarpay_status'); ?></label>
                                        <div class="mb-3">
                                            <div class="radio mybizcms-radio radio-lg radio-primary radio-inline">
                                                <input id="aamarpay0" class="aamarpay_status" name="aamarpay_status"
                                                       value="0" <?php if (payment_option_settings('aamarpay')['live_enabled']->option_value == '0') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="aamarpay0"><?php echo label('sandbox_demo'); ?></label>
                                                <input id="aamarpay1" class="aamarpay_status" name="aamarpay_status"
                                                       value="1" <?php if (payment_option_settings('aamarpay')['live_enabled']->option_value == '1') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="aamarpay1"><?php echo label('live'); ?></label>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('aamarpay_label'); ?></label>
                                            <input type="text" id="aamarpay_label" name="aamarpay_label"
                                                   class="form-control"
                                                   value="<?php echo getOption('aamarpay_label'); ?>"/>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('aamarpay_store_id'); ?></label>
                                            <input type="text" id="aamarpay_store_id" name="aamarpay_store_id"
                                                   class="form-control"
                                                   value="<?php echo payment_option_settings('aamarpay')['settings']->aamarpay_store_id; ?>"/>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('aamarpay_signature_key'); ?></label>
                                            <input type="text" id="aamarpay_signature_key" name="aamarpay_signature_key"
                                                   class="form-control"
                                                   value="<?php echo payment_option_settings('aamarpay')['settings']->aamarpay_signature_key; ?>"/>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('accepted_currencies'); ?></label>
                                            <textarea id="payment_option_currencies" name="payment_option_currencies"
                                                      class="form-control"><?php echo payment_option_slug('aamarpay')->payment_option_currencies; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <button class="btn btn-primary btn-wide float-end" type="submit">
                                            <?php echo label('update_aamarpay_settings'); ?>
                                        </button>
                                    </div>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <div id="panel_hyperpay_settings" class="tab-pane fade">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card bg-transparent mt-3">
                            <div class="card-header">
                                <?php echo label('hyperpay_settings'); ?>
                            </div>
                            <div class="card-body">
                                <form action="<?php echo URLROOT; ?>/settings/update_hyperpay_settings" method="post"
                                      autocomplete="off"
                                      enctype="multipart/form-data">
                                    
                                    <div class="mb-3">
                                        <label for="input-form-control"><?php echo label('hyperpay_active'); ?>?</label>
                                        <div class="mb-3">
                                            <div class="radio mybizcms-radio radio-lg radio-primary radio-inline">
                                                <input id="hyperpay11" class="option_autoload" name="option_autoload"
                                                       value="1" <?php if (payment_option_settings('hyperpay')['live_enabled']->option_autoload == '1') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="hyperpay11"><?php echo label('yes'); ?></label>
                                                <input id="hyperpay00" class="option_autoload" name="option_autoload"
                                                       value="0" <?php if (payment_option_settings('hyperpay')['live_enabled']->option_autoload == '0') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="hyperpay00"><?php echo label('no'); ?></label>
                                            </div>
                                        </div>
                                        <label for="input-form-control"><?php echo label('hyperpay_status'); ?></label>
                                        <div class="mb-3">
                                            <div class="radio mybizcms-radio radio-lg radio-primary radio-inline">
                                                <input id="hyperpay0" class="hyperpay_status" name="hyperpay_status"
                                                       value="0" <?php if (payment_option_settings('hyperpay')['live_enabled']->option_value == '0') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="hyperpay0"><?php echo label('sandbox_demo'); ?></label>
                                                <input id="hyperpay1" class="hyperpay_status" name="hyperpay_status"
                                                       value="1" <?php if (payment_option_settings('hyperpay')['live_enabled']->option_value == '1') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="hyperpay1"><?php echo label('live'); ?></label>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('hyperpay_label'); ?></label>
                                            <input type="text" id="hyperpay_label" name="hyperpay_label"
                                                   class="form-control"
                                                   value="<?php echo getOption('hyperpay_label'); ?>"/>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('hyperpay_access_token'); ?></label>
                                            <input type="text" id="hyperpay_access_token" name="hyperpay_access_token"
                                                   class="form-control"
                                                   value="<?php echo payment_option_settings('hyperpay')['settings']->hyperpay_access_token; ?>"/>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('hyperpay_entity_id'); ?></label>
                                            <input type="text" id="hyperpay_entity_id" name="hyperpay_entity_id"
                                                   class="form-control"
                                                   value="<?php echo payment_option_settings('hyperpay')['settings']->hyperpay_entity_id; ?>"/>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('hyperpay_brands'); ?></label>
                                            <input type="text" id="hyperpay_brands" name="hyperpay_brands"
                                                   class="form-control"
                                                   value="<?php echo payment_option_settings('hyperpay')['settings']->hyperpay_brands; ?>"/>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('accepted_currencies'); ?></label>
                                            <textarea id="payment_option_currencies" name="payment_option_currencies"
                                                      class="form-control"><?php echo payment_option_slug('hyperpay')->payment_option_currencies; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <button class="btn btn-primary btn-wide float-end" type="submit">
                                            <?php echo label('update_hyperpay_settings'); ?>
                                        </button>
                                    </div>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <div id="panel_payhere_settings" class="tab-pane fade">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card bg-transparent mt-3">
                            <div class="card-header">
                                <?php echo label('payment_settings_overview'); ?>
                            </div>
                            <div class="card-body">
                                <form action="<?php echo URLROOT; ?>/settings/update_payhere_settings" method="post"
                                      autocomplete="off"
                                      enctype="multipart/form-data">
                                    
                                    <div class="mb-3">
                                        <label for="input-form-control"><?php echo label('payhere_active'); ?>?</label>
                                        <div class="mb-3">
                                            <div class="radio mybizcms-radio radio-lg radio-primary radio-inline">
                                                <input id="payhere11" class="option_autoload" name="option_autoload"
                                                       value="1" <?php if (payment_option_settings('payhere')['live_enabled']->option_autoload == '1') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="payhere11"><?php echo label('yes'); ?></label>
                                                <input id="payhere00" class="option_autoload" name="option_autoload"
                                                       value="0" <?php if (payment_option_settings('payhere')['live_enabled']->option_autoload == '0') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="payhere00"><?php echo label('no'); ?></label>
                                            </div>
                                        </div>
                                        <label for="input-form-control"><?php echo label('payhere_status'); ?></label>
                                        <div class="mb-3">
                                            <div class="radio mybizcms-radio radio-lg radio-primary radio-inline">
                                                <input id="payhere0" class="payhere_status" name="payhere_status"
                                                       value="0" <?php if (payment_option_settings('payhere')['live_enabled']->option_value == '0') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="payhere0"><?php echo label('sandbox_demo'); ?></label>
                                                <input id="payhere1" class="payhere_status" name="payhere_status"
                                                       value="1" <?php if (payment_option_settings('payhere')['live_enabled']->option_value == '1') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="payhere1"><?php echo label('live'); ?></label>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('payhere_label'); ?></label>
                                            <input type="text" id="payhere_label" name="payhere_label"
                                                   class="form-control"
                                                   value="<?php echo getOption('payhere_label'); ?>"/>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('payhere_merchant_id'); ?></label>
                                            <input type="text" id="payhere_merchant_id" name="payhere_merchant_id"
                                                   class="form-control"
                                                   value="<?php echo payment_option_settings('payhere')['settings']->payhere_merchant_id; ?>"/>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('payhere_secret'); ?></label>
                                            <input type="text" id="payhere_secret" name="payhere_secret"
                                                   class="form-control"
                                                   value="<?php echo payment_option_settings('payhere')['settings']->payhere_secret; ?>"/>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('accepted_currencies'); ?></label>
                                            <textarea id="payment_option_currencies" name="payment_option_currencies"
                                                      class="form-control"><?php echo payment_option_slug('payhere')->payment_option_currencies; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <button class="btn btn-primary btn-wide float-end" type="submit">
                                            <?php echo label('update_payhere_settings'); ?>
                                        </button>
                                    </div>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <div id="panel_toyyibpay_settings" class="tab-pane fade">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card bg-transparent mt-3">
                            <div class="card-header">
                                <?php echo label('toyyibpay_settings'); ?>
                            </div>
                            <div class="card-body">
                                <form action="<?php echo URLROOT; ?>/settings/update_toyyibpay_settings" method="post"
                                      autocomplete="off"
                                      enctype="multipart/form-data">
                                    
                                    <div class="mb-3">
                                        <label for="input-form-control"><?php echo label('toyyibpay_active'); ?>
                                            ?</label>
                                        <div class="mb-3">
                                            <div class="radio mybizcms-radio radio-lg radio-primary radio-inline">
                                                <input id="toyyibpay11" class="option_autoload" name="option_autoload"
                                                       value="1" <?php if (payment_option_settings('toyyibpay')['live_enabled']->option_autoload == '1') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="toyyibpay11"><?php echo label('yes'); ?></label>
                                                <input id="toyyibpay00" class="option_autoload" name="option_autoload"
                                                       value="0" <?php if (payment_option_settings('toyyibpay')['live_enabled']->option_autoload == '0') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="toyyibpay00"><?php echo label('no'); ?></label>
                                            </div>
                                        </div>
                                        <label for="input-form-control"><?php echo label('toyyibpay_status'); ?></label>
                                        <div class="mb-3">
                                            <div class="radio mybizcms-radio radio-lg radio-primary radio-inline">
                                                <input id="toyyibpay0" class="toyyibpay_status" name="toyyibpay_status"
                                                       value="0" <?php if (payment_option_settings('toyyibpay')['live_enabled']->option_value == '0') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="toyyibpay0"><?php echo label('sandbox_demo'); ?></label>
                                                <input id="toyyibpay1" class="toyyibpay_status" name="toyyibpay_status"
                                                       value="1" <?php if (payment_option_settings('toyyibpay')['live_enabled']->option_value == '1') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="toyyibpay1"><?php echo label('live'); ?></label>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('toyyibpay_label'); ?></label>
                                            <input type="text" id="toyyibpay_label" name="toyyibpay_label"
                                                   class="form-control"
                                                   value="<?php echo getOption('toyyibpay_label'); ?>"/>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('toyyibpay_secret_key'); ?></label>
                                            <input type="text" id="toyyibpay_secret_key" name="toyyibpay_secret_key"
                                                   class="form-control"
                                                   value="<?php echo payment_option_settings('toyyibpay')['settings']->toyyibpay_secret_key; ?>"/>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('toyyibpay_category'); ?></label>
                                            <input type="text" id="toyyibpay_category" name="toyyibpay_category"
                                                   class="form-control"
                                                   value="<?php echo payment_option_settings('toyyibpay')['settings']->toyyibpay_category; ?>"/>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('accepted_currencies'); ?></label>
                                            <textarea id="payment_option_currencies" name="payment_option_currencies"
                                                      class="form-control"><?php echo payment_option_slug('toyyibpay')->payment_option_currencies; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <button class="btn btn-primary btn-wide float-end" type="submit">
                                            <?php echo label('update_toyyibpay_settings'); ?>
                                        </button>
                                    </div>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <div id="panel_paygate_settings" class="tab-pane fade">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card bg-transparent mt-3">
                            <div class="card-header">
                                <?php echo label('paygate_settings'); ?>
                            </div>
                            <div class="card-body">
                                <form action="<?php echo URLROOT; ?>/settings/update_paygate_settings" method="post"
                                      autocomplete="off"
                                      enctype="multipart/form-data">
                                    
                                    <div class="mb-3">
                                        <label for="input-form-control"><?php echo label('paygate_active'); ?>?</label>
                                        <div class="mb-3">
                                            <div class="radio mybizcms-radio radio-lg radio-primary radio-inline">
                                                <input id="paygate11" class="option_autoload" name="option_autoload"
                                                       value="1" <?php if (payment_option_settings('paygate')['live_enabled']->option_autoload == '1') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="paygate11"><?php echo label('yes'); ?></label>
                                                <input id="paygate00" class="option_autoload" name="option_autoload"
                                                       value="0" <?php if (payment_option_settings('paygate')['live_enabled']->option_autoload == '0') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="paygate00"><?php echo label('no'); ?></label>
                                            </div>
                                        </div>
                                        <label for="input-form-control"><?php echo label('paygate_status'); ?></label>
                                        <div class="mb-3">
                                            <div class="radio mybizcms-radio radio-lg radio-primary radio-inline">
                                                <input id="paygate0" class="paygate_status" name="paygate_status"
                                                       value="0" <?php if (payment_option_settings('paygate')['live_enabled']->option_value == '0') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="paygate0"><?php echo label('sandbox_demo'); ?></label>
                                                <input id="paygate1" class="paygate_status" name="paygate_status"
                                                       value="1" <?php if (payment_option_settings('paygate')['live_enabled']->option_value == '1') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="paygate1"><?php echo label('live'); ?></label>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('paygate_label'); ?></label>
                                            <input type="text" id="paygate_label" name="paygate_label"
                                                   class="form-control"
                                                   value="<?php echo getOption('paygate_label'); ?>"/>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('paygate_paygate_id'); ?></label>
                                            <input type="text" id="paygate_paygate_id" name="paygate_paygate_id"
                                                   class="form-control"
                                                   value="<?php echo payment_option_settings('paygate')['settings']->paygate_paygate_id; ?>"/>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('paygate_encryption_key'); ?></label>
                                            <input type="text" id="paygate_encryption_key" name="paygate_encryption_key"
                                                   class="form-control"
                                                   value="<?php echo payment_option_settings('paygate')['settings']->paygate_encryption_key; ?>"/>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('accepted_currencies'); ?></label>
                                            <textarea id="payment_option_currencies" name="payment_option_currencies"
                                                      class="form-control"><?php echo payment_option_slug('paygate')->payment_option_currencies; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <button class="btn btn-primary btn-wide float-end" type="submit">
                                            <?php echo label('update_paygate_settings'); ?>
                                        </button>
                                    </div>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <div id="panel_coinbase_settings" class="tab-pane fade">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card bg-transparent mt-3">
                            <div class="card-header">
                                <?php echo label('coinbase_settings'); ?>
                            </div>
                            <div class="card-body">
                                <form action="<?php echo URLROOT; ?>/settings/update_coinbase_settings" method="post"
                                      autocomplete="off"
                                      enctype="multipart/form-data">
                                    
                                    <div class="mb-3">
                                        <label for="input-form-control"><?php echo label('coinbase_active'); ?>
                                            ?</label>
                                        <div class="mb-3">
                                            <div class="radio mybizcms-radio radio-lg radio-primary radio-inline">
                                                <input id="coinbase11" class="option_autoload" name="option_autoload"
                                                       value="1" <?php if (payment_option_settings('coinbase')['live_enabled']->option_autoload == '1') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="coinbase11"><?php echo label('yes'); ?></label>
                                                <input id="coinbase00" class="option_autoload" name="option_autoload"
                                                       value="0" <?php if (payment_option_settings('coinbase')['live_enabled']->option_autoload == '0') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="coinbase00"><?php echo label('no'); ?></label>
                                            </div>
                                        </div>
                                        <label for="input-form-control"><?php echo label('coinbase_status'); ?></label>
                                        <div class="mb-3">
                                            <div class="radio mybizcms-radio radio-lg radio-primary radio-inline">
                                                <input id="coinbase0" class="coinbase_status" name="coinbase_status"
                                                       value="0" <?php if (payment_option_settings('coinbase')['live_enabled']->option_value == '0') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="coinbase0"><?php echo label('sandbox_demo'); ?></label>
                                                <input id="coinbase1" class="coinbase_status" name="coinbase_status"
                                                       value="1" <?php if (payment_option_settings('coinbase')['live_enabled']->option_value == '1') {
                                                    echo 'checked';
                                                } ?> type="radio">
                                                <label for="coinbase1"><?php echo label('live'); ?></label>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('coinbase_label'); ?></label>
                                            <input type="text" id="coinbase_label" name="coinbase_label"
                                                   class="form-control"
                                                   value="<?php echo getOption('coinbase_label'); ?>"/>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('coinbase_api_key'); ?></label>
                                            <input type="text" id="coinbase_api_key" name="coinbase_api_key"
                                                   class="form-control"
                                                   value="<?php echo payment_option_settings('coinbase')['settings']->coinbase_api_key; ?>"/>
                                        </div>
                                        <div class="mb-3">
                                            <label><?php echo label('accepted_currencies'); ?></label>
                                            <textarea id="payment_option_currencies" name="payment_option_currencies"
                                                      class="form-control"><?php echo payment_option_slug('coinbase')->payment_option_currencies; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <button class="btn btn-primary btn-wide float-end" type="submit">
                                            <?php echo label('update_coinbase_settings'); ?>
                                        </button>
                                    </div>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php require APPROOT . '/views/inc/footer.php'; ?>