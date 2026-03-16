<?php $page = 'use_currency_symbol_settings'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
    <div class="col-md-12">
        <div class="main-card mb-3 card">
            <form action="<?php echo URLROOT; ?>/settings/use_currency_symbol" method="post" autocomplete="off"
                  enctype="multipart/form-data">
                
                <div class="card-body">
                    <div class="row">
                        <div class="form-group mb-3">
                            <label class="control-label"><?php echo label('use_currency_symbol'); ?>? <span
                                        class="symbol required"></span></label>
                            <div class="form-group mb-3">
                                <div class="radio mybizcms-radio radio-lg radio-primary radio-inline">
                                    <input id="radio1" name="use_currency_symbol"
                                           value="1" <?php if (getOption('use_currency_symbol') == 1) {
                                        echo 'checked';
                                    } ?> type="radio">
                                    <label for="radio1"><?php echo label('yes'); ?>
                                        (<?php echo html_decode(getOption('currency_symbol')); ?>)</label>
                                </div>
                            </div>
                            <div class="radio mybizcms-radio radio-lg radio-primary radio-inline">
                                <input id="radio2" name="use_currency_symbol"
                                       value="0" <?php if (getOption('use_currency_symbol') == 0) {
                                    echo 'checked';
                                } ?> type="radio">
                                <label for="radio2"><?php echo label('no'); ?>
                                    (<?php echo getOption('default_currency'); ?>)</label>
                            </div>
                        </div>
                        <div class="form-group mb-3">
                            <button class="btn btn-primary btn-wide float-end" type="submit">
                                <?php echo label('update_currency_settings'); ?>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
<?php require APPROOT . '/views/inc/footer.php'; ?>