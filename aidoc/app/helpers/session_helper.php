<?php
    ini_set('session.cookie_httponly', true);
    session_start();

// Flash message helper
    function flash($name = '', $type = '', $message = '', $class = '')
    {
        if (!empty($class)) {
            $class = 'alert alert-' . $class;
        } else {
            $class = 'alert alert-success';
        }
        
        if (!empty($name)) {
            if (!empty($message) && empty($_SESSION[$name])) {
                if (!empty($_SESSION[$name])) {
                    unset($_SESSION[$name]);
                }
                
                if (!empty($_SESSION[$name . '_class'])) {
                    unset($_SESSION[$name . '_class']);
                }
                
                $_SESSION[$name] = ucfirst(strtolower(label($message)));
                $_SESSION[$name . '_class'] = $class;
            } elseif (empty($message) && !empty($_SESSION[$name])) {
                $class = !empty($_SESSION[$name . '_class']) ? $_SESSION[$name . '_class'] : '';
                echo '<div class="' . $class . '" id="msg-flash">' . $_SESSION[$name] . '</div>';
                unset($_SESSION[$name]);
                unset($_SESSION[$name . '_class']);
            }
        }
    }
    
    function company_id()
    {
        if (isset($_SESSION['company_id'])) {
            return $_SESSION['company_id'];
        } else {
            return false;
        }
    }
    
    function user_id()
    {
        if (isset($_SESSION['user_id'])) {
            return $_SESSION['user_id'];
        } else {
            return false;
        }
    }
    
    function getUserSession()
    {
        $model = new User;
        $row = $model->getUserSession(user_id());
        return $row;
    }
    
    function isLoggedIn()
    {
        if (user_id() && getUserSession()->session_hash == $_SESSION['token']) {
            return true;
        } else {
            return false;
        }
    }
    
    function isSuperAdmin()
    {
        if (user_id() == 1) {
            return true;
        } else {
            return false;
        }
    }
    
    function isAdmin()
    {
        if (isUser() && user(user_id())->role_id == 1) {
            return true;
        } else {
            return false;
        }
    }
    
    function isCompanyAdmin()
    {
        if (isUser() && user(user_id())->role_id == 2 && company_id() != 1) {
            return true;
        } else {
            return false;
        }
    }
    
    function isStandardUser()
    {
        if (isUser() && (user(user_id())->role_id == 0) || is_null(user(user_id())->role_id)) {
            return true;
        } else {
            return false;
        }
    }
    
    function isUser()
    {
        if (user_id()) {
            return true;
        } else {
            return false;
        }
    }
    
    function hasNoAccessToItem($item)
    {
        if (isClientLoggedIn()) {
            if ($item->customer_id != customer_id()) {
                return true;
            } elseif (!in_array(current_file(), client_view_only())) {
                return true;
            } else {
                return false;
            }
        } elseif (!isSuperAdmin() && $item->company_id != company_id()) {
            return true;
        } elseif (isSuperAdmin()) {
            return false;
        }
    }
    
    function token()
    {
        if (user_id()) {
            return $_SESSION['token'];
        }
    }
    
    function logout()
    {
//setRedirect();
        unset($_SESSION['company_id']);
        unset($_SESSION['user_id']);
        unset($_SESSION['email']);
        unset($_SESSION['username']);
        unset($_SESSION['token']);
        session_destroy();
        redirect('');
        die();
    }


//Clients
    function customer_id()
    {
        if (isset($_SESSION['client_id'])) {
            return $_SESSION['client_id'];
        } else {
            return false;
        }
    }
    
    function getClientSession()
    {
        $model = new Client;
        $row = $model->getClientSession(customer_id());
        return $row;
    }
    
    function isClientLoggedIn()
    {
        if (customer_id() && getClientSession()->session_hash == $_SESSION['token']) {
            return true;
        } else {
            return false;
        }
    }
    
    function client_logout()
    {
        $logout = 'clients/login';
        unset($_SESSION['customer_id']);
        unset($_SESSION['email']);
        unset($_SESSION['username']);
        unset($_SESSION['token']);
        session_destroy();
        redirect($logout);
        die();
    }