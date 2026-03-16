<?php
/**
 * HMS Input Validation Helper Functions
 * Centralized validation logic for consistency across the application
 */

class Validator {
    
    /**
     * Validate name (letters and spaces only)
     */
    public static function validateName($name, $fieldName = "Name") {
        if (!preg_match("/^[a-zA-Z\s]+$/", $name)) {
            return "$fieldName must only contain letters and spaces.";
        }
        return null; // Valid
    }
    
    /**
     * Validate phone number (10-14 digits)
     */
    public static function validatePhone($phone) {
        if (!preg_match("/^[0-9]+$/", $phone) || strlen($phone) < 10 || strlen($phone) > 14) {
            return "Mobile Number must be between 10 and 14 digits.";
        }
        return null;
    }
    
    /**
     * Validate age (0-150)
     */
    public static function validateAge($age) {
        if (!preg_match("/^[0-9]+$/", $age) || $age < 0 || $age > 150) {
            return "Please enter a valid age (0-150).";
        }
        return null;
    }
    
    /**
     * Validate email address
     */
    public static function validateEmail($email) {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return "Please enter a valid email address.";
        }
        return null;
    }
    
    /**
     * Validate numeric quantity (positive integers only)
     */
    public static function validateQuantity($qty, $fieldName = "Quantity") {
        if (!preg_match("/^[0-9]+$/", $qty) || $qty < 0) {
            return "$fieldName must be a positive number.";
        }
        return null;
    }
    
    /**
     * Validate blood pressure (format: 120/80)
     */
    public static function validateBloodPressure($bp) {
        if (!preg_match("/^[0-9]{2,3}\/[0-9]{2,3}$/", $bp)) {
            return "Blood Pressure must be in format like 120/80.";
        }
        return null;
    }
    
    /**
     * Validate body temperature (35-43 Celsius, allows decimals)
     */
    public static function validateTemperature($temp) {
        if (!is_numeric($temp) || $temp < 35 || $temp > 43) {
            return "Body Temperature must be between 35 and 43 degrees.";
        }
        return null;
    }
    
    /**
     * Validate heart rate (30-200 bpm)
     */
    public static function validateHeartRate($hr) {
        if (!preg_match("/^[0-9]+$/", $hr) || $hr < 30 || $hr > 200) {
            return "Heart Rate must be between 30 and 200 bpm.";
        }
        return null;
    }
    
    /**
     * Validate respiratory rate (8-40)
     */
    public static function validateRespiratoryRate($rr) {
        if (!preg_match("/^[0-9]+$/", $rr) || $rr < 8 || $rr > 40) {
            return "Respiratory Rate must be between 8 and 40.";
        }
        return null;
    }
    
    /**
     * Validate salary/amount (positive decimals, max 1000000)
     */
    public static function validateAmount($amount, $fieldName = "Amount") {
        if (!is_numeric($amount) || $amount < 0 || $amount > 10000000) {
            return "$fieldName must be a positive number (max 10,000,000).";
        }
        return null;
    }
    
    /**
     * Validate barcode (9 digits)
     */
    public static function validateBarcode($barcode) {
        if (!preg_match("/^[0-9]{9}$/", $barcode)) {
            return "Barcode must be exactly 9 digits.";
        }
        return null;
    }
    
    /**
     * Validate account number (9-12 digits)
     */
    public static function validateAccountNumber($accNum) {
        if (!preg_match("/^[0-9]{9,12}$/", $accNum)) {
            return "Account Number must be between 9 and 12 digits.";
        }
        return null;
    }
}
?>
