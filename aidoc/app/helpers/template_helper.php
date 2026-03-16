<?php
//Other email variables
    function otherEmailVariables($email_template_id = NULL)
    {
        $other = '';
        $other .= '<p class="pb-3"><span class="float-start fw-bold">' . label('company') . '</span> <span class="float-end text-danger">{company_name} </span></p>';
        $other .= '<p class="pb-3"><span class="float-start fw-bold">' . label('phone') . '</span> <span class="float-end text-danger">{company_phone} </span></p>';
        $other .= '<p class="pb-3"><span class="float-start fw-bold">' . label('email') . '</span> <span class="float-end text-danger">{company_email} </span></p>';
        $other .= '<p class="pb-3"><span class="float-start fw-bold">' . label('website') . '</span> <span class="float-end text-danger">{company_website} </span></p>';
        $other .= '<p class="pb-3"><span class="float-start fw-bold">' . label('currency') . '</span> <span class="float-end text-danger">{company_currency} </span></p>';
        $other .= '<p class="pb-3"><span class="float-start fw-bold">' . label('currency_symbol') . '</span> <span class="float-end text-danger">{currency_symbol} </span></p>';
        $other .= '<p class="pb-3"><span class="float-start fw-bold">' . label('today') . '</span> <span class="float-end text-danger">{today} </span></p>';
        $other .= '<p class="pb-3"><span class="float-start fw-bold">' . label('current_time') . '</span> <span class="float-end text-danger">{now} </span></p>';
        return $other;
    }
    
    function email_template_types($type)
    {
        if ($type == 'users') {
            $return = "ForgotPassword,PasswordChanged,CreateAccount,WelcomeMessage,NewCustomer,OTP";
        } elseif ($type == 'subscriptions') {
            $return = "SubscriptionPaid,SubscriptionCancelled,SubscriptionApproved";
        } elseif ($type == 'topups') {
            $return = "TopupPaid,TopupCancelled,TopupApproved";
        }
        return explode(',', $return);
    }
    
    function getTemplateVariables($email_type)
    {
        if (in_array($email_type, (email_template_types('users')))) {
            $datax = array(
                'username' => 'username',
                'first_name' => 'firstname',
                'last_name' => 'lastname',
                'reset_link' => 'reset_link',
                'login_url' => 'login_url',
                'user_profile' => 'user_profile',
                'otp' => 'otp'
            );
        } elseif (in_array($email_type, (email_template_types('subscriptions')))) {
            $datax = array(
                'username' => 'username',
                'first_name' => 'firstname',
                'last_name' => 'lastname',
                'subscription_name' => 'subscription_name',
                'plan_type' => 'plan_type',
                'duration' => 'subscription_duration',
                'duration_type' => 'subscription_duration_type',
                'start_date' => 'subscription_start_date',
                'end_date' => 'subscription_end_date',
                'cost' => 'subscription_cost',
                'subscription_link' => 'subscription_link'
            );
        } elseif (in_array($email_type, (email_template_types('topups')))) {
            $datax = array(
                'username' => 'username',
                'first_name' => 'firstname',
                'last_name' => 'lastname',
                'topup_name' => 'topup_name',
                'cost' => 'topup_cost',
                'topup_link' => 'topup_link'
            );
        }
        
        return $datax;
    }
    
    
    function template_helper($item, $id, $template)
    {
        $other_fields = array('{company_name}', '{company_email}', '{company_phone}', '{company_website}', '{currency_symbol}', '{company_currency}', '{today}', '{now}');
        $other_values = array(company(1)->company_name, company(1)->company_email, company(1)->company_phone, company(1)->company_website, useCurrency(), getOption('default_currency'), dateFormat(today()), dateTimeFormat(now()));
        
        if ($item == 'users') {
            $model = new User;
            $result = $model->getUserById($id);
            $fields = array('{username}', '{firstname}', '{lastname}', '{reset_link}', '{login_url}', '{user_profile}', '{otp}');
            $values = array($result->username, $result->firstname, $result->lastname, URLROOT . '/users/reset_password/?email=' . $result->email . '&&passkey=' . $result->passkey, URLROOT . '/users/login', URLROOT . '/users/profile', $result->user_otp);
        } elseif ($item == 'subscriptions') {
            $model = new Subscription;
            $result = $model->getSubscriptionById($id);
            $fields = array('{username}', '{firstname}', '{lastname}', '{subscription_name}', '{subscription_cost}', '{subscription_duration}', '{subscription_duration_type}', '{subscription_start_date}', '{subscription_end_date}', '{subscription_end_date}', '{subscription_link}');
            $values = array(user($result->user_id)->username, user($result->user_id)->firstname, user($result->user_id)->lastname, $result->subscription_name, $result->subscription_cost, $result->subscription_duration, $result->subscription_duration_type, $result->subscription_start_date, $result->subscription_end_date, $result->subscription_end_date, URLROOT . '/subscriptions/show/' . $id);
        } elseif ($item == 'topups') {
            $model = new Topup;
            $result = $model->getTopupById($id);
            $fields = array('{username}', '{firstname}', '{lastname}', '{topup_name}', '{topup_cost}', '{topup_link}');
            $values = array(user($result->user_id)->username, user($result->user_id)->firstname, user($result->user_id)->lastname, $result->topup_name, $result->topup_cost, URLROOT . '/subscriptions/show/' . $id);
        }
        
        if (getOption('htmlentities_decode_enabled') == 0) {
            $template = strip_tags($template);
        }
        
        return str_replace(array_merge($fields, $other_fields), array_merge($values, $other_values), $template);
    }