<?php $page = 'homepage_footer_block'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
    <form action="<?php echo URLROOT; ?>/settings/homepage_footer_block" method="post" autocomplete="off"
          enctype="multipart/form-data">
        <div class="form-group mb-3">
            <label class="control-label"><?php echo label('heading'); ?> <span
                        class="symbol required"></span></label>
            <input type="text" name="homepage_footer_block_heading"
                   value="<?php echo homepage_footer_block()->homepage_footer_block_heading; ?>"
                   class="form-control"
                   required>
        </div>
        <div class="form-group mb-3">
            <label class="control-label"><?php echo label('title'); ?> <span
                        class="symbol required"></span></label>
            <input type="text" name="homepage_footer_block_title"
                   value="<?php echo homepage_footer_block()->homepage_footer_block_title; ?>"
                   class="form-control"
                   required>
        </div>
        <div class="form-group mb-3">
            <label class="control-label">
                <?php echo label('description'); ?> <span
                        class="symbol required"></span>
            </label>
            <textarea class="form-control" id="editor2"
                      name="homepage_footer_block_description"><?php echo homepage_footer_block()->homepage_footer_block_description; ?></textarea>
        </div>
        <div class="form-group mb-3">
            <label class="control-label"><?php echo label('link'); ?> <span
                        class="symbol required"></span></label>
            <input type="url" name="homepage_footer_block_link"
                   value="<?php echo homepage_footer_block()->homepage_footer_block_link; ?>"
                   class="form-control"
                   required>
        </div>
        <div class="form-group mb-3">
            <label class="control-label"><?php echo label('link_description'); ?> <span
                        class="symbol required"></span></label>
            <input type="text" name="homepage_footer_block_link_description"
                   value="<?php echo homepage_footer_block()->homepage_footer_block_link_description; ?>"
                   class="form-control"
                   required>
        </div>
        <div class="form-group mb-3">
            <label class="control-label">
                <?php echo label('link_icon'); ?> <span
                        class="symbol required"></span>
            </label>
            <textarea class="form-control" id="editor2"
                      name="homepage_footer_block_link_icon"><?php echo homepage_footer_block()->homepage_footer_block_link_icon; ?></textarea>
        </div>
        <p class="h5"><?php echo label('features'); ?>
        <hr/>
        </p>
        <div class="row">
            <div class="col-md-12">
                <div class="form-group mb-3">
                    <label class="control-label"><?php echo label('feature_description'); ?> <span
                                class="symbol required"></span></label>
                </div>
            </div>
        </div>
        <?php foreach (homepage_footer_block_features() as $feature) { ?>
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group mb-3">
                        <input type="text" name="homepage_footer_block_feature_description[]"
                               value="<?php echo $feature->homepage_footer_block_feature_description; ?>"
                               class="form-control"
                               required>
                        <input type="hidden" name="homepage_footer_block_feature_id[]"
                               value="<?php echo $feature->homepage_footer_block_feature_id; ?>">
                    </div>
                </div>
            </div>
        <?php } ?>
        <div class="form-group mb-3">
            <button class="btn btn-primary btn-wide float-end" type="submit">
                <?php echo label('update_homepage_settings'); ?>
            </button>
        </div>
    </form>
<?php require APPROOT . '/views/inc/footer.php'; ?>