<?php $page = 'google_recaptcha_settings'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
    <div class="col-md-12">
        <div class="main-card mb-3 card">
            <form action="<?php echo URLROOT; ?>/settings/google_recaptcha_settings" method="post" autocomplete="off"
                  enctype="multipart/form-data">
                
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label"><?php echo label('enable_google_recaptcha'); ?> <span
                                        class="symbol required"></span></label>
                            <div class="form-check form-switch">
                                <input type="checkbox" name="enable_google_recaptcha" value="1"
                                       class="form-check-input" <?php if (getOption('enable_google_recaptcha')) {
                                    echo 'checked';
                                } ?>>
                            </div>
                            <div class="form-group mb-3">
                                <label class="control-label"><?php echo label('google_recaptcha_site_key'); ?> <span
                                            class="symbol required"></span></label>
                                <input type="text" name="google_recaptcha_site_key"
                                       value="<?php echo $data['google_recaptcha_settings']->google_recaptcha_site_key; ?>"
                                       class="form-control"
                                       required>
                            </div>
                            <div class="form-group mb-3">
                                <label class="control-label"><?php echo label('google_recaptcha_secret_key'); ?> <span
                                            class="symbol required"></span></label>
                                <input type="text" name="google_recaptcha_secret_key"
                                       value="<?php echo $data['google_recaptcha_settings']->google_recaptcha_secret_key; ?>"
                                       class="form-control"
                                       required>
                            </div>
                            <div class="form-group mb-3">
                                <button class="btn btn-primary btn-wide float-end" type="submit">
                                    <?php echo label('update_google_recaptcha_settings'); ?>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
<?php require APPROOT . '/views/inc/footer.php'; ?>