<?php
header('Content-Type: application/json');
include 'db.php'; 
if ($db_connection_error) {
    echo json_encode(["status" => "error", "message" => $db_connection_error]);
    exit(); 
}
if ($conn === null) {
    echo json_encode(["status" => "error", "message" => "Database connection object is null."]);
    exit();
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $full_name      = $_POST['fullName']      ?? '';
    $mobile_number  = $_POST['mobileNumber']  ?? '';
    $email          = $_POST['email']         ?? '';
    $state          = $_POST['state']         ?? '';
    $city           = $_POST['city']          ?? '';
    $product_type   = $_POST['productType']   ?? '';
    $description    = $_POST['description']   ?? '';
    $urgency_level  = $_POST['urgencyLevel']  ?? '';

    // Server-side validation
    if (empty($full_name) || empty($mobile_number) || empty($email) || empty($state) || empty($city)) {
        echo json_encode(["status" => "error", "message" => "Required fields (name, mobile, email, state, city) are missing."]);
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO inquiries (name, mobile, email, state, city, product_type, description, urgency) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    
    if ($stmt === false) {
        echo json_encode(["status" => "error", "message" => "Prepare failed (Check column names): " . $conn->error]);
        exit();
    }
    
    $stmt->bind_param("ssssssss", $full_name, $mobile_number, $email, $state, $city, $product_type, $description, $urgency_level);

    if ($stmt->execute()) {

        $adminEmail = "admin@infinitytechnosolution.com"; 

        $subjectAdmin = "New Inquiry Received from " . $full_name;

        $messageAdmin  = "A new inquiry has been received:\r\n\r\n";
        $messageAdmin .= "Name: $full_name\r\n";
        $messageAdmin .= "Mobile: $mobile_number\r\n";
        $messageAdmin .= "Email: $email\r\n";
        $messageAdmin .= "State: $state\r\n";
        $messageAdmin .= "City: $city\r\n";
        $messageAdmin .= "Product Type: $product_type\r\n";
        $messageAdmin .= "Description: $description\r\n";
        $messageAdmin .= "Urgency: $urgency_level\r\n\r\n";
        $messageAdmin .= "Please check the admin dashboard for more details.";

        // 4. Headers
        $headersAdmin  = "From: admin@infinitytechnosolution.com\r\n"; 
        $headersAdmin .= "Reply-To: $email\r\n";

        // 5. Email send only admin
        @mail($adminEmail, $subjectAdmin, $messageAdmin, $headersAdmin);

        // JSON response send to the Frontend
        echo json_encode(["status" => "success", "message" => "Inquiry submitted successfully!"]);

    } else {
        echo json_encode(["status" => "error", "message" => "Execute failed: " . $stmt->error]);
    }

    $stmt->close();
    $conn->close();

} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method."]);
}
?>
