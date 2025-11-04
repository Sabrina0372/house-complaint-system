<?php
// Simple session simulation
$username = "admin1";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - House Complaint System</title>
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
            max-width: 1400px;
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
            justify-content: space-between;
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

        /* Stats Cards */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: center;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 10px;
        }

        .stat-label {
            color: #666;
            font-size: 1rem;
        }

        /* Main Content */
        .main-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        /* Complaints Table */
        .complaints-section {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .section-header h2 {
            color: #333;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }

        .refresh-btn {
            background: #28a745;
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e1e1e1;
        }

        th {
            background: #f8f9fa;
            font-weight: bold;
            color: #333;
        }

        .status {
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: bold;
        }

        .status-pending { background: #fff3cd; color: #856404; }
        .status-assigned { background: #cce7ff; color: #004085; }
        .status-in-progress { background: #ffeaa7; color: #e17055; }
        .status-resolved { background: #d4edda; color: #155724; }

        .action-btn {
            padding: 5px 10px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            font-size: 0.8rem;
        }

        .assign-btn { background: #17a2b8; color: white; }
        .view-btn { background: #6c757d; color: white; }

        /* Quick Actions */
        .quick-actions {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .action-buttons {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .action-button {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
            text-align: center;
            text-decoration: none;
            display: block;
        }

        .action-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .stats-container {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .main-content {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .stats-container {
                grid-template-columns: 1fr;
            }
            
            .action-buttons {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>👑 Admin Dashboard</h1>
            <div class="user-info">
                <span>Welcome, <strong><?php echo $username; ?></strong></span>
                <a href="../index.html" class="logout-btn">Logout</a>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-number">12</div>
                <div class="stat-label">Total Complaints</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">5</div>
                <div class="stat-label">Pending</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">4</div>
                <div class="stat-label">In Progress</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">3</div>
                <div class="stat-label">Resolved</div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Recent Complaints -->
            <div class="complaints-section">
                <div class="section-header">
                    <h2>Recent Complaints</h2>
                    <button class="refresh-btn">Refresh</button>
                </div>
                
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tenant</th>
                            <th>Complaint</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>#001</td>
                            <td>tenant1</td>
                            <td>Water leakage in bathroom</td>
                            <td>Plumbing</td>
                            <td><span class="status status-pending">Pending</span></td>
                            <td>
                                <button class="action-btn assign-btn">Assign</button>
                                <button class="action-btn view-btn">View</button>
                            </td>
                        </tr>
                        <tr>
                            <td>#002</td>
                            <td>tenant2</td>
                            <td>Kitchen light not working</td>
                            <td>Electrical</td>
                            <td><span class="status status-in-progress">In Progress</span></td>
                            <td>
                                <button class="action-btn assign-btn">Reassign</button>
                                <button class="action-btn view-btn">View</button>
                            </td>
                        </tr>
                        <tr>
                            <td>#003</td>
                            <td>tenant1</td>
                            <td>Broken window</td>
                            <td>Carpentry</td>
                            <td><span class="status status-assigned">Assigned</span></td>
                            <td>
                                <button class="action-btn assign-btn">Change</button>
                                <button class="action-btn view-btn">View</button>
                            </td>
                        </tr>
                        <tr>
                            <td>#004</td>
                            <td>tenant3</td>
                            <td>Paint peeling off</td>
                            <td>Painting</td>
                            <td><span class="status status-resolved">Resolved</span></td>
                            <td>
                                <button class="action-btn view-btn">View</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Quick Actions -->
            <div class="quick-actions">
                <div class="section-header">
                    <h2>Quick Actions</h2>
                </div>
                
                <div class="action-buttons">
                    <a href="manage_tenants.php" class="action-button">👥 Manage Tenants</a>
                    <a href="manage_staff.php" class="action-button">🛠️ Manage Staff</a>
                    <a href="reports.php" class="action-button">📊 Generate Reports</a>
                    <a href="settings.php" class="action-button">⚙️ System Settings</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Simple functionality
        document.querySelector('.refresh-btn').addEventListener('click', function() {
            alert('Refreshing complaints...');
            location.reload();
        });

        // Assign button functionality
        document.querySelectorAll('.assign-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                alert('Assign staff to this complaint');
            });
        });

        // View button functionality
        document.querySelectorAll('.view-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                alert('View complaint details');
            });
        });
    </script>
</body>
</html>