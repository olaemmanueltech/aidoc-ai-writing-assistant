<?php $page = 'documents'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
<?php if (!empty($data['documents'])) { ?>
    <?php $rows = start_paging($data['documents']); ?>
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
                    <?php foreach ($rows as $document) { ?>
                        <tr>
                            <td><?php echo n_link('documents', 'show', $document->document_id, $document->document_subject); ?></td>
                            <td><?php echo user($document->document_added_by)->username; ?></td>
                            <td><?php echo dateTimeFormat($document->document_date_added); ?></td>
                            <td class="text-end">
                                <?php echo fa_link('documents', 'edit', $document->document_id, 'pencil'); ?>
                                <?php echo fa_link('documents', 'delete', $document->document_id, 'times'); ?>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php echo close_paging($data['documents']); ?>
<?php } else {
    echo no_records($page);
} ?>
<?php require APPROOT . '/views/inc/footer.php'; ?>