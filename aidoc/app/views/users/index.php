<?php $page = 'users'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
<?php if (!empty($data['users'])) { ?>
    <?php $rows = start_paging($data['users']); ?>
    <div class="col-md-12">
        <div class="card">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                    <tr>
                        <th><?php echo label('username'); ?></th>
                        <th><?php echo label('name'); ?></th>
                        <th><?php echo label('email'); ?></th>
                        <th><?php echo label('phone'); ?></th>
                        <th><?php echo label('status'); ?></th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($rows as $users) { ?>
                        <tr>
                            <td><?php echo n_link('users', 'show', $users->user_id, profilePath($users->profile_image), $users->username); ?></td>
                            <td><?php echo $users->firstname . " " . $users->lastname; ?></td>
                            <td><a href="mailto:<?php echo $users->email; ?>"><?php echo $users->email; ?></a></td>
                            <td><?php echo $users->calling_code; ?><?php echo $users->phone; ?></td>
                            <td><?php echo status_label(user_status($users->user_status_id)->user_status_colour, label(user_status($users->user_status_id)->user_status)); ?></td>
                            <td class="text-end">
                                <?php if ($users->user_id != user_id()) {
                                    if ($users->user_status_id == 1) {
                                        echo fa_link('users', 'deactivate', $users->user_id, 'arrow-down');
                                    } elseif (($users->user_status_id == 3) || ($users->user_status_id == 2)) {
                                        echo fa_link('users', 'activate', $users->user_id, 'check');
                                    }
                                    echo fa_link('users', 'delete', $users->user_id, 'times');
                                } ?>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php echo close_paging($data['users']); ?>
<?php } else {
    echo no_records($page);
} ?>
<?php require APPROOT . '/views/inc/footer.php'; ?>
<script>
$(document).ready(function() {
    $('.deleteusers').on('click', function(e) {
        e.preventDefault();
        var itemId = $(this).data('item-id');
        var confirmed = confirm('<?php echo label("are_you_sure_you_want_to_delete"); ?> ' + itemId + '?');
        if (confirmed) {
            var href = $(this).attr('href');
            window.location.href = href;
        } else {
        }
    });
});
</script>