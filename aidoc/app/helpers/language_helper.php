<?php
    
    function languages()
    {
        $model = new Setting;
        $results = $model->getLanguages();
        return $results;
    }
    
    function language_by_id($id)
    {
        $model = new Setting;
        $row = $model->getLanguageById($id);
        return $row;
    }
    
    function language($iso)
    {
        $model = new Setting;
        $row = $model->getLanguageByIso($iso);
        return $row;
    }
    
    function language_file($iso)
    {
        $language = language($iso);
        if (!empty($language) && file_exists(APPROOT . '/language/' . strtolower($language->language) . '/' . strtolower($language->language) . '.php')) {
            return true;
        } else {
            return false;
        }
    }
    
    function language_file_name($iso)
    {
        if (language_file($iso)) {
            $language = language($iso);
            return APPROOT . '/language/' . strtolower($language->language) . '/' . strtolower($language->language) . '.php';
        }
    }