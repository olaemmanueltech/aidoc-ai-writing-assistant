<?php $page = 'top_ups'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
<?php if (!empty($data['topups'])) { ?>
    <?php $rows = start_paging($data['topups']); ?>
    <div class="col-md-12">
        <div class="card mb-3">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                    <tr>
                        <th><?php echo label('topup'); ?></th>
                        <th><?php echo label('added_by'); ?></th>
                        <th><?php echo label('plan'); ?></th>
                        <th><?php echo label('amount'); ?></th>
                        <th><?php echo label('status'); ?></th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($rows as $topups) { ?>
                        <tr>
                            <td><?php echo $topups->topup_name; ?></td>
                            <td><?php echo user($topups->topup_added_by)->username; ?></td>
                            <td><?php echo topup_plan($topups->topup_plan_id)->topup_plan_quantity ?? NULL; ?> <?php echo !empty($topups->topup_plan_id) ? label(topup_plan($topups->topup_plan_id)->topup_plan_type) : NULL; ?></td>
                            <td><?php echo bold_currency_format($topups->topup_cost); ?></td>
                            <td><?php echo status_label(subscription_statuses($topups->topup_status_id)->subscription_status_colour, label(subscription_statuses($topups->topup_status_id)->subscription_status)); ?></td>
                            <td class="text-end">
                                <?php
                                    if (!in_array($topups->topup_status_id, array('2', '3')) && isSuperAdmin()) {
                                        echo fa_link('topups', 'approve', $topups->topup_id, 'check');
                                        echo fa_link('topups', 'cancel', $topups->topup_id, 'times');
                                    }
                                ?>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php echo close_paging($data['topups']); ?>
<?php } else {
    echo no_records($page);
} ?>
<?php require APPROOT . '/views/inc/footer.php'; ?>