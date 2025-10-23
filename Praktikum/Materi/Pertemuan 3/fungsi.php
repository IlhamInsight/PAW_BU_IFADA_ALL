<?php 

function requiredCheck($field) {
	$field = trim($field);
	return empty($field);
}

function min1Digit($field) {
	return preg_match('/[\d]+/', $field);
}

function valNama($field, &$errors) {
	if (requiredCheck($field)) {
		$errors['nama'] = 'kolom nama wajib diisi';
	} elseif (!preg_match('/^[a-zA-Z\s]+$/', $field)) {
		$errors['nama'] = 'Kolom nama hanya boleh alfabet';
	}
}

function valUmur($field, &$errors) {
	if (requiredCheck($field)) {
		$errors['umur'] = 'kolom umur wajib diisi';
	} elseif (!preg_match('/^[\d]+$/', $field)) {
		$errors['umur'] = 'kolom umur hanya boleh digit';
	}

}

 ?>