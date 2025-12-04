<?php

require_once 'connectdb.php';

function getAllVisitors(){
    $conn = Connect();
    $query = "SELECT * FROM visitor ORDER BY date_of_visit DESC, time_of_visit DESC";
    $result = $conn->query($query);
    $data = [];
    if($result){
        while($row = $result->fetch_assoc()){
            $data[] = $row;
        }
    }
    $conn->close();
    return $data;
}

function findVisitors($find){
    $conn = Connect();
    $find = $conn->real_escape_string($find);
    $query = "SELECT * FROM visitor 
              WHERE first_name LIKE '%$find%' 
                 OR last_name LIKE '%$find%'
                 OR contact_number LIKE '%$find%'
                 OR school_office LIKE '%$find%'
                 OR purpose LIKE '%$find%'
                 OR id_number LIKE '%$find%'
              ORDER BY date_of_visit DESC, time_of_visit DESC";
    $result = $conn->query($query);
    $data = [];
    if($result){
        while($row = $result->fetch_assoc()){
            $data[] = $row;
        }
    }
    $conn->close();
    return $data;
}

function deleteVisitors($id){
    $conn = Connect();
    $id = (int)$id;
    $query = "DELETE FROM visitor WHERE visitor_id = $id";
    $result = $conn->query($query);
    $conn->close();
    return $result ? true : false;
}

function addVisitors($id_number, $date_of_visit, $time_of_visit, $fname, $lname, $contact, $address, $office, $purpose){
    $conn = Connect();

    $id_number = $conn->real_escape_string($id_number);
    $date_of_visit = $conn->real_escape_string($date_of_visit);
    $time_of_visit = $conn->real_escape_string($time_of_visit);
    $fname = $conn->real_escape_string($fname);
    $lname = $conn->real_escape_string($lname);
    $contact = $conn->real_escape_string($contact);
    $address = $conn->real_escape_string($address);
    $office = $conn->real_escape_string($office);
    $purpose = $conn->real_escape_string($purpose);

    $query = "INSERT INTO visitor
        (id_number, date_of_visit, time_of_visit, first_name, last_name, contact_number, address, school_office, purpose)
        VALUES
        ('$id_number', '$date_of_visit', '$time_of_visit', '$fname', '$lname', '$contact', '$address', '$office', '$purpose')";
    $result = $conn->query($query);

    $conn->close();
    
    return $result ? true : false;
}

?>
