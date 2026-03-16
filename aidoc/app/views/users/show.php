<?php $page = 'details_of_user'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php require_once 'user_navigation.php'; ?>
    <div class="col-md-6">
        <div class="main-card mb-3 card">
            <div class="card-header"><?php echo label('overview'); ?></div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <tr>
                            <th><?php echo label('email'); ?></th>
                            <td><?php echo $data['user']->email; ?></td>
                        </tr>
                        <tr>
                            <th><?php echo label('phone'); ?></th>
                            <td><?php echo $data['user']->calling_code . " " . $data['user']->phone; ?></td>
                        </tr>
                        <tr>
                            <th><?php echo label('country'); ?></th>
                            <td><?php echo !empty($data['user']->country_id) ? country($data['user']->country_id)->short_name : ''; ?></td>
                        </tr>
                        <tr>
                            <th><?php echo label('state'); ?></th>
                            <td><?php echo $data['user']->state; ?></td>
                        </tr>
                        <tr>
                            <th><?php echo label('postal_code'); ?></th>
                            <td><?php echo $data['user']->postal_code; ?></td>
                        </tr>
                        <tr>
                            <th><?php echo label('zip_code'); ?></th>
                            <td><?php echo $data['user']->zip_code; ?></td>
                        </tr>
                        <tr>
                            <th><?php echo label('city'); ?></th>
                            <td><?php echo $data['user']->city; ?></td>
                        </tr>
                        <tr>
                            <th><?php echo label('street'); ?></th>
                            <td><?php echo $data['user']->street; ?></td>
                        </tr>
                        <tr>
                            <th><?php echo label('status'); ?></th>
                            <td><?php echo status_label(user_status($data['user']->user_status_id)->user_status_colour, label(user_status($data['user']->user_status_id)->user_status)); ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="main-card mb-3 card">
            <div class="card-header"><?php echo label('profile'); ?></div>
            <div class="card-body">
                <img src="<?php echo profilePath($data['user']->profile_image); ?>" class="img-rounded"
                     alt="<?php echo label('no_image'); ?>" class="margin-left-15"/>
                <p>
                    <label class="btn btn-o"><strong><?php echo $data['user']->firstname . " " . $data['user']->lastname; ?></strong></label>
                </p>
            </div>
        </div>
    </div>
<?php require APPROOT . '/views/inc/footer.php'; ?>
<script>
$(document).ready(function() {
    $('.delete').on('click', function(e) {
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