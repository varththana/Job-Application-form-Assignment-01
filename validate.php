<?php

$errors = [];

// Check empty fields
if (empty($_POST['fullname'])) {
    $errors[] = "Full Name is required";
}

if (empty($_POST['email'])) {
    $errors[] = "Email is required";
}

if (empty($_POST['contact'])) {
    $errors[] = "Contact Number is required";
}

if (empty($_POST['dob'])) {
    $errors[] = "Date of Birth is required";
}

if (empty($_POST['position'])) {
    $errors[] = "Position is required";
}

if (empty($_POST['coverletter'])) {
    $errors[] = "Cover Letter is required";
}

if (empty($_POST['linkedin'])) {
    $errors[] = "LinkedIn Profile is required";
}

if (!isset($_POST['experience']) || $_POST['experience'] === '') {
    $errors[] = "Work Experience is required";
}

if (empty($_POST['skills'])) {
    $errors[] = "Please select at least one skill";
}

// Validate email
if (!empty($_POST['email'])) {
    if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid Email Address";
    }
}

// Validate contact number
if (!empty($_POST['contact'])) {
    if (!preg_match('/^\+?[0-9]{10,15}$/', $_POST['contact'])) {
        $errors[] = "Invalid Contact Number";
    }
}

// Validate resume
if (!isset($_FILES['resume']) ||
    $_FILES['resume']['error'] !== UPLOAD_ERR_OK) {

    $errors[] = "Please upload a valid resume";

} else {

    $filename = $_FILES['resume']['name'];
    $filetype = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

    if ($filetype != "pdf") {
        $errors[] = "Resume must be a PDF file";
    }
}

// Display errors or success message
if (!empty($errors)) {

    echo "<h2>Validation Errors</h2>";

    foreach ($errors as $error) {
        echo "<p>" . htmlspecialchars($error) . "</p>";
    }

} else {

    echo "<h2>Application Submitted Successfully!</h2>";
    echo "Thank you, " .
         htmlspecialchars($_POST['fullname']);
}

?>