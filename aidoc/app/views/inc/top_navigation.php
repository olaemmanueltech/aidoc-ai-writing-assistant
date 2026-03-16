<?php if (isset($_GET['notification']) && ($_GET['ref'] == 'notifications')) {
    mark_notification_as_read($_GET['notification']);
} ?>

<div class="app-header header-shadow">
    <div class="app-header-logo">
        <img src="<?php echo systemPath(company(!empty(company_id()) ? company_id() : 1)->company_website_logo); ?>"
             alt="<?php echo company(!empty(company_id()) ? company_id() : 1)->company_name; ?>"/>
    </div>
    <div class="app-header-mobile-menu">
        <div>
            <button type="button" class="hamburger hamburger--elastic mobile-toggle-nav d-lg-none">
                        <span class="hamburger-box">
                            <span class="hamburger-inner"></span>
                        </span>
            </button>
        </div>
    </div>

    <div class="app-header-menu">
                <span>
                    <button type="button"
                            class="btn-icon btn-icon-only btn btn-primary btn-sm mobile-toggle-header-nav d-lg-none">
                        <span class="btn-icon-wrapper">
                            <i class="fa-solid fa-ellipsis-v fa-w-6"></i>
                        </span>
                    </button>
                </span>
    </div>
    <div class="app-header-content">
        <div class="app-header-left">
            <?php if (isLoggedIn() && !isSuperAdmin()) { ?>
                <ul class="header nav">
                    <li class="nav-item pr-0 mt-1">
                        <select class="form-select template">
                            <option value=""><?php echo label('select_a_template'); ?></option>
                            <?php if (has_valid_subscription(user_id())) { ?>
                                <?php foreach (package_templates(has_valid_subscription(user_id())->package_id) as $template) { ?>
                                    <option value="<?php echo openai_template($template->openai_template_id)->openai_template_slug; ?>"><?php echo openai_template($template->openai_template_id)->openai_template_title; ?></option>
                                <?php } ?>
                            <?php } ?>
                        </select>
                    </li>
                </ul>
            <?php } ?>
        </div>
        <div class="app-header-right">
            
            <?php if (isLoggedIn()) { ?>
                <ul class="header nav">
                    <li class="nav-item header-btn-lg pr-0">
                        <a href="<?php echo URLROOT; ?>"
                           target="_blank"
                           class="btn btn-outline-primary btn-sm"><?php echo label('view_website'); ?></a>
                    </li>
                    <li class="nav-item  header-btn-lg pr-0 mt-3">
                        <form action="<?php echo URLROOT; ?>/packages/change_language" method="post"
                              autocomplete="on" enctype="multipart/form-data">
                            <select onchange="this.form.submit()" name="language">
                                <?php foreach (languages() as $default_language) { ?>
                                    <?php if (language_file($default_language->language_iso)) { ?>
                                        <option value="<?php echo $default_language->language_iso; ?>" <?php if (isset($_SESSION['language']) && $_SESSION['language'] == $default_language->language_iso) {
                                            echo "selected";
                                        } ?>><?php echo $default_language->language; ?></option>
                                    <?php } ?>
                                <?php } ?>
                            </select>
                        </form>
                    </li>
                    <li class="nav-item header-btn-lg pr-0">
                        <button type="button" aria-haspopup="true" aria-expanded="false" data-bs-toggle="dropdown"
                                class="p-0 mr-2 btn btn-link">
                            <i class="fa-solid fa-bell"></i><sup
                                    class="badge bg-danger"><?php echo count(getUnreadNotifications()); ?></sup>
                        </button>
                        <div tabindex="-1" role="menu" aria-hidden="true"
                             class="dropdown-menu-xl rm-pointers dropdown-menu dropdown-menu-right">
                            <ul class="nav flex-column">
                                <?php foreach (array_slice(getUnreadNotifications(), 0, 5) as $notifications) { ?>
                                    <li class="nav-item mx-3">
                                        <a href="<?php echo URLROOT . '/' . $notifications->link; ?>/?notification=<?php echo $notifications->notification_id; ?>&&ref=notifications">
                                            <?php echo shorten_string(label($notifications->notification_description), 70); ?>
                                            <br/>
                                            <span class="float-end fw-lighter text-muted text-sm"> <?php echo dateTimeFormat($notifications->notification_date_added); ?></span>
                                        </a>
                                    </li>
                                    <hr class="border-bottom"/>
                                <?php } ?>
                            </ul>
                            <ul class="nav flex-column">
                                <li class="nav-item-btn text-center nav-item">
                                    <a href="<?php echo URLROOT . '/notifications'; ?>"
                                       class="btn-shadow btn-wide btn-pill btn btn-focus btn-sm">
                                        <?php echo label('see_all_notifications'); ?>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                </ul>
            <?php } ?>

            <div class="header-btn-lg pr-0">
                <div class="widget-content p-0">
                    <div class="widget-content-wrapper">
                        <div class="widget-content-left">
                            <div class="btn-group">
                                <a data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="p-0 btn">
                                    <?php if (isLoggedIn()) { ?>
                                        <img width="25" class="rounded-circle"
                                             src="<?php echo profilePath(user(user_id())->profile_image); ?>"
                                             alt="<?php echo user(user_id())->username; ?>"> <?php echo user(user_id())->username; ?>
                                    <?php } elseif (isClientLoggedIn()) { ?>
                                        <img width="25" class="rounded-circle"
                                             src="<?php echo profilePath(customer(customer_id())->profile_image); ?>"
                                             alt="<?php echo customer(customer_id())->username; ?>"> <?php echo customer(customer_id())->username; ?>
                                    <?php } ?>

                                    <i class="fa fa-angle-down ml-2 opacity-8"></i>
                                </a>
                                <div tabindex="-1" role="menu" aria-hidden="true"
                                     class="rm-pointers dropdown-menu-lg dropdown-menu dropdown-menu-right">
                                    <div class="scroll-area-xs">
                                        <div class="scrollbar-container ps">
                                            <ul class="nav flex-column">
                                                <?php if (isSuperAdmin()) { ?>
                                                    <li class="nav-item">
                                                        <a href="<?php echo URLROOT; ?>/settings/company"
                                                           class="nav-link">
                                                            <?php echo label('company_profile'); ?>
                                                        </a>
                                                    </li>
                                                    <hr class="border-bottom"/>
                                                <?php } ?>
                                                <li class="nav-item">
                                                    <a href="<?php echo URLROOT; ?>/<?php if (isLoggedIn()) {
                                                        echo 'users';
                                                    } elseif (isClientLoggedIn()) {
                                                        echo 'clients';
                                                    } ?>/profile" class="nav-link">
                                                        <?php echo label('my_profile'); ?>
                                                    </a>
                                                </li>
                                                <hr class="border-bottom"/>
                                                <li class="nav-item">
                                                    <a href="<?php echo URLROOT; ?>/<?php if (isLoggedIn()) {
                                                        echo 'users';
                                                    } elseif (isClientLoggedIn()) {
                                                        echo 'clients';
                                                    } ?>/change_password" class="nav-link">
                                                        <?php echo label('change_password'); ?>
                                                    </a>
                                                </li>
                                                <hr class="border-bottom"/>
                                                <li class="nav-item">
                                                    <a href="<?php echo URLROOT; ?>/<?php if (isLoggedIn()) {
                                                        echo 'users';
                                                    } elseif (isClientLoggedIn()) {
                                                        echo 'clients';
                                                    } ?>/logout" class="nav-link">
                                                        <?php echo label('log_out'); ?>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>