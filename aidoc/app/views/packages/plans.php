<?php $page = 'packages'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
<?php if (!empty($data['packages'])) { ?>
    <?php $rows = start_paging($data['packages']); ?>
    <div class="row justify-content-center">
        <?php foreach ($rows as $package) { ?>
            <div class="col-lg-4 col-md-6 mt-3">
                <div class="pricing <?php if ($package->package_featured) {
                    echo 'pricing-featured bg-primary';
                } ?>">
                    <div class="pricing-body p-5">
                        <div class="text-center"><h5
                                    class="mb-3"><?php echo $package->package_name; ?></h5>
                            <h3 class="h2 mb-4"><?php echo useCurrency(); ?><?php echo $package->package_cost; ?></h3>

                            <form action="<?php echo URLROOT; ?>/packages/choose/<?php echo $package->package_id; ?>"
                                  method="post" autocomplete="off" enctype="multipart/form-data">
                                <div class="form-group mb-3">
                                    <button class="btn btn-primary btn-soft btn-block btn-buy" type="submit">
                                        <input type="hidden" value="<?php echo $package->package_id; ?>"
                                               class="form-control" name="package_id">
                                        <?php echo label('subscribe'); ?>
                                    </button>
                                </div>
                            </form>
                        </div>
                        <ul class="list gy-3 pt-4 ps-2">
                            <li><em class="fa-solid fa-check text-success me-2 lh-base"></em>
                                <span><?php echo openai_model_by_id($package->openai_model)->openai_model_type ?? NULL; ?> (<?php echo $package->openai_model; ?>)</span>
                            </li>
                            <li><em class="fa-solid fa-check text-success me-2 lh-base"></em>
                                <span><?php echo number_format($package->package_words); ?> <?php echo label('words_limit'); ?></span>
                            </li>
                            <li>
                                <em class="fa-solid <?php echo !empty($package->accept_words_topup) ? 'fa-check text-success' : 'fa-times text-danger'; ?> me-2 lh-base"></em>
                                <span class="<?php echo !empty($package->accept_words_topup) ? '' : 'text-decoration-line-through'; ?>"><?php echo label('words_topup_accepted'); ?></span>
                            </li>
                            <li><em class="fa-solid fa-check text-success me-2 lh-base"></em>
                                <span><?php echo number_format($package->package_images); ?> <?php echo label('images_limit'); ?></span>
                            </li>
                            <li>
                                <em class="fa-solid <?php echo !empty($package->accept_images_topup) ? 'fa-check text-success' : 'fa-times text-danger'; ?> me-2 lh-base"></em>
                                <span class="<?php echo !empty($package->accept_images_topup) ? '' : 'text-decoration-line-through'; ?>"><?php echo label('images_topup_accepted'); ?></span>
                            </li>
                            <li><em class="fa-solid fa-check text-success me-2 lh-base"></em>
                                <span><?php echo count(package_templates($package->package_id)); ?> <?php echo label('templates'); ?></span>
                            </li>
                            <li><em class="fa-solid fa-check text-success me-2 lh-base"></em>
                                <span><?php echo count(package_languages($package->package_id)); ?> <?php echo label('languages'); ?></span>
                            </li>
                            
                            <?php foreach (package_features($package->package_id) as $feature) { ?>
                                <?php
                                if (in_array($feature->package_feature_id, package_items_array($package->package_id))) {
                                    $fa = 'fa-check text-success';
                                    $strike = '';
                                } else {
                                    $fa = 'fa-times text-danger';
                                    $strike = 'text-decoration-line-through';
                                }
                                ?>
                                <li><em class="fa-solid <?php echo $fa; ?> me-2 lh-base"></em> <span
                                            class="<?php echo $strike; ?>"><?php echo $feature->package_feature_description; ?></span>
                                </li>
                            <?php } ?>
                        </ul>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
    <?php echo close_paging($data['packages']); ?>
<?php } else {
    echo no_records(strtolower(page_title()));
} ?>
<?php require APPROOT . '/views/inc/footer.php'; ?>
