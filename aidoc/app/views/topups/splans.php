<?php $page = 'topup_plans'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
<?php if (!empty($data['topup_plans'])) { ?>
    <?php $rows = start_paging($data['topup_plans']); ?>
    <div class="row">
        <div class="col-md-12">
            <table class="table table-striped table-hover ">
                <thead>
                <tr>
                    <th><?php echo label('plan'); ?></th>
                    <th><?php echo label('cost'); ?></th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($rows as $topup) { ?>
                    <tr>
                        <td><?php echo n_link('topups', 'show', $topup->topup_plan_id, $topup->topup_plan_quantity . ' ' . label($topup->topup_plan_type)); ?></td>
                        <td><?php echo bold_currency_format($topup->topup_plan_cost); ?></td>
                        <td align="right">
                            <?php if ($topup->topup_plan_featured == 1) {
                                echo fa_link('topups', 'make_topup_not_featured', $topup->topup_plan_id, 'check-circle');
                            } else {
                                echo fa_link('topups', 'make_topup_featured', $topup->topup_plan_id, 'circle');
                            }
                            ?>
                            <?php echo fa_link('topups', 'edit', $topup->topup_plan_id, 'pencil'); ?>
                            <?php echo fa_link('topups', 'delete', $topup->topup_plan_id, 'times'); ?>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php echo close_paging($data['topup_plans']); ?>
<?php } else {
    echo no_records(strtolower(page_title()));
} ?>
<?php require APPROOT . '/views/inc/footer.php'; ?>
