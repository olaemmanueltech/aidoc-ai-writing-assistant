<?php $page = 'homepage_testimonial'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
    <form action="<?php echo URLROOT; ?>/settings/homepage_testimonials" method="post"
          autocomplete="off" enctype="multipart/form-data">
        <div class="form-group mb-3">
            <label class="control-label"><?php echo label('heading'); ?> <span
                        class="symbol required"></span></label>
            <input type="text" name="company_testimonials_heading"
                   value="<?php echo company(1)->company_testimonials_heading; ?>"
                   class="form-control"
                   required>
        </div>
        <div class="form-group mb-3">
            <label class="control-label">
                <?php echo label('description'); ?> <span
                        class="symbol required"></span>
            </label>
            <textarea class="form-control" id="editor2"
                      name="company_testimonials_subheading"><?php echo company(1)->company_testimonials_subheading; ?></textarea>
        </div>
        <div class="row">
            <div class="col-md-2">
                <div class="form-group mb-3">
                    <label class="control-label">
                        <?php echo label('image'); ?>
                    </label>
                </div>
            </div>
            <div class="col-md-2">
                <div class="form-group mb-3">
                    <label class="control-label">
                        <?php echo label('name'); ?> <span class="symbol required"></span>
                    </label>
                </div>
            </div>
            <div class="col-md-2">
                <div class="form-group mb-3">
                    <label class="control-label">
                        <?php echo label('position'); ?> <span class="symbol required"></span>
                    </label>
                </div>
            </div>
            <div class="col-md-1">
                <div class="form-group mb-3">
                    <label class="control-label">
                        <?php echo label('rating'); ?> <span class="symbol required"></span>
                    </label>
                </div>
            </div>
            <div class="col-md-5">
                <div class="form-group mb-3">
                    <label class="control-label">
                        <?php echo label('comment'); ?> <span class="symbol required"></span>
                    </label>
                </div>
            </div>
        </div>
        <?php foreach (homepage_testimonials() as $testimonial) { ?>
            <div class="row">
                <div class="col-md-2">
                    <div class="form-group mb-3">
                        <input type="file" name="homepage_testimonial_image[]" class="form-control">
                        <input type="hidden" name="homepage_testimonial_id[]"
                               value="<?php echo $testimonial->homepage_testimonial_id; ?>"
                               class="form-control">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group mb-3">
                        <input type="text" class="form-control" id="homepage_testimonial_title"
                               name="homepage_testimonial_title[]"
                               value="<?php echo $testimonial->homepage_testimonial_title; ?>" required>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group mb-3">
                        <input type="text" class="form-control" id="homepage_testimonial_position"
                               name="homepage_testimonial_position[]"
                               value="<?php echo $testimonial->homepage_testimonial_position; ?>" required>
                    </div>
                </div>
                <div class="col-md-1">
                    <div class="form-group mb-3">
                        <input type="text" class="form-control" id="homepage_testimonial_rating"
                               name="homepage_testimonial_rating[]"
                               value="<?php echo $testimonial->homepage_testimonial_rating; ?>" required>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="form-group mb-3">
            <textarea class="form-control" id="editor2"
                      name="homepage_testimonial_description[]"><?php echo $testimonial->homepage_testimonial_description; ?></textarea>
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