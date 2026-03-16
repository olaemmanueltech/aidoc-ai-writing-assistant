<?php $page = 'details_of_document'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php require 'document_nav.php'; ?>
    <div class="row">
        <div class="col-md-4">
            <div class="main-card mb-3 card">
                <div class="card-header"><?php echo label('overview'); ?></div>
                <div class="card-body">
                    <table class="table table-striped table-hover">
                        <tr>
                            <th><?php echo label('subject'); ?></th>
                            <td><?php echo $data['document']->document_subject; ?></td>
                        </tr>
                        <tr>
                            <th><?php echo label('added_by'); ?></th>
                            <td><?php echo user($data['document']->document_added_by)->username; ?></td>
                        </tr>
                        <tr>
                            <th><?php echo label('date_added'); ?></th>
                            <td><?php echo dateTimeFormat($data['document']->document_date_added); ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="main-card mb-3 card">
                <div class="card-header"><?php echo label('description'); ?></div>
                <div class="card-body">
                    <?php echo decode_text($data['document']->document_description, $data['document']->document_language); ?>
                </div>
            </div>
        </div>
    </div>
<?php require APPROOT . '/views/inc/footer.php'; ?>