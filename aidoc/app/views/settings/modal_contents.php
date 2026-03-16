<div class="modal_contents">
    <form action="<?php echo URLROOT; ?>/settings/homepage_parts" method="post"
          autocomplete="off" enctype="multipart/form-data">
        
        <div class="form-group mb-3">
            <label class="control-label">
                <?php echo label('part_title'); ?> <span class="symbol required"></span>
            </label>
            <input type="text" class="form-control" id="homepage_part_title" name="homepage_part_title"
                   value="<?php echo $data['modal']->homepage_part_title; ?>" required>
        </div>
        <div class="form-group mb-3">
            <label class="control-label">
                <?php echo label('part_description'); ?> <span class="symbol required"></span>
            </label>
            <textarea class="ckeditor form-control" id="editor2"
                      name="homepage_part_description"><?php echo $data['modal']->homepage_part_description; ?></textarea>
        </div>
        <div class="form-group mb-3">
            <label class="control-label"><?php echo label('part_image_link'); ?>
                <i>(900X700px <?php echo label('upload_image_through_media_module_and_copy_the_link'); ?>)</i></label>
            <input type="text" class="form-control" id="homepage_part_image_link" name="homepage_part_image_link"
                   value="<?php echo $data['modal']->homepage_part_image_link; ?>">
        </div>
        <div class="form-group mb-3">
            <label class="control-label"><?php echo label('align_part_image'); ?></label>
            <div class="input form-group mb-3">
                <div class="radio mybizcms-radio radio-lg radio-primary radio-inline">
                    <input id="radio1" class="align_part_image" name="align_part_image"
                           value="left" <?php if (isset($data['modal']->align_part_image) && $data['modal']->align_part_image == 'left') {
                        echo 'checked';
                    } ?> type="radio">
                    <label for="radio1"><?php echo label('left'); ?></label>
                    <input id="radio2" class="align_part_image" name="align_part_image"
                           value="right" <?php if (isset($data['modal']->align_part_image) && $data['modal']->align_part_image == 'right') {
                        echo 'checked';
                    } ?> type="radio">
                    <label for="radio2"><?php echo label('right'); ?></label>
                </div>
            </div>
        </div>
        <div class="form-check form-check-inline mb-3">
            <input type="checkbox" class="form-check-input" name="show_in_header" id="show_in_header"
                   value="1" <?php if ($data['modal']->show_in_header == 1) {
                echo 'checked';
            }; ?>>
            <label for="show_in_header"><?php echo label('show_in_header'); ?></label>
        </div>
        <button class="btn btn-primary float-end" type="submit" name="action" value="update_homepage_part">
            <input type="hidden" name="homepage_part_id" value="<?php echo $data['modal']->homepage_part_id; ?>">
            <?php echo label('update_homepage_part'); ?>
        </button>
        <button type="button" class="btn btn-secondary float-end mx-2"
                data-bs-dismiss="modal"><?php echo label('close'); ?></button>
    </form>
</div>
