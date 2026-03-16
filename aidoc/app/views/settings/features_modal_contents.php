<div class="modal_contents">
    <form action="<?php echo URLROOT; ?>/settings/homepage_features" method="post"
          autocomplete="off" enctype="multifeature/form-data">
        
        <div class="form-group mb-3">
            <label class="control-label">
                <?php echo label('title'); ?> <span class="symbol required"></span>
            </label>
            <input type="text" class="form-control" id="homepage_feature_title" name="homepage_feature_title"
                   value="<?php echo $data['modal']->homepage_feature_title; ?>" required>
        </div>
        <div class="form-group mb-3">
            <label class="control-label">
                <?php echo label('icon'); ?> <span class="symbol required"></span>
            </label>
            <textarea class="form-control" id="homepage_feature_icon" name="homepage_feature_icon"
                      required><?php echo $data['modal']->homepage_feature_icon; ?></textarea>
        </div>
        <div class="form-group mb-3">
            <label class="control-label">
                <?php echo label('description'); ?> <span class="symbol required"></span>
            </label>
            <textarea class="form-control" id="editor2"
                      name="homepage_feature_description"><?php echo $data['modal']->homepage_feature_description; ?></textarea>
        </div>
        <button class="btn btn-primary float-end" type="submit" name="action" value="update_homepage_feature">
            <input type="hidden" name="homepage_feature_id" value="<?php echo $data['modal']->homepage_feature_id; ?>">
            <?php echo label('update_homepage_feature'); ?>
        </button>
        <button type="button" class="btn btn-secondary float-end mx-2"
                data-bs-dismiss="modal"><?php echo label('close'); ?></button>
    </form>
</div>
