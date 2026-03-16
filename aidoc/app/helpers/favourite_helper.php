<?php
    function favourite_model()
    {
        return new Favourite;
    }
    
    function favourites($user_id)
    {
        $model = favourite_model();
        $results = $model->getFavourites($user_id);
        return $results;
    }
    
    function favourites_array($user_id)
    {
        $array = array();
        foreach (favourites($user_id) as $favourite) {
            $array[] = $favourite->openai_template_id;
        }
        return $array;
    }
    
    function template_attributes($favourite_id, $user_id)
    {
        $border = 'primary';
        $action = 'add';
        $action_title = label('add_to_favourites');
        $action_icon = 'fa-solid fa-heart';
        if (in_array($favourite_id, favourites_array($user_id))) {
            $border = 'warning';
            $action = 'remove';
            $action_title = label('remove_from_favourites');
            $action_icon = 'fa-regular fa-heart';
        }
        $data = [
            'border' => $border,
            'action' => $action,
            'action_title' => $action_title,
            'action_icon' => $action_icon
        ];
        return (object)$data;
    }
    
    function favourite($favourite_id)
    {
        $model = favourite_model();
        $row = $model->getFavouriteById($favourite_id);
        return $row;
    }
    
    function favourite_by_template($openai_template_id, $user_id)
    {
        $model = favourite_model();
        $row = $model->getFavouriteByTemplateId($openai_template_id, $user_id);
        return $row;
    }
