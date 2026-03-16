<?php
    function topup_model()
    {
        return new Topup;
    }
    
    function topups()
    {
        $model = topup_model();
        if (isSuperAdmin()) {
            $results = $model->getTopups();
        } else {
            $results = $model->getTopups(user_id());
        }
        return $results;
    }
    
    function topup($topup_id)
    {
        $model = topup_model();
        $row = $model->getTopupById($topup_id);
        return $row;
    }
    
    function topup_plans()
    {
        $model = topup_model();
        $results = $model->getTopupPlans();
        return $results;
    }
    
    function topup_plan($topup_plan_id)
    {
        $model = topup_model();
        $row = $model->getTopupPlanById($topup_plan_id);
        return $row;
    }
    
    function topup_payment_by_transaction_id($transaction_id)
    {
        $model = topup_model();
        $row = $model->getTopupPaymentByTransactionId($transaction_id);
        return $row;
    }
    
    function topup_payment_by_transaction_reference($transaction_reference)
    {
        $model = topup_model();
        $row = $model->getTopupPaymentByTransactionReference($transaction_reference);
        return $row;
    }
    
    function topup_items_quantities($topup_plan_id)
    {
        if (topup_plan($topup_plan_id)->topup_plan_type == 'words') {
            $add_words = (int)topup_plan($topup_plan_id)->topup_plan_quantity;
            $add_images = 0;
        } elseif (topup_plan($topup_plan_id)->topup_plan_type == 'images') {
            $add_words = 0;
            $add_images = (int)topup_plan($topup_plan_id)->topup_plan_quantity;
        }
        
        $obj = new stdClass();
        $obj->package_words = $add_words;
        $obj->package_images = $add_images;
        
        return $obj;
    }