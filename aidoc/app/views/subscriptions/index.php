<?php $page = 'subscriptions'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
<?php if (!empty($data['subscriptions'])) { ?>
    <?php $rows = start_paging($data['subscriptions']); ?>
    <div class="col-md-12">
        <div class="card">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                    <tr>
                        <th><?php echo label('subscription'); ?></th>
                        <th><?php echo label('added_by'); ?></th>
                        <th><?php echo label('package'); ?></th>
                        <th><?php echo label('from_date'); ?></th>
                        <th><?php echo label('to_date'); ?></th>
                        <th><?php echo label('amount'); ?></th>
                        <th><?php echo label('status'); ?></th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($rows as $subscriptions) { ?>
                        <tr>
                            <td><?php echo n_link('subscriptions', 'show', $subscriptions->subscription_id, $subscriptions->subscription_name); ?></td>
                            <td><?php echo user($subscriptions->subscription_added_by)->username; ?></td>
                            <td><?php echo package($subscriptions->package_id)->package_name; ?></td>
                            <td><?php echo dateTimeFormat($subscriptions->subscription_start_date); ?></td>
                            <td><?php echo subscription_end_date($subscriptions->subscription_id); ?></td>
                            <td><?php echo bold_currency_format($subscriptions->subscription_cost); ?></td>
                            <td><?php echo status_label(subscription_statuses($subscriptions->subscription_status_id)->subscription_status_colour, label(subscription_statuses($subscriptions->subscription_status_id)->subscription_status)); ?></td>
                            <td class="text-end">
                                <?php
                                    if (!in_array($subscriptions->subscription_status_id, array('2', '3')) && isSuperAdmin()) {
                                        echo fa_link('subscriptions', 'approve', $subscriptions->subscription_id, 'check');
                                    }
                                    if (!in_array($subscriptions->subscription_status_id, array('3')) && $subscriptions->subscription_end_date>now()) {
                                        echo fa_link('subscriptions', 'cancel', $subscriptions->subscription_id, 'times');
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
    <?php echo close_paging($data['subscriptions']); ?>
<?php } else {
    echo no_records($page);
} ?>
<?php require APPROOT . '/views/inc/footer.php'; ?>