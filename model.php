<?php
// MODEL: data and rules only. No HTML, no $_SESSION, no database.
// All users are kept in ONE PHP ARRAY, saved to data/users.json.

const DATA_FILE = __DIR__ . "/data/users.json";

// Read the saved array. An empty array means nobody has registered yet.
function loadUsers(): array
{
    if (!is_file(DATA_FILE)) {
        return [];
    }
    $users = json_decode(file_get_contents(DATA_FILE), true);
    return is_array($users) ? $users : [];
}

function findUserByEmail(string $email): ?array
{
    foreach (loadUsers() as $user) {
        if (strcasecmp($user["email"], $email) === 0) {
            return $user;
        }
    }
    return null;
}

function findUserById(string $id): ?array
{
    foreach (loadUsers() as $user) {
        if ($user["id"] === $id) {
            return $user;
        }
    }
    return null;
}

// Add one user to the array and save it.
// Returns the new id, "" if the email is taken, or null if saving failed.
function addUser(array $input): ?string
{
    $file = fopen(DATA_FILE, "c+");
    if ($file === false) {
        return null;
    }
    flock($file, LOCK_EX);   // one writer at a time

    $users = json_decode(stream_get_contents($file), true);
    $users = is_array($users) ? $users : [];

    foreach ($users as $user) {
        if (strcasecmp($user["email"], $input["email"]) === 0) {
            fclose($file);
            return "";
        }
    }

    $id = bin2hex(random_bytes(8));
    $users[] = [
        "id"       => $id,
        "name"     => $input["full_name"],
        "email"    => $input["email"],
        "password" => password_hash($input["password"], PASSWORD_DEFAULT),
        "phone"    => $input["phone"],
        "address"  => $input["address"],
        "joined"   => date("Y-m-d"),
    ];

    $json = json_encode($users, JSON_PRETTY_PRINT);
    if ($json === false) {
        fclose($file);
        return null;
    }
    ftruncate($file, 0);
    rewind($file);
    $saved = fwrite($file, $json);
    fclose($file);           // also releases the lock

    return $saved === false ? null : $id;
}

// Only the fields that may be shown. The password hash never leaves the model.
function publicProfile(array $user): array
{
    return [
        "name"    => $user["name"],
        "email"   => $user["email"],
        "phone"   => $user["phone"],
        "address" => $user["address"],
        "joined"  => $user["joined"],
    ];
}

// The same profile array written as XML (SimpleXML).
function profileToXml(array $profile): string
{
    $xml = new SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><profile/>');
    foreach ($profile as $key => $value) {
        // Assigning to a property escapes characters such as & and <
        $xml->{$key} = $value;
    }
    return $xml->asXML();
}

// Server-side validation: the same rules as register.js.
function validateRegistration(array $in): array
{
    $errors = [];

    if (strlen($in["full_name"]) < 2 || strlen($in["full_name"]) > 100) {
        $errors["nameError"] = "Name must contain 2 to 100 characters.";
    }
    if (!filter_var($in["email"], FILTER_VALIDATE_EMAIL)) {
        $errors["emailError"] = "Please enter a valid email address.";
    }
    $password = $in["password"];
    if (strlen($password) < 8 || strlen($password) > 72 ||
        !preg_match('/[A-Z]/', $password) || !preg_match('/[a-z]/', $password)) {
        $errors["passwordError"] = "Use 8 to 72 characters with uppercase and lowercase letters.";
    }
    if ($password !== $in["confirm_password"]) {
        $errors["confirmError"] = "Passwords do not match.";
    }
    if (!preg_match('/^[0-9]{10,15}$/', $in["phone"])) {
        $errors["phoneError"] = "Phone number must contain 10 to 15 digits.";
    }
    if (strlen($in["address"]) < 5 || strlen($in["address"]) > 300) {
        $errors["addressError"] = "Please enter a complete address.";
    }
    if ($in["terms"] !== "yes") {
        $errors["termsError"] = "You must agree to the terms and conditions.";
    }

    return $errors;
}
