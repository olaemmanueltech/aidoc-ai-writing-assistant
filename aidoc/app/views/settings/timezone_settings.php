<?php $page = 'timezone_settings'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
    <div class="col-md-12">
        <div class="main-card mb-3 card">
            <form action="<?php echo URLROOT; ?>/settings/timezone_settings" method="post" autocomplete="off"
                  enctype="multipart/form-data">
                
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group mb-3">
                                <label class="control-label"><?php echo label('default_timezone'); ?> <span
                                            class="symbol required"></span></label>
                                <select data-show-subtext="true" data-live-search="true"
                                        class="form-control <?php echo selectpicker(); ?>" name="default_timezone"
                                        id="default_timezone" required>
                                    <option value=""></option>
                                    <?php foreach (timezones() as $timezone) { ?>
                                        <option value="<?php echo $timezone->timezone; ?>" <?php if ($timezone->timezone == getOption('default_timezone')) {
                                            echo "selected";
                                        } ?>><?php echo $timezone->timezone_name; ?> (<?php echo $timezone->timezone; ?>
                                            [<?php echo $timezone->timezone_gmt; ?>])
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="form-group mb-3">
                                <button class="btn btn-primary btn-wide float-end" type="submit">
                                    <?php echo label('update_timezone_settings'); ?>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
<?php require APPROOT . '/views/inc/footer.php'; ?>