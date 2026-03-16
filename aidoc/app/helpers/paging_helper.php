<?php
    function start_paging($rows)
    {
// instantiate paging class
        $objPaging = new Paging($rows, getOption('records_per_page'));
        $rows = $objPaging->getRecords();
        return $rows;
    }
    
    function close_paging($rows)
    {
// instantiate paging class
        $objPaging = new Paging($rows, getOption('records_per_page'));
        return $objPaging->getPaging();
    }