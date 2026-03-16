<?php
    function package_model()
    {
        return new Package;
    }
    
    function packages()
    {
        $model = package_model();
        $results = $model->getPackages();
        return $results;
    }
    
    function package($package_id)
    {
        $model = package_model();
        $row = $model->getPackageById($package_id);
        return $row;
    }
    
    function package_features()
    {
        $model = package_model();
        $results = $model->getPackageFeatures();
        return $results;
    }
    
    function package_feature($package_feature_id)
    {
        $model = package_model();
        $row = $model->getPackageFeatureById($package_feature_id);
        return $row;
    }
    
    function package_items($package_id)
    {
        $model = package_model();
        $results = $model->getPackageItems($package_id);
        return $results;
    }
    
    function package_items_array($package_id)
    {
        $results = array();
        foreach (package_items($package_id) as $item) {
            $results[] = $item->package_feature_id;
        }
        return $results;
    }
    
    function package_templates($package_id)
    {
        $model = package_model();
        $results = $model->getPackageTemplates($package_id);
        if (empty($results)) {
            $openai_model = openai_model();
            $results = $openai_model->getOpenAiTemplates();
        }
        return $results;
    }
    
    function package_templates_ids($package_id)
    {
        $ids = array();
        foreach (package_templates($package_id) as $template) {
            $ids[] = $template->openai_template_id;
        }
        if (empty($ids)) {
            foreach (openai_templates() as $template) {
                $ids[] = $template->openai_template_id;
            }
        }
        return $ids;
    }
    
    function package_template($package_template_id)
    {
        $model = package_model();
        $row = $model->getPackageTemplateById($package_template_id);
        return $row;
    }
    
    function package_languages($package_id)
    {
        $model = package_model();
        $results = $model->getPackageLanguages($package_id);
        if (empty($results)) {
            $setting_model = new Setting;
            $results = $setting_model->getLanguages();
        }
        return $results;
    }
    
    function package_languages_array($package_id)
    {
        $results = array();
        foreach (package_languages($package_id) as $language) {
        	if(isset($language->openai_language_id)){
				$results[] = $language->openai_language_id;
			}else{
				$results[] = $language->language_id;
			}
            
        }
        return $results;
    }
    
    function package_language($package_language_id)
    {
        $model = package_model();
        $row = $model->getPackageLanguageById($package_language_id);
        return $row;
    }
    
    function duration_types()
    {
        $model = package_model();
        $results = $model->getDurationTypes();
        return $results;
    }
    
    function package_types()
    {
        return array('words', 'images');
    }