<?php
    function faq_model()
    {
        return new Faq;
    }
    
    function faqs()
    {
        $model = faq_model();
        $results = $model->getFaqs();
        return $results;
    }
    
    function company_faqs($company_id)
    {
        $model = faq_model();
        $results = $model->getCompanyFaqs($company_id);
        return $results;
    }
    
    function faq($faq_id)
    {
        $model = faq_model();
        $row = $model->getFaqById($faq_id);
        return $row;
    }


