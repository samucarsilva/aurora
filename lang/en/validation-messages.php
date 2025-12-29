<?php

return [

    /**
     * Certificate
     */
    
    'certificate' => [
        'certificate_code.required' => 'Please enter a certificate code to verify.',
        'certificate_code.max' => 'The certificate code is too long. Please check and try again.'
    ],

    /**
     * Forgot Password
     */
    
    'forgot' => [
        'email.required' => 'Please enter your email address.',
        'email.email' => 'Please enter a valid email address.',
        'email.exists' => 'We could not find an account with that email address.'
    ],

    /**
     * Login
     */
    
    'login' => [
        'email.required' => 'Please enter your email address.',
        'email.email' => 'Please enter a valid email address.',
        'password.required' => 'Please enter your password.'
    ],

    /**
     * Register
     */
    
    'register' => [
        'name.required' => 'Please enter your full name.',
        'name.min' => 'The name must have at least :min characters.',
        'name.max' => 'The name cannot exceed :max characters.',
        'name.regex' => 'The name can only contain letters, spaces, hyphens, and apostrophes.',
        'email.required' => 'An email address is required.',
        'email.email' => 'Please enter a valid email address.',
        'email.unique' => 'This email address is already registered.',
        'email.max' => 'The email address is too long.',
        'password.required' => 'Please create a password.',
        'password.min' => 'The password must be at least :min characters long.',
        'password_confirmation.required' => 'Please confirm your password.',
        'password_confirmation.same' => 'The passwords do not match.'
    ],

    /**
     * Reset Password
     */
    
    'reset' => [
        'token.required' => 'Password reset token is missing.',
        'email.required' => 'Please enter your email address.',
        'email.email' => 'Please enter a valid email address.',
        'password.required' => 'Please create a new password.',
        'password.min' => 'The password must be at least :min characters long.',
        'password.confirmed' => 'The password confirmation does not match.'
    ],

];