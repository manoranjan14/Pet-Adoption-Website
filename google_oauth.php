<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include('includes/dbconn.php');

// ==========================================
// Google OAuth Configuration (from .env)
// ==========================================
$client_id = env('GOOGLE_CLIENT_ID');
$client_secret = env('GOOGLE_CLIENT_SECRET');
$redirect_uri = "http://" . $_SERVER['HTTP_HOST'] . "/pet/google_oauth.php";

if (!isset($_GET['code'])) {
    // Step 1: Redirect to Google
    $auth_url = "https://accounts.google.com/o/oauth2/v2/auth?scope=" . urlencode("email profile") . "&redirect_uri=" . urlencode($redirect_uri) . "&response_type=code&client_id=" . $client_id . "&access_type=online";
    header("Location: $auth_url");
    exit();
} else {
    // Step 2: Swap authorization code for token
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "https://oauth2.googleapis.com/token");
    curl_setopt($ch, CURLOPT_POST, TRUE);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
        'client_id' => $client_id,
        'client_secret' => $client_secret,
        'redirect_uri' => $redirect_uri,
        'grant_type' => 'authorization_code',
        'code' => $_GET['code']
    ]));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE); // for local testing
    $response = curl_exec($ch);
    $token_data = json_decode($response, true);
    curl_close($ch);

    if (isset($token_data['access_token'])) {
        // Step 3: Fetch user profile
        $ch2 = curl_init();
        curl_setopt($ch2, CURLOPT_URL, "https://www.googleapis.com/oauth2/v2/userinfo");
        curl_setopt($ch2, CURLOPT_HTTPHEADER, ["Authorization: Bearer " . $token_data['access_token']]);
        curl_setopt($ch2, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch2, CURLOPT_SSL_VERIFYPEER, FALSE);
        $user_data = json_decode(curl_exec($ch2), true);
        curl_close($ch2);

        if (isset($user_data['email'])) {
            $email = $user_data['email'];
            $name = $user_data['name'];
            
            // Generate a safe username from the email handle
            $base_username = current(explode('@', $email));
            
            // Check if user exists
            $stmt = $con->prepare("SELECT id, name, username FROM userinfo WHERE email = ?");
            if ($stmt) {
                $stmt->bind_param("s", $email);
                $stmt->execute();
                $result = $stmt->get_result();
                
                if ($result->num_rows > 0) {
                    // Login Existing User
                    $user = $result->fetch_assoc();
                    $_SESSION['id'] = $user['id'];
                    $_SESSION['username1'] = $user['username'];
                    $_SESSION['name'] = $user['name'];
                    
                    $_SESSION['toast_msg'] = "Welcome back via Google!";
                    $_SESSION['toast_type'] = "success";
                } else {
                    // Register New User
                    $hashed_pass = password_hash(bin2hex(random_bytes(10)), PASSWORD_DEFAULT); // random unused password
                    $insert_stmt = $con->prepare("INSERT INTO userinfo (name, username, email, password) VALUES (?, ?, ?, ?)");
                    $insert_stmt->bind_param("ssss", $name, $base_username, $email, $hashed_pass);
                    if ($insert_stmt->execute()) {
                        $_SESSION['id'] = $insert_stmt->insert_id;
                        $_SESSION['username1'] = $base_username;
                        $_SESSION['name'] = $name;
                        $_SESSION['toast_msg'] = "Successfully registered via Google!";
                        $_SESSION['toast_type'] = "success";
                    } else {
                        $_SESSION['toast_msg'] = "Failed to create Google account.";
                        $_SESSION['toast_type'] = "error";
                    }
                    $insert_stmt->close();
                }
                $stmt->close();
            } else {
                $_SESSION['toast_msg'] = "Database error trying to access Google account.";
                $_SESSION['toast_type'] = "error";
            }
        } else {
            $_SESSION['toast_msg'] = "Could not fetch email from Google.";
            $_SESSION['toast_type'] = "error";
        }
    } else {
        $_SESSION['toast_msg'] = "Google Authentication Failed.";
        $_SESSION['toast_type'] = "error";
    }
    
    header("Location: index.php");
    exit();
}
?>
