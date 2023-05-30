<?php
require_once "db-config.php";

// Fetch data from a table
function fetchTableData($sql) {
    global $conn;
    $result = $conn->query($sql);
    $rows = array();
    
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    
    return $rows;
}


function insertRecord($table, $data) {
    global $conn;

    // Prepare the SQL statement
    $columns = implode(", ", array_keys($data));
    $placeholders = implode(", ", array_fill(0, count($data), "?"));
    $sql = "INSERT INTO $table ($columns) VALUES ($placeholders)";
    $stmt = $conn->prepare($sql);

    // Bind the values to the statement
    $types = "";
    $values = [];
    foreach ($data as $value) {
        if (is_string($value)) {
            $types .= "s";  // string
        } elseif (is_float($value)) {
            $types .= "d";  // double/float
        } elseif (is_int($value)) {
            $types .= "i";  // integer
        } else {
            $types .= "s";  // default to string if type is unknown
        }
        $values[] = $value;
    }
    $stmt->bind_param($types, ...$values);

    // Execute the statement
    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }

    // Close the statement
    $stmt->close();
}

// Update a record in a table
function updateRecord($table, $data, $condition) {
    global $conn;
    $setValues = "";
    foreach ($data as $column => $value) {
        $setValues .= "$column = '$value', ";
    }
    $setValues = rtrim($setValues, ", ");
    $sql = "UPDATE $table SET $setValues WHERE $condition";
    return $conn->query($sql);
}

// Delete a record from a table
function deleteRecord($table, $condition) {
    global $conn;
    $sql = "DELETE FROM $table WHERE $condition";
    return $conn->query($sql);
}

// Get the latest ID from a table
function getLatestId($table, $idColumn) {
    global $conn;

    // Prepare the SQL statement
    $sql = "SELECT $idColumn AS latest_id FROM $table ORDER BY $idColumn DESC LIMIT 1";
    $stmt = $conn->prepare($sql);

    // Execute the statement
    $stmt->execute();

    // Fetch the result
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();
    $latestId = $data['latest_id'];

    // Close the statement
    $stmt->close();

    return $latestId;
}
