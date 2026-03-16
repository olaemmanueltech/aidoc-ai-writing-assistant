<?php $page = 'html_decoding_settings'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
    <div class="col-md-12">
        <div class="row">
            <div class="col-md-6">
                <div class="main-card mb-3 card">
                    <form action="<?php echo URLROOT; ?>/settings/html_decoding" method="post" autocomplete="off"
                          enctype="multipart/form-data">
                        
                        <div class="card-body">
                            <div class="row">
                                <div class="form-group mb-3">
                                    <label for="input-small form-control"><?php echo label('enable_htmlentities_decode'); ?>
                                        ?</label>
                                    <div class="form-group mb-3">
                                        <div class="radio mybizcms-radio radio-lg radio-primary radio-inline">
                                            <input id="radio7" class="htmlentities_decode_enabled"
                                                   name="htmlentities_decode_enabled"
                                                   value="1" <?php if (getOption('htmlentities_decode_enabled') == '1') {
                                                echo 'checked';
                                            } ?> type="radio">
                                            <label for="radio7"><?php echo label('yes'); ?></label>
                                        </div>
                                        <div class="radio mybizcms-radio radio-lg radio-primary radio-inline">
                                            <input id="radio8" class="htmlentities_decode_enabled"
                                                   name="htmlentities_decode_enabled"
                                                   value="0" <?php if (getOption('htmlentities_decode_enabled') == '0') {
                                                echo 'checked';
                                            } ?> type="radio">
                                            <label for="radio8"><?php echo label('no'); ?></label>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group mb-3">
                                    <button class="btn btn-primary btn-wide float-end" type="submit">
                                        <?php echo label('update_html_encoding_settings'); ?>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-md-6">
                <div class="main-card mb-3 card">
                    <div class="card-body">
                        <p><?php echo label('this_applies_on_data_inserted_through_ckeditor_or_textarea'); ?></p>
                        <textarea class="ckeditor form-control" id="editor2" name="invoice_thank_you_note"></textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="row">
            <div class="col-md-6">
                <div class="main-card mb-3 card">
                    <div class="card-body">
                        <h4><?php echo label('when_htmlentities_decode_enabled_is_disabled'); ?></h4>
                        <?php echo htmlentities('
				<p>This is a sentence</p> <p><strong>This is a sentence</strong></p> <p><em>This is a sentence</em></p> <p><s>This is a sentence</s></p> <p>&lt;?php echo &#39;This is a sentence&#39;; ?&gt;</p> 
				'); ?>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="main-card mb-3 card">
                    <div class="card-body">
                        <h4><?php echo label('when_htmlentities_decode_enabled_is_enabled'); ?></h4>
                        <?php echo '
				<p>This is a sentence</p> <p><strong>This is a sentence</strong></p> <p><em>This is a sentence</em></p> <p><s>This is a sentence</s></p> <p>&lt;?php echo &#39;This is a sentence&#39;; ?&gt;</p> 
				'; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php require APPROOT . '/views/inc/footer.php'; ?>