<?php
class Validation {
    private $errors = [];
    public function checkFormat($value, $type, $customErrorMsg = null) {
        $patterns = [
            'name' => "/^[a-z' -]{1,50}$/i",
            'address' => '/^[0-9]+[ ]+[a-zA-Z ]+$/',
            'city' => '/^[a-zA-Z ]+$/',
            'state' => '/^(ca|tx|mi|ny|fl|california|texas|michigan|new york|florida)$/i',
            'zip' => '/^[0-9]{5}(-[0-9]{4})?$/',
            'phone' => '/^[0-9]{3}\.[0-9]{3}\.[0-9]{4}$/',
            'email' => '/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/',
            'password' => '/^.+$/',
            'status' => '/^(staff|admin)$/i',
            'none' => '/.*/'
        ];
        $pattern = $patterns[$type] ?? '/.*/';
        if (!preg_match($pattern, $value)) {
            $this->errors[$type] = $customErrorMsg ?? "Invalid $type format.";
            return false;
        }
        return true;
    }
    public function getErrors() { return $this->errors; }
    public function hasErrors() { return !empty($this->errors); }
}
