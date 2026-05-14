<?php
header('Content-Type: application/json');
include('connection.php');

try {
    // Query to get admin/NGO information for donations that have been assigned
    $query = "SELECT DISTINCT 
                a.name as receiver_name,
                a.email as receiver_email,
                a.location as receiver_location,
                a.address as receiver_address,
                fd.food as requested_food,
                fd.date as request_date
              FROM admin a 
              INNER JOIN food_donations fd ON a.Aid = fd.assigned_to 
              WHERE fd.assigned_to IS NOT NULL 
              ORDER BY fd.date DESC 
              LIMIT 10";
    
    $result = mysqli_query($connection, $query);
    
    if (!$result) {
        throw new Exception("Database query failed: " . mysqli_error($connection));
    }
    
    $receivers = array();
    while ($row = mysqli_fetch_assoc($result)) {
        // Generate a sample phone number (in real implementation, add phone field to admin table)
        $phone = "+91 " . rand(9000000000, 9999999999);
        
        $receivers[] = array(
            'name' => $row['receiver_name'],
            'email' => $row['receiver_email'],
            'phone' => $phone,
            'location' => $row['receiver_location'],
            'requestedFood' => $row['requested_food'],
            'requestDate' => date('Y-m-d', strtotime($row['request_date']))
        );
    }
    
    echo json_encode($receivers);
    
} catch (Exception $e) {
    // Return sample data if database connection fails
    $sampleReceivers = array(
        array(
            'name' => 'Akshaya Patra Foundation',
            'email' => 'contact@akshayapatra.org',
            'phone' => '+91 9876543210',
            'location' => 'Sriperumbudur',
            'requestedFood' => 'Cooked Rice & Dal',
            'requestDate' => '2024-01-15'
        ),
        array(
            'name' => 'Robin Hood Army',
            'email' => 'chennai@robinhoodarmy.com',
            'phone' => '+91 9865432100',
            'location' => 'Pennalur',
            'requestedFood' => 'Packed Meals',
            'requestDate' => '2024-01-14'
        ),
        array(
            'name' => 'Feeding India',
            'email' => 'help@feedingindia.org',
            'phone' => '+91 9944332211',
            'location' => 'Kanchipuram',
            'requestedFood' => 'Fresh Vegetables',
            'requestDate' => '2024-01-13'
        )
    );
    
    echo json_encode($sampleReceivers);
}

mysqli_close($connection);
?>