<?php $exclude = TRUE; ?>
<?php require APPROOT . '/views/packages/inc/header.php'; ?>

    <section class="section section-bottom-0 pb-5 has-mask">
        <div class="ai-mask bg-pattern-dot bg-blend-around mt-n5 mb-10p mh-50vh"></div>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-5 col-md-8">
                    <div class="card shadow rounded border-0">
                        <div class="card-body">
                            <h4 class="card-title text-center"><?php echo label('reset_password'); ?></h4>
                            <div class="ml-auto">
                                <span class="fw-bold"><?php flash('user_message'); ?></span>
                            </div>
                            <form action="<?php echo URLROOT; ?>/users/reset_password" method="post"
                                  autocomplete="off" enctype="multipart/form-data">
                                
                                <div class="form-group mb-3">
                                    <label><?php echo label('new_password'); ?> <span
                                                class="symbol required"></span></label>
                                    <input type="password" id="password" name="new_password" class="form-control"
                                           required/>
                                </div>
                                <div class="form-group mb-3">
                                    <label><?php echo label('confirm_password'); ?> <span
                                                class="symbol required"></span></label>
                                    <input type="password" id="password" name="confirm_password"
                                           class="form-control" required/>
                                </div>
                                <input type="hidden" name="passkey" value="<?php echo $data['passkey']; ?>"/>
                                <input type="hidden" name="email" value="<?php echo $data['email']; ?>"/>
                                <button type="submit" class="btn btn-primary float-end">
                                    <?php echo label('reset_password'); ?>
                                </button>
                            </form>
                        </div>
                    </div>
                </div><!--end col-->
            </div><!--end row-->
        </div> <!--end container-->
    </section>
<?php require APPROOT . '/views/inc/footer.php'; ?>