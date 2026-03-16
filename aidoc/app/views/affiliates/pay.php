<?php $page = 'pay_requested_payout'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php require 'affiliate_nav.php'; ?>
<?php echo card_div(); ?>
    <div class="card mb-3">
        <div class="card-body">
        <?php echo bold_currency_format($data['payout']->payout_amount); ?> <?php echo label('requested_by'); ?> <?php echo user($data['payout']->user_id)->username; ?></div>
    </div>
    <form action="<?php echo URLROOT; ?>/affiliates/pay/<?php echo $data['payout']->payout_id; ?>"
          method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label><?php echo label('payout_amount'); ?></label>
                <input type="text" id="payout_amount" name="payout_amount" class="form-control" required/>
            </div>
            <div class="mb-3">
                <label><?php echo label('payout_transaction_id'); ?></label>
                <input type="text" id="payout_transaction_id" name="payout_transaction_id" class="form-control"
                       required/>
            </div>
            <div class="mb-3">
                <label class="form-label"><?php echo label('payout_note'); ?></label>
                <textarea class="ckeditor form-control" id="editor2" name="payout_note"></textarea>
            </div>
            <div class="mb-3">
                <button class="btn btn-primary btn-wide float-end" type="submit">
                    <?php echo label('save_payout'); ?>
                </button>
            </div>
    </form>
<?php require APPROOT . '/views/inc/footer.php'; ?>