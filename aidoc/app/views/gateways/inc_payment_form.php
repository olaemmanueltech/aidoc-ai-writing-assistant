<div class="row">
    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-header"><?php echo label('payment_details'); ?></div>
            <div class="card-body fw-bold">
                <?php echo label('amount_to_pay'); ?>
                <?php if ($data['package']->package_cost < getOption('minimum_payment_acceptable')) { ?>
                    <span class="help-inline">
							<a href="javascript:void(0)"
                               data-content="<?php echo label('minimum_payment_acceptable_description'); ?>"
                               data-title="<?php echo label('rounded_off_payment_amount'); ?>" data-placement="top"
                               data-toggle="popover" data-original-title="" title="">
								<i class="fa-solid fa-help text-large text-primary"></i>
							</a>
						</span>
                <?php } ?>
                <?php if ($data['package']->package_cost < getOption('minimum_payment_acceptable')) { ?><span
                        class="text-muted text-decoration-line-through"><?php echo currency_format($data['package']->package_cost); ?></span> <?php } ?> <?php echo currency_format(minimum_payment_acceptable($data['package']->package_cost)); ?>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-header"><?php echo label('subscription_details'); ?></div>
            <div class="card-body fw-bold">
                <?php echo $data['package']->package_name; ?> (
                <?php echo label('from'); ?> <?php echo dateFormat(today()); ?> <?php echo label('to'); ?> <?php echo dateFormat(date("Y-m-d", strtotime('+' . $data['package']->package_duration . ' ' . $data['package']->package_duration_type))); ?>
                )
            </div>
        </div>
    </div>
</div>
