<?php $page = 'images'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
<?php if (!empty($data['images'])) { ?>
    <?php $rows = start_paging($data['images']); ?>
    <div class="col-md-12">
        <div class="card">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                    <tr>
                        <th><?php echo label('subject'); ?></th>
                        <th><?php echo label('added_by'); ?></th>
                        <th><?php echo label('date_created'); ?></th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($rows as $image) { ?>
                        <tr>
                            <td><?php echo n_link('images', 'show', $image->image_id, URLROOT.'/app'.IMAGES_FOLDER.$image->image, $image->image_title); ?></td>
                            <td><?php echo user($image->image_added_by)->username; ?></td>
                            <td><?php echo dateTimeFormat($image->image_date_added); ?></td>
                            <td class="text-end">
                                <?php echo fa_link('images', 'delete', $image->image_id, 'times'); ?>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php echo close_paging($data['images']); ?>
<?php } else {
    echo no_records($page);
} ?>
<?php require APPROOT . '/views/inc/footer.php'; ?>