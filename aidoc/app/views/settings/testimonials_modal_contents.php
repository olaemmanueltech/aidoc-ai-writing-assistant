<div class="modal_contents">
    <form action="<?php echo URLROOT; ?>/settings/homepage_testimonials" method="post"
          autocomplete="off" enctype="multitestimonial/form-data">
        
        <div class="form-group mb-3">
            <label class="control-label">
                <?php echo label('name'); ?> <span class="symbol required"></span>
            </label>
            <input type="text" class="form-control" id="homepage_testimonial_title" name="homepage_testimonial_title"
                   value="<?php echo $data['modal']->homepage_testimonial_title; ?>" required>
        </div>
        <div class="form-group mb-3">
            <label class="control-label">
                <?php echo label('position'); ?> <span class="symbol required"></span>
            </label>
            <input type="text" class="form-control" id="homepage_testimonial_position"
                   name="homepage_testimonial_position"
                   value="<?php echo $data['modal']->homepage_testimonial_position; ?>" required>
        </div>
        <div class="form-group mb-3">
            <label class="control-label">
                <?php echo label('rating'); ?> <span class="symbol required"></span>
            </label>
            <input type="text" class="form-control" id="homepage_testimonial_rating" name="homepage_testimonial_rating"
                   value="<?php echo $data['modal']->homepage_testimonial_rating; ?>" required>
        </div>
        <div class="form-group mb-3">
            <label class="control-label">
                <?php echo label('comment'); ?> <span class="symbol required"></span>
            </label>
            <textarea class="form-control" id="editor2"
                      name="homepage_testimonial_description"><?php echo $data['modal']->homepage_testimonial_description; ?></textarea>
        </div>
        <button class="btn btn-primary float-end" type="submit" name="action" value="update_homepage_testimonial">
            <input type="hidden" name="homepage_testimonial_id"
                   value="<?php echo $data['modal']->homepage_testimonial_id; ?>">
            <?php echo label('update_homepage_testimonial'); ?>
        </button>
        <button type="button" class="btn btn-secondary float-end mx-2"
                data-bs-dismiss="modal"><?php echo label('close'); ?></button>
    </form>
</div>
