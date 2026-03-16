<?php $page = 'pay_with_authorize_net'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php echo card_div(); ?>
<?php include 'inc_payment_form.php'; ?>
    <form action="<?php echo URLROOT; ?>/pmt_authorize_net" method="post" autocomplete="off"
          enctype="multipart/form-data">
        <?php include 'inc_payment_form_two.php'; ?>
    </form>
<?php echo card_div_close(2); ?>
<?php require APPROOT . '/views/inc/footer.php'; ?>