<?php $page = 'custom_script_and_css'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
    <div class="col-md-12">
        <div class="main-card mb-3 card">
            <form action="<?php echo URLROOT; ?>/settings/custom_script_and_css" method="post" autocomplete="off"
                  enctype="multipart/form-data">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label"><?php echo label('custom_script_in_header'); ?> </label>
                                <textarea class="form-control"
                                          name="custom_script_in_header"><?php echo getOption('custom_script_in_header'); ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label"><?php echo label('custom_script_in_footer'); ?> </label>
                                <textarea class="form-control"
                                          name="custom_script_in_footer"><?php echo getOption('custom_script_in_footer'); ?></textarea>
                            </div>
                            <div class="mb-3">
                                <button class="btn btn-primary btn-wide float-end" type="submit">
                                    <?php echo label('update_custom_script_and_css'); ?>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
<?php require APPROOT . '/views/inc/footer.php'; ?>