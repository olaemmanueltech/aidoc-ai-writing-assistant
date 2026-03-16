<?php $page = 'create_account_settings'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
    <div class="col-md-12">
        <div class="main-card mb-3 card">
            <form action="<?php echo URLROOT; ?>/settings/create_accounts" method="post" autocomplete="off"
                  enctype="multipart/form-data">
                
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group mb-3">
                                <label class="control-label">
                                    <?php echo label('enable_customers_create_account'); ?> <span
                                            class="symbol required"></span>
                                </label>
                                <div class="form-group mb-3">
                                    <div class="radio mybizcms-radio radio-lg radio-primary radio-inline">
                                        <input id="radio1a" name="create_accounts"
                                               value="1" <?php if (getOption('create_accounts') == 1) {
                                            echo 'checked';
                                        } ?> type="radio">
                                        <label for="radio1a"><?php echo label('yes'); ?></label>
                                    </div>
                                    <div class="radio mybizcms-radio radio-lg radio-primary radio-inline">
                                        <input id="radio2a" name="create_accounts"
                                               value="0" <?php if (getOption('create_accounts') == 0) {
                                            echo 'checked';
                                        } ?> type="radio">
                                        <label for="radio2a"><?php echo label('no'); ?></label>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group mb-3">
                                <button class="btn btn-primary btn-wide float-end" type="submit">
                                    <?php echo label('update_create_account_settings'); ?>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
<?php require APPROOT . '/views/inc/footer.php'; ?>