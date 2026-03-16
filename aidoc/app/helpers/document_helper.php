<?php
    function document_model()
    {
        return new Document;
    }
    
    function documents($user_id = NULL)
    {
        $model = document_model();
        
        if (isset($user_id)) {
            $results = $model->getDocuments($user_id);
        } else {
            $results = $model->getDocuments();
        }
        
        return $results;
    }
    
    function documents_word_count()
    {
        $count = array();
        foreach (documents() as $document) {
            $count[] = str_word_count($document->document_description);
        }
        return array_sum($count);
    }
    
    function documents_between_dates_word_count($from_date, $to_date, $user_id = NULL)
    {
        $count = array();
        foreach (documents_between_dates($from_date, $to_date, $user_id = NULL) as $document) {
            $count[] = str_word_count($document->document_description);
        }
        return array_sum($count);
    }
    
    
    function document($document_id)
    {
        $model = document_model();
        $row = $model->getDocumentById($document_id);
        return $row;
    }
    
    function document_exists($document_subject, $user_id)
    {
        $model = document_model();
        $row = $model->getDocumentBySubject($document_subject, $user_id);
        if (!empty($row) > 0) {
            return true;
        } else {
            return false;
        }
    }
    
    function documents_between_dates($from_date, $to_date, $added_by = NULL)
    {
        $model = document_model();
        if (isset($added_by)) {
            $results = $model->getDocumentsBetweenDates($from_date, $to_date, $added_by);
        } else {
            $results = $model->getDocumentsBetweenDates($from_date, $to_date);
        }
        return $results;
    }
