<?php require __DIR__.'/../includes/bootstrap.php'; require_auth(); verify_csrf(); echo 'Create Stripe checkout session here using secret key: '.e(substr($config['stripe']['secret'],0,7)).'...';
