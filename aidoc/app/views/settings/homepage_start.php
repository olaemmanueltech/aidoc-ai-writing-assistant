<?php $page = 'homepage_start'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
    <div class="row">
        <div class="col-md-6">
            <form action="<?php echo URLROOT; ?>/settings/homepage_start" method="post" autocomplete="off"
                  enctype="multipart/form-data">
                <div class="form-group mb-3">
                    <label class="control-label"><?php echo label('title'); ?> <span
                                class="symbol required"></span></label>
                    <input type="text" name="homepage_start_title"
                           value="<?php echo homepage_start()->homepage_start_title; ?>"
                           class="form-control"
                           required>
                </div>
                <div class="form-group mb-3">
                    <label class="control-label">
                        <?php echo label('description'); ?> <span
                                class="symbol required"></span>
                    </label>
                    <textarea class="form-control" id="editor2"
                              name="homepage_start_description"><?php echo homepage_start()->homepage_start_description; ?></textarea>
                </div>
                <div class="form-group mb-3">
                    <label class="control-label"><?php echo label('link'); ?> <span
                                class="symbol required"></span></label>
                    <input type="url" name="homepage_start_link"
                           value="<?php echo homepage_start()->homepage_start_link; ?>"
                           class="form-control"
                           required>
                </div>
                <div class="form-group mb-3">
                    <label class="control-label"><?php echo label('link_description'); ?> <span
                                class="symbol required"></span></label>
                    <input type="text" name="homepage_start_link_description"
                           value="<?php echo homepage_start()->homepage_start_link_description; ?>"
                           class="form-control"
                           required>
                </div>
                <div class="form-group mb-3">
                    <label class="control-label"><?php echo label('image'); ?> <span
                                class="symbol required"></span></label>
                    <input class="form-control" type="file" name="homepage_start_image">
                </div>
                <div class="form-group mb-3">
                    <button class="btn btn-primary btn-wide float-end" type="submit">
                        <?php echo label('update_homepage_settings'); ?>
                    </button>
                </div>
            </form>
        </div>
        <div class="col-md-6">
            <img class="w-100 rounded-top-4"
                 src="<?php echo URLROOT . '/app' . COMPANY_FOLDER . homepage_start()->homepage_start_image; ?>"
                 alt="<?php echo company(!empty(company_id()) ? company_id() : 1)->company_website_title; ?>">
        </div>
    </div>
<?php require APPROOT . '/views/inc/footer.php'; ?>