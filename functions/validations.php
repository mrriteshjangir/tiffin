<?php
function validateField($fieldName, $fieldValue, $rules)
{
    $errors = [];

    foreach ($rules as $rule) {
        switch ($rule) {
            case 'required':
                if (empty($fieldValue)) {
                    $errors[$fieldName] = ucfirst($fieldName) . " is required";
                    return $errors; // Return immediately if the field is empty
                }
                break;

            case 'email':
                if (!filter_var($fieldValue, FILTER_VALIDATE_EMAIL)) {
                    $errors[$fieldName] = "Invalid email format for " . ucfirst($fieldName);
                    return $errors; // Return immediately if the email format is invalid
                }
                break;

            case 'min_length':
                if (strlen($fieldValue) < $rule['length']) {
                    $errors[$fieldName] = ucfirst($fieldName) . " must be at least " . $rule['length'] . " characters long";
                    return $errors; // Return immediately if the length is too short
                }
                break;

            case 'max_length':
                if (strlen($fieldValue) > $rule['length']) {
                    $errors[$fieldName] = ucfirst($fieldName) . " cannot exceed " . $rule['length'] . " characters";
                    return $errors; // Return immediately if the length is too long
                }
                break;

            case 'regex':
                if (!preg_match($rule['pattern'], $fieldValue)) {
                    $errors[$fieldName] = "Invalid format for " . ucfirst($fieldName);
                    return $errors; // Return immediately if the format is invalid
                }
                break;
        }
    }

    return $errors;
}

function signUpValid()
{
    $errors = [];

    // For ProfileImage Validation <--- Code Starts Here
    // global $path, $dir;

    // $dir = 'uploads/profile/';

    // $temp = explode(".", $_FILES['myFile']['name']);

    // $newFileName = "admin-" . round(microtime(true)) . "." . end($temp);

    // $path = $dir . $newFileName;

    // $ext = pathinfo($_FILES['myFile']['name'], PATHINFO_EXTENSION);

    // if (empty($_FILES['myFile']['size'])) {
    //     $errors['fileErr'] = "Profile image is mandatory";
    // } elseif (!in_array($ext, ['png', 'jpg', 'jpeg', 'svg'])) {
    //     $errors['fileErr'] = "This " . $ext . " file type is not allowed";
    // } elseif (file_exists($path)) {
    //     $errors['fileErr'] = "This file is already uploaded.";
    // } elseif ($_FILES['myFile']['size'] > 1000000) {
    //     $errors['fileErr'] = "The file size limit is exceeded. The allowed size is 1 MB.";
    // }
    // For ProfileImage Validation <--- Code Ends Here

    // Validation rules for other fields
    $fieldValidations = [
        'name' => ['required', 'min_length' => ['length' => 2], 'max_length' => ['length' => 50]],
        'email' => ['required', 'email', 'min_length' => ['length' => 10], 'max_length' => ['length' => 100]],
        //'mobile' => ['required', 'regex' => ['pattern' => '/^[6-9]{1}[0-9]{9}$/']],
        'password' => [
            'required',
            'regex' => ['pattern' => '/[0-9]+/'],
            'regex' => ['pattern' => '/[A-Z]+/'],
            'regex' => ['pattern' => '/[a-z]+/'],
            'regex' => ['pattern' => '/[\'^£$%&*()}{@#~?><>,|=_+¬-]/'],
            'min_length' => ['length' => 6],
            'max_length' => ['length' => 15]
        ],
    ];

    foreach ($fieldValidations as $fieldName => $rules) {
        if (isset($_POST[$fieldName])) {
            $fieldValue = $_POST[$fieldName];
            $fieldErrors = validateField($fieldName, $fieldValue, $rules);
            $errors = array_merge($errors, $fieldErrors);
        }
    }

    return $errors;
}

function signInValid()
{
    $errors = [];

    // Validation rules for fields
    $fieldValidations = [
        'email' => ['required', 'email', 'min_length' => ['length' => 10], 'max_length' => ['length' => 100]],
        'password' => [
            'required',
            'regex' => ['pattern' => '/[0-9]+/'],
            'regex' => ['pattern' => '/[A-Z]+/'],
            'regex' => ['pattern' => '/[a-z]+/'],
            'regex' => ['pattern' => '/[\'^£$%&*()}{@#~?><>,|=_+¬-]/'],
            'min_length' => ['length' => 6],
            'max_length' => ['length' => 15]
        ]
    ];

    foreach ($fieldValidations as $fieldName => $rules) {
        if (isset($_POST[$fieldName])) {
            $fieldValue = $_POST[$fieldName];
            $fieldErrors = validateField($fieldName, $fieldValue, $rules);
            $errors = array_merge($errors, $fieldErrors);
        }
    }

    return $errors;
}
