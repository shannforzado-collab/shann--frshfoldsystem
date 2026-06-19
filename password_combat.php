<?php
// Password compatibility functions for PHP < 5.5
if (!function_exists('password_hash')) {
    define('PASSWORD_BCRYPT', 1);
    define('PASSWORD_DEFAULT', PASSWORD_BCRYPT);
    
    function password_hash($password, $algo, $options = null) {
        $salt = '$2y$10$' . substr(str_replace('+', '.', base64_encode(sha1(mt_rand(), true))), 0, 22) . '$';
        return crypt($password, $salt);
    }
    
    function password_verify($password, $hash) {
        return crypt($password, $hash) === $hash;
    }
    
    function password_needs_rehash($hash, $algo, $options = null) {
        return false;
    }
}
?>