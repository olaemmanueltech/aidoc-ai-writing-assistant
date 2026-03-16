<?php $page = 'topup_plans'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
<?php if (!empty($data['topup_plans'])) { ?>
    <?php $rows = start_paging($data['topup_plans']); ?>
    <div class="row justify-content-center">
        <?php foreach ($rows as $plan) { ?>
            <div class="col-lg-4 col-md-6">
                <div class="pricing <?php if ($plan->topup_plan_featured) {
                    echo 'pricing-featured bg-primary';
                } ?>">
                    <div class="pricing-body p-5">
                        <div class="text-center"><h5
                                    class="mb-3"><?php echo number_format($plan->topup_plan_quantity) . ' ' . label($plan->topup_plan_type); ?></h5>
                            <h3 class="h2 mb-4"><?php echo useCurrency(); ?><?php echo $plan->topup_plan_cost; ?></h3>

                            <form action="<?php echo URLROOT; ?>/topups/choose/<?php echo $plan->topup_plan_id; ?>"
                                  method="post" autocomplete="off" enctype="multipart/form-data">
                                <div class="form-group mb-3">
                                    <button class="btn btn-primary btn-soft btn-block btn-buy" type="submit">
                                        <input type="hidden" value="<?php echo $plan->topup_plan_id; ?>"
                                               class="form-control" name="topup_plan_id">
                                        <?php echo label('subscribe'); ?>
                                    </button>
                                </div>
                            </form>
                        </div>
                        <ul class="list gy-3 pt-4 ps-2">
                            <li><em class="fa-solid fa-check text-success me-2 lh-base"></em>
                                <span><?php echo number_format($plan->topup_plan_quantity) . ' ' . label($plan->topup_plan_type); ?></span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
    <?php echo close_paging($data['topup_plans']); ?>
<?php } else {
    echo no_records($page);
} ?>
<?php require APPROOT . '/views/inc/footer.php'; ?>
