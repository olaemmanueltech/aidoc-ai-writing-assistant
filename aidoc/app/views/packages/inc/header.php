<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="author" content="<?php echo company(1)->company_name; ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo !empty($data['seo']) ? (company(1)->company_name) . ' - ' . $data['page']->page_title : company(1)->company_name; ?> </title>
    <meta name="description" content="<?php echo company(1)->company_website_description; ?>">
    <meta name="keywords" content="<?php echo company(1)->company_website_keywords; ?>">
    <link rel="shortcut icon" href="<?php echo faviconPath(company(1)->company_website_favicon); ?>">
    
    <link rel="stylesheet" href="<?php echo URLROOT; ?>/template/vendor/bootstrap/css/bootstrap.css" type="text/css">
    <link rel="stylesheet" href="<?php echo URLROOT; ?>/template/assets/css/aicustom.css" type="text/css">
    <link rel="stylesheet" href="<?php echo URLROOT; ?>/template/assets/css/aistyle.css" type="text/css">
    <link rel="stylesheet" href="<?php echo URLROOT; ?>/template/vendor/fontawesome/css/all.min.css" type="text/css">
    
    <?php echo getOption('custom_script_in_header'); ?>
</head>
<body class="ai-body" data-menu-collapse="lg">
<div class="ai-app-root">
    <header class="ai-header has-mask">
        <div class="ai-mask bg-gradient-a"></div>
        <div class="ai-mask bg-pattern-dot bg-blend-top"></div>
        <div class="ai-header-main ai-menu-main will-shrink is-transparent ignore-mask">
            <div class="container">
                <div class="ai-header-wrap">
                    <div class="ai-header-logo"><a href="<?php echo URLROOT; ?>" class="logo-link">
                            <div class="logo-wrap"><img
                                        src="<?php echo systemPath(company(1)->company_website_logo); ?>"
                                        alt="<?php echo company(1)->company_name; ?>" class="w-75"/></div>
                        </a></div>
                    <div class="ai-header-toggle">
                        <button class="btn btn-light btn-icon header-menu-toggle"><em class="icon ni ni-menu"></em>
                        </button>
                    </div>
                    <nav class="ai-header-menu ai-menu">
                        <ul class="ai-menu-list mx-auto">
                            <li class="ai-menu-item"><a href="<?php echo URLROOT; ?>" class="ai-menu-link"><span
                                            class="ai-menu-text"><?php echo label('home'); ?></span></a></li>
                            <li class="ai-menu-item"><a href="<?php echo URLROOT; ?>/#templates"
                                                        class="ai-menu-link"><span
                                            class="ai-menu-text"><?php echo label('templates'); ?></span></a></li>
                            <li class="ai-menu-item"><a href="<?php echo URLROOT; ?>/#how_it_works"
                                                        class="ai-menu-link"><span
                                            class="ai-menu-text"><?php echo label('how_it_works'); ?></span></a></li>
                            <li class="ai-menu-item"><a href="<?php echo URLROOT; ?>/#testimonials"
                                                        class="ai-menu-link"><span
                                            class="ai-menu-text"><?php echo label('testimonials'); ?></span></a></li>
                            <li class="ai-menu-item"><a href="<?php echo URLROOT; ?>/#pricing"
                                                        class="ai-menu-link"><span
                                            class="ai-menu-text"><?php echo label('pricing'); ?></span></a></li>
                            <li class="ai-menu-item"><a href="<?php echo URLROOT; ?>/#faqs" class="ai-menu-link"><span
                                            class="ai-menu-text"><?php echo label('faqs'); ?></span></a></li>
                            <li class="ai-menu-item"><a href="<?php echo URLROOT; ?>/#contact_us"
                                                        class="ai-menu-link"><span
                                            class="ai-menu-text"><?php echo label('contact_us'); ?></span></a></li>
                            <?php foreach (pages() as $page) { ?>
                                <?php if ($page->show_in_header && $page->page_status_id == 2) { ?>
                                    <li class="ai-menu-item"><a class="ai-menu-link"
                                                                href="<?php echo URLROOT; ?>/<?php echo $page->page_slug; ?>"><span
                                                    class="ai-menu-text"><?php echo $page->page_title; ?></span></a>
                                    </li>
                                <?php } ?>
                            <?php } ?>
                        </ul>
                        <ul class="ai-menu-buttons flex-lg-row-reverse">
                            <?php if (!isLoggedIn()) { ?>
                                <li><a href="<?php echo URLROOT; ?>/users/register"
                                       class="btn btn-primary"><?php echo label('register'); ?></a></li>
                                <li><a href="<?php echo URLROOT; ?>/users/login"
                                       class="link link-dark"><?php echo label('login'); ?></a></li>
                            <?php } else { ?>
                                <li><a href="<?php echo URLROOT; ?>/dashboards/"
                                       class="btn btn-primary"><?php echo label('dashboard'); ?></a></li>
                            <?php } ?>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
        <?php if (!$exclude) { ?>
            <div class="ai-hero pt-xl-5">
                <div class="container">
                    <div class="row justify-content-center text-center">
                        <div class="col-lg-11 col-xl-9 col-xxl-8">
                            <div class="ai-hero-content py-5 py-lg-6"><h1
                                        class="title mb-3 mb-lg-4"><?php echo homepage_start()->homepage_start_title; ?></h1>
                                <p class="lead px-md-8 px-lg-6 mb-4 mb-lg-5"><?php echo homepage_start()->homepage_start_description; ?></p>
                                <ul class="btn-list btn-list-inline">
                                    <li><a href="<?php echo homepage_start()->homepage_start_link; ?>"
                                           class="btn btn-secondary btn-lg"><span><?php echo homepage_start()->homepage_start_link_description; ?></span></a>
                                    </li>
                                </ul>
                            </div>
                            <div class="ai-hero-gfx"><img class="w-100 rounded-top-4"
                                                          src="<?php echo URLROOT . '/app' . COMPANY_FOLDER . homepage_start()->homepage_start_image; ?>"
                                                          alt="<?php echo company(1)->company_website_title; ?>"></div>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
    </header>
    <main class="ai-pages">