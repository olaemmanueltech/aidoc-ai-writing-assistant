<?php
    function page_model()
    {
        return new Page;
    }
    
    function pages()
    {
        $model = page_model();
        $results = $model->getPages();
        return $results;
    }
    
    function page($page_id)
    {
        $model = page_model();
        $row = $model->getPageById($page_id);
        return $row;
    }
    
    function page_by_slug($page)
    {
        $model = page_model();
        $row = $model->getPageBySlug($page);
        return $row;
    }
    
    function page_exists($page)
    {
        $model = page_model();
        $row = $model->getPageByTitle($page);
        if (!empty($row) > 0) {
            return true;
        } else {
            return false;
        }
    }


?>