<?php $exclude = TRUE; ?>
<?php require APPROOT . '/views/packages/inc/header.php'; ?>

    <section class="section section-bottom-0 pb-5 has-mask">
        <div class="nk-mask bg-pattern-dot bg-blend-around mt-n5 mb-10p mh-50vh"></div>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-5 col-md-8">
                    <div class="card login-page bg-white shadow rounded border-0">
                        <div class="card-body">
                            <h4 class="card-title text-center"><?php echo label('otp_verification'); ?></h4>
                            <div class="ml-auto">
                                <span class="fw-bold"><?php flash('user_message'); ?></span>
                            </div>
                            <form action="<?php echo URLROOT; ?>/users/login_otp" method="post" autocomplete="off"
		                          enctype="multipart/form-data">
		                        <?php echo label('enter_the_code_we_just_send_on_your_email_address'); ?>
		                        <div class="mb-3">
		                            <input type="hidden" class="form-control" id="user_id" name="user_id"
		                                   value="<?php echo $data['user_id']; ?>">
		                            <input type="text" class="form-control" id="user_otp" name="user_otp" maxlength="4">
		                        </div>
                                    <div class="col-lg-12 mb-3">
                                        <div class="d-grid">
                                            <button type="submit" name="login" class="btn btn-primary">
                                                <?php echo label('login'); ?>
                                            </button>
                                        </div>
                                    </div><!--end col-->
		                    </form>
                            <hr>
		                    <form action="<?php echo URLROOT; ?>/users/resend_otp" method="post" autocomplete="off"
		                          enctype="multipart/form-data">
		                        <p class="text-center"><?php echo label('didnt_receive_the_code'); ?>?<br/>
		                            <input type="hidden" class="form-control" id="user_id" name="user_id"
		                                   value="<?php echo $data['user_id']; ?>">
		                            <button type="submit" name="submit" class="btn btn-outline-primary">
		                                <?php echo label('resend'); ?>
		                            </button>
		                        </p>
		                    </form>
                        </div>
                    </div><!---->
                </div><!--end col-->
            </div><!--end row-->
        </div> <!--end container-->
    </section>
<?php require APPROOT . '/views/packages/inc/footer.php'; ?>