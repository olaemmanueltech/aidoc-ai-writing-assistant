<?php $page = 'pay_with_stripe'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php include 'inc_payment_form.php'; ?>
    <form action="<?php echo URLROOT; ?>/pmt_stripe/stripe_charge" method="post" autocomplete="off"
          enctype="multipart/form-data">
        <script
                src="https://checkout.stripe.com/checkout.js" class="stripe-button"
                data-key="<?php echo $data['stripe_settings']->stripe_publishable_key; ?>"
                data-amount="<?php echo $amount_cents = str_replace(".", "", number_format($data['subscription_cost'], 2));  // Chargeble amount ?>"
                data-name="<?php echo company(1)->company_name; ?>"
                data-description="<?php echo label('payment_for'); ?> <?php echo label('subscription'); ?>"
                data-image="https://stripe.com/img/documentation/checkout/marketplace.png"
                data-locale="auto">
        </script>
    </form>
<?php require APPROOT . '/views/inc/footer.php'; ?>