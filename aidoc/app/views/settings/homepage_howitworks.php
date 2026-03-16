<?php $page = 'homepage_howitworks'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
    <form action="<?php echo URLROOT; ?>/settings/homepage_howitworks" method="post" autocomplete="off"
          enctype="multipart/form-data">
        <div class="form-group mb-3">
            <label class="control-label"><?php echo label('heading'); ?> <span
                        class="symbol required"></span></label>
            <input type="text" name="homepage_howitworks_heading"
                   value="<?php echo homepage_howitworks()->homepage_howitworks_heading; ?>"
                   class="form-control"
                   required>
        </div>
        <div class="form-group mb-3">
            <label class="control-label"><?php echo label('title'); ?> <span
                        class="symbol required"></span></label>
            <input type="text" name="homepage_howitworks_title"
                   value="<?php echo homepage_howitworks()->homepage_howitworks_title; ?>"
                   class="form-control"
                   required>
        </div>
        <div class="form-group mb-3">
            <label class="control-label">
                <?php echo label('description'); ?> <span
                        class="symbol required"></span>
            </label>
            <textarea class="form-control" id="editor2"
                      name="homepage_howitworks_description"><?php echo homepage_howitworks()->homepage_howitworks_description; ?></textarea>
        </div>
        <div class="form-group mb-3">
            <label class="control-label"><?php echo label('link'); ?> <span
                        class="symbol required"></span></label>
            <input type="url" name="homepage_howitworks_link"
                   value="<?php echo homepage_howitworks()->homepage_howitworks_link; ?>"
                   class="form-control"
                   required>
        </div>
        <div class="form-group mb-3">
            <label class="control-label"><?php echo label('link_description'); ?> <span
                        class="symbol required"></span></label>
            <input type="text" name="homepage_howitworks_link_description"
                   value="<?php echo homepage_howitworks()->homepage_howitworks_link_description; ?>"
                   class="form-control"
                   required>
        </div>
        <div class="form-group mb-3">
            <label class="control-label"><?php echo label('video_link'); ?> <span
                        class="symbol required"></span></label>
            <input type="url" name="homepage_howitworks_video_link"
                   value="<?php echo homepage_howitworks()->homepage_howitworks_video_link; ?>"
                   class="form-control"
                   required>
        </div>
        <div class="form-group mb-3">
            <label class="control-label"><?php echo label('video_link_description'); ?> <span
                        class="symbol required"></span></label>
            <input type="text" name="homepage_howitworks_video_link_description"
                   value="<?php echo homepage_howitworks()->homepage_howitworks_video_link_description; ?>"
                   class="form-control"
                   required>
        </div>
        <p class="h5"><?php echo label('steps'); ?>
        <hr/>
        </p>
        <div class="row">
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="control-label"><?php echo label('step_title'); ?> <span
                                class="symbol required"></span></label>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="control-label"><?php echo label('step_icon'); ?> <span
                                class="symbol required"></span></label>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="control-label">
                        <?php echo label('step_description'); ?> <span
                                class="symbol required"></span>
                    </label>
                </div>
            </div>
        </div>
        <?php foreach (homepage_howitworks_steps() as $step) { ?>
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group mb-3">
                        <input type="text" name="homepage_howitworks_step_title[]"
                               value="<?php echo $step->homepage_howitworks_step_title; ?>"
                               class="form-control"
                               required>
                        <input type="hidden" name="homepage_howitworks_step_id[]"
                               value="<?php echo $step->homepage_howitworks_step_id; ?>">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group mb-3">
             <textarea class="form-control" id="editor2"
                       name="homepage_howitworks_step_icon[]"><?php echo $step->homepage_howitworks_step_icon; ?></textarea>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group mb-3">
                <textarea class="form-control" id="editor2"
                          name="homepage_howitworks_step_description[]"><?php echo $step->homepage_howitworks_step_description; ?></textarea>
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