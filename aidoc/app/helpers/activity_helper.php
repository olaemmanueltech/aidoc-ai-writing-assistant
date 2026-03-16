<?php
    function activity_model()
    {
        return new Utility;
    }
    
    function activities($limit, $user_id)
    {
        $model = activity_model();
        $results = $model->getLogs($limit, $user_id);
        return $results;
    }
    
    /*function addActivityLog($item, $item_id, $type){
        $model = activity_model();
        $insert = !empty(user_id()) ? $model->addActivityLog($item, $item_id, $type) : $model->addClientActivityLog($item, $item_id, $type);
        if($insert){
        return true;
        } else {
        return false;
        }
    }*/
    
    function addActivityLog($item, $item_id, $activity)
    {
        if (isLoggedIn()) {
            $user_id = user_id();
            $customer_id = NULL;
        } else {
            $user_id = 1;
            $customer_id = NULL;
        }
        /*
        Order of writing
        item_id|item|user_id|customer_id|activity|activity_date_added
        */
        $rootPath = $_SERVER['DOCUMENT_ROOT'];
        $thisPath = dirname($_SERVER['PHP_SELF']);
        $onlyPath = str_replace($rootPath, '', $thisPath);
        $finalPath = str_replace('/public', '', $onlyPath);
        
        $file = str_replace('-', '_', today()) . ".txt";
        $file_exists = $_SERVER['DOCUMENT_ROOT'] . $finalPath . '/app' . LOGS_FOLDER . $file;
        $myfile = fopen($file_exists, "a") or die("Unable to open file!");
        $txt = $item_id . "|" . $item . "|" . $user_id . "|" . $customer_id . "|" . $activity . "|" . now() . PHP_EOL;
        fwrite($myfile, $txt);
        fclose($myfile);
    }
    
    function toObject($array)
    {
        $object = new stdClass();
        foreach ($array as $key => $value) {
            if (is_array($value)) {
                $value = toObject($$value);
            }
            $object->$key = $value;
        }
        return $object;
    }
    
    /*function out_activities(){
        $rootPath = $_SERVER['DOCUMENT_ROOT'];
        $thisPath = dirname($_SERVER['PHP_SELF']);
        $onlyPath = str_replace($rootPath, '', $thisPath);
        $finalPath = str_replace('/public', '', $onlyPath);
        
        $file = str_replace('-','_',today()).".txt";
        $file_exists = $_SERVER['DOCUMENT_ROOT'].$finalPath.'/app'.LOGS_FOLDER.$file;
    $file = fopen($file_exists,"r");
    
    while(! feof($file))
      {
      
      $string = "item_id|item|user_id|customer_id|activity|activity_date_added";
      $keys = explode('|', $string);
      $explode = explode('|', fgets($file));
      
      $merged = array_combine($keys,$explode);
      $out[] = toObject($merged);
      }
    //fclose($file);
    return $out;
    }*/
    
    function out_activities($count = NULL)
    {
        $rootPath = $_SERVER['DOCUMENT_ROOT'];
        $thisPath = dirname($_SERVER['PHP_SELF']);
        $onlyPath = str_replace($rootPath, '', $thisPath);
        $finalPath = str_replace('/public', '', $onlyPath);
        
        $file_exists = $_SERVER['DOCUMENT_ROOT'] . $finalPath . '/app' . LOGS_FOLDER;
        $files = scandir($file_exists);
        foreach (array_reverse($files) as $file) {
            if (strpos($file, '.txt')) {
                $filer = fopen($file_exists . $file, "r");
                while (!feof($filer)) {
                    $explod = explode('|', fgets($filer));
                    $string = "item_id|item|user_id|customer_id|activity|activity_date_added";
                    $keys = explode('|', $string);
                    if (count($explod) == 6) {
                        $explode = $explod;
                        $merged = array_combine($keys, $explode);
                        $out[] = toObject($merged);
                    }
                }
                fclose($filer);
            }
//fclose($file);
        }
        $in = array_map("unserialize", array_unique(array_map("serialize", $out)));
        if (isset($count)) {
            $in = array_slice($in, 0, $count);
        } else {
            $in = $in;
        }
        return $in;
        
    }
    
    function user_activities($count = NULL, $added_by = NULL)
    {
        if (!isset($count)) {
            $count = getOption('records_per_page');
        }
        
        $array = json_decode(json_encode(out_activities()), true);
        if (isset($added_by)) {
            foreach ($array as $key => $row) {
                if ($row['user_id'] != $added_by) {
                    unset($array[$key]);
                }
            }
            $out = $array;
        } else {
            $out = $array;
        }
        return to_stdclass($out);
    }
    
    function breakdown_activities($count = NULL, $added_by = NULL)
    {
        $activities = out_activities();
        if (isset($added_by)) {
        
        
        }
        
    }
    
    function getActivityLogs($item, $item_id)
    {
        $model = activity_model();
        $results = $model->getActivityLogs($item, $item_id);
        return $results;
    }