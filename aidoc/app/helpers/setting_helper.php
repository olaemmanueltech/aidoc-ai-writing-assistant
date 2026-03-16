<?php
    function useCurrency()
    {
        if (getOption('use_currency_symbol') == 0) {
            return getOption('default_currency') . ' ';
        } else {
            return getOption('currency_symbol');
        }
    }
    
    function add_cron($to_customer, $cronjob_message)
    {
        $model = new Cronjob;
        $insert = $model->addCron($to_customer, $cronjob_message);
        if ($insert) {
            return true;
        }
    }
    
    function tcpdf_fonts()
    {
        $model = new Setting;
        $fonts = $model->getTCPFFonts();
        return $fonts;
    }
    
    
    function timezones()
    {
        $model = new Setting;
        $timezones = $model->getTimezones();
        return $timezones;
    }
    
    function supported_currencies()
    {
        $model = new Setting;
        $currencies = $model->getSupportedCurrencies();
        return $currencies;
    }
    
    function supported_date_formats()
    {
        $model = new Setting;
        $formats = $model->getSupportedDateFormats();
        return $formats;
    }
    
    function supported_date_time_formats()
    {
        $model = new Setting;
        $formats = $model->getSupportedDateTimeFormats();
        return $formats;
    }
    
    function email_templates()
    {
        $model = new Setting;
        $templates = $model->getEmailTemplates();
        return $templates;
    }
    
    function homepage_slider_image($company_id)
    {
        if (file_exists(APPROOT . COMPANY_FOLDER . company($company_id)->company_banner)) {
            $sliderPath = URLROOT . "/app" . COMPANY_FOLDER . company($company_id)->company_banner;
        } else {
            $sliderPath = URLROOT . DEFAULT_IMAGES_FOLDER . 'default_slider.jpg';
        }
        return $sliderPath;
    }
    
    function countries()
    {
        $model = new Setting;
        $results = $model->getCountries();
        return $results;
    }
    
    function country($country_id)
    {
        $model = new Setting;
        $row = $model->getCountryById($country_id);
        return $row;
    }
    
    function getCountryByName($country_name)
    {
        $model = new Setting;
        $row = $model->getCountryByName($country_name);
        return $row;
    }
    
    function getCurrencies()
    {
        $model = new Setting;
        $results = $model->getCurrencies();
        return $results;
    }
    
    function getCurrencyById($currency_id)
    {
        $model = new Setting;
        $row = $model->getCurrencyById($currency_id);
        return $row;
    }
    
    function getCreditCardTypes()
    {
        $model = new Setting;
        $results = $model->getCreditCardTypes();
        return $results;
    }
    
    function getEmailTemplateById($id)
    {
        $model = new Setting;
        $row = $model->getEmailTemplateById($id);
        return $row;
    }
    
    function email_template_by_type($type)
    {
        $model = new Setting;
        $row = $model->getEmailTemplateByType($type);
        return $row;
    }
    
    function getOption($option_name)
    {
        $model = new Setting;
        $option_value = $model->getOptions($option_name)->option_value;
        return $option_value;
    }
    
    function getOptionAutoload($option_name)
    {
        $model = new Setting;
        $option_value = $model->getOptions($option_name)->option_autoload;
        return $option_value;
    }
    
    function payment_gateways()
    {
        $model = new Setting;
        $results = $model->getPaymentGateways();
        return $results;
    }
    
    function payment_gateway($id)
    {
        $model = new Setting;
        $row = $model->getPaymentGatewayById($id);
        return $row;
    }
    
    function isPaymentGatewayActive($gateway)
    {
        $model = new Setting;
        $row = $model->getOptions($gateway);
        if ($row->option_autoload == 1) {
            return true;
        } else {
            return false;
        }
    }
    
    function isEmailTemplateEnabled($email_template_id)
    {
        $model = new Setting;
        $row = $model->getEmailTemplateById($email_template_id);
        if ($row->email_template_status == 1) {
            return true;
        } else {
            return false;
        }
    }
    
    function emailTemplate($email_template_id)
    {
        $model = new Setting;
        $row = $model->getEmailTemplateById($email_template_id);
        return $row->email_message;
    }
    
    function getEmailTemplate($email_template_id)
    {
        $model = new Setting;
        $row = $model->getEmailTemplateById($email_template_id);
        return $row;
    }
    
    function file_type($file, $sub_dir, $temp_file)
    {
        $model = new Setting;
        $row = $model->getOptions('allowed_file_types');
//Allow certain file formats
        $target_dir = APPROOT . UPLOADS_FOLDER . $sub_dir . "/";
        $target_file = $target_dir . basename($file);
        $imageFileType = pathinfo($target_file, PATHINFO_EXTENSION);
        $allowed = explode(",", $row->option_value);
        if (!in_array($imageFileType, $allowed)) {
            return false;
        } else {
            if (move_uploaded_file($temp_file, $target_dir . $file)) {
                return true;
            }
        }
    }
    
    function payment_option_settings($payment_option)
    {
        $model = new Setting;
        $payment_option_two = str_replace('_', '', ucfirst($payment_option));
        $get_settings = 'get' . $payment_option_two . 'Settings';
        $live_enabled = $model->getOptions($payment_option . '_live_enabled');
        $settings = $model->$get_settings($live_enabled->option_value);
        $data = [
            'live_enabled' => $live_enabled,
            'settings' => $settings
        ];
        return $data;
    }
    
    function item_statuses()
    {
        $model = new Setting;
        $results = $model->getItemStatuses();
        return $results;
    }
    
    function item_status($item_status_id)
    {
        $model = new Setting;
        $row = $model->getItemStatusById($item_status_id);
        return $row;
    }
    
    function navigation($navigation_name)
    {
        $model = new Setting;
        $row = $model->getNavigationByName($navigation_name);
        return $row;
    }
    
    function social_profiles($company_id)
    {
        $model = new Setting;
        $results = $model->getSocialProfiles($company_id);
        return $results;
    }
    
    function stable_diffusion_engines()
    {
        $model = new Setting;
        $results = $model->getStableDiffusionEngines();
        return $results;
    }
    
    function stable_diffusion_engines_arrays()
    {
        $results = array();
        foreach(stable_diffusion_engines() as $array){
            $results[] = $array->stable_diffusion_engine_slug;
        }
        return $results;
    }
    

