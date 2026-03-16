<?php
    function image_model()
    {
        return new Image;
    }
    
    function images($user_id = NULL)
    {
        $model = image_model();
        
        if (isset($user_id)) {
            $results = $model->getImages($user_id);
        } else {
            $results = $model->getImages();
        }
        
        return $results;
    }    
    
    function image($image_id)
    {
        $model = image_model();
        $row = $model->getImageById($image_id);
        return $row;
    }
    
    function image_exists($image_subject, $user_id)
    {
        $model = image_model();
        $row = $model->getImageBySubject($image_subject, $user_id);
        if (!empty($row) > 0) {
            return true;
        } else {
            return false;
        }
    }
    
    function images_between_dates($from_date, $to_date, $added_by = NULL)
    {
        $model = image_model();
        if (isset($added_by)) {
            $results = $model->getImagesBetweenDates($from_date, $to_date, $added_by);
        } else {
            $results = $model->getImagesBetweenDates($from_date, $to_date);
        }
        return $results;
    }
    
    function image_types()
    {
        $model = image_model();        
        $results = $model->getImageTypes();        
        return $results;
    }    
