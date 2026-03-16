<?php //$exclude = TRUE; ?>
<?php $page = 'dashboard'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<div class="row">
    <div class="col-md-3 col-xl-3 mb-1">
        <div class="card mb-3">
                    <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                                <div class="widget-content p-0">
                                    <div class="widget-content-outer">
                                        <div class="widget-content-wrapper">
                                            <div class="widget-content-left">
                                                <div class="widget-subheading"><?php echo label('subscriptions'); ?></div>
                                            </div>
                                            <div class="widget-content-right">
                                                <div class="widget-numbers text-success"><?php echo count(subscriptions()); ?></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="list-group-item">
                                <div class="widget-content p-0">
                                    <div class="widget-content-outer">
                                        <div class="widget-content-wrapper">
                                            <div class="widget-content-left">
                                                <div class="widget-subheading"><?php echo label('templates'); ?></div>
                                            </div>
                                            <div class="widget-content-right">
                                                <div class="widget-numbers text-primary"><?php echo count(openai_templates()); ?></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                <div class="col-md-6">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                                <div class="widget-content p-0">
                                    <div class="widget-content-outer">
                                        <div class="widget-content-wrapper">
                                            <div class="widget-content-left">
                                                <div class="widget-subheading"><?php echo label('packages'); ?></div>
                                            </div>
                                            <div class="widget-content-right">
                                                <div class="widget-numbers text-danger"><?php echo count(packages()); ?></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="list-group-item">
                                <div class="widget-content p-0">
                                    <div class="widget-content-outer">
                                        <div class="widget-content-wrapper">
                                            <div class="widget-content-left">
                                                <div class="widget-subheading"><?php echo label('users'); ?></div>
                                            </div>
                                            <div class="widget-content-right">
                                                <div class="widget-numbers text-warning"><?php echo count(users()); ?></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-12 col-xl-12 mb-3">
            <div class="card mb-12 widget-content bg-success">
                <div class="widget-content-wrapper text-white">
                    <div class="widget-content-left">
                        <div class="widget-heading"><?php echo label('total_income'); ?></div>
                        <div class="widget-subheading"><?php echo label('subscriptions'); ?></div>
                    </div>
                    <div class="widget-content-right">
                        <div class="widget-numbers text-white">
                            <span><?php echo currency_format(subscriptions_totals()->subscription_cost); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="col-md-9 col-xl-9 mb-1">
        <div class="row">
            <div class="col-md-4 col-xl-4 mb-1">
                <div class="card mb-1 widget-content border-success">
                    <div class="widget-content-wrapper text-dark">
                        <div class="widget-content-left">
                            <div class="widget-heading"><?php echo label('documents_created'); ?></div>
                            <div>
                                <div class="widget-subheading"><?php echo label('today'); ?></div>
                                <?php echo count(package_history('out', today_start(), today_end())); ?> <?php echo increase_or_decrease(count(package_history('out', today_start(), today_end())), count(package_history('out', yesterday_start(), yesterday_end()))); ?>
                                <span class="widget-subheading float-end">
                                (<?php echo label('yesterday'); ?>:<?php echo count(package_history('out', yesterday_start(), yesterday_end())); ?>)
                                </span>
                            </div>
                            <div>
                                <div class="widget-subheading"><?php echo label('this_week'); ?></div>
                                <?php echo count(package_history('out', week_start(), week_end())); ?> <?php echo increase_or_decrease(count(package_history('out', week_start(), week_end())), count(package_history('out', last_month_start(), last_week_end()))); ?>
                                <span class="widget-subheading float-end">
                                 (<?php echo label('last_week'); ?>:<?php echo count(package_history('out', last_week_start(), last_week_end())); ?>)</span>
                            </div>
                            <div>
                                <div class="widget-subheading"><?php echo label('this_month'); ?></div>
                                <?php echo count(package_history('out', month_start(), month_end())); ?> <?php echo increase_or_decrease(count(package_history('out', month_start(), month_end())), count(package_history('out', last_month_start(), last_month_end()))); ?>
                                <span class="widget-subheading float-end">(<?php echo label('last_month'); ?>:<?php echo count(package_history('out', last_month_start(), last_month_end())); ?>)</span>
                            </div>
                            <div>
                                <div class="widget-subheading"><?php echo label('this_year'); ?></div>
                                <?php echo count(package_history('out', year_start(), year_end())); ?>
                            </div>
                        </div>
                        <div class="widget-content-right">
                            <div class="widget-numbers text-success">
                                    <span>
                                    	<?php echo count(package_history('out')); ?>
                                    </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-xl-4">
                <div class="card mb-1 widget-content border-success">
                    <div class="widget-content-wrapper text-dark">
                        <div class="widget-content-left">
                            <div class="widget-heading"><?php echo label('words_generated'); ?></div>
                            <div>
                                <div class="widget-subheading"><?php echo label('today'); ?></div>
                                <?php echo package_history_words('out', today_start(), today_end()); ?> <?php echo increase_or_decrease(package_history_words('out', today_start(), today_end()), package_history_words('out', yesterday_start(), yesterday_end())); ?>
                                <span class="widget-subheading float-end">
                                (<?php echo label('yesterday'); ?>:<?php echo package_history_words('out', yesterday_start(), yesterday_end()); ?>)
                                </span>
                            </div>
                            <div>
                                <div class="widget-subheading"><?php echo label('this_week'); ?></div>
                                <?php echo package_history_words('out', week_start(), week_end()); ?> <?php echo increase_or_decrease(package_history_words('out', week_start(), week_end()), package_history_words('out', last_month_start(), last_week_end())); ?>
                                <span class="widget-subheading float-end">(<?php echo label('last_week'); ?>:<?php echo package_history_words('out', last_week_start(), last_week_end()); ?>)</span>
                            </div>
                            <div>
                                <div class="widget-subheading"><?php echo label('this_month'); ?></div>
                                <?php echo package_history_words('out', month_start(), month_end()); ?> <?php echo increase_or_decrease(package_history_words('out', month_start(), month_end()), package_history_words('out', last_month_start(), last_month_end())); ?>
                                <span class="widget-subheading float-end">(<?php echo label('last_month'); ?>:<?php echo package_history_words('out', last_month_start(), last_month_end()); ?>)</span>
                            </div>
                            <div>
                                <div class="widget-subheading"><?php echo label('this_year'); ?></div>
                                <?php echo package_history_words('out', year_start(), year_end()); ?>
                            </div>
                        </div>
                    </div>
                    <div class="widget-content-right">
                        <div class="widget-numbers text-success">
                                    <span>
                                    	<?php echo package_history_words('out'); ?>
                                    </span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-xl-4">
                <div class="card mb-1 widget-content border-success">
                    <div class="widget-content-wrapper text-dark">
                        <div class="widget-content-left">
                            <div class="widget-heading"><?php echo label('images_generated'); ?></div>
                            <div>
                                <div class="widget-subheading"><?php echo label('today'); ?></div>
                                <?php echo package_history_images('out', today_start(), today_end()); ?> <?php echo increase_or_decrease(package_history_images('out', today_start(), today_end()), package_history_images('out', yesterday_start(), yesterday_end())); ?>
                                <span class="widget-subheading float-end">
                                (<?php echo label('yesterday'); ?>:<?php echo package_history_images('out', yesterday_start(), yesterday_end()); ?>)
                                </span>
                            </div>
                            <div>
                                <div class="widget-subheading"><?php echo label('this_week'); ?></div>
                                <?php echo package_history_images('out', week_start(), week_end()); ?> <?php echo increase_or_decrease(package_history_images('out', week_start(), week_end()), package_history_images('out', last_month_start(), last_week_end())); ?>
                                <span class="widget-subheading float-end">(<?php echo label('last_week'); ?>:<?php echo package_history_images('out', last_week_start(), last_week_end()); ?>)</span>
                            </div>
                            <div>
                                <div class="widget-subheading"><?php echo label('this_month'); ?></div>
                                <?php echo package_history_images('out', month_start(), month_end()); ?> <?php echo increase_or_decrease(package_history_images('out', month_start(), month_end()), package_history_images('out', last_month_start(), last_month_end())); ?>
                                <span class="widget-subheading float-end">(<?php echo label('last_month'); ?>:<?php echo package_history_images('out', last_month_start(), last_month_end()); ?>)</span>
                            </div>
                            <div>
                                <div class="widget-subheading"><?php echo label('this_year'); ?></div>
                                <?php echo package_history_images('out', year_start(), year_end()); ?>
                            </div>
                        </div>
                    </div>
                    <div class="widget-content-right">
                        <div class="widget-numbers text-success">
                                    <span>
                                    	<?php echo package_history_images('out'); ?>
                                    </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-header"><?php echo label('monthly'); ?> <?php echo label('words_generation'); ?>
            </div>
            <canvas id="monthlyWordsChart"></canvas>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-header"><?php echo label('daily'); ?> <?php echo label('words_generation'); ?>
            </div>
            <canvas id="dailyWordsChart"></canvas>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-header"><?php echo label('monthly'); ?> <?php echo label('documents_creation'); ?>
            </div>
            <canvas id="monthlyDocumentsChart"></canvas>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-header"><?php echo label('daily'); ?> <?php echo label('documents_creation'); ?>
            </div>
            <canvas id="dailyDocumentsChart"></canvas>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-header"><?php echo label('monthly'); ?> <?php echo label('images_generation'); ?>
            </div>
            <canvas id="monthlyImagesChart"></canvas>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-header"><?php echo label('daily'); ?> <?php echo label('images_generation'); ?>
            </div>
            <canvas id="dailyImagesChart"></canvas>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-header"><?php echo label('monthly'); ?> <?php echo label('subscriptions'); ?>
            </div>
            <canvas id="monthlySubscriptionsChart"></canvas>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-header"><?php echo label('daily'); ?> <?php echo label('subscriptions'); ?>
            </div>
            <canvas id="dailySubscriptionsChart"></canvas>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-header"><?php echo label('monthly'); ?> <?php echo label('users'); ?>
            </div>
            <canvas id="monthlyUsersChart"></canvas>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-header"><?php echo label('daily'); ?> <?php echo label('users'); ?>
            </div>
            <canvas id="dailyUsersChart"></canvas>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-header"><?php echo label('latest_subscriptions'); ?>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                        <tr>
                            <th><?php echo label('subscription'); ?></th>
                            <th><?php echo label('added_by'); ?></th>
                            <th><?php echo label('package'); ?></th>
                            <th><?php echo label('amount'); ?></th>
                            <th><?php echo label('status'); ?></th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach (array_slice(subscriptions(), 0, 5) as $subscription) { ?>
                            <tr>
                                <td><?php echo n_link('subscriptions', 'show', $subscription->subscription_id, $subscription->subscription_name); ?></td>
                                <td><?php echo !empty(user($subscription->subscription_added_by)) ? user($subscription->subscription_added_by)->username : NULL; ?></td>
                                <td><?php echo package($subscription->package_id)->package_name; ?></td>
                                <td><?php echo bold_currency_format($subscription->subscription_cost); ?></td>
                                <td><?php echo status_label(subscription_statuses($subscription->subscription_status_id)->subscription_status_colour, label(subscription_statuses($subscription->subscription_status_id)->subscription_status)); ?></td>
                            </tr>
                        <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-header"><?php echo label('latest_registrations'); ?>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                        <tr>
                            <th><?php echo label('name'); ?></th>
                            <th><?php echo label('status'); ?></th>
                            <th><?php echo label('date_added'); ?></th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach (array_slice(users(), 0, 5) as $user) { ?>
                            <tr>
                                <td><?php echo $user->firstname . " " . $user->lastname; ?><br/>
                                    <a href="mailto:<?php echo $user->email; ?>"><?php echo $user->email; ?></a></td>
                                <td><?php echo status_label(user_status($user->user_status_id)->user_status_colour, label(user_status($user->user_status_id)->user_status)); ?></td>
                                <td><?php echo dateTimeFormat($user->date_added); ?></td>
                            </tr>
                        <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require APPROOT . '/views/inc/footer.php'; ?>
<?php for ($m = 1; $m <= 12; $m++) {
    $month[] = date('n', mktime(0, 0, 0, $m, 1, date('Y')));
    $month_name[] = date('F', mktime(0, 0, 0, $m, 1, date('Y')));
    $last_day = date("t", strtotime(date('Y') . "-" . $m . "-01"));
    
    $subscriptions[] = count(subscriptions_between_dates(date('Y') . '-' . $m . '-01 00:00', date('Y') . '-' . $m . '-' . $last_day . ' 23:59'));
    $users[] = count(users_between_dates(date('Y') . '-' . $m . '-01 00:00', date('Y') . '-' . $m . '-' . $last_day . ' 23:59'));
    $documents[] = count(package_history('out', date('Y') . '-' . $m . '-01 00:00', date('Y') . '-' . $m . '-' . $last_day . ' 23:59'));
    $words[] = package_history_words('out', date('Y') . '-' . $m . '-01 00:00', date('Y') . '-' . $m . '-' . $last_day . ' 23:59');
    $images[] = package_history_images('out', date('Y') . '-' . $m . '-01 00:00', date('Y') . '-' . $m . '-' . $last_day . ' 23:59');
}
?>
<?php
    $last_day = date("t", strtotime(date('Y') . "-" . date('m') . "-01"));
    for ($d = 1; $d <= $last_day; $d++) {
        $day[] = $d;
        
        $daily_subscriptions[] = count(subscriptions_between_dates(date('Y') . '-' . date('m') . '-' . $d . ' 00:00', date('Y') . '-' . date('m') . '-' . $d . ' 23:59'));
        $daily_users[] = count(users_between_dates(date('Y') . '-' . date('m') . '-' . $d . ' 00:00', date('Y') . '-' . date('m') . '-' . $d . ' 23:59'));
        $daily_documents[] = count(package_history('out', date('Y') . '-' . date('m') . '-' . $d . ' 00:00', date('Y') . '-' . date('m') . '-' . $d . ' 23:59'));
        $daily_words[] = package_history_words('out', date('Y') . '-' . date('m') . '-' . $d . ' 00:00', date('Y') . '-' . date('m') . '-' . $d . ' 23:59');
        $daily_images[] = package_history_images('out', date('Y') . '-' . date('m') . '-' . $d . ' 00:00', date('Y') . '-' . date('m') . '-' . $d . ' 23:59');
    }
?>
<script>
    var SUBSCRIPTIONS = <?php echo json_encode($subscriptions); ?>;
    var DAILYSUBSCRIPTIONS = <?php echo json_encode($daily_subscriptions); ?>;
    var USERS = <?php echo json_encode($users); ?>;
    var DAILYUSERS = <?php echo json_encode($daily_users); ?>;
    var DOCUMENTS = <?php echo json_encode($documents); ?>;
    var DAILYDOCUMENTS = <?php echo json_encode($daily_documents); ?>;
    var WORDS = <?php echo json_encode($words); ?>;
    var DAILYWORDS = <?php echo json_encode($daily_words); ?>;
    var IMAGES = <?php echo json_encode($images); ?>;
    var DAILYIMAGES = <?php echo json_encode($daily_images); ?>;

    var DAY = <?php echo json_encode($day); ?>;

    jQuery(document).ready(function () {
        monthlySubscriptionsChart.init();
        dailySubscriptionsChart.init();
        monthlyUsersChart.init();
        dailyUsersChart.init();
        monthlyDocumentsChart.init();
        dailyDocumentsChart.init();
        monthlyWordsChart.init();
        dailyWordsChart.init();
        monthlyImagesChart.init();
        dailyImagesChart.init();
    });
</script>
<script>
    $(document).ready(function () {
        var delay = 2000;
        $('.remove_from_favourite').click(function (e) {
            e.preventDefault();
            var _this = $(this) //click button
            var existingHTML = _this.html() //store exiting button HTML

            var favourite_id = $('#favourite_id').val();
            $.ajax
            ({
                type: "POST",
                url: "<?php echo URLROOT; ?>/favourites/remove",
                data:
                    "favourite_id=" + favourite_id,
                beforeSend: function () {
                    $('.remove_from_favourite' + favourite_id).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>');

                },
                success: function (data) {
                    var result = jQuery.parseJSON(data);
                    setTimeout(function () {
                        if (result.status == "success") {
                            location.reload();
                        } else {
                            $('.completion_result').html('<div class="alert alert-danger" id="msg-flash">' + result.message + '</div>');
                        }
                        $(_this).html(existingHTML).prop('disabled', false);
                    }, delay);
                }
            });
        });
    });
</script>
