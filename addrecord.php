<?php
// Database configuration
$servername = "localhost";
$username = "root";  // Change this to your database username
$password = "";      // Change this to your database password
$dbname = "sweet_delights";  // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Determine which form was submitted
    if (isset($_POST['form_type'])) {
        $formType = $_POST['form_type'];
        
        // Handle Contact Form
        if ($formType == 'contact') {
            $name = $conn->real_escape_string($_POST['name']);
            $email = $conn->real_escape_string($_POST['email']);
            $message = $conn->real_escape_string($_POST['message']);
            
            $sql = "INSERT INTO contacts (name, email, message, created_at) 
                    VALUES ('$name', '$email', '$message', NOW())";
            
            if ($conn->query($sql) === TRUE) {
                echo "<script>
                        alert('Thank you for contacting us! We will get back to you soon.');
                        window.location.href = 'contact.html';
                      </script>";
            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }
        }
        
        // Handle Order Form
        elseif ($formType == 'order') {
            $fullname = $conn->real_escape_string($_POST['fullname']);
            $cake = $conn->real_escape_string($_POST['cake']);
            $dessert = $conn->real_escape_string($_POST['dessert']);
            $special = $conn->real_escape_string($_POST['special']);
            $quantity = intval($_POST['quantity']);
            $cardNumber = $conn->real_escape_string($_POST['cardNumber']);
            $expiry = $conn->real_escape_string($_POST['expiry']);
            $cvv = $conn->real_escape_string($_POST['cvv']);
            
            // Hash sensitive card information (for security)
            $hashedCard = substr($cardNumber, -4); // Store only last 4 digits
            $hashedCVV = hash('sha256', $cvv); // Hash the CVV
            
            $sql = "INSERT INTO orders (customer_name, cake, dessert, special_combo, quantity, 
                    card_last_four, expiry_date, order_date) 
                    VALUES ('$fullname', '$cake', '$dessert', '$special', $quantity, 
                    '$hashedCard', '$expiry', NOW())";
            
            if ($conn->query($sql) === TRUE) {
                echo "<script>
                        alert('Thank you $fullname! Your order has been placed successfully.');
                        window.location.href = 'index.html';
                      </script>";
            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }
        }
    }
}

$conn->close();
?>




//
For contact.html:
Update the form tag to:
html<form action="AddRecord.php" method="POST">
  <input type="hidden" name="form_type" value="contact">
  <!-- rest of your form fields -->
</form>

//
For order.html:
Update the form tag to:
html<form id="orderForm" action="AddRecord.php" method="POST">
  <input type="hidden" name="form_type" value="order">
  <!-- rest of your form fields -->
</form>

//
You'll also need to remove the onsubmit="confirmOrder(event)"
 from the order form since the PHP will handle the confirmation.//
