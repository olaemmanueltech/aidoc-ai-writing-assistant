<?php $page = 'ai_templates'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
<?php if (!empty($data['openai_templates'])) { ?>
    <?php $rows = start_paging($data['openai_templates']); ?>
    <div class="col-md-12">
        <div class="main-card mb-3 card">
            <table class="table table-striped table-hover">
                <thead>
                <tr>
                    <th><?php echo label('template'); ?></th>
                    <th><?php echo label('added_by'); ?></th>
                    <th><?php echo label('description'); ?></th>
                    <th><?php echo label('date_created'); ?></th>
                    <?php if($data['is_custom']){ ?>
                    <th></th>
                    <?php } ?>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($rows as $template) { ?>
                    <tr>
                        <td><?php echo n_link('templates', 'show', $template->openai_template_id, $template->openai_template_icon . ' ' . $template->openai_template_title); ?></td>
                        <td><?php echo user($template->openai_template_added_by)->username; ?></td>
                        <td><?php echo shorten_string(html_decode($template->openai_template_description, 50)); ?></td>
                        <td><?php echo dateTimeFormat($template->openai_template_date_added); ?></td>
                        <?php if($data['is_custom']){ ?>
                        <td class="text-end">
                            <?php echo fa_link('templates', 'edit', $template->openai_template_id, 'pencil'); ?>
                            <?php echo fa_link('templates', 'delete', $template->openai_template_id, 'times'); ?>
                        </td>
                <?php } ?>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php echo close_paging($data['openai_templates']); ?>
<?php } else {
    echo no_records($page);
} ?>
<?php require APPROOT . '/views/inc/footer.php'; ?>