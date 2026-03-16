<?php $page = 'add_payout_mode'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
<div class="row">
    <div class="col-md-12">
            <form action="<?php echo URLROOT; ?>/affiliates/add_payout_mode" method="post" autocomplete="off"
                  enctype="multipart/form-data">
                            <div class="mb-3">
                                <label><?php echo label('payout_mode_name'); ?></label>
                                <input type="text" id="payout_mode_name" name="payout_mode_name"
                                       value="<?php echo !empty($data['payout_mode_name']) ? $data['payout_mode_name'] : ''; ?>"
                                       class="form-control" required/>
                            </div>
                            <div class="mb-3">
                                <label><?php echo label('payout_mode_minimum'); ?></label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span
                                                class="input-group-text"><?php echo useCurrency(); ?></span></div>
                                    <input type="text" id="payout_mode_minimum" name="payout_mode_minimum"
                                           value="<?php echo !empty($data['payout_mode_minimum']) ? $data['payout_mode_minimum'] : ''; ?>"
                                           class="form-control" required/>
                                </div>
                            </div>
                            <div class="mb-3">
                                <button class="btn btn-primary btn-wide float-end" type="submit">
                                    <?php echo label('add_payout_mode'); ?>
                                </button>
                            </div>
            </form>
        </div>
    </div>
<?php require APPROOT . '/views/inc/footer.php'; ?>