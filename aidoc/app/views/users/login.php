<?php $exclude = TRUE; ?>
<?php require APPROOT . '/views/packages/inc/header.php'; ?>

    <section class="section section-bottom-0 pb-5 has-mask">
        <div class="nk-mask bg-pattern-dot bg-blend-around mt-n5 mb-10p mh-50vh"></div>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-5 col-md-8">
                    <div class="card login-page bg-white shadow rounded border-0">
                        <div class="card-body">
                            <h4 class="card-title text-center"><?php echo label('login'); ?></h4>
                            <div class="ml-auto">
                                <span class="fw-bold"><?php flash('user_message'); ?></span>
                            </div>
                            <form action="<?php echo URLROOT; ?>/users/login" method="post" autocomplete="off"
                                  enctype="multipart/form-data">
                                
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="mb-3">
                                            <label class="form-label"><?php echo label('username_or_email'); ?> <span
                                                        class="text-danger">*</span></label>
                                            <div class="form-icon position-relative">
                                                <i data-feather="user" class="fea icon-sm icons"></i>
                                                <input type="text" class="form-control"
                                                       placeholder="<?php echo label('enter_your_username_or_email'); ?>"
                                                       name="username">
                                            </div>
                                        </div>
                                    </div><!--end col-->

                                    <div class="col-lg-12">
                                        <div class="mb-3">
                                            <label class="form-label"><?php echo label('password'); ?> <span
                                                        class="text-danger">*</span></label>
                                            <div class="form-icon position-relative">
                                                <i data-feather="key" class="fea icon-sm icons"></i>
                                                <input type="password" class="form-control"
                                                       placeholder="<?php echo label('enter_your_password'); ?>"
                                                       name="password">
                                            </div>
                                        </div>
                                    </div><!--end col-->

                                    <div class="col-lg-12">
                                        
                                        <?php if (getOption('enable_google_recaptcha')) { ?>
                                            <div class="float-start">
                                                <!-- Google reCAPTCHA box -->
                                                <div class="g-recaptcha"
                                                     data-sitekey="<?php echo google_recaptcha_settings()->google_recaptcha_site_key; ?>"></div>
                                            </div>
                                        <?php } ?>
                                        <div class="float-end">
                                            <p class="forgot-pass mb-3"><a class="text-dark fw-bold"
                                                                           href="forgot_password">
                                                    <?php echo label('i_forgot_my_password'); ?>
                                                </a></p>
                                        </div>
                                    </div><!--end col-->

                                    <div class="col-lg-12 mb-0">
                                        <div class="d-grid">
                                            <button type="submit" name="login" class="btn btn-primary">
                                                <?php echo label('login'); ?>
                                            </button>
                                        </div>
                                    </div><!--end col-->

                                    <div class="col-12 text-center mt-4">
                                        <p class="mb-0 mt-3"><small
                                                    class="text-dark me-2"><?php echo label('do_not_have_an_account_yet'); ?>
                                                <a href="<?php echo URLROOT . '/users/register'; ?>"
                                                   class="text-dark fw-bold"><?php echo label('create_an_account'); ?></a>
                                        </p>
                                    </div><!--end col-->
                                </div><!--end row-->
                            </form>
                        </div>
                    </div><!---->
                </div><!--end col-->
            </div><!--end row-->
        </div> <!--end container-->
    </section>
<?php require APPROOT . '/views/packages/inc/footer.php'; ?>
<?php if (getOption('enable_google_recaptcha')) { ?>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
<?php } ?>