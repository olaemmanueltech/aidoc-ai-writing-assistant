<?php
require_once('vendor/autoload.php');

$stripe = array(
  "stripe_secret_key"      => $stripe_settings->stripe_secret_key,
  "stripe_publishable_key" => $stripe_settings->stripe_publishable_key
);
\Stripe\Stripe::setApiKey($stripe['stripe_secret_key']);
?>