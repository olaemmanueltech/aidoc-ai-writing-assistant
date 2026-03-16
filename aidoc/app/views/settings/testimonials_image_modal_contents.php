<div class="modal_contents">
    <img src="<?php echo URLROOT . '/app' . MEDIA_FOLDER . $data['modal']->homepage_testimonial_icon; ?>"
         class="w-100 mb-3" alt="">
    <form action="<?php echo URLROOT; ?>/settings/homepage_testimonials_image" method="post"
          autocomplete="off" enctype="multipart/form-data">
        
        <div class="form-group mb-3">
            <input type="file" name="homepage_testimonial_icon" class="form-control" accept="image/*" required>
        </div>
        <button class="btn btn-primary float-end" type="submit">
            <input type="hidden" name="homepage_testimonial_id"
                   value="<?php echo $data['modal']->homepage_testimonial_id; ?>">
            <?php echo label('update_homepage_testimonial_image'); ?>
        </button>
        <button type="button" class="btn btn-secondary float-end mx-2"
                data-bs-dismiss="modal"><?php echo label('close'); ?></button>
    </form>
</div>
