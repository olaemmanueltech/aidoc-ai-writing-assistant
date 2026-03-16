<?php $page = 'details_of_topup_plan'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php require 'topup_plan_nav.php'; ?>
    <div class="row">
        <div class="col-md-12">
            <div class="card mb-3">
                <div class="card-header"><?php echo label('overview'); ?></div>
                <div class="card-body">
                    <table class="table table-striped table-hover">
                        <tr>
                            <th><?php echo label($data['topup_plan']->topup_plan_type); ?></th>
                            <td><?php echo $data['topup_plan']->topup_plan_quantity; ?></td>
                        </tr>
                        <tr>
                            <th><?php echo label('cost'); ?></th>
                            <td><?php echo bold_currency_format($data['topup_plan']->topup_plan_cost); ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
<?php require APPROOT . '/views/inc/footer.php'; ?>