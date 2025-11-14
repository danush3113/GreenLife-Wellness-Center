<?php
session_start();
require_once 'db_config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.html');
    exit;
}

// Fetch inquiries
$inquiries = [];
$result = $conn->query("SELECT * FROM contact_inquiries ORDER BY submitted_at DESC");
while ($row = $result->fetch_assoc()) {
    $inquiries[] = $row;
}

// Fetch users (for admin/therapist management)
$users = [];
$result = $conn->query("SELECT id, username, role, email, full_name FROM users WHERE role IN ('admin', 'therapist')");
while ($row = $result->fetch_assoc()) {
    $users[] = $row;
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard - GreenLife Wellness Center</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Arial', sans-serif;
    }

    body {
      background-color: #f4f7f6;
      padding: 20px;
    }

    .dashboard-container {
      max-width: 1200px;
      margin: 0 auto;
      background-color: #ffffff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    h1, h2 {
      color: #1b5e20;
      margin-bottom: 20px;
    }

    .form-group {
      margin-bottom: 20px;
    }

    .form-group label {
      display: block;
      color: #424242;
      font-weight: bold;
      margin-bottom: 8px;
    }

    .form-group input {
      width: 100%;
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 1rem;
      transition: border-color 0.3s ease;
    }

    .form-group input:focus {
      border-color: #2e7d32;
      outline: none;
    }

    .error {
      color: #d32f2f;
      font-size: 0.9rem;
      margin-top: 5px;
      display: none;
    }

    button {
      padding: 12px 24px;
      background-color: #2e7d32;
      color: #ffffff;
      border: none;
      border-radius: 6px;
      font-size: 1.1rem;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    button:hover {
      background-color: #1b5e20;
    }

    .section {
      margin-top: 30px;
      padding: 20px;
      background-color: #e8f5e9;
      border-radius: 8px;
    }

    .inquiries, .users {
      margin-top: 20px;
    }

    .inquiry, .user {
      padding: 15px;
      border-bottom: 1px solid #ddd;
    }

    .inquiry:last-child, .user:last-child {
      border-bottom: none;
    }

    .logout {
      display: inline-block;
      margin-top: 20px;
      color: #2e7d32;
      text-decoration: none;
      font-weight: bold;
    }

    .logout:hover {
      color: #1b5e20;
    }

    @media (max-width: 768px) {
      .dashboard-container {
        padding: 20px;
      }
      button {
        width: 100%;
      }
    }
  </style>
</head>
<body>
  <div class="dashboard-container">
    <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
    
    <div class="section">
      <h2>Add Admin</h2>
      <form id="admin-form" action="add_admin.php" method="POST">
        <div class="form-group">
          <label for="admin_full_name">Full Name</label>
          <input type="text" id="admin_full_name" name="full_name" required>
          <div class="error" id="admin_full_name_error"></div>
        </div>
        <div class="form-group">
          <label for="admin_username">Username</label>
          <input type="text" id="admin_username" name="username" required>
          <div class="error" id="admin_username_error"></div>
        </div>
        <div class="form-group">
          <label for="admin_email">Email</label>
          <input type="email" id="admin_email" name="email" required>
          <div class="error" id="admin_email_error"></div>
        </div>
        <div class="form-group">
          <label for="admin_password">Password</label>
          <input type="password" id="admin_password" name="password" required>
          <div class="error" id="admin_password_error"></div>
        </div>
        <button type="submit">Add Admin</button>
      </form>
    </div>

    <div class="section">
      <h2>Add Therapist</h2>
      <form id="therapist-form" action="add_therapist.php" method="POST">
        <div class="form-group">
          <label for="therapist_full_name">Full Name</label>
          <input type="text" id="therapist_full_name" name="full_name" required>
          <div class="error" id="therapist_full_name_error"></div>
        </div>
        <div class="form-group">
          <label for="therapist_username">Username</label>
          <input type="text" id="therapist_username" name="username" required>
          <div class="error" id="therapist_username_error"></div>
        </div>
        <div class="form-group">
          <label for="therapist_email">Email</label>
          <input type="email" id="therapist_email" name="email" required>
          <div class="error" id="therapist_email_error"></div>
        </div>
        <div class="form-group">
          <label for="therapist_password">Password</label>
          <input type="password" id="therapist_password" name="password" required>
          <div class="error" id="therapist_password_error"></div>
        </div>
        <button type="submit">Add Therapist</button>
      </form>
    </div>

    <div class="section users">
      <h2>Manage Users</h2>
      <?php if (empty($users)): ?>
        <p>No admins or therapists found.</p>
      <?php else: ?>
        <?php foreach ($users as $user): ?>
          <div class="user">
            <p><strong>Full Name:</strong> <?php echo htmlspecialchars($user['full_name']); ?></p>
            <p><strong>Username:</strong> <?php echo htmlspecialchars($user['username']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
            <p><strong>Role:</strong> <?php echo htmlspecialchars($user['role']); ?></p>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <div class="section inquiries">
      <h2>Contact Inquiries</h2>
      <?php if (empty($inquiries)): ?>
        <p>No inquiries yet.</p>
      <?php else: ?>
        <?php foreach ($inquiries as $inquiry): ?>
          <div class="inquiry">
            <p><strong>Name:</strong> <?php echo htmlspecialchars($inquiry['name']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($inquiry['email']); ?></p>
            <p><strong>Message:</strong> <?php echo htmlspecialchars($inquiry['message']); ?></p>
            <p><small><?php echo $inquiry['submitted_at']; ?></small></p>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <a href="logout.php" class="logout">Logout</a>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const adminForm = document.getElementById('admin-form');
      const therapistForm = document.getElementById('therapist-form');

      const validateForm = (form, prefix) => {
        const fullName = document.getElementById(`${prefix}_full_name`);
        const username = document.getElementById(`${prefix}_username`);
        const email = document.getElementById(`${prefix}_email`);
        const password = document.getElementById(`${prefix}_password`);
        const fullNameError = document.getElementById(`${prefix}_full_name_error`);
        const usernameError = document.getElementById(`${prefix}_username_error`);
        const emailError = document.getElementById(`${prefix}_email_error`);
        const passwordError = document.getElementById(`${prefix}_password_error`);

        let hasError = false;
        fullNameError.style.display = 'none';
        usernameError.style.display = 'none';
        emailError.style.display = 'none';
        passwordError.style.display = 'none';

        if (!fullName.value.trim()) {
          fullNameError.textContent = 'Full name is required';
          fullNameError.style.display = 'block';
          hasError = true;
        }
        if (!username.value.trim()) {
          usernameError.textContent = 'Username is required';
          usernameError.style.display = 'block';
          hasError = true;
        }
        if (!email.value.trim() || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value)) {
          emailError.textContent = 'Valid email is required';
          emailError.style.display = 'block';
          hasError = true;
        }
        if (password.value.length < 6) {
          passwordError.textContent = 'Password must be at least 6 characters';
          passwordError.style.display = 'block';
          hasError = true;
        }
        return !hasError;
      };

      adminForm.addEventListener('submit', (e) => {
        e.preventDefault();
        if (!validateForm(adminForm, 'admin')) return;

        const formData = new FormData(adminForm);
        fetch('add_admin.php', {
          method: 'POST',
          body: formData
        })
        .then(response => {
          if (!response.ok) {
            throw new Error(`HTTP error! Status: ${response.status}`);
          }
          return response.text();
        })
        .then(text => {
          try {
            const data = JSON.parse(text);
            alert(data.message);
            if (data.status === 'success') {
              adminForm.reset();
              window.location.reload(); // Refresh to show new user
            }
          } catch (e) {
            console.error('Invalid JSON:', text);
            alert('Server error: Invalid response format');
          }
        })
        .catch(error => {
          console.error('Fetch error:', error);
          alert('An error occurred: ' + error.message);
        });
      });

      therapistForm.addEventListener('submit', (e) => {
        e.preventDefault();
        if (!validateForm(therapistForm, 'therapist')) return;

        const formData = new FormData(therapistForm);
        fetch('add_therapist.php', {
          method: 'POST',
          body: formData
        })
        .then(response => {
          if (!response.ok) {
            throw new Error(`HTTP error! Status: ${response.status}`);
          }
          return response.text();
        })
        .then(text => {
          try {
            const data = JSON.parse(text);
            alert(data.message);
            if (data.status === 'success') {
              therapistForm.reset();
              window.location.reload();
            }
          } catch (e) {
            console.error('Invalid JSON:', text);
            alert('Server error: Invalid response format');
          }
        })
        .catch(error => {
          console.error('Fetch error:', error);
          alert('An error occurred: ' + error.message);
        });
      });
    });
  </script>
</body>
</html>