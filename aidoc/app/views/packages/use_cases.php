<?php $exclude = TRUE; ?>
<?php require 'inc/header.php'; ?>
    <section class="section section-bottom-0 has-mask">
        <div class="ai-mask bg-pattern-dot bg-blend-around mt-n5 mb-10p mh-50vh"></div>
        <div class="container">
            <div class="section-content">
                <div class="row g-gs">
                    <div class="text-center mb-5">
                        <h2 class="overline-title text-primary"><?php echo homepage_features()->homepage_feature_heading; ?></h2>
                        <h2 class="title"><?php echo homepage_features()->homepage_feature_title; ?></h2>
                    </div>
                    <div class="row">
                    	<?php foreach (openai_templates() as $template) { ?>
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
                </div>
            </div>
        </div>
        </div>
    </section>
<?php require 'inc/footer.php'; ?>