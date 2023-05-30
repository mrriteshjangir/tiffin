<?php

function generateInvoiceNumber() {
    $prefix = "INV";
    $timestamp = time(); // Get the current timestamp

    // Generate a random unique identifier
    $uniqueId = uniqid();

    // Combine the prefix, timestamp, and unique identifier
    $invoiceNumber = $prefix . $timestamp . $uniqueId;

    return $invoiceNumber;
}

function generateUniqueId() {
    $prefix = "ID";
    $timestamp = time(); // Get the current timestamp

    // Generate a random unique identifier
    $uniqueId = uniqid();

    // Combine the prefix, timestamp, and unique identifier
    $uniqueId = $prefix . $timestamp . $uniqueId;

    return $uniqueId;
}

function generateAlert($type, $message, $icon, $redirectUrl = "", $cancelBtn = false, $redirectUrlOnCancel = "")
 {
    echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
    echo "<script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: '" . $icon . "',
                title: '" . $type . "',
                text: '" . $message . "',
                confirmButtonText: 'OK',
                showCancelButton: " . ($cancelBtn ? 'true' : 'false') . ",
            }).then(function(result) {
                if (result.isConfirmed) {
                    window.location.href = '" . $redirectUrl . "';
                } else {
                    window.location.href = '" . $redirectUrlOnCancel . "';
                }
            });
        });
    </script>";
}


function encryptIt($value) {
    $key = "riteshjangisKey";
    $cipher = "AES-256-CBC";
    $ivLength = openssl_cipher_iv_length($cipher);
    $iv = openssl_random_pseudo_bytes($ivLength);
    $encryptedValue = openssl_encrypt($value, $cipher, $key, OPENSSL_RAW_DATA, $iv);
    $encryptedValue = base64_encode($iv . $encryptedValue);
    return $encryptedValue;
}

function decryptIt($encryptedValue, $key) {
    $key = "riteshjangisKey";
    $cipher = "AES-256-CBC";
    $encryptedValue = base64_decode($encryptedValue);
    $ivLength = openssl_cipher_iv_length($cipher);
    $iv = substr($encryptedValue, 0, $ivLength);
    $encryptedValue = substr($encryptedValue, $ivLength);
    $decryptedValue = openssl_decrypt($encryptedValue, $cipher, $key, OPENSSL_RAW_DATA, $iv);
    return $decryptedValue;
}
