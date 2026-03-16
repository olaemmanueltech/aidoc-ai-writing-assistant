<?php $page = 'payout_modes'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
<?php if (!empty($data['payout_modes'])) { ?>
    <?php $rows = start_paging($data['payout_modes']); ?>
<div class="row">
    <div class="col-md-12">
        <table class="table table-striped table-hover ">
                    <thead>
                    <tr>
                        <th><?php echo label('payout_mode'); ?></th>
                        <th><?php echo label('payout_mode_minimum'); ?></th>
                        <th><?php echo label('is_active'); ?></th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($rows as $payout_mode) { ?>
                        <tr>
                            <td><?php echo $payout_mode->payout_mode_name; ?></td>
                            <td><?php echo bold_currency_format($payout_mode->payout_mode_minimum); ?></td>
                            <td><?php echo yes_no_label($payout_mode->payout_mode_status); ?></td>
                            <td class="text-end">
                                <?php
                                    if ($payout_mode->payout_mode_status == 0) {
                                        echo fa_link('affiliates', 'activate_payout_mode', $payout_mode->payout_mode_id, 'arrow-up');
                                    } else {
                                        echo fa_link('affiliates', 'deactivate_payout_mode', $payout_mode->payout_mode_id, 'arrow-down');
                                    }
                                    echo fa_link('affiliates', 'edit_payout_mode', $payout_mode->payout_mode_id, 'pencil');
                                    echo fa_link('affiliates', 'delete_payout_mode', $payout_mode->payout_mode_id, 'close');
                                ?>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php echo close_paging($data['payout_modes']); ?>
<?php } else {
    echo no_records($page);
} ?>
<?php require APPROOT . '/views/inc/footer.php'; ?>