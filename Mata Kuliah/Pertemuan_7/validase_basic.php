<!-- // require_once 'validate.inc';

// $errors = [];
// validatePattern($errors, $_POST, 'name', '/^[a-zA-Z]+$/');
// validatePattern($errors, $_POST, 'phone', '/^((\d{4}[ ]?\d{4})|(04\d{2}[ ]?\d{3}[ ]?\d{3}))$/');


// validateDate($errors, $_POST, 'dob');

// if (count($errors) == 0) {
// 	// 
// } else {
// 	// 
// }

// function validatePattern(&$errors, $field_list, $field_name, $pattern) {
// 	if (isset($field_list[$field_name]) || $field_list[$field_name] == '')
// 		$errors[$field_name] = 'Required';
// 	else if (!preg_match($pattern, $field_list[$field_name]))
// 		$errors[$field_name] = 'Invalid';
// } -->


 <?php
require_once 'validate.inc'; // pastikan file ini ada dan tidak mendefinisikan ulang fungsi yg sama

// Untuk debugging (hapus atau matikan di production)
ini_set('display_errors', 1);
error_reporting(E_ALL);

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validatePattern($errors, $_POST, 'name', '/^[a-zA-Z]+$/');
    validatePattern($errors, $_POST, 'phone', '/^((\d{4}[ ]?\d{4})|(04\d{2}[ ]?\d{3}[ ]?\d{3}))$/');

    validateDate($errors, $_POST, 'dob');

    if (count($errors) == 0) {
        // sukses — proses data di sini
    } else {
        // contoh tampilkan error
        // var_dump($errors);
        echo '<pre>'; print_r($errors); echo '</pre>';
    }
} else {
    // kalau mau, tampilkan form atau ignore
}

/**
 * Validasi pola (safe: tidak menimbulkan undefined index notice)
 */
function validatePattern(&$errors, $field_list, $field_name, $pattern) {
    $value = isset($field_list[$field_name]) ? trim($field_list[$field_name]) : '';

    if ($value === '') {
        $errors[$field_name] = 'Required';
    } else if (!preg_match($pattern, $value)) {
        $errors[$field_name] = 'Invalid';
    }
}

/**
 * Validasi tanggal sederhana (menerima beberapa format umum)
 */
function validateDate(&$errors, $field_list, $field_name) {
    $value = isset($field_list[$field_name]) ? trim($field_list[$field_name]) : '';
    if ($value === '') {
        $errors[$field_name] = 'Required';
        return;
    }

    $formats = ['Y-m-d', 'd/m/Y', 'd-m-Y'];
    foreach ($formats as $fmt) {
        $d = DateTime::createFromFormat($fmt, $value);
        if ($d && $d->format($fmt) === $value) {
            // valid
            return;
        }
    }

    $errors[$field_name] = 'Invalid date';
}
?>
