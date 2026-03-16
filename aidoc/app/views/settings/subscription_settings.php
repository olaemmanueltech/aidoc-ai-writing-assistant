<?php $page = 'subscription_settings'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
    <div class="col-md-12">
        <div class="card mb-3">
            <form action="<?php echo URLROOT; ?>/settings/subscription_settings" method="post" autocomplete="off"
                  enctype="multipart/form-data">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group mb-3">
                                <label class="control-label"><?php echo label('approve_subscription_automatically'); ?>?
                                    <span class="symbol required"></span></label>
                                <div class="form-group mb-3">
                                    <div class="radio mybizcms-radio radio-lg radio-primary radio-inline">
                                        <input id="radio3" name="approve_subscription_automatically"
                                               value="1" <?php if (getOption('approve_subscription_automatically') == 1) {
                                            echo 'checked';
                                        } ?> type="radio">
                                        <label for="radio3"><?php echo label('yes'); ?></label>
                                    </div>
                                    <div class="radio mybizcms-radio radio-lg radio-primary radio-inline">
                                        <input id="radio4" name="approve_subscription_automatically"
                                               value="0" <?php if (getOption('approve_subscription_automatically') == 0) {
                                            echo 'checked';
                                        } ?> type="radio">
                                        <label for="radio4"><?php echo label('no'); ?></label>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group mb-3">
                                <label class="control-label"><?php echo label('minimum_payment_acceptable'); ?> <span
                                            class="symbol required"></span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span
                                                class="input-group-text"><?php echo useCurrency(); ?></span></div>
                                    <input type="text" name="minimum_payment_acceptable"
                                           value="<?php echo getOption('minimum_payment_acceptable'); ?>"
                                           class="form-control"
                                           required>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group mb-3">
                                <button class="btn btn-primary btn-wide float-end" type="submit">
                                    <?php echo label('update_subscription_settings'); ?>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
<?php require APPROOT . '/views/inc/footer.php'; ?>