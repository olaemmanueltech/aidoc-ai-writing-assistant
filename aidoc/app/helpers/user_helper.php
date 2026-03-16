<?php
    function user_model()
    {
        return new User;
    }
    
    function users($added_by = NULL)
    {
        $model = user_model();
        if (isset($added_by)) {
            $result = $model->getUsers($added_by);
        } else {
            $result = $model->getUsers();
        }
        return $result;
    }
    
    function users_between_dates($from_date, $to_date)
    {
        $model = user_model();
        $results = $model->getUsersBetweenDates($from_date, $to_date);
        return $results;
    }
    
    function search_users($username, $email, $phone, $user_status_id)
    {
        $model = user_model();
        $results = $model->getSearchUsers($username, $email, $phone, $user_status_id);
        return $results;
    }
    
    function user($user_id)
    {
        if ($user_id > 0) {
            $model = user_model();
            $row = $model->getUserById($user_id);
        } else {
            $row = empty_stdclass('username');
        }
        return $row;
    }
    
    function user_by_uid($user_uid)
    {
        $model = user_model();
        $row = $model->getUserByUid($user_uid);
        return $row;
    }
    
    function username_exists($username)
    {
        $model = user_model();
        $row = $model->findUserByUsername($username);
        if (!empty($row) > 0) {
            return true;
        } else {
            return false;
        }
    }
    
    function email_exists($email)
    {
        $model = user_model();
        $row = $model->findUserByEmail($email);
        if (!empty($row) > 0) {
            return true;
        } else {
            return false;
        }
    }
    
    function users_by_status($status_id)
    {
        $model = user_model();
        $results = $model->getUsersByStatus($status_id);
        return $results;
    }
    
    function user_statuses()
    {
        $model = user_model();
        $results = $model->getUserStatus();
        return $results;
    }
    
    function user_status($user_status_id)
    {
        $model = user_model();
        $row = $model->getUserStatusById($user_status_id);
        return $row;
    }
    
    function package_history($transaction_type = NULL, $from_date = NULL, $to_date = NULL, $user_id = NULL)
    {
        $model = user_model();
        if (isset($transaction_type) && isset($from_date) && isset($to_date) && isset($user_id)) {
            $results = $model->getUserPackageHistory($transaction_type, $from_date, $to_date, $user_id);
        } elseif (isset($transaction_type) && isset($from_date) && isset($to_date)) {
            $results = $model->getUserPackageHistory($transaction_type, $from_date, $to_date);
        } elseif (isset($transaction_type)) {
            $results = $model->getUserPackageHistory($transaction_type);
        }
        return $results;
    }
    
    function package_history_words($transaction_type = NULL, $from_date = NULL, $to_date = NULL, $user_id = NULL)
    {
        $model = user_model();
        if (isset($transaction_type) && isset($from_date) && isset($to_date) && isset($user_id)) {
            $results = $model->getUserPackageHistoryWords($transaction_type, $from_date, $to_date, $user_id);
        } elseif (isset($transaction_type) && isset($from_date) && isset($to_date)) {
            $results = $model->getUserPackageHistoryWords($transaction_type, $from_date, $to_date);
        } elseif (isset($transaction_type)) {
            $results = $model->getUserPackageHistoryWords($transaction_type);
        }
        $words = 0;
        foreach ($results as $row) {
            $words += $row->words_count;
        }
        return $words;
    }
    
    function package_history_images($transaction_type = NULL, $from_date = NULL, $to_date = NULL, $user_id = NULL)
    {
        $model = user_model();
        if (isset($transaction_type) && isset($from_date) && isset($to_date) && isset($user_id)) {
            $results = $model->getUserPackageHistoryImages($transaction_type, $from_date, $to_date, $user_id);
        } elseif (isset($transaction_type) && isset($from_date) && isset($to_date)) {
            $results = $model->getUserPackageHistoryImages($transaction_type, $from_date, $to_date);
        } elseif (isset($transaction_type)) {
            $results = $model->getUserPackageHistoryImages($transaction_type);
        }
        $words = 0;
        foreach ($results as $row) {
            $words += $row->words_count;
        }
        return $words;
    }
    
    function package_history_template($template_id = NULL, $from_date = NULL, $to_date = NULL)
    {
        $model = user_model();
        if (isset($template_id) && isset($from_date) && isset($to_date)) {
            $row = $model->getUserPackageHistoryTemplate($template_id, $from_date, $to_date);
        } elseif (isset($template_id)) {
            $row = $model->getUserPackageHistoryTemplate($template_id);
        }
        return !empty($row->words_count) ? $row->words_count : 0;
    }
    
    function openai_template_usage()
    {
        $model = user_model();
        $result = $model->getOpenaiTemplateUsage();
        return $result;
    }
    
    
    
    