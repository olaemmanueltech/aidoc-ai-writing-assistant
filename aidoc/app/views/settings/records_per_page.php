<?php $page = 'records_per_page_settings'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
    <div class="col-md-12">
        <div class="main-card mb-3 card">
            <form action="<?php echo URLROOT; ?>/settings/records_per_page" method="post" autocomplete="off"
                  enctype="multipart/form-data">
                
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group mb-3">
                                <label class="control-label"><?php echo label('no_of_records_to_display_per_page'); ?>
                                    <span class="symbol required"></span></label>
                                <input type="number" name="records_per_page"
                                       value="<?php echo getOption('records_per_page'); ?>" class="form-control"
                                       required>
                            </div>
                            <div class="form-group mb-3">
                                <button class="btn btn-primary btn-wide float-end" type="submit">
                                    <?php echo label('update_records_per_page_settings'); ?>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
<?php require APPROOT . '/views/inc/footer.php'; ?>