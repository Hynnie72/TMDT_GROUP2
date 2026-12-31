<?php
require dirname(__DIR__, 2) . '/core/bootstrap.php';

if (!is_cli()) {
    http_response_code(403);
    exit("CLI only\n");
}

$subscriptions = (new SubscriptionModel())->processDue();
$points = (new PointsModel())->awardCompletedOrders();
$referrals = (new ReferralModel())->rewardQualifiedReferrals();

printf(
    "TV7: %d subscription orders, %d point rewards, %d referral rewards processed.\n",
    $subscriptions,
    $points,
    $referrals
);
