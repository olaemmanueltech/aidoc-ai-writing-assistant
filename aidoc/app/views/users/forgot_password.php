<?php $exclude = TRUE; ?>
<?php require APPROOT . '/views/packages/inc/header.php'; ?>

    <section class="section section-bottom-0 pb-5 has-mask">
        <div class="ai-mask bg-pattern-dot bg-blend-around mt-n5 mb-10p mh-50vh"></div>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-5 col-md-8">
                    <div class="card shadow rounded border-0">
                        <div class="card-body">
                            <h4 class="card-title text-center"><?php echo label('forgot_password'); ?></h4>
                            <div class="ml-auto">
                                <span class="fw-bold"><?php flash('user_message'); ?></span>
                            </div>
                            <form action="<?php echo URLROOT; ?>/users/forgot_password" method="post"
                                  autocomplete="off" enctype="multipart/form-data">
                                
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="mb-3">
                                            <label class="form-label"><?php echo label('enter_your_email_address_below_to_reset_your_password'); ?>
                                                <span class="text-danger">*</span></label>
                                            <div class="form-icon position-relative">
                                                <i data-feather="mail" class="fea icon-sm icons"></i>
                                                <input type="email" class="form-control" name="email" required>
                                            </div>
                                        </div>
                                    </div><!--end col-->
                                    <div class="col-lg-12">
                                        <div class="d-grid">
                                            <button type="submit" class="btn btn-primary">
                                                <?php echo label('recover'); ?>
                                            </button>
                                        </div>
                                    </div><!--end col-->
                                    <div class="mx-auto">
                                        <p class="mb-0 mt-3"><small
                                                    class="text-dark me-2"><?php echo label('remembered_your_password'); ?></small>
                                            <a href="<?php echo URLROOT . '/users/login'; ?>"
                                               class="text-dark fw-bold"><?php echo label('login'); ?></a></p>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div><!--end col-->
            </div><!--end row-->
        </div> <!--end container-->
    </section>
<?php require APPROOT . '/views/packages/inc/footer.php'; ?>