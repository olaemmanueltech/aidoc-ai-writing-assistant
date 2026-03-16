<?php $page = 'font_settings'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
    <form action="<?php echo URLROOT; ?>/settings/font_settings" method="post" autocomplete="off"
          enctype="multipart/form-data">
        
        <div class="mb-3">
            <label class="form-label"><?php echo label('google_font_link'); ?> <span
                        class="symbol required"></span></label>
            <textarea class="form-control"
                      name="google_font_link"><?php echo getOption('google_font_link'); ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label"><?php echo label('google_font_css_rules'); ?> <span
                        class="symbol required"></span></label>
            <textarea class="form-control"
                      name="google_font_css_rules"><?php echo getOption('google_font_css_rules'); ?></textarea>
        </div>
        <div class="mb-3">
            <button class="btn btn-primary btn-wide float-end" type="submit">
                <?php echo label('update_font_settings'); ?>
            </button>
        </div>
    </form>
<?php require APPROOT . '/views/inc/footer.php'; ?>