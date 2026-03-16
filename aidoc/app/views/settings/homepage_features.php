<?php $page = 'homepage_features'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
    <form action="<?php echo URLROOT; ?>/settings/homepage_features" method="post" autocomplete="off"
          enctype="multipart/form-data">
        <div class="form-group mb-3">
            <label class="control-label"><?php echo label('heading'); ?> <span
                        class="symbol required"></span></label>
            <input type="text" name="homepage_feature_heading"
                   value="<?php echo homepage_features()->homepage_feature_heading; ?>"
                   class="form-control"
                   required>
        </div>
        <div class="form-group mb-3">
            <label class="control-label"><?php echo label('title'); ?> <span
                        class="symbol required"></span></label>
            <input type="text" name="homepage_feature_title"
                   value="<?php echo homepage_features()->homepage_feature_title; ?>"
                   class="form-control"
                   required>
        </div>
        <div class="form-group mb-3">
            <label class="control-label">
                <?php echo label('description'); ?> <span
                        class="symbol required"></span>
            </label>
            <textarea class="form-control" id="editor2"
                      name="homepage_feature_description"><?php echo homepage_features()->homepage_feature_description; ?></textarea>
        </div>
        <div class="form-group mb-3">
            <button class="btn btn-primary btn-wide float-end" type="submit">
                <?php echo label('update_homepage_settings'); ?>
            </button>
        </div>
    </form>
<?php require APPROOT . '/views/inc/footer.php'; ?>