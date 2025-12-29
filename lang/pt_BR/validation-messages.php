<?php

return [

    /**
     * Certificate
     */
    
    'certificate' => [
        'certificate_code.required' => 'Por favor, insira o código do certificado para verificar.',
        'certificate_code.max' => 'O código do certificado é muito longo. Verifique e tente novamente.'
    ],

    /**
     * Forgot Password
     */
    
    'forgot' => [
        'email.required' => 'Por favor, insira seu endereço de email.',
        'email.email' => 'Por favor, insira um endereço de email válido.',
        'email.exists' => 'Não foi possível encontrar uma conta com este endereço de email.'
    ],

    /**
     * Login
     */
    
    'login' => [
        'email.required' => 'Por favor, insira seu endereço de email.',
        'email.email' => 'Por favor, insira um endereço de email válido.',
        'password.required' => 'Por favor, insira sua senha.'
    ],

    /**
     * Register
     */
    
    'register' => [
        'name.required' => 'Por favor, insira seu nome completo.',
        'name.min' => 'O nome deve ter no mínimo :min caracteres.',
        'name.max' => 'O nome não pode exceder :max caracteres.',
        'name.regex' => 'O nome pode conter apenas letras, espaços, hífens e apóstrofos.',
        'email.required' => 'Um endereço de email é obrigatório.',
        'email.email' => 'Por favor, insira um endereço de email válido.',
        'email.unique' => 'Este endereço de email já está cadastrado.',
        'email.max' => 'O endereço de email é muito longo.',
        'password.required' => 'Por favor, crie uma senha.',
        'password.min' => 'A senha deve ter pelo menos :min caracteres.',
        'password_confirmation.required' => 'Por favor, confirme sua senha.',
        'password_confirmation.same' => 'As senhas não coincidem.'
    ],

    /**
     * Reset Password
     */
    
    'reset' => [
        'token.required' => 'O token de redefinição de senha está ausente.',
        'email.required' => 'Por favor, insira seu endereço de email.',
        'email.email' => 'Por favor, insira um endereço de email válido.',
        'password.required' => 'Por favor, crie uma nova senha.',
        'password.min' => 'A senha deve ter pelo menos :min caracteres.',
        'password.confirmed' => 'A confirmação de senha não corresponde.'
    ],

];