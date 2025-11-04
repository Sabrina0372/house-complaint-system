<?php
// Simple session simulation - in real project you'll use proper sessions
$username = "tenant1";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tenant Dashboard - House Complaint System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        /* Header Styles */
        .header {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            display: flex;
            justify-content: between;
            align-items: center;
        }

        .header h1 {
            color: #333;
            font-size: 1.8rem;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logout-btn {
            background: #dc3545;
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
        }

        .logout-btn:hover {
            background: #c82333;
        }

        /* Main Content */
        .main-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        /* Complaint Form */
        .complaint-form {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .complaint-form h2 {
            margin-bottom: 20px;
            color: #333;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #555;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #e1e1e1;
            border-radius: 5px;
            font-size: 1rem;
        }

        .form-group textarea {
            height: 120px;
            resize: vertical;
        }

        .submit-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 5px;
            font-size: 1.1rem;
            cursor: pointer;
            width: 100%;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }

        /* Complaint History */
        .complaint-history {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .complaint-history h2 {
            margin-bottom: 20px;
            color: #333;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }

        .complaint-list {
            max-height: 400px;
            overflow-y: auto;
        }

        .complaint-item {
            border: 1px solid #e1e1e1;
            border-radius: 5px;
            padding: 15px;
            margin-bottom: 10px;
            background: #f8f9fa;
        }

        .complaint-item h4 {
            color: #333;
            margin-bottom: 5px;
        }

        .complaint-meta {
            display: flex;
            justify-content: space-between;
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 10px;
        }

        .status {
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 0.8rem;
            font-weight: bold;
        }

        .status-pending { background: #fff3cd; color: #856404; }
        .status-in-progress { background: #cce7ff; color: #004085; }
        .status-resolved { background: #d4edda; color: #155724; }

        /* Responsive */
        @media (max-width: 768px) {
            .main-content {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>👤 Tenant Dashboard</h1>
            <div class="user-info">
                <span>Welcome, <strong><?php echo $username; ?></strong></span>
                <a href="../index.html" class="logout-btn">Logout</a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Complaint Form -->
            <div class="complaint-form">
                <h2>Submit New Complaint</h2>
                <form action="submit_complaint.php" method="POST">
                    <div class="form-group">
                        <label for="complaintTitle">Complaint Title:</label>
                        <input type="text" id="complaintTitle" name="title" placeholder="e.g., Water leakage in bathroom" required>
                    </div>

                    <div class="form-group">
                        <label for="complaintType">Complaint Type:</label>
                        <select id="complaintType" name="type" required>
                            <option value="">Select Type</option>
                            <option value="electrical">Electrical</option>
                            <option value="plumbing">Plumbing</option>
                            <option value="carpentry">Carpentry</option>
                            <option value="cleaning">Cleaning</option>
                            <option value="painting">Painting</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="complaintDescription">Description:</label>
                        <textarea id="complaintDescription" name="description" placeholder="Describe your complaint in detail..." required></textarea>
                    </div>

                    <div class="form-group">
                        <label for="urgency">Urgency Level:</label>
                        <select id="urgency" name="urgency" required>
                            <option value="low">Low</option>
                            <option value="medium" selected>Medium</option>
                            <option value="high">High</option>
                            <option value="emergency">Emergency</option>
                        </select>
                    </div>

                    <button type="submit" class="submit-btn">Submit Complaint</button>
                </form>
            </div>

            <!-- Complaint History -->
            <div class="complaint-history">
                <h2>Your Complaint History</h2>
                <div class="complaint-list">
                    <!-- Sample Complaint 1 -->
                    <div class="complaint-item">
                        <h4>Water leakage in bathroom</h4>
                        <div class="complaint-meta">
                            <span>Type: Plumbing</span>
                            <span>Submitted: 2024-01-15</span>
                        </div>
                        <p>Water is leaking from the ceiling in the bathroom, causing damage to the floor.</p>
                        <div class="complaint-meta">
                            <span>Urgency: <strong>High</strong></span>
                            <span class="status status-in-progress">In Progress</span>
                        </div>
                    </div>

                    <!-- Sample Complaint 2 -->
                    <div class="complaint-item">
                        <h4>Bedroom light not working</h4>
                        <div class="complaint-meta">
                            <span>Type: Electrical</span>
                            <span>Submitted: 2024-01-10</span>
                        </div>
                        <p>The main light in the bedroom stopped working suddenly.</p>
                        <div class="complaint-meta">
                            <span>Urgency: <strong>Medium</strong></span>
                            <span class="status status-resolved">Resolved</span>
                        </div>
                    </div>

                    <!-- Sample Complaint 3 -->
                    <div class="complaint-item">
                        <h4>Kitchen cabinet repair</h4>
                        <div class="complaint-meta">
                            <span>Type: Carpentry</span>
                            <span>Submitted: 2024-01-08</span>
                        </div>
                        <p>Kitchen cabinet door is broken and needs replacement.</p>
                        <div class="complaint-meta">
                            <span>Urgency: <strong>Low</strong></span>
                            <span class="status status-pending">Pending</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Simple form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const title = document.getElementById('complaintTitle').value;
            const type = document.getElementById('complaintType').value;
            const description = document.getElementById('complaintDescription').value;
            
            if (!title || !type || !description) {
                e.preventDefault();
                alert('Please fill all required fields!');
                return;
            }
            
            alert('Complaint submitted successfully!');
        });
    </script>
</body>
</html>