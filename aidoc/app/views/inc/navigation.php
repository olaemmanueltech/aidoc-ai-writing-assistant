<div class="scrollbar-sidebar">
    <div class="app-sidebar-inner">
        <ul class="vertical-nav-menu">
            <?php if (!isSuperAdmin()) { ?>
                <li class="my-3">
    <span class="text-center">
    <span class="text-center badge rounded-pill bg-light w-100">
    	<span class="h5 fw-bold text-primary mr-1 user_remaining_words"><?php echo (int)user(user_id())->user_remaining_words; ?></span>
	    <span class="h5 fw-bold text-dark"><?php echo label('words_left'); ?></span><br/>
    	<span class="h5 fw-bold text-primary mr-1 user_remaining_images"><?php echo (int)user(user_id())->user_remaining_images; ?></span>
	    <span class="h5 fw-bold text-dark"><?php echo label('images_left'); ?></span><br/>
	</span>
	    <a class="btn btn-dark btn-sm badge rounded-pill mt-1 pl-6 pr-6 text-white"
           href="<?php echo URLROOT; ?>/topups/plans"><?php echo label('top_up'); ?></a>
	</span>
                </li>
            <?php } ?>
            <li>
                <a href="<?php echo URLROOT; ?>/dashboards">
                    <?php echo navigation('dashboards')->navigation_icon; ?>
                    <?php echo label('dashboard'); ?>
                </a>
            </li>
            <?php if (!isSuperAdmin()) { ?>
            <li>
                <a href="#">
                    <?php echo navigation('documents')->navigation_icon; ?>
                    <?php echo label('documents'); ?>
                    <i class="metismenu-state-icon fa-solid fa-angle-down caret-left"></i>
                </a>
                <ul>
                    <li>
                        <a href="<?php echo URLROOT; ?>/documents/generate">
                            <span class="title"> <?php echo label('generate_document'); ?> </span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo URLROOT; ?>/documents">
                            <span class="title"> <?php echo label('documents'); ?> </span>
                        </a>
                    </li>
                </ul>
            </li>
            <li>
                <a href="#">
                    <?php echo navigation('images')->navigation_icon; ?>
                    <?php echo label('images'); ?>
                    <i class="metismenu-state-icon fa-solid fa-angle-down caret-left"></i>
                </a>
                <ul>
                    <li>
                        <a href="<?php echo URLROOT; ?>/images/generate">
                            <span class="title"> <?php echo label('generate_image'); ?> </span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo URLROOT; ?>/images">
                            <span class="title"> <?php echo label('images'); ?> </span>
                        </a>
                    </li>
                </ul>
            </li>
            <?php } ?>
            <?php if (isSuperAdmin()) { ?>
                <li>
                    <a href="#">
                        <?php echo navigation('templates')->navigation_icon; ?>
                        <?php echo label('templates'); ?>
                        <i class="metismenu-state-icon fa-solid fa-angle-down caret-left"></i>
                    </a>
                    <ul>
                        <li>
                            <a href="<?php echo URLROOT; ?>/templates/add">
                                <span class="title"> <?php echo label('add_custom_template'); ?> </span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo URLROOT; ?>/templates/custom_templates">
                                <span class="title"> <?php echo label('custom_templates'); ?> </span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo URLROOT; ?>/templates">
                                <span class="title"> <?php echo label('built_in_templates'); ?> </span>
                            </a>
                        </li>
                    </ul>
                </li>
            <?php } else { ?>
                <li>
                    <a href="<?php echo URLROOT; ?>/templates">
                        <?php echo navigation('templates')->navigation_icon; ?>
                        <?php echo label('templates'); ?>
                    </a>
                </li>
            <?php } ?>
            <?php if (isSuperAdmin()) { ?>
                <li>
                    <a href="#">
                        <?php echo navigation('packages')->navigation_icon; ?>
                        <?php echo label('packages'); ?>
                        <i class="metismenu-state-icon fa-solid fa-angle-down caret-left"></i>
                    </a>
                    <ul>
                        <li>
                            <a href="<?php echo URLROOT; ?>/packages/add">
                                <span class="title"> <?php echo label('add_package'); ?> </span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo URLROOT; ?>/packages/features">
                                <span class="title"> <?php echo label('package_features'); ?> </span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo URLROOT; ?>/packages/all">
                                <span class="title"> <?php echo label('packages'); ?> </span>
                            </a>
                        </li>
                    </ul>
                </li>
            <?php } else { ?>
                <li>
                    <a href="<?php echo URLROOT; ?>/packages/all">
                        <?php echo navigation('packages')->navigation_icon; ?>
                        <?php echo label('packages'); ?>
                    </a>
                </li>
            <?php } ?>
            <?php if (isSuperAdmin()) { ?>
                <li>
                    <a href="#">
                        <?php echo navigation('packages')->navigation_icon; ?>
                        <?php echo label('top_up_plans'); ?>
                        <i class="metismenu-state-icon fa-solid fa-angle-down caret-left"></i>
                    </a>
                    <ul>
                        <li>
                            <a href="<?php echo URLROOT; ?>/topups/add">
                                <span class="title"> <?php echo label('add_top_up_plan'); ?> </span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo URLROOT; ?>/topups/plans">
                                <span class="title"> <?php echo label('plans'); ?> </span>
                            </a>
                        </li>
                    </ul>
                </li>
            <?php } else { ?>
                <li>
                    <a href="<?php echo URLROOT; ?>/topups/plans">
                        <?php echo navigation('subscriptions')->navigation_icon; ?>
                        <?php echo label('top_up'); ?>
                    </a>
                </li>
            <?php } ?>
            <li>
                <a href="#">
                    <?php echo navigation('subscriptions')->navigation_icon; ?>
                    <?php echo label('subscriptions'); ?>
                    <i class="metismenu-state-icon fa-solid fa-angle-down caret-left"></i>
                </a>
                <ul>

                    <li>
                        <a href="<?php echo URLROOT; ?>/subscriptions">
                            <?php echo label('packages'); ?>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo URLROOT; ?>/topups">
                            <span class="title"> <?php echo label('top_ups'); ?> </span>
                        </a>
                    </li>
                </ul>
            </li>
            <?php if (isSuperAdmin()) { ?>
                <li>
                    <a href="#">
                        <?php echo navigation('users')->navigation_icon; ?>
                        <?php echo label('users'); ?>
                        <i class="metismenu-state-icon fa-solid fa-angle-down caret-left"></i>
                    </a>
                    <ul>
                        <li>
                            <a href="<?php echo URLROOT; ?>/users/add">
                                <span class="title"> <?php echo label('add_user'); ?> </span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo URLROOT; ?>/users">
                                <span class="title"> <?php echo label('users'); ?> </span>
                            </a>
                        </li>
                    </ul>
                </li>
            <?php } ?>
            <?php if (isSuperAdmin()) { ?>
                <li>
                    <a href="#">
                        <?php echo navigation('pages')->navigation_icon; ?>
                        <?php echo label('pages'); ?>
                        <i class="metismenu-state-icon fa-solid fa-angle-down caret-left"></i>
                    </a>
                    <ul>
                        <li>
                            <a href="<?php echo URLROOT; ?>/pages/add">
                                <span class="title"> <?php echo label('add_page'); ?> </span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo URLROOT; ?>/pages">
                                <span class="title"> <?php echo label('pages'); ?> </span>
                            </a>
                        </li>
                    </ul>
                </li>

                
        <li>
            <a href="#">
            <?php echo navigation('blog')->navigation_icon; ?>
                        <?php echo label('blog'); ?>
                        <i class="metismenu-state-icon fa-solid fa-angle-down caret-left"></i>
            </a>
            <ul class="sub-menu">
                <li>
                    <a href="#">
                        <span><?php echo label('categories'); ?></span> <i class="metismenu-state-icon fa-solid fa-angle-down caret-left"></i>
                    </a>
                    <ul class="sub-menu">
                            <li>
                                <a href="<?php echo URLROOT; ?>/posts/add_category"">
                                <span class="title"><?php echo label('add_category'); ?></span>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo URLROOT; ?>/posts/categories">
                                    <span class="title"><?php echo label('categories'); ?> </span>
                                </a>
                            </li>
                    </ul>
                </li>
                <li>
                    <a href="#">
                        <span><?php echo label('posts'); ?></span> <i class="metismenu-state-icon fa-solid fa-angle-down caret-left"></i>
                    </a>
                    <ul class="sub-menu">
                            <li>
                                <a href="<?php echo URLROOT; ?>/posts/add">
                                    <span class="title"><?php echo label('add_post'); ?></span>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo URLROOT; ?>/posts">
                                    <span class="title"><?php echo label('posts'); ?> </span>
                                </a>
                            </li>
                    </ul>
                </li>
            </ul>
        </li>

            <?php } ?>
            <?php if (isSuperAdmin()) { ?>
                <li>
                    <a href="#">
                        <?php echo navigation('faqs')->navigation_icon; ?>
                        <?php echo label('faqs'); ?>
                        <i class="metismenu-state-icon fa-solid fa-angle-down caret-left"></i>
                    </a>
                    <ul>
                        <li>
                            <a href="<?php echo URLROOT; ?>/faqs/add">
                                <span class="title"> <?php echo label('add_faq'); ?> </span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo URLROOT; ?>/faqs">
                                <span class="title"> <?php echo label('faqs'); ?> </span>
                            </a>
                        </li>
                    </ul>
                </li>
            <?php } ?>
            <?php if((getOption('enable_affiliate') && !isSuperAdmin()) || isSuperAdmin()){ ?>
                <li>
                    <a href="#">
                        <?php echo navigation('affiliates')->navigation_icon; ?>
                        <?php echo label('affiliate_program'); ?>
                        <i class="metismenu-state-icon fa-solid fa-angle-down caret-left"></i>
                    </a>
                    <ul>
                        <li>
                            <a href="<?php echo URLROOT; ?>/affiliates/overview">
                                <span class="title"> <?php echo label('overview'); ?> </span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo URLROOT; ?>/affiliates/referrals">
                                <span class="title"> <?php echo label('my_referrals'); ?> </span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo URLROOT; ?>/affiliates/payouts">
                                <span class="title"> <?php echo label('payouts'); ?> </span>
                            </a>
                        </li>
                        <li>
                         <?php if(isSuperAdmin()){ ?>
                        <li>
                    <a href="#">
                        <?php echo label('payout_modes'); ?>
                        <i class="metismenu-state-icon fa-solid fa-angle-down caret-left"></i>
                    </a>
                    <ul>
                        <li>
                            <a href="<?php echo URLROOT; ?>/affiliates/add_payout_mode">
                                <span class="title"> <?php echo label('add_payout_mode'); ?> </span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo URLROOT; ?>/affiliates/payout_modes">
                                <span class="title"> <?php echo label('payout_modes'); ?> </span>
                            </a>
                        </li>
                    </ul>
                </li>
                <?php } ?>
                        </li>
                    </ul>
                </li>
                <?php } ?>
            <?php if (isSuperAdmin()) { ?>
                <li>
                    <a href="#">
                        <?php echo navigation('settings')->navigation_icon; ?>
                        <?php echo label('settings'); ?>
                        <i class="metismenu-state-icon fa-solid fa-angle-down caret-left"></i>
                    </a>
                    <ul>
                        <li>
                            <a href="<?php echo URLROOT; ?>/settings/ai_settings">
                                <span class="title"> <?php echo label('ai_settings'); ?> </span>
                            </a>
                        </li>
                        <li>
                            <a href="javascript:;">
                                <span><?php echo label('homepage_sections'); ?></span> <i
                                        class="metismenu-state-icon fa-solid fa-angle-down caret-left"></i>
                            </a>
                            <ul>
                                <li>
                                    <a href="<?php echo URLROOT; ?>/settings/homepage_start">
                                        <span class="title"><?php echo label('start'); ?></span>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?php echo URLROOT; ?>/settings/homepage_features">
                                        <span class="title"><?php echo label('features'); ?> </span>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?php echo URLROOT; ?>/settings/homepage_howitworks">
                                        <span class="title"><?php echo label('howitworks'); ?> </span>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?php echo URLROOT; ?>/settings/homepage_testimonials">
                                        <span class="title"><?php echo label('testimonials'); ?> </span>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?php echo URLROOT; ?>/settings/homepage_pricing">
                                        <span class="title"><?php echo label('pricing'); ?> </span>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?php echo URLROOT; ?>/settings/homepage_contactus">
                                        <span class="title"><?php echo label('contact_us'); ?> </span>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?php echo URLROOT; ?>/settings/homepage_footer_block">
                                        <span class="title"><?php echo label('footer_block'); ?> </span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li>
                            <a href="javascript:;">
                                <span><?php echo label('payment_options'); ?></span> <i
                                        class="metismenu-state-icon fa-solid fa-angle-down caret-left"></i>
                            </a>
                            <ul>
                                <li>
                                    <a href="<?php echo URLROOT; ?>/payment_options/add">
                                        <span class="title"><?php echo label('add_payment_option'); ?></span>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?php echo URLROOT; ?>/payment_options">
                                        <span class="title"><?php echo label('payment_options'); ?> </span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li>
                            <a href="<?php echo URLROOT; ?>/settings/payment_settings">
                                <span class="title"> <?php echo label('payment_settings'); ?> </span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo URLROOT; ?>/settings/subscription_settings">
                                <span class="title"> <?php echo label('subscription_settings'); ?> </span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo URLROOT; ?>/settings/affiliate_settings">
                                <span class="title"> <?php echo label('affiliate_settings'); ?> </span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo URLROOT; ?>/settings/timezone_settings">
                                <span class="title"> <?php echo label('timezone_settings'); ?> </span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo URLROOT; ?>/settings/email_templates">
                                <span class="title"> <?php echo label('email_templates'); ?> </span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo URLROOT; ?>/settings/create_accounts">
                                <span class="title"> <?php echo label('create_accounts'); ?> </span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo URLROOT; ?>/settings/default_language">
                                <span class="title"> <?php echo label('default_language'); ?> </span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo URLROOT; ?>/settings/default_currency">
                                <span class="title"> <?php echo label('default_currency'); ?> </span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo URLROOT; ?>/settings/use_currency_symbol">
                                <span class="title"> <?php echo label('use_currency_symbol'); ?> </span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo URLROOT; ?>/settings/item_prefixes">
                                <span class="title"> <?php echo label('item_prefixes'); ?> </span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo URLROOT; ?>/settings/google_recaptcha_settings">
                                <span class="title"> <?php echo label('google_recaptcha_settings'); ?> </span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo URLROOT; ?>/settings/custom_script_and_css">
                                <span class="title"> <?php echo label('custom_script_and_css'); ?> </span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo URLROOT; ?>/settings/font_settings">
                                <span class="title"> <?php echo label('font_settings'); ?> </span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo URLROOT; ?>/settings/records_per_page">
                                <span class="title"> <?php echo label('records_per_page'); ?> </span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo URLROOT; ?>/settings/datetime_formats">
                                <span class="title"> <?php echo label('datetime_formats'); ?> </span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo URLROOT; ?>/settings/html_decoding">
                                <span class="title"> <?php echo label('html_decoding'); ?> </span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo URLROOT; ?>/cronjobs">
                                <span class="title"><?php echo label('cronjobs'); ?> </span>
                            </a>
                        </li>
                    </ul>
                </li>
            <?php } ?>
        </ul>
    </div>
</div>