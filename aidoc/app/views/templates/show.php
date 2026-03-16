<?php $page = 'details_of_product_openai_template'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php require_once 'openai_template_navigation.php'; ?>
<div class="col-md-6">
    <div class="main-card mb-3 card">
        <div class="card-header"><?php echo label('overview'); ?></div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <tr>
                        <th><?php echo label('openai_template'); ?></th>
                        <td><?php echo $data['openai_template']->openai_template_icon; ?> <?php echo $data['openai_template']->openai_template_title; ?></td>
                    </tr>
                    <tr>
                        <th><?php echo label('description'); ?></th>
                        <td><?php echo html_decode($data['openai_template']->openai_template_description); ?></td>
                    </tr>
                    <tr>
                        <th><?php echo label('added_by'); ?></th>
                        <td><?php echo user($data['openai_template']->openai_template_added_by)->username; ?></td>
                    </tr>
                    <tr>
                        <th><?php echo label('date_added'); ?></th>
                        <td><?php echo dateTimeFormat($data['openai_template']->openai_template_date_added); ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="main-card mb-3 card">
        <div class="card-header"> <?php echo label('description'); ?></div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <tr>
                        <th><?php echo label('label'); ?></th>
                        <th><?php echo label('input_type'); ?></th>
                        <th><?php echo label('placeholder'); ?></th>
                    </tr>
                    <?php foreach (openai_template_fields($data['openai_template']->openai_template_id) as $field) { ?>
                        <tr>
                            <td><?php echo $field->openai_template_field_label; ?></td>
                            <td><?php echo $field->openai_template_field_type; ?></td>
                            <td><?php echo $field->openai_template_field_placeholder; ?></td>
                        </tr>
                    <?php } ?>
                </table>
            </div>
        </div>
    </div>
</div>
<div class="col-md-6">
    <div class="card mb-3">
        <div class="card-header"><?php echo label('monthly'); ?><?php echo label('usage'); ?>
        </div>
        <canvas id="monthlyUsageChart"></canvas>
    </div>
</div>
<div class="col-md-6">
    <div class="card mb-3">
        <div class="card-header"><?php echo label('daily'); ?><?php echo label('usage'); ?>
        </div>
        <canvas id="dailyUsageChart"></canvas>
    </div>
</div>
<?php require APPROOT . '/views/inc/footer.php'; ?>
<?php for ($m = 1; $m <= 12; $m++) {
    $month[] = date('n', mktime(0, 0, 0, $m, 1, date('Y')));
    $month_name[] = date('F', mktime(0, 0, 0, $m, 1, date('Y')));
    $last_day = date("t", strtotime(date('Y') . "-" . $m . "-01"));
    
    $words[] = package_history_template($data['openai_template']->openai_template_id, date('Y') . '-' . $m . '-01 00:00', date('Y') . '-' . $m . '-' . $last_day . ' 23:59');
}
?>
<?php
    $last_day = date("t", strtotime(date('Y') . "-" . date('m') . "-01"));
    for ($d = 1; $d <= $last_day; $d++) {
        $day[] = $d;
        
        $daily_words[] = package_history_template($data['openai_template']->openai_template_id, date('Y') . '-' . date('m') . '-' . $d . ' 00:00', date('Y') . '-' . date('m') . '-' . $d . ' 23:59');
    }
?>
<script>
    var USAGE = <?php echo json_encode($words); ?>;
    var DAILYUSAGE = <?php echo json_encode($daily_words); ?>;

    var DAY = <?php echo json_encode($day); ?>;

    jQuery(document).ready(function () {
        monthlyUsageChart.init();
        dailyUsageChart.init();
    });
</script>