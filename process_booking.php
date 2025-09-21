<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Sanitize inputs
  $fullName = htmlspecialchars(trim($_POST['fullName']));
  $email = htmlspecialchars(trim($_POST['email']));
  $checkin = $_POST['checkin'];
  $checkout = $_POST['checkout'];
  $roomId = $_POST['roomSelect'];

  // Basic validation
  if (empty($fullName) || empty($email) || empty($checkin) || empty($checkout) || empty($roomId)) {
    echo "Error: All fields are required.";
    exit;
  }

  if (strtotime($checkout) <= strtotime($checkin)) {
    echo "Error: Check-out date must be after check-in date.";
    exit;
  }

  // Load XML room data
  $rooms = simplexml_load_file('luxury_rooms.xml');
  $selectedRoom = null;

  foreach ($rooms->room as $room) {
    if ((string)$room->id === $roomId) {
      $selectedRoom = $room;
      break;
    }
  }

  if (!$selectedRoom) {
    echo "Error: Invalid room selected.";
    exit;
  }

  // Calculate nights and total price
  $nights = (strtotime($checkout) - strtotime($checkin)) / (60 * 60 * 24);
  $totalPrice = $nights * (int)$selectedRoom->price;

  // Display confirmation
  echo "<div style='max-width:600px;margin:40px auto;padding:25px;background-color:#222;color:#fff;font-family:sans-serif;border-radius:15px;'>";
  echo "<h2>Booking Confirmed</h2>";
  echo "<p>Thank you, <strong>" . htmlspecialchars($fullName) . "</strong>, for booking with us.</p>";
  echo "<ul style='list-style:none;padding-left:0;'>";
  echo "<li><strong>Email:</strong> " . htmlspecialchars($email) . "</li>";
  echo "<li><strong>Room Type:</strong> " . htmlspecialchars($selectedRoom->type) . "</li>";
  echo "<li><strong>Check-in:</strong> " . htmlspecialchars($checkin) . "</li>";
  echo "<li><strong>Check-out:</strong> " . htmlspecialchars($checkout) . "</li>";
  echo "<li><strong>Nights:</strong> " . $nights . "</li>";
  echo "<li><strong>Total Price:</strong> ₹" . $totalPrice . "</li>";
  echo "</ul>";
  echo "<p>We look forward to welcoming you for a luxurious stay!</p>";
  echo "</div>";
} else {
  echo "Invalid request method.";
}

?>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = $_POST['fullName'];
  $email = $_POST['email'];
  $checkin = $_POST['checkin'];
  $checkout = $_POST['checkout'];
  $room = $_POST['roomSelect'];

  // Optional: sanitize inputs
  $name = htmlspecialchars($name);
  $email = htmlspecialchars($email);
  $room = htmlspecialchars($room);

  // Save booking to a file (for demo purposes)
  $booking = "Name: $name\nEmail: $email\nRoom: $room\nCheck-in: $checkin\nCheck-out: $checkout\n---\n";
  file_put_contents("booking.txt", $booking, FILE_APPEND);

  echo "<h2 style='color:#d4af37;'>Thank you, $name! Your booking has been received.</h2>";
} else {
  echo "<h2 style='color:red;'>Invalid request.</h2>";
}
?>
<?php
if (filesize("bookings.csv") == 0) {
  fputcsv($file, ['Timestamp', 'Name', 'Email', 'Guests', 'Room', 'Check-in', 'Check-out']);
}
?>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = htmlspecialchars($_POST['fullName']);
  $email = htmlspecialchars($_POST['email']);
  $checkin = $_POST['checkin'];
  $checkout = $_POST['checkout'];
  $room = htmlspecialchars($_POST['roomSelect']);
  $guests = isset($_POST['guests']) ? htmlspecialchars($_POST['guests']) : 'Not specified';
  $timestamp = date("Y-m-d H:i:s");

  // Prepare data row
  $row = [$timestamp, $name, $email, $guests, $room, $checkin, $checkout];

  // Open or create CSV file
  $file = fopen("bookings.csv", "a");

  // Write row to CSV
  fputcsv($file, $row);

  // Close file
  fclose($file);

  echo "<h2 style='color:#d4af37;'>Thank you, $name! Your booking has been saved to Excel.</h2>";
} else {
  echo "<h2 style='color:red;'>Invalid request.</h2>";
}
?>