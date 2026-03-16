<?php $page = 'packages'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
<?php if (!empty($data['packages'])) { ?>
    <?php $rows = start_paging($data['packages']); ?>
    <div class="row">
        <div class="col-md-12">
            <table class="table table-striped table-hover ">
                <thead>
                <tr>
                    <th><?php echo label('package'); ?></th>
                    <th><?php echo label('text_model'); ?></th>
                    <th><?php echo label('words'); ?></th>
                    <th><?php echo label('images_model'); ?></th>
                    <th><?php echo label('images'); ?></th>
                    <th><?php echo label('duration'); ?></th>
                    <th><?php echo label('cost'); ?></th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($rows as $package) {
                	$model = $package->openai_model;
                	if(empty(openai_model_by_id($package->openai_model)) || !openai_model_by_id($package->openai_model)->openai_model_status_id){
						$model = '<s class="text-danger">'.$package->openai_model.'</s> <a href="#" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="'.label("openai_model_deprecated_users_may_not_be_able_to_use_this_package").'">
  <i class="fa-solid fa-circle-question"></i>
</a>
';
					}
                ?>
                    <tr>
                        <td><?php echo n_link('packages', 'show', $package->package_id, $package->package_name); ?></td>
                        <td><?php echo $model; ?></td>
                        <td><?php echo number_format($package->package_words); ?></td>
                        <td><?php echo $package->openai_images_model; ?></td>
                        <td><?php echo number_format($package->package_images); ?></td>
                        <td><?php echo $package->package_duration; ?> <?php echo $package->package_duration_type; ?></td>
                        <td><?php echo bold_currency_format($package->package_cost); ?></td>
                        <td align="right">
                            <?php if ($package->package_featured == 1) {
                                echo fa_link('packages', 'make_package_not_featured', $package->package_id, 'check-circle');
                            } else {
                                echo fa_link('packages', 'make_package_featured', $package->package_id, 'circle');
                            }
                            ?>
                            <?php echo fa_link('packages', 'edit', $package->package_id, 'pencil'); ?>
                            <?php echo fa_link('packages', 'delete', $package->package_id, 'times'); ?>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php echo close_paging($data['packages']); ?>
<?php } else {
    echo no_records(strtolower(page_title()));
} ?>
<?php require APPROOT . '/views/inc/footer.php'; ?>
