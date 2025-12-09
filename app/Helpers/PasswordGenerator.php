<?php

namespace App\Helpers;

class PasswordGenerator
{
    public static function generate($name, $email)
    {
        // Clean the name (remove spaces and special characters)
        $cleanName = preg_replace('/[^a-zA-Z]/', '', $name);
        
        // Get first 3 characters of name (or full name if shorter)
        $namePrefix = substr($cleanName, 0, 3);
        
        // Get first 3 characters of email
        $emailPrefix = substr($email, 0, 3);
        
        // Generate 4 random numbers
        $randomNumbers = rand(1000, 9999);
        
        // Generate special character
        $specialChars = ['@', '#', '$', '%', '&', '*'];
        $specialChar = $specialChars[array_rand($specialChars)];
        
        // Combine all parts and make first letter uppercase
        return ucfirst($namePrefix) . $emailPrefix . $randomNumbers . $specialChar;
    }
} 