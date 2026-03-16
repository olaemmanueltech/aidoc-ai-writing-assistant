<?php
    function homepage_model()
    {
        return new Homepage;
    }
    
    function homepage_parts($company_id)
    {
        $model = homepage_model();
        $results = $model->getHomepageParts($company_id);
        return $results;
    }
    
    function homepage_part($id)
    {
        $model = homepage_model();
        $row = $model->getHomepagePartById($id);
        return $row;
    }
    
    function homepage_team_members($company_id)
    {
        $model = homepage_model();
        $results = $model->getHomepageTeamMembers($company_id);
        return $results;
    }
    
    function homepage_team_member($id)
    {
        $model = homepage_model();
        $row = $model->getHomepageTeamMemberById($id);
        return $row;
    }
    
    
    function homepage_start()
    {
        $model = homepage_model();
        $row = $model->getHomepageStart();
        return $row;
    }
    
    function homepage_features()
    {
        $model = homepage_model();
        $row = $model->getHomepageFeatures();
        return $row;
    }
    
    function homepage_howitworks()
    {
        $model = homepage_model();
        $row = $model->getHomepageHowItWorks();
        return $row;
    }
    
    function homepage_howitworks_steps()
    {
        $model = homepage_model();
        $results = $model->getHomepageHowItWorksSteps();
        return $results;
    }
    
    function homepage_testimonials()
    {
        $model = homepage_model();
        $results = $model->getHomepageTestimonials();
        return $results;
    }
    
    function homepage_testimonial($id)
    {
        $model = homepage_model();
        $row = $model->getHomepageTestimonialById($id);
        return $row;
    }
    
    function homepage_pricing()
    {
        $model = homepage_model();
        $row = $model->getHomepagePricing();
        return $row;
    }
    
    function homepage_footer_block()
    {
        $model = homepage_model();
        $row = $model->getHomepageFooterBlock();
        return $row;
    }
    
    function homepage_footer_block_features()
    {
        $model = homepage_model();
        $results = $model->getHomepageFooterBlockFeatures();
        return $results;
    }
    
    function homepage_contactus()
    {
        $model = homepage_model();
        $row = $model->getHomepageContactus();
        return $row;
    }
    