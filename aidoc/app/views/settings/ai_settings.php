<?php $page = 'openai_settings'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
    <div class="col-md-12">
        <div class="card mb-3">
            <form action="<?php echo URLROOT; ?>/settings/ai_settings" method="post" autocomplete="off"
                  enctype="multipart/form-data">
                <div class="card-body">
                            <div class="form-group mb-3">
                                <label class="control-label"><?php echo label('openai_api_key'); ?> <span
                                            class="symbol required"></span></label>
                                <input type="text" name="openai_api_key"
                                       value="<?php echo getOption('openai_api_key'); ?>"
                                       class="form-control"
                                       required>
                            </div>
                            <div class="form-group mb-3">
                                <label class="control-label"><?php echo label('gemini_api_key'); ?> <span
                                            class="symbol required"></span></label>
                                <input type="text" name="gemini_api_key"
                                       value="<?php echo getOption('gemini_api_key'); ?>"
                                       class="form-control"
                                       required>
                            </div>
                            <div class="form-group mb-3">
                                <label class="control-label"><?php echo label('deepseek_api_key'); ?> <span
                                            class="symbol required"></span></label>
                                <input type="text" name="deepseek_api_key"
                                       value="<?php echo getOption('deepseek_api_key'); ?>"
                                       class="form-control"
                                       required>
                            </div>
                            <div class="form-group mb-3">
                                <label class="control-label"><?php echo label('xai_api_key'); ?> <span
                                            class="symbol required"></span></label>
                                <input type="text" name="xai_api_key"
                                       value="<?php echo getOption('xai_api_key'); ?>"
                                       class="form-control"
                                       required>
                            </div>
                            <div class="form-group mb-3">
                            <div class="row">
                            <div class="col">
                                <label class="control-label"><?php echo label('anthropic_api_key'); ?> <span
                                            class="symbol required"></span></label>
                                <input type="text" name="anthropic_api_key"
                                       value="<?php echo getOption('anthropic_api_key'); ?>"
                                       class="form-control"
                                       required>
                            </div>
                            <div class="col">
                                <label class="control-label"><?php echo label('anthropic_version'); ?> <span
                                            class="symbol required"></span></label>
                                <input type="text" name="anthropic_version"
                                       value="<?php echo getOption('anthropic_version'); ?>"
                                       class="form-control"
                                       required>
                            </div>
                            </div>
                            </div>
                            <div class="form-group mb-3">
                                <label class="control-label"><?php echo label('stable_diffusion_api_key'); ?> <span
                                            class="symbol required"></span></label>
                                <input type="text" name="stable_diffusion_api_key"
                                       value="<?php echo getOption('stable_diffusion_api_key'); ?>"
                                       class="form-control"
                                       required>
                            </div>
                            <div class="form-group mb-3">
                                <button class="btn btn-primary btn-wide float-end" type="submit">
                                    <?php echo label('update_ai_settings'); ?>
                                </button>
                            </div>
                        </div>
            </form>
        </div>
    </div>
<?php require APPROOT . '/views/inc/footer.php'; ?>