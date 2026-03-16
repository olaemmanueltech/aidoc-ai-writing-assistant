<?php $page = 'cronjob_settings'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
    <div class="col-md-12">
        <div class="main-card mb-3 card">
            <div class="card-body">
                <p>Cron URL : <a href="<?php echo URLROOT . "/cronjobs/?option=run_cronjob"; ?>"
                                 class="text-extra-large text-danger"><i><?php echo URLROOT . "/cronjobs/?option=run_cronjob"; ?></i></a>
                    <a href="<?php echo URLROOT . "/cronjobs/?option=run_cronjob"; ?>"
                       class="text-extra-large text-danger">
                        <button class="btn btn-primary btn-o float-end"><?php echo label('run_manually'); ?></button>
                    </a></p>
                <p><?php echo label('cron_command'); ?> : <code>wget -q
                        -O- <?php echo URLROOT . "/cronjobs/?option=run_cronjob"; ?></code></p>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="main-card mb-3 card">
            <form action="<?php echo URLROOT; ?>/settings/cronjob_settings" method="post" autocomplete="off"
                  enctype="multipart/form-data">
                
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group mb-3">
                                <label class="control-label"><?php echo label('run_cronjob_after_every'); ?> <span
                                            class="symbol required"></span></label>
                                <div class="input-group">
                                    <input type="number" value="<?php echo $data['cronjob_settings']->cronjob_after; ?>"
                                           min="1" class="form-control" id="cronjob_after" name="cronjob_after"
                                           required>
                                    <span class="input-group-addon"></span>
                                    <div class="input-group-prepend"><span
                                                class="input-group-text"><?php echo label('minutes'); ?></span></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="control-label"><?php echo label('start_sending_quotation_pay_date_reminders_from'); ?>
                                    <span class="symbol required"></span></label>
                                <div class="input-group">
                                    <input type="number"
                                           value="<?php echo $data['cronjob_settings']->start_quotations; ?>" min="1"
                                           class="form-control" id="start_quotations" name="start_quotations" required>
                                    <div class="input-group-prepend"><span
                                                class="input-group-text"><?php echo label('days'); ?></span></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="control-label"><?php echo label('stop_sending_quotation_pay_date_expiry_reminders_after'); ?>
                                    <span class="symbol required"></span></label>
                                <div class="input-group">
                                    <input type="number"
                                           value="<?php echo $data['cronjob_settings']->stop_quotations; ?>" max="-1"
                                           class="form-control" id="stop_quotations" name="stop_quotations" required>
                                    <div class="input-group-prepend"><span
                                                class="input-group-text"><?php echo label('days'); ?></span></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="control-label"><?php echo label('start_sending_invoice_due_date_reminders_from'); ?>
                                    <span class="symbol required"></span></label>
                                <div class="input-group">
                                    <input type="number"
                                           value="<?php echo $data['cronjob_settings']->start_invoices; ?>" min="1"
                                           class="form-control" id="start_invoices" name="start_invoices" required>
                                    <div class="input-group-prepend"><span
                                                class="input-group-text"><?php echo label('days'); ?></span></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="control-label"><?php echo label('stop_sending_invoice_due_date_expiry_reminders_after'); ?>
                                    <span class="symbol required"></span></label>
                                <div class="input-group">
                                    <input type="number" value="<?php echo $data['cronjob_settings']->stop_invoices; ?>"
                                           max="-1" class="form-control" id="stop_invoices" name="stop_invoices"
                                           required>
                                    <div class="input-group-prepend"><span
                                                class="input-group-text"><?php echo label('days'); ?></span></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group mb-3">
                                <button class="btn btn-primary btn-wide float-end" type="submit">
                                    <?php echo label('update_cronjob_settings'); ?>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="col-md-4">
        <div class="main-card mb-3 card">
            <div class="card-body">
                <p><?php echo label('cronjobs_settings_desc_1'); ?> <em><?php echo label('settings'); ?>
                        -><?php echo label('cronjobs'); ?>-><?php echo label('cronjob_settings'); ?></em></p>
                <p><?php echo label('cronjobs_settings_desc_2'); ?> <b><?php echo label('cronjobs'); ?></b></p>
                <p><?php echo label('cronjobs_settings_desc_3'); ?> :</p>
                <p><code>wget -q -O- http://YourDomain.com/cronjobs/?option=run_cronjob</code></p>
                <p><?php echo label('cronjobs_settings_desc_4'); ?></p>
                <ul>
                    <li><?php echo label('cronjobs_settings_desc_5'); ?> <code>http://YourDomain.com/cronjobs/?option=run_cronjob</code>
                    </li>
                    <li><?php echo label('cronjobs_settings_desc_6'); ?> <code>http://YourDomain.com/tinybiz/cronjobs/?option=run_cronjob</code>
                    </li>
                    <li><?php echo label('cronjobs_settings_desc_7'); ?>
                        <strong>https://</strong>, <?php echo label('cronjobs_settings_desc_8'); ?>
                        <strong>https://</strong></li>
                </ul>
            </div>
        </div>
    </div>
<?php require APPROOT . '/views/inc/footer.php'; ?>