<?php echo item_nav_card(); ?>
<?php echo item_nav_start(); ?>
<?php echo status_ribbon(subscription_statuses($data['subscription']->subscription_status_id)->subscription_status_colour, label(subscription_statuses($data['subscription']->subscription_status_id)->subscription_status)); ?>
<?php echo item_nav('show', 'home', 'details'); ?>
<?php if (isSuperAdmin()) {
    if (!in_array($data['subscription']->subscription_status_id, array('2', '3'))) {
        echo item_nav('approve', 'check', 'approve');
    }
    }
    ?>
<?php if ($data['subscription']->subscription_end_date>now()) {
    if (!in_array($data['subscription']->subscription_status_id, array('3'))) {
        echo item_nav('cancel', 'times', 'cancel');
    }
}
?>
<?php echo item_nav_end(); ?>
<?php echo close_card_div(2); ?>