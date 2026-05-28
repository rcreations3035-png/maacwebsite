<?php

header("Content-Type: application/json");

// Receive JSON
$json = file_get_contents("php://input");
$data = json_decode($json, true);

echo json_encode([
   "status" => true,
   "received" => $data
]);

exit;



// Debug check
if (!$data) {
    echo json_encode([
        "status" => false,
        "message" => "No data received",
        "raw" => $json
    ]);
    exit;
}

/*
|--------------------------------------------------------------------------
| CENTER DATA
|--------------------------------------------------------------------------
*/

$centers = [

    "1439" => [
         "centre_id": 1439,
        "centre_name": "CHANDIGARH TRICITY-SECTOR 34 A",
        "centre_display_name": "CHANDIGARH TRICITY-SECTOR 34 A",
        "centre_address1": "SECTOR-34A, S.C.O. 26-27",
        "centre_address2": "3RD FLOOR, NEXT TO PASSPORT OFFICE, CHANDIGARH",
        "centre_head_name": "Manish Kumar",
        "centre_contact_no": "7814502266",
        "sap_code": "CL-1001828",
        "country_id": 1,
        "country_name": "INDIA",
        "state_id": 171,
        "state_name": "CHANDIGARH",
        "city_id": 401,
        "city_name": "CHANDIGARH",
        "pincode": "160022",
        "email_id": "varunr_bp@maacmail.com",
        "courses": [
            {
                "course_id": 324,
                "course_name": "VFX"
            },
            {
                "course_id": 391,
                "course_name": "Broadcast"
            },
            {
                "course_id": 632,
                "course_name": "AVGC"
            },
            {
                "course_id": 734,
                "course_name": "Short Term Courses"
            },
            {
                "course_id": 741,
                "course_name": "Gaming and ID"
            },
            {
                "course_id": 445,
                "course_name": "3D Animation"
            },
            {
                "course_id": 652,
                "course_name": "Film Making"
            },
            {
                "course_id": 740,
                "course_name": "Digital Content Creation"
            },
            {
                "course_id": 742,
                "course_name": "GEN AI"
            }
        ]
    ],

    "403" => [
        "center_id" => 403,
        "city_id" => 401,
        "centre_name": "CHANDIGARH TRICITY-SECTOR 17 D",
        "centre_display_name": "CHANDIGARH TRICITY-SECTOR 17 D",
        "centre_address1": "76-77-78-79 2ND FLOOR, ABOVE DEEPAK RADIO,",
        "centre_address2": "NEAR MAIN FOUNTAIN, SECTOR 17 D,, CHANDIGARH",
        "centre_head_name": "Manish  kumar ",
        "centre_contact_no": "7696007577",
        "sap_code": "CL-1002317",
        "country_id": 1,
        "country_name": "INDIA",
        "state_id": 171,
        "state_name": "CHANDIGARH",
        "city_name": "CHANDIGARH",
        "pincode": "160017",
        "email_id": "varunr_bp@maacmail.com",
         "courses": [
            {
                "course_id": 324,
                "course_name": "VFX"
            },
            {
                "course_id": 391,
                "course_name": "Broadcast"
            },
            {
                "course_id": 632,
                "course_name": "AVGC"
            },
            {
                "course_id": 734,
                "course_name": "Short Term Courses"
            },
            {
                "course_id": 741,
                "course_name": "Gaming and ID"
            },
            {
                "course_id": 445,
                "course_name": "3D Animation"
            },
            {
                "course_id": 652,
                "course_name": "Film Making"
            },
            {
                "course_id": 740,
                "course_name": "Digital Content Creation"
            },
            {
                "course_id": 742,
                "course_name": "GEN AI"
            }
        ]
    
    ],

    "682" => [
        "center_id" => 682,
        "centre_name": "MOHALI-AIRPORT ROAD",
        "centre_display_name": "MOHALI-AIRPORT ROAD",
        "centre_address1": "VICTORY TOWER, 1st FLOOR, PM6V+J95, PHASE 8B, ",
        "centre_address2": "INDUSTRIAL AREA, SECTOR 74 SAHIBZADA AJIT NAGAR,, S.A.S. Nagar (Mohali)",
        "centre_head_name": "Manish Kumar",
        "centre_contact_no": "7303658358/-/-",
        "sap_code": "CL-1003842",
        "country_id": 1,
        "country_name": "INDIA",
        "state_id": 165,
        "state_name": "PUNJAB",
        "city_id": 2791,
        "city_name": "S.A.S. Nagar (Mohali)",
        "pincode": "140307",
        "email_id": "varunr_bp@maacmail.com",
        "courses": [
            {
                "course_id": 324,
                "course_name": "VFX"
            },
            {
                "course_id": 391,
                "course_name": "Broadcast"
            },
            {
                "course_id": 632,
                "course_name": "AVGC"
            },
            {
                "course_id": 734,
                "course_name": "Short Term Courses"
            },
            {
                "course_id": 741,
                "course_name": "Gaming and ID"
            },
            {
                "course_id": 445,
                "course_name": "3D Animation"
            },
            {
                "course_id": 652,
                "course_name": "Film Making"
            },
            {
                "course_id": 740,
                "course_name": "Digital Content Creation"
            },
            {
                "course_id": 742,
                "course_name": "GEN AI"
            }
        ]
    ]
];

/*
|--------------------------------------------------------------------------
| SELECTED CENTER
|--------------------------------------------------------------------------
*/

$selected_center = $data['center'] ?? "";

if (!isset($centers[$selected_center])) {

    echo json_encode([
        "status" => false,
        "message" => "Invalid center selected"
    ]);


}

$center_data = $centers[$selected_center];



/*
|--------------------------------------------------------------------------
| API REQUEST BODY
|--------------------------------------------------------------------------
*/

$request_body = [

    "I_Brand_ID" => 104,

    "S_First_Name" => $data['first_name'] ?? "",

    "S_Email_ID" => $data['email'] ?? "",

    "S_Mobile_No" => $data['mobile'] ?? "",

    "I_CourseEnquiryMaster_ID" => $data['course'] ?? "",

    "I_Pref_State_ID" => $center_data['state_id'],

    "I_City_ID" => $center_data['city_code'],

    "I_Pref_Center_ID" => $center_data['center_id'],

    "S_P_Source" => "Center",

    "S_S_Source" => $center_data['sap_code'],

    // Extra JSON Data
    "center_details" => [
        "center_name" => $center_data['center_name'],
        "address" => $center_data['address'],
        "city_code" => $center_data['city_code']
    ]
];

/*
|--------------------------------------------------------------------------
| API CALL
|--------------------------------------------------------------------------
*/

$api_url = "https://aptrack.online/aptrack-api-prod/api/crm/save-studentenquiry-rootle";

$headers = [
    "X-Username: SUPER_LEAP",
    "X-Auth-Key: QThgeitByaNkGllKeZYzBPNo2eHDshOw",
    "Content-Type: application/json"
];

$ch = curl_init();

curl_setopt($ch, CURLOPT_URL, $api_url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($request_body));
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

$response = curl_exec($ch);

$error = curl_error($ch);

curl_close($ch);

/*
|--------------------------------------------------------------------------
| RESPONSE
|--------------------------------------------------------------------------
*/

if ($error) {

    echo json_encode([
        "status" => false,
        "message" => $error
    ]);

} else {

    echo $response;
}

?>