<?php
session_start();
require_once 'db_config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'therapist') {
    header('Location: login.html');
    exit;
}

// Fetch appointments
$appointments = [];
$stmt = $conn->prepare("SELECT a.id, a.service, a.appointment_date, a.status, u.full_name FROM appointments a JOIN users u ON a.client_id = u.id WHERE a.therapist_id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $appointments[] = $row;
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

// Fetch clients for messaging
$clients = [];
$result = $conn->query("SELECT id, full_name FROM users WHERE role = 'client'");
while ($row = $result->fetch_assoc()) {
    $clients[] = $row;
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Therapist Dashboard</title>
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

    .form-group select, .form-group textarea {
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

    .appointments, .messages {
      margin-top: 20px;
      padding: 20px;
      background-color: #e8f5e9;
      border-radius: 10px;
    }

    .appointment, .message {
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
    
    <h2>Appointments</h2>
    <div class="appointments">
      <?php if (empty($appointments)): ?>
        <p>No appointments yet.</p>
      <?php else: ?>
        <?php foreach ($appointments as $appointment): ?>
          <div class="appointment">
            <p><strong>Client:</strong> <?php echo htmlspecialchars($appointment['full_name']); ?></p>
            <p><strong>Service:</strong> <?php echo htmlspecialchars($appointment['service']); ?></p>
            <p><strong>Date:</strong> <?php echo $appointment['appointment_date']; ?></p>
            <p><strong>Status:</strong> <?php echo $appointment['status']; ?></p>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <h2>Messages</h2>
    <form id="message-form" action="send_message.php" method="POST">
      <div class="form-group">
        <label for="receiver_id">Send to Client</label>
        <select id="receiver_id" name="receiver_id" required>
          <option value="">Choose a client</option>
          <?php foreach ($clients as $client): ?>
            <option value="<?php echo $client['id']; ?>"><?php echo htmlspecialchars($client['full_name']); ?></option>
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
      <h3>Received Messages</h3>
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
      const messageForm = document.getElementById('message-form');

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
            location.reload();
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