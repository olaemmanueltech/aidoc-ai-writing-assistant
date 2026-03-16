<?php $page = 'homepage_contactus'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
    <form action="<?php echo URLROOT; ?>/settings/homepage_contactus" method="post" autocomplete="off"
          enctype="multipart/form-data">
        <div class="form-group mb-3">
            <label class="control-label"><?php echo label('heading'); ?> <span
                        class="symbol required"></span></label>
            <input type="text" name="homepage_contactus_heading"
                   value="<?php echo homepage_contactus()->homepage_contactus_heading; ?>"
                   class="form-control"
                   required>
        </div>
        <div class="form-group mb-3">
            <label class="control-label"><?php echo label('title'); ?> <span
                        class="symbol required"></span></label>
            <input type="text" name="homepage_contactus_title"
                   value="<?php echo homepage_contactus()->homepage_contactus_title; ?>"
                   class="form-control"
                   required>
        </div>
        <div class="form-group mb-3">
            <label class="control-label">
                <?php echo label('description'); ?> <span
                        class="symbol required"></span>
            </label>
            <textarea class="ckeditor form-control" id="editor2"
                      name="homepage_contactus_description"><?php echo homepage_contactus()->homepage_contactus_description; ?></textarea>
        </div>
        <div class="form-group mb-3">
            <label class="control-label"><?php echo label('email'); ?> <span
                        class="symbol required"></span></label>
            <input type="text" name="homepage_contactus_email"
                   value="<?php echo homepage_contactus()->homepage_contactus_email; ?>"
                   class="form-control"
                   required>
        </div>
        <div class="form-group mb-3">
            <button class="btn btn-primary btn-wide float-end" type="submit">
                <?php echo label('update_homepage_settings'); ?>
            </button>
        </div>
    </form>
<?php require APPROOT . '/views/inc/footer.php'; ?>