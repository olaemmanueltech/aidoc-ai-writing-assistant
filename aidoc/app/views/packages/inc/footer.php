<section class="section section-bottom-0">
    <div class="container">
        <div class="section-wrap bg-primary bg-opacity-10 rounded-4">
            <div class="section-content bg-pattern-dot-sm p-4 p-sm-6">
                <div class="row justify-content-center text-center">
                    <div class="col-xl-8 col-xxl-9">
                        <div class="block-text">
                            <h6 class="overline-title text-primary"><?php echo homepage_footer_block()->homepage_footer_block_heading; ?></h6>
                            <h2 class="title"><?php echo homepage_footer_block()->homepage_footer_block_title; ?></h2>
                            <p class="lead mt-3"><?php echo homepage_footer_block()->homepage_footer_block_description; ?></p>
                            <ul class="btn-list btn-list-inline">
                                <li>
                                    <a href="<?php echo homepage_footer_block()->homepage_footer_block_link; ?>"
                                       class="btn btn-lg btn-primary"><span><?php echo homepage_footer_block()->homepage_footer_block_link_description; ?></span><?php echo homepage_footer_block()->homepage_footer_block_link_icon; ?>
                                    </a>
                                </li>
                            </ul>
                            <ul class="list list-row gy-0 gx-3">
                                <?php foreach (homepage_footer_block_features() as $feature) { ?>
                                    <li>
                                        <em class="icon ni ni-check-circle-fill text-success"></em><span><?php echo $feature->homepage_footer_block_feature_description; ?></span>
                                    </li>
                                <?php } ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

</main>

<footer class="ai-footer">
    <div class="section">
        <div class="container">
            <div class="row g-5">
                <div class="col-xl-3 col-sm-6 col-6">
                    <div class="wgs">
                        <h6 class="wgs-title overline-title text-heading mb-3"><?php echo label('popular_templates'); ?></h6>
                        <ul class="list gy-2 list-link-base">
                            <?php foreach (openai_template_usage() as $template) { ?>
                                <li><a class="link-base"
                                       href="javascript:;"><?php echo openai_template($template->openai_template_id)->openai_template_title; ?></a></li>
                            <?php } ?>
                        </ul>
                    </div>
                </div>
                <div class="col-xl-4 col-sm-6 col-6">
                    <div class="wgs">
                        <h6 class="wgs-title overline-title text-heading mb-3"><?php echo label('important_links'); ?></h6>
                        <ul class="list gy-2 list-link-base">
                            <?php foreach (pages() as $page) { ?>
                                <?php if ($page->show_in_footer && $page->page_status_id == 2) { ?>
                                    <li><a class="link-base"
                                           href="<?php echo URLROOT; ?>/<?php echo $page->page_slug; ?>"><?php echo $page->page_title; ?></a>
                                    </li>
                                <?php } ?>
                            <?php } ?>
                                    <li><a class="link-base"
                                           href="<?php echo URLROOT; ?>/blog"><?php echo label('blog'); ?></a>
                                    </li>
                        </ul>
                    </div>
                </div>
                <div class="col-xl-5 col-lg-7 col-md-9 me-auto order-xl-first">
                    <div class="block-text">
                        <a href="<?php echo URLROOT; ?>" class="logo-link mb-4">
                            <div class="logo-wrap"><img
                                        src="<?php echo systemPath(company(!empty(company_id()) ? company_id() : 1)->company_website_logo); ?>"
                                        alt="<?php echo company(!empty(company_id()) ? company_id() : 1)->company_name; ?>"/>
                            </div>
                        </a>
                        <p><?php echo company(!empty(company_id()) ? company_id() : 1)->company_website_description; ?></p>
                        <p class="text-heading mt-4">
                            &copy; <?php echo date('Y'); ?> <?php echo company(1)->company_website_title; ?>.
                        </p></div>
                </div>
            </div>
        </div>
    </div>
</footer>
</div>
    <?php
    if (!isset($_COOKIE['accept_cookies']) && !empty(page(getOption('privacy_policy_page')))) { ?>
        <div class="cookie-popup bg-white shadow rounded py-3 px-4">
            <p class="text-muted mb-2"> <?php echo page(getOption('privacy_policy_page'))->page_short_description; ?> <a
                        href="<?php echo URLROOT . '/' . page(getOption('privacy_policy_page'))->page_slug; ?>"
                        target="_blank" class="text-primary h6"><?php echo label('learn_more'); ?> <i
                            class="fa-solid fa-external-link"></i></a></p>
            <form action="<?php echo URLROOT; ?>/packages/accept_cookies" method="post"
                  autocomplete="off" enctype="multipart/form-data">
                <p>
                    <button class="btn btn-primary w-100" type="submit"><?php echo label('accept'); ?></button>
                </p>
            </form>
        </div>
    <?php } ?>
<script src="<?php echo URLROOT; ?>/template/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo URLROOT; ?>/template/assets/scripts/aiscripts.js"></script>
    
    <?php echo getOption('custom_script_in_footer'); ?>
</body>
</html>