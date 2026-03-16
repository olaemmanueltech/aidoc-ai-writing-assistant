<?php
    function subscription_table($item)
    {
        $item_plan = $item . '_plan';
        $sales_plan_name = $item . '_plan_name';
        $result = "<div class='table-responsive'>
	<table class='table table-striped table-condensed table-hover'>
		<thead>
			<tr>
				<th>" . label('subscription') . "
				<th>" . label('added_by') . "
				<th>" . label('plan') . "
				<th>" . label('from_date') . "
				<th>" . label('to_date') . "
				<th>" . label('amount') . "
				<th>" . label('status') . "
			</tr>
		</thead>
		<tbody>";
        foreach (array_slice(subscriptions($item), 0, 5) as $subscriptions) {
            $result .=
                "<tr>
					<td>" . n_link('subscriptions', 'show', $subscriptions->subscription_id, $subscriptions->subscription_name) . "
					<td>" . user($subscriptions->subscription_added_by)->username . "
					<td>" . $subscriptions->plan_type . ' (' . $item_plan($subscriptions->plan_id)->$sales_plan_name . ' - ' . $subscriptions->subscription_duration . ' ' . $subscriptions->subscription_duration_type . ')' . "
					<td>" . dateTimeFormat($subscriptions->subscription_start_date) . "
					<td>" . subscription_end_date($subscriptions->subscription_id) . "
					<td>" . bold_currency_format($subscriptions->subscription_cost) . "
					<td>" . status_label($subscriptions->subscription_status_colour, label(strtolower(str_replace(' ', '_', $subscriptions->subscription_status)))) . "</td>
				</tr>";
        }
        $result .= "</tbody>
	</table>
</div>";
        $result .= "<p class='pull-right btn btn-primary btn-o btn-xl'><a href='" . URLROOT . "/subscriptions'>" . label('view_all_subscriptions') . "</a></p>";
        return $result;
    }