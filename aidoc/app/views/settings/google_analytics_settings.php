<?php $page = 'google_analytics_settings'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
    <form action="<?php echo URLROOT; ?>/settings/google_analytics_settings" method="post" autocomplete="off"
          enctype="multipart/form-data">
        
        <div class="mb-3">
            <label class="form-label"><?php echo label('google_tracking_code'); ?> <span class="symbol required"></span></label>
            <textarea class="form-control"
                      name="google_tracking_code"><?php echo getOption('google_tracking_code'); ?></textarea>
        </div>
        <div class="mb-3">
            <button class="btn btn-primary btn-wide float-end" type="submit">
                <?php echo label('update_google_analytics_settings'); ?>
            </button>
        </div>
    </form>
<?php require APPROOT . '/views/inc/footer.php'; ?>