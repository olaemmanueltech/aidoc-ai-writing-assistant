<?php $page = 'email_settings'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>

    <nav>
        <div class="nav nav-tabs" id="nav-tab" role="tablist">
            <button class="nav-link active" id="panel_smtp_tab" data-bs-toggle="tab" data-bs-target="#panel_smtp"
                    type="button" role="tab" aria-controls="panel_smtp"
                    aria-selected="true"><?php echo label('smtp'); ?></button>
            <button class="nav-link" id="panel_mailchimp_settings_tab" data-bs-toggle="tab"
                    data-bs-target="#panel_mailchimp_settings" type="button" role="tab"
                    aria-controls="panel_mailchimp_settings" aria-selected="false">
                <?php echo label('mailchimp'); ?>
            </button>
            <button class="nav-link" id="panel_sendgrid_settings_tab" data-bs-toggle="tab"
                    data-bs-target="#panel_sendgrid_settings" type="button" role="tab"
                    aria-controls="panel_sendgrid_settings" aria-selected="false">
                <?php echo label('sendgrid'); ?>
            </button>
        </div>
    </nav>
    <div class="tab-content">
        <div id="panel_smtp" class="tab-pane fade show active">
            <div class="form-group mb-3">
                <label class="control-label"><h4><?php echo label('smtp'); ?></h4></label>
                <hr>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="panel panel-light">
                        <div class="card-body">
                            <form action="<?php echo URLROOT; ?>/settings/update_smtp_settings" method="post"
                                  autocomplete="off"
                                  enctype="multipart/form-data">
                                
                                <div class="form-group mb-3">
                                    <label for="input-form-control"><?php echo label('smtp_active'); ?>?</label>
                                    <div class="form-group mb-3">
                                        <div class="radio mybizcms-radio radio-lg radio-primary radio-inline">
                                            <input id="radio3" class="option_autoload" name="option_autoload"
                                                   value="1" <?php if ($data['smtp_live_enabled']->option_autoload == '1') {
                                                echo 'checked';
                                            } ?> type="radio">
                                            <label for="radio3"><?php echo label('yes'); ?></label>
                                            <input id="radio4" class="option_autoload" name="option_autoload"
                                                   value="0" <?php if ($data['smtp_live_enabled']->option_autoload == '0') {
                                                echo 'checked';
                                            } ?> type="radio">
                                            <label for="radio4"><?php echo label('no'); ?></label>
                                        </div>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label><?php echo label('smtp_host'); ?></label>
                                        <input type="text" id="smtp_host" name="smtp_host" class="form-control"
                                               value="<?php echo $data['smtp_settings']->smtp_host; ?>"/>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label><?php echo label('smtp_encryption'); ?></label>
                                        <input type="text" id="smtp_encryption" name="smtp_encryption"
                                               class="form-control"
                                               value="<?php echo $data['smtp_settings']->smtp_encryption; ?>"/>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label><?php echo label('smtp_username'); ?></label>
                                        <input type="text" id="smtp_username" name="smtp_username" class="form-control"
                                               value="<?php echo $data['smtp_settings']->smtp_username; ?>"/>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label><?php echo label('smtp_password'); ?></label>
                                        <input type="text" id="smtp_password" name="smtp_password" class="form-control"
                                               value="<?php echo $data['smtp_settings']->smtp_password; ?>"/>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label><?php echo label('smtp_port'); ?></label>
                                        <input type="text" id="smtp_port" name="smtp_port" class="form-control"
                                               value="<?php echo $data['smtp_settings']->smtp_port; ?>"/>
                                    </div>
                                </div>
                                <div class="form-group mb-3">
                                    <button class="btn btn-primary btn-wide float-end" type="submit">
                                        <?php echo label('update_smtp_settings'); ?>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div id="panel_mailchimp_settings" class="tab-pane fade">
            <div class="form-group mb-3">
                <label class="control-label"><h4><?php echo label('mailchimp_settings'); ?></h4></label>
                <hr>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="panel panel-light">
                        <div class="card-body">
                            <form action="<?php echo URLROOT; ?>/settings/update_mailchimp_settings" method="post"
                                  autocomplete="off"
                                  enctype="multipart/form-data">
                                
                                <div class="form-group mb-3">
                                    <label for="input-form-control"><?php echo label('mailchimp_active'); ?>?</label>
                                    <div class="form-group mb-3">
                                        <div class="radio mybizcms-radio radio-lg radio-primary radio-inline">
                                            <input id="radio7" class="option_autoload" name="option_autoload"
                                                   value="1" <?php if ($data['mailchimp_live_enabled']->option_autoload == '1') {
                                                echo 'checked';
                                            } ?> type="radio">
                                            <label for="radio7"><?php echo label('yes'); ?></label>
                                            <input id="radio8" class="option_autoload" name="option_autoload"
                                                   value="0" <?php if ($data['mailchimp_live_enabled']->option_autoload == '0') {
                                                echo 'checked';
                                            } ?> type="radio">
                                            <label for="radio8"><?php echo label('no'); ?></label>
                                        </div>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label><?php echo label('mailchimp_api_key'); ?></label>
                                        <input type="text" id="mailchimp_api_key" name="mailchimp_api_key"
                                               class="form-control"
                                               value="<?php echo $data['mailchimp_settings']->mailchimp_api_key; ?>"/>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label><?php echo label('mailchimp_list_id'); ?></label>
                                        <input type="text" id="mailchimp_list_id" name="mailchimp_list_id"
                                               class="form-control"
                                               value="<?php echo $data['mailchimp_settings']->mailchimp_list_id; ?>"/>
                                    </div>
                                </div>
                                <div class="form-group mb-3">
                                    <button class="btn btn-primary btn-wide float-end" type="submit">
                                        <?php echo label('update_mailchimp_settings'); ?>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div id="panel_sendgrid_settings" class="tab-pane fade">
            <div class="form-group mb-3">
                <label class="control-label"><h4><?php echo label('sendgrid_settings'); ?></h4></label>
                <hr>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="panel panel-light">
                        <div class="card-body">
                            <form action="<?php echo URLROOT; ?>/settings/update_sendgrid_settings" method="post"
                                  autocomplete="off"
                                  enctype="multipart/form-data">
                                
                                <div class="form-group mb-3">
                                    <label for="input-form-control"><?php echo label('sendgrid_active'); ?>?</label>
                                    <div class="form-group mb-3">
                                        <div class="radio mybizcms-radio radio-lg radio-primary radio-inline">
                                            <input id="radio7" class="option_autoload" name="option_autoload"
                                                   value="1" <?php if ($data['sendgrid_live_enabled']->option_autoload == '1') {
                                                echo 'checked';
                                            } ?> type="radio">
                                            <label for="radio7"><?php echo label('yes'); ?></label>
                                            <input id="radio8" class="option_autoload" name="option_autoload"
                                                   value="0" <?php if ($data['sendgrid_live_enabled']->option_autoload == '0') {
                                                echo 'checked';
                                            } ?> type="radio">
                                            <label for="radio8"><?php echo label('no'); ?></label>
                                        </div>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label><?php echo label('sendgrid_api_key'); ?></label>
                                        <input type="text" id="sendgrid_api_key" name="sendgrid_api_key"
                                               class="form-control"
                                               value="<?php echo $data['sendgrid_settings']->sendgrid_api_key; ?>"/>
                                    </div>
                                </div>
                                <div class="form-group mb-3">
                                    <button class="btn btn-primary btn-wide float-end" type="submit">
                                        <?php echo label('update_sendgrid_settings'); ?>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php require APPROOT . '/views/inc/footer.php'; ?>