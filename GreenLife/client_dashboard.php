<?php
session_start();
require_once 'db_config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'client') {
    header('Location: login.html');
    exit;
}

// Fetch therapists for appointment booking
$therapists = [];
$result = $conn->query("SELECT id, full_name FROM users WHERE role = 'therapist'");
while ($row = $result->fetch_assoc()) {
    $therapists[] = $row;
}

// Fetch messages
$messages = [];
$stmt = $conn->prepare("SELECT m.message, m.sent_at, u.full_name FROM messages m JOIN users u ON m.sender_id = u.id WHERE m.receiver_id = ? ORDER BY m.sent_at DESC");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $messages[] = $row;
}
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Client Dashboard</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: Arial, sans-serif;
    }

    body {
      background-color: #f4f4f4;
      padding: 20px;
    }

    .dashboard-container {
      max-width: 1200px;
      margin: 0 auto;
      background-color: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    h1, h2 {
      color: #1b5e20;
      margin-bottom: 20px;
    }

    .form-group {
      margin-bottom: 15px;
    }

    .form-group label {
      display: block;
      color: #424242;
      margin-bottom: 5px;
    }

    .form-group select, .form-group input, .form-group textarea {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-size: 1rem;
    }

    .form-group textarea {
      resize: vertical;
    }

    button {
      padding: 12px;
      background-color: #2e7d32;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    button:hover {
      background-color: #1b5e20;
    }

    .messages {
      margin-top: 20px;
      padding: 20px;
      background-color: #e8f5e9;
      border-radius: 10px;
    }

    .message {
      margin-bottom: 10px;
      padding: 10px;
      border-bottom: 1px solid #ccc;
    }

    @media (max-width: 480px) {
      .dashboard-container {
        padding: 15px;
      }
    }
  </style>
</head>
<body>
  <div class="dashboard-container">
    <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
    
    <h2>Book Appointment</h2>
    <form id="appointment-form" action="book_appointment.php" method="POST">
      <div class="form-group">
        <label for="therapist_id">Select Therapist</label>
        <select id="therapist_id" name="therapist_id" required>
          <option value="">Choose a therapist</option>
          <?php foreach ($therapists as $therapist): ?>
            <option value="<?php echo $therapist['id']; ?>"><?php echo htmlspecialchars($therapist['full_name']); ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label for="service">Service</label>
        <select id="service" name="service" required>
          <option value="">Choose a service</option>
          <option value="Ayurvedic Therapy">Ayurvedic Therapy</option>
          <option value="Yoga & Meditation">Yoga & Meditation</option>
          <option value="Nutrition Consultation">Nutrition Consultation</option>
          <option value="Physiotherapy">Physiotherapy</option>
          <option value="Massage Therapy">Massage Therapy</option>
          <option value="Wellness Programs">Wellness Programs</option>
        </select>
      </div>
      <div class="form-group">
        <label for="appointment_date">Preferred Date</label>
        <input type="date" id="appointment_date" name="appointment_date" required>
      </div>
      <button type="submit">Book Appointment</button>
    </form>

    <h2>Messages</h2>
    <form id="message-form" action="send_message.php" method="POST">
      <div class="form-group">
        <label for="receiver_id">Send to Therapist</label>
        <select id="receiver_id" name="receiver_id" required>
          <option value="">Choose a therapist</option>
          <?php foreach ($therapists as $therapist): ?>
            <option value="<?php echo $therapist['id']; ?>"><?php echo htmlspecialchars($therapist['full_name']); ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label for="message">Message</label>
        <textarea id="message" name="message" rows="4" required></textarea>
      </div>
      <button type="submit">Send Message</button>
    </form>

    <div class="messages">
      <h3>Your Messages</h3>
      <?php if (empty($messages)): ?>
        <p>No messages yet.</p>
      <?php else: ?>
        <?php foreach ($messages as $message): ?>
          <div class="message">
            <p><strong><?php echo htmlspecialchars($message['full_name']); ?>:</strong> <?php echo htmlspecialchars($message['message']); ?></p>
            <p><small><?php echo $message['sent_at']; ?></small></p>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <a href="logout.php">Logout</a>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const appointmentForm = document.getElementById('appointment-form');
      const messageForm = document.getElementById('message-form');

      appointmentForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const formData = new FormData(appointmentForm);
        fetch('book_appointment.php', {
          method: 'POST',
          body: formData
        })
        .then(response => response.json())
        .then(data => {
          alert(data.message);
          if (data.status === 'success') {
            appointmentForm.reset();
          }
        })
        .catch(error => {
          alert('An error occurred: ' + error.message);
        });
      });

      messageForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const formData = new FormData(messageForm);
        fetch('send_message.php', {
          method: 'POST',
          body: formData
        })
        .then(response => response.json())
        .then(data => {
          alert(data.message);
          if (data.status === 'success') {
            messageForm.reset();
            location.reload(); // Refresh to show new message
          }
        })
        .catch(error => {
          alert('An error occurred: ' + error.message);
        });
      });
    });
  </script>
</body>
</html>