<?php //$exclude = TRUE; ?>
<?php $page = 'dashboard'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<div class="row">
    <div class="col-md-6 col-xl-6 mb-1">
        <div class="main-card mb-3 card">
            <div class="no-gutters row">
                <div class="col-md-6">
                    <div class="card-body">
    <span class="badge rounded-pill bg-light w-100">
    	<span class="h6 fw-bold text-primary mr-1 user_remaining_words"><?php echo (int)user(user_id())->user_remaining_words; ?></span>
	    <span class="h6 fw-bold text-dark"><?php echo label('words_left'); ?></span><br/> 
    	<span class="h6 fw-bold text-primary mr-1"><?php echo (int)user(user_id())->user_remaining_images; ?></span>
	    <span class="h6 fw-bold text-dark"><?php echo label('images_left'); ?></span>
	</span>
                        <a class="btn btn-dark badge rounded-pill mt-1 pl-6 pr-6 w-100 mb-3"
                           href="<?php echo URLROOT; ?>/topups/plans">
                            <span class="h5 text-white mr-1"><?php echo label('top_up'); ?></span></a>

                        <span class="text-danger"><?php echo !empty(has_valid_subscription(user_id())) ? label('expires') . ': ' . dateTimeFormat(has_valid_subscription(user_id())->subscription_end_date) : label('no_active_subscription'); ?></span>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card-body">
                        <?php if (has_valid_subscription(user_id())){
                            $subscription = has_valid_subscription(user_id());
                        
                        ?>

                        <span class="text-center h5 w-100">
    	<?php echo package($subscription->package_id)->package_name; ?>
	</span>
                        <ul class="list list-unstyled gy-3 pt-4 ps-2">
                            <li><em class="fa-solid fa-check text-success me-2 lh-base"></em>
                                <span><?php echo openai_model_by_id(package($subscription->package_id)->openai_model)->openai_model_type; ?> (<?php echo package($subscription->package_id)->openai_model; ?>)</span>
                            </li>
                            <li><em class="fa-solid fa-check text-success me-2 lh-base"></em>
                                <span><?php echo number_format(package($subscription->package_id)->package_words); ?> <?php echo label('words_limit'); ?></span>
                            </li>
                            <li><em class="fa-solid fa-check text-success me-2 lh-base"></em>
                                <span><?php echo count(package_templates(package($subscription->package_id)->package_id)); ?> <?php echo label('templates'); ?></span>
                            </li>
                            <li><em class="fa-solid fa-check text-success me-2 lh-base"></em>
                                <span><?php echo count(package_languages(package($subscription->package_id)->package_id)); ?> <?php echo label('languages'); ?></span>
                            </li>
                            <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="col-md-6 col-xl-6 mb-1">
        <div class="row">
            <div class="col-md-6 col-xl-6 mb-1">
                <div class="card mb-1 widget-content border-success">
                    <div class="widget-content-wrapper text-success">
                        <div class="widget-content-left">
                            <div class="widget-heading"><?php echo label('documents_created'); ?></div>
                            <div class="widget-subheading"><?php echo label('today'); ?></div>
                            <div class="">
                                <?php echo count(package_history('out', today_start(), today_end(), user_id())); ?>
                            </div>
                        </div>
                        <div class="widget-content-right">
                            <div class="widget-numbers text-success">
                                    <span>
                                    	<?php echo count(package_history('out', '2000-' . date('m-d'), now(), user_id())); ?>
                                    </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-6">
                <div class="card mb-1 widget-content border-success">
                    <div class="widget-content-wrapper text-success">
                        <div class="widget-content-left">
                            <div class="widget-heading"><?php echo label('words_generated'); ?></div>
                            <div class="widget-subheading"><?php echo label('today'); ?></div>
                            <div class="">
                                <?php echo package_history_words('out', today_start(), today_end(), user_id()); ?>
                            </div>
                        </div>
                        <div class="widget-content-right">
                            <div class="widget-numbers text-success">
                                    <span>
                                    	<?php echo package_history_words('out', '2000-' . date('m-d'), now(), user_id()); ?>
                                    </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-6 mb-3">
                <div class="card mb-12 widget-content border-success">
                    <div class="widget-content-wrapper text-success">
                        <div class="widget-content-left">
                            <div class="widget-heading"><?php echo label('templates_used'); ?></div>
                            <div class="widget-subheading"><?php echo label('all'); ?></div>
                        </div>
                        <div class="widget-content-right">
                            <div class="widget-numbers text-success">
                                <span><?php echo count(package_history(user_id(), 'out')); ?></span> /
                                <span><?php echo count(openai_templates()); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-6 mb-3">
                <div class="card mb-12 widget-content border-success">
                    <div class="widget-content-wrapper text-success">
                        <div class="widget-content-left">
                            <div class="widget-heading"><?php echo label('templates'); ?></div>
                            <div class="widget-subheading"><?php echo label('all'); ?></div>
                        </div>
                        <div class="widget-content-right">
                            <div class="widget-numbers text-success">
                                <span><?php echo count(openai_templates()); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="main-card mb-3 card">
            <div class="card-header"><?php echo label('favourite_templates'); ?>
            </div>
            <div class="card-body">
                <div class="row">
                    <?php if (!empty(favourites(user_id()))) { ?>
                        <?php foreach (favourites(user_id()) as $favourite) {
                            $attributes = template_attributes($favourite->openai_template_id, user_id());
                            ?>
                            <div class="col-md-4">
                                <div class="card border-<?php echo $attributes->border; ?> mb-3">
                                    <div class="card-body">
                                        <div class="card-text">
                                            <a href="<?php echo URLROOT; ?>/documents/generate/<?php echo openai_template($favourite->openai_template_id)->openai_template_slug; ?>"
                                               class="text-reset">
                                                <span class="fs-5 fw-bold pt-1"><?php echo openai_template($favourite->openai_template_id)->openai_template_icon; ?></span>
                                                <span class="fs-5 fw-bold"><?php echo openai_template($favourite->openai_template_id)->openai_template_title; ?></span>
                                            </a>
                                            <span class="float-end pt-1">
                    		<form id="favourite_id<?php echo $favourite->favourite_id; ?>"
                                  action="<?php echo URLROOT; ?>/favourites/<?php echo $attributes->action; ?>/<?php echo $favourite->favourite_id; ?>"
                                  method="post" autocomplete="off" enctype="multipart/form-data">
                    		
                    		<i class="<?php echo $attributes->action_icon; ?>" data-bs-toggle="tooltip"
                               data-bs-placement="bottom" title="<?php echo $attributes->action_title; ?>"
                               onclick="document.getElementById('favourite_id<?php echo $favourite->favourite_id; ?>').submit();"></i>
                    		</form>
                    		</span>
                                        </div>
                                        <a href="<?php echo URLROOT; ?>/documents/generate/<?php echo openai_template($favourite->openai_template_id)->openai_template_slug; ?>"
                                           class="text-reset">
                                            <div class="card-text"><?php echo openai_template($favourite->openai_template_id)->openai_template_description; ?></div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    <?php } else {
                        echo no_records('favourites');
                    } ?>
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
</div>
<?php require APPROOT . '/views/inc/footer.php'; ?>
<?php for ($m = 1; $m <= 12; $m++) {
    $month[] = date('n', mktime(0, 0, 0, $m, 1, date('Y')));
    $month_name[] = date('F', mktime(0, 0, 0, $m, 1, date('Y')));
    $last_day = date("t", strtotime(date('Y') . "-" . $m . "-01"));
    
    $documents[] = count(package_history('out', date('Y') . '-' . $m . '-01 00:00', date('Y') . '-' . $m . '-' . $last_day . ' 23:59', user_id()));
    $words[] = package_history_words('out', date('Y') . '-' . $m . '-01 00:00', date('Y') . '-' . $m . '-' . $last_day . ' 23:59', user_id());
    $images[] = package_history_images('out', date('Y') . '-' . $m . '-01 00:00', date('Y') . '-' . $m . '-' . $last_day . ' 23:59', user_id());
}
?>
<?php
    $last_day = date("t", strtotime(date('Y') . "-" . date('m') . "-01"));
    for ($d = 1; $d <= $last_day; $d++) {
        $day[] = $d;
        
        $daily_documents[] = count(package_history('out', date('Y') . '-' . date('m') . '-' . $d . ' 00:00', date('Y') . '-' . date('m') . '-' . $d . ' 23:59', user_id()));
        $daily_words[] = package_history_words('out', date('Y') . '-' . date('m') . '-' . $d . ' 00:00', date('Y') . '-' . date('m') . '-' . $d . ' 23:59', user_id());
        $daily_images[] = package_history_images('out', date('Y') . '-' . date('m') . '-' . $d . ' 00:00', date('Y') . '-' . date('m') . '-' . $d . ' 23:59', user_id());
    }
?>
<script>
    var DOCUMENTS = <?php echo json_encode($documents); ?>;
    var DAILYDOCUMENTS = <?php echo json_encode($daily_documents); ?>;
    var WORDS = <?php echo json_encode($words); ?>;
    var DAILYWORDS = <?php echo json_encode($daily_words); ?>;
    var IMAGES = <?php echo json_encode($images); ?>;
    var DAILYIMAGES = <?php echo json_encode($daily_images); ?>;

    var DAY = <?php echo json_encode($day); ?>;

    jQuery(document).ready(function () {
        monthlyDocumentsChart.init();
        dailyDocumentsChart.init();
        monthlyWordsChart.init();
        dailyWordsChart.init();
        monthlyImagesChart.init();
        dailyImagesChart.init();
    });
</script>
