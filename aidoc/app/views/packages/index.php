<?php $exclude = FALSE; ?>
<?php require 'inc/header.php'; ?>

    <section class="section section-bottom-0 has-shape" id="templates">
        <div class="ai-shape bg-shape-blur-a mt-8 start-50 top-0 translate-middle-x"></div>
        <div class="container">
            <div class="section-head">
                <div class="row justify-content-center text-center">
                    <div class="col-lg-9 col-xl-8 col-xxl-7"><h6
                                class="overline-title text-primary"><?php echo homepage_features()->homepage_feature_heading; ?></h6>
                        <h2 class="title"><?php echo homepage_features()->homepage_feature_title; ?></h2>
                        <p class="lead"><?php echo homepage_features()->homepage_feature_description; ?></p></div>
                </div>
            </div>
            <div class="section-content">
                <div class="row text-center g-gs">
                    <?php foreach (array_slice(openai_templates(), 0, 6) as $template) { ?>
                            <div class="col-md-4 col-xl-4 mb-3">
                                <a href="<?php echo URLROOT; ?>/documents/generate/<?php echo $template->openai_template_slug; ?>">
                                    <div class="card rounded-5 border-primary-subtle shadow-tiny h-100 w-100 template">
                                        <div class="card-body">
                                            <div class="feature">
                                                <div class="feature-media">
                                                    <div class="media media-middle media-xl text-bg-primary-soft rounded-5">
                                                        <?php echo str_replace(array('fa-solid', 'fa-brands'), array('fa-solid fa-2x', 'fa-brands fa-2x'), $template->openai_template_icon); ?>
                                                    </div>
                                                </div>
                                                <div class="feature-text">
                                                    <span class="fw-bold"><?php echo $template->openai_template_title; ?></span>
                                                </div>
                                                <div class="card-text"><?php echo $template->openai_template_description; ?></div>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                    <?php } ?>
                </div>
	            <div class="section-actions text-center">
	                <a href="<?php echo URLROOT; ?>/use-cases" class="btn btn-primary btn-lg"><span><?php echo label('see_more_use_cases'); ?></span></a>
	            </div>
            </div>
        </div>
    </section>
    <section class="section has-mask" id="how_it_works">
        <div class="ai-mask bg-pattern-dot bg-blend-around mt-10p mb-3"></div>
        <div class="container">
            <div class="section-head">
                <div class="row justify-content-center text-center">
                    <div class="col-lg-9 col-xl-8 col-xxl-7"><h6
                                class="overline-title text-primary"><?php echo homepage_howitworks()->homepage_howitworks_heading; ?></h6>
                        <h2 class="title"><?php echo homepage_howitworks()->homepage_howitworks_title; ?></h2>
                        <p class="lead"><?php echo homepage_howitworks()->homepage_howitworks_description; ?></p></div>
                </div>
            </div>
            <div class="section-content">
                <div class="row g-gs">
                    <?php foreach (homepage_howitworks_steps() as $step) { ?>
                        <div class="col-lg-4">
                            <div class="feature feature-inline">
                                <div class="feature-decoration flex-shriai-0 me-4 h1"><?php echo $step->homepage_howitworks_step_icon; ?></div>
                                <div class="feature-text me-auto"><h4
                                            class="title"><?php echo $step->homepage_howitworks_step_title; ?></h4>
                                    <p><?php echo $step->homepage_howitworks_step_description; ?></p></div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>

            <div class="section-actions text-center">
                <ul class="btn-list btn-list-inline gx-gs gy-3">
                    <li><a href="<?php echo homepage_howitworks()->homepage_howitworks_link; ?>"
                           class="btn btn-primary btn-lg"><span><?php echo homepage_howitworks()->homepage_howitworks_link_description; ?></span></a>
                    </li>
                    <li><a href="<?php echo homepage_howitworks()->homepage_howitworks_video_link; ?>"
                           class="btn btn-primary btn-soft btn-lg"><em
                                    class="icon ni ni-play"></em><span><?php echo homepage_howitworks()->homepage_howitworks_video_link_description; ?></span></a>
                    </li>
                </ul>
            </div>
        </div>
    </section>


    <section class="section has-mask" id="testimonials">
        <div class="ai-shape bg-shape-blur-m mt-n3 start-50 top-0 translate-middle-x"></div>
        <div class="container">
            <div class="section-head">
                <div class="row justify-content-center text-center">
                    <div class="col-lg-8 col-xl-7 col-xxl-6">
                        <h6 class="overline-title text-primary"><?php echo company(1)->company_testimonials_heading; ?></h6>
                        <h2 class="title"><?php echo company(1)->company_testimonials_subheading; ?></h2>
                    </div>
                </div>
            </div>
            <div class="section-content">
                <div class="row g-gs justify-content-center align-items-center">
                    <?php foreach (homepage_testimonials(1) as $testimonial) { ?>
                        <div class="col-lg-4">
                            <div class="card border-0 shadow-tiny rounded-4">
                                <div class="card-body">
                                    <ul class="list list-row gy-0 g-1 mb-3">
                                        <?php for ($i = 1; $i <= $testimonial->homepage_testimonial_rating; $i++) { ?>
                                            <li class="list-inline-item text-warning"><i class="fa-solid fa-star"></i>
                                            </li>
                                        <?php } ?>
                                        <?php if (floor($testimonial->homepage_testimonial_rating) != $testimonial->homepage_testimonial_rating) { ?>
                                            <li class="list-inline-item text-warning"><i
                                                        class="fa-solid fa-star-half-stroke"></i></li>
                                        <?php } ?>
                                    </ul>
                                    <p><?php echo $testimonial->homepage_testimonial_description; ?></p>
                                    <div class="d-flex pt-3">
                                        <div class="media media-lg media-middle media-lg rounded-pill"><img
                                                    src="<?php echo URLROOT . '/app' . MEDIA_FOLDER . $testimonial->homepage_testimonial_image; ?>"
                                                    alt="<?php echo $testimonial->homepage_testimonial_title; ?>"></div>
                                        <div class="media-info ms-3"><h5
                                                    class="mb-1"><?php echo $testimonial->homepage_testimonial_title; ?></h5>
                                            <div class="sub-text"><?php echo $testimonial->homepage_testimonial_position; ?></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
    </section>

    <section class="section has-mask" id="pricing">
        <div class="container">
            <div class="section-head">
                <div class="row justify-content-center text-center">
                    <div class="col-lg-9 col-xl-7 col-xxl-6">
                        <h6 class="overline-title text-primary"><?php echo homepage_pricing()->homepage_pricing_heading; ?></h6>
                        <h2 class="title"><?php echo homepage_pricing()->homepage_pricing_title; ?></h2>
                        <p class="lead px-lg-10 px-xxl-9"><?php echo homepage_pricing()->homepage_pricing_description; ?></p>
                    </div>
                </div>
            </div>
            <div class="section-content">
                <div class="row g-gs justify-content-center">
                    <?php foreach (packages() as $package) { ?>
                        <div class="col-lg-4 col-md-6">
                            <div class="pricing <?php if ($package->package_featured) {
                                echo 'pricing-featured bg-primary';
                            } ?>">
                                <div class="pricing-body p-5">
                                    <div class="text-center"><h5 class="mb-3"><?php echo $package->package_name; ?></h5>
                                        <h3 class="h2 mb-4"><?php echo useCurrency(); ?><?php echo $package->package_cost; ?>
                                            <span class="caption-text text-muted"> / <?php echo $package->package_duration_type; ?></span>
                                        </h3>

                                        <form action="<?php echo URLROOT; ?>/packages/choose/<?php echo $package->package_id; ?>"
                                              method="post" autocomplete="off" enctype="multipart/form-data">
                                            <div class="form-group mb-3">
                                                <button class="btn btn-primary btn-soft btn-block btn-buy"
                                                        type="submit">
                                                    <input type="hidden" value="<?php echo $package->package_id; ?>"
                                                           class="form-control" name="package_id">
                                                    <?php echo label('subscribe'); ?>
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                    <ul class="list gy-3 pt-4 ps-2">
                                        <li><em class="fa-solid fa-check text-success me-2 lh-base"></em>
                                            <span><?php echo openai_model_by_id($package->openai_model)->openai_model_type; ?> (<?php echo $package->openai_model; ?>)</span>
                                        </li>
                                        <li><em class="fa-solid fa-check text-success me-2 lh-base"></em>
                                            <span><?php echo number_format($package->package_words); ?> <?php echo label('words_limit'); ?></span>
                                        </li>
                                        <li>
                                            <em class="fa-solid <?php echo !empty($package->accept_words_topup) ? 'fa-check text-success' : 'fa-times text-danger'; ?> me-2 lh-base"></em>
                                            <span class="<?php echo !empty($package->accept_words_topup) ? '' : 'text-decoration-line-through'; ?>"><?php echo label('words_topup_accepted'); ?></span>
                                        </li>
                                        <li><em class="fa-solid fa-check text-success me-2 lh-base"></em>
                                            <span><?php echo !empty($package->package_images) ? number_format($package->package_images) : 0; ?> <?php echo label('images_limit'); ?></span>
                                        </li>
                                        <li>
                                            <em class="fa-solid <?php echo !empty($package->accept_images_topup) ? 'fa-check text-success' : 'fa-times text-danger'; ?> me-2 lh-base"></em>
                                            <span class="<?php echo !empty($package->accept_images_topup) ? '' : 'text-decoration-line-through'; ?>"><?php echo label('images_topup_accepted'); ?></span>
                                        </li>
                                        <li><em class="fa-solid fa-check text-success me-2 lh-base"></em>
                                            <span><?php echo count(package_templates($package->package_id)); ?> <?php echo label('templates'); ?></span>
                                        </li>
                                        <li><em class="fa-solid fa-check text-success me-2 lh-base"></em>
                                            <span><?php echo count(package_languages($package->package_id)); ?> <?php echo label('languages'); ?></span>
                                        </li>
                                        
                                        <?php foreach (package_features($package->package_id) as $feature) { ?>
                                            <?php
                                            if (in_array($feature->package_feature_id, package_items_array($package->package_id))) {
                                                $fa = 'fa-check text-success';
                                                $strike = '';
                                            } else {
                                                $fa = 'fa-times text-danger';
                                                $strike = 'text-decoration-line-through';
                                            }
                                            ?>
                                            <li><em class="fa-solid <?php echo $fa; ?> me-2 lh-base"></em> <span
                                                        class="<?php echo $strike; ?>"><?php echo $feature->package_feature_description; ?></span>
                                            </li>
                                        <?php } ?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </section>
    <section class="section section-bottom-0" id="faqs">
        <div class="container">
            <div class="section-head">
                <div class="row justify-content-center text-center">
                    <div class="col-xl-8"><h2 class="title"><?php echo label('frequently_asked_questions'); ?></h2>
                    </div>
                </div>
            </div>
            <div class="section-content">
                <div class="row g-gs justify-content-center">
                    <div class="col-xl-9 col-xxl-8">
                        <div class="accordion accordion-flush accordion-plus-minus accordion-icon-accent" id="faq">
                            <?php foreach (faqs() as $key => $faq) { ?>
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button <?php if ($key != 0) {
                                            echo 'collapsed';
                                        } ?>" data-bs-toggle="collapse"
                                                data-bs-target="#<?php echo $faq->faq_slug; ?>"><?php echo $faq->faq_title; ?></button>
                                    </h2>
                                    <div id="<?php echo $faq->faq_slug; ?>"
                                         class="accordion-collapse collapse <?php if ($key == 0) {
                                             echo 'show';
                                         } ?>" data-bs-parent="#faq">
                                        <div class="accordion-body"><?php echo $faq->faq_content; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="section has-mask" id="contact_us">
        <div class="container">
            <div class="section-head">
                <div class="row justify-content-center text-center">
                    <div class="col-lg-9 col-xl-7 col-xxl-6">
                        <h2 class="title"><?php echo homepage_contactus()->homepage_contactus_heading; ?></h2></div>
                </div>
            </div>
            <div class="section-content">
                <div class="row g-gs justify-content-center">
                    <div class="col-lg-6 col-md-6 mt-4 mt-sm-0 pt-2 pt-sm-0 order-2 order-md-1">
                        <div class="card custom-form rounded border-0 shadow p-4">
                            <form method="post" name="myForm" onsubmit="return validateForm()">
                                <p id="error-msg" class="mb-0"></p>
                                <div id="simple-msg"></div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label"><?php echo label('your_name'); ?> <span
                                                        class="text-danger">*</span></label>
                                            <div class="form-icon position-relative">
                                                <input name="name" id="name" type="text" class="form-control ps-5"
                                                       placeholder="<?php echo label('name'); ?> :">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label"><?php echo label('your_email'); ?> <span
                                                        class="text-danger">*</span></label>
                                            <div class="form-icon position-relative">
                                                <input name="email" id="email" type="email" class="form-control ps-5"
                                                       placeholder="<?php echo label('email'); ?> :">
                                            </div>
                                        </div>
                                    </div><!--end col-->

                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label class="form-label"><?php echo label('subject'); ?></label>
                                            <div class="form-icon position-relative">
                                                <input name="subject" id="subject" class="form-control ps-5"
                                                       placeholder="<?php echo label('subject'); ?> :">
                                            </div>
                                        </div>
                                    </div><!--end col-->

                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label class="form-label"><?php echo label('message'); ?> <span
                                                        class="text-danger">*</span></label>
                                            <div class="form-icon position-relative">
                                                <textarea name="comments" id="comments" rows="4"
                                                          class="form-control ps-5"
                                                          placeholder="<?php echo label('message'); ?> :"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <div class="d-grid">
                                            <button type="submit" id="submit" name="send"
                                                    class="btn btn-primary"><?php echo label('send_message'); ?></button>
                                        </div>
                                    </div><!--end col-->
                                </div><!--end row-->
                            </form>
                        </div><!--end custom-form-->
                    </div><!--end col-->

                    <div class="col-lg-6 col-md-6 order-1 order-md-2">
                        <div class="title-heading ms-lg-4">
                            <h4 class="mb-4"><?php echo homepage_contactus()->homepage_contactus_title; ?></h4>
                            <div class="d-flex contact-detail align-items-center mt-3">
                                <div class="flex-1 content">
                                    <?php echo homepage_contactus()->homepage_contactus_description; ?>
                                </div>
                            </div>
                        </div>
                    </div><!--end col-->
                </div><!--end row-->
            </div><!--end container-->
    </section><!--end section-->
<?php require 'inc/footer.php'; ?>