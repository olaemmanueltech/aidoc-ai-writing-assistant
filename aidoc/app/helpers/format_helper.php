<?php
    function label($label)
    {
        if (isset($_SESSION['language'])) {
            $iso = $_SESSION['language'];
        } else {
            if (user_id()) {
                $iso = user(user_id())->default_language;
                if (language_file($iso)) {
                    $iso = user(user_id())->default_language;
                } else {
                    $iso = getOption('default_language');
                }
            } elseif (customer_id()) {
                $iso = customer(customer_id())->default_language;
                if (language_file($iso)) {
                    $iso = customer(customer_id())->default_language;
                } else {
                    $iso = getOption('default_language');
                }
            } else {
                $iso = getOption('default_language');
            }
        }
        if (language_file($iso)) {
            require language_file_name($iso);
            $label_t = isset($lang[$label]) ? $lang[$label] : (!is_null($label) ? str_replace('_', ' ', $label) : $label)/*.' <b style="color:red;">TRANSLATION MISSING</b>'*/
            ;
            return ucfirst($label_t);
        } else {
            return ucfirst($label);
        }
    }
    
    function use_db()
    {
        return true;
    }
    
    function yes_no_label($id)
    {
        if ($id == 0) {
            $colour = 'danger';
            $label = 'No';
        } else {
            $colour = 'success';
            $label = 'Yes';
        }
        $yes_no_label = "<label class='mb-2 mr-2 badge bg-" . $colour . "'> " . $label . "</label>";
        return $yes_no_label;
    }
    
    function status_label($status_colour, $status)
    {
        $label = "<label class='badge bg-" . $status_colour . "'> " . $status . "</label>";
        return $label;
    }
    
    function status_ribbon($status_colour, $status)
    {
        $ribbon = "<div class='ribbon " . $status_colour . "'><span> " . $status . "</span></div>";
        return $ribbon;
    }
    
    function item_nav_card()
    {
        return '
        <div class="mb-3  bg-light">
            <div class="no-gutters row">';
    }
    
    function item_nav_start()
    {
        $f = '<div class="col-sm-12">';
        $f .= '<div class="card bg-white mb-3">';
        $f .= '<div class="card-body">';
        $f .= '<ul class="tabs-animated-shadow tabs-animated nav  tabs-rounded-lg">';
        return $f;
    }
    
    function item_nav($url, $fa, $label, $id = NULL)
    {
        if (current_file() == $url) {
            $nav = "<li class='nav-item'> <a href=" . primary_url() . '/' . $url . '/' . current_id() . " class='nav-link active ".$label."' data-item-id='" . $id . "'> <span> <i class='fa-solid fa-" . $fa . "'></i> " . ucfirst(label($label)) . "</span></a></li>";
        } else {
            $nav = "<li class='nav-item'> <a href=" . primary_url() . '/' . $url . '/' . current_id() . " class=' nav-link ".$label."' data-item-id='" . $id . "'> <span> <i class='fa-solid fa-" . $fa . "'></i> " . ucfirst(label($label)) . "</span></a></li>";
        }
        return $nav;
    }
    
    function item_nav_end()
    {
        $f = '</div>';
        $f .= '</div>';
        $f .= '</div>';
        $f .= '</ul>';
        return $f;
    }
    
    function selectpicker()
    {
        return 'selectpicker';
        //return '';
    }
    
    function fa_link($controller, $action, $id, $fa)
    {
        $link = '<a href="' . URLROOT . '/' . $controller . '/' . $action . '/' . $id . '" data-bs-toggle="tooltip" data-bs-placement="left" data-item-id="' . $id . '" title="' . $action . '" class="btn btn-transparent btn-xs ' . $action.$controller . '"><i class="fa fa-' . $fa . ' fa-"></i></a>';
        return $link;
    }
    
    function n_link($controller, $action, $id, $label, $extra = NULL)
    {
        if (validate_url($label)) {
            $link = '<a href="' . URLROOT . '/' . $controller . '/' . $action . '/' . $id . '"><img src=' . $label . ' class="img-rounded" height="40px" width="40px" alt=""/> ' . $extra . '</a>';
        } else {
            $link = '<a href="' . URLROOT . '/' . $controller . '/' . $action . '/' . $id . '">' . $label . '</a>';
        }
        return $link;
    }
    
    function card_div()
    {
        return '
				<div class="row">';
    }
    
    function close_card_div($no = NULL)
    {
        if ($no == 1) {
            $div = '</div>';
        } elseif ($no == 2) {
            $div = '</div></div>';
        } else {
            $div = '</div></div></div>';
        }
        return $div;
    }
    
    function currency_format($currency)
    {
        if (!is_null($currency)) {
            $currency = str_replace(",", "", $currency);
        }
        
        if ($currency == 0) {
            $currency = '0.00';
        } else {
            $currency = number_format($currency, 2);
        }
        $format = useCurrency() . $currency;
        return $format;
    }
    
    function bold_currency_format($currency)
    {
        if (!is_null($currency)) {
            $currency = str_replace(",", "", $currency);
        }
        if ($currency == 0) {
            $currency = '0.00';
        } else {
            $currency = number_format($currency, 2);
        }
        $format = "<span class='fw-bolder'>" . useCurrency() . $currency . "</span>";
        return $format;
    }
    
    function text_normal($text)
    {
        $format = "<span class='fw-normal'>" . $text . "</span>";
        return $format;
    }
    
    function text_bold($text)
    {
        $format = "<span class='fw-bold'>" . $text . "</span>";
        return $format;
    }
    
    function text_bold_red($text)
    {
        $format = "<span class='fw-bold text-danger'>" . $text . "</span>";
        return $format;
    }
    
    function increase_or_decrease($amount, $total)
    {
        $percentage = percentage(($amount - $total), $total, 2);
        if ($percentage > 0 && ($amount+$total)) {
            $percentage = $percentage;
            $i_d = label('increase');
            $icon = 'up';
            $colour = 'success';
            $sign = '% ';
        } elseif ($percentage < 0) {
            $percentage = $percentage;
            $i_d = label('decrease');
            $icon = 'down';
            $colour = 'danger';
            $sign = '% ';
        } else {
            $percentage = '';
            $i_d = '';
            $icon = '';
            $colour = '';
            $sign = '';
        }
        $out = '';
        if (!empty($percentage)) {
            $out .= '<span class="d-inline text-' . $colour . ' pr-1">';
            $out .= '<i class="fa fa-angle-' . $icon . '"></i>';
            $out .= '<span class="pl-1">';
            $out .= $percentage;
            $out .= $sign;
            $out .= '</span>';
            $out .= '</span>';
            $out .= '<span class="text-' . $colour . '">' . $i_d . '</span>';
        }
        return $out;
    }
    
    function month_name_in_json()
    {
        return '["' . label('January') . '","' . label('February') . '","' . label('March') . '","' . label('April') . '","' . label('May') . '","' . label('June') . '","' . label('July') . '","' . label('August') . '","' . label('September') . '","' . label('October') . '","' . label('November') . '","' . label('December') . '"]';
    }
    
    function week_name_in_json()
    {
        return '["' . label('Monday') . '", "' . label('Tuesday') . '", "' . label('Wednesday') . '", "' . label('Thursday') . '", "' . label('Friday') . '", "' . label('Saturday') . '", "' . label('Sunday') . '"]';
    }
