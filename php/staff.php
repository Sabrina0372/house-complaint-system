<?php
// Simple session simulation
$username = "staff1";
$staff_name = "John Doe";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Dashboard - House Complaint System</title>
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
            grid-template-columns: repeat(3, 1fr);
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

        /* Assigned Complaints */
        .assigned-complaints {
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

        .complaint-list {
            max-height: 500px;
            overflow-y: auto;
        }

        .complaint-item {
            border: 1px solid #e1e1e1;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 15px;
            background: #f8f9fa;
        }

        .complaint-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 10px;
        }

        .complaint-title {
            font-size: 1.2rem;
            color: #333;
            margin-bottom: 5px;
        }

        .complaint-meta {
            display: flex;
            gap: 15px;
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 10px;
        }

        .complaint-description {
            color: #555;
            margin-bottom: 15px;
            line-height: 1.5;
        }

        .status-badge {
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: bold;
        }

        .status-pending { background: #fff3cd; color: #856404; }
        .status-in-progress { background: #ffeaa7; color: #e17055; }
        .status-completed { background: #d4edda; color: #155724; }

        .action-buttons {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }

        .action-btn {
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .start-btn { background: #17a2b8; color: white; }
        .update-btn { background: #ffc107; color: #212529; }
        .complete-btn { background: #28a745; color: white; }
        .details-btn { background: #6c757d; color: white; }

        .action-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 3px 10px rgba(0,0,0,0.2);
        }

        /* Work History */
        .work-history {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .history-list {
            max-height: 500px;
            overflow-y: auto;
        }

        .history-item {
            border-left: 4px solid #667eea;
            padding: 15px;
            margin-bottom: 10px;
            background: #f8f9fa;
        }

        .history-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }

        .history-title {
            font-weight: bold;
            color: #333;
        }

        .history-date {
            color: #666;
            font-size: 0.9rem;
        }

        .history-desc {
            color: #555;
            font-size: 0.9rem;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .stats-container {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .stats-container {
                grid-template-columns: 1fr;
            }
            
            .main-content {
                grid-template-columns: 1fr;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .complaint-header {
                flex-direction: column;
                gap: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>🛠️ Staff Dashboard</h1>
            <div class="user-info">
                <span>Welcome, <strong><?php echo $staff_name; ?></strong></span>
                <a href="../index.html" class="logout-btn">Logout</a>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-number">3</div>
                <div class="stat-label">Assigned Tasks</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">2</div>
                <div class="stat-label">In Progress</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">5</div>
                <div class="stat-label">Completed Today</div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Assigned Complaints -->
            <div class="assigned-complaints">
                <div class="section-header">
                    <h2>Your Assigned Complaints</h2>
                    <button class="refresh-btn">Refresh</button>
                </div>
                
                <div class="complaint-list">
                    <!-- Complaint 1 -->
                    <div class="complaint-item">
                        <div class="complaint-header">
                            <div>
                                <div class="complaint-title">Water leakage in bathroom</div>
                                <div class="complaint-meta">
                                    <span><strong>Tenant:</strong> tenant1</span>
                                    <span><strong>Type:</strong> Plumbing</span>
                                    <span><strong>Urgency:</strong> High</span>
                                </div>
                            </div>
                            <span class="status-badge status-in-progress">In Progress</span>
                        </div>
                        <div class="complaint-description">
                            Water is leaking from the ceiling in the bathroom, causing damage to the floor. Need immediate attention.
                        </div>
                        <div class="action-buttons">
                            <button class="action-btn update-btn">Update Progress</button>
                            <button class="action-btn complete-btn">Mark Complete</button>
                            <button class="action-btn details-btn">View Details</button>
                        </div>
                    </div>

                    <!-- Complaint 2 -->
                    <div class="complaint-item">
                        <div class="complaint-header">
                            <div>
                                <div class="complaint-title">Kitchen light not working</div>
                                <div class="complaint-meta">
                                    <span><strong>Tenant:</strong> tenant2</span>
                                    <span><strong>Type:</strong> Electrical</span>
                                    <span><strong>Urgency:</strong> Medium</span>
                                </div>
                            </div>
                            <span class="status-badge status-pending">Pending</span>
                        </div>
                        <div class="complaint-description">
                            The main light in the kitchen stopped working. Need to check wiring and replace if necessary.
                        </div>
                        <div class="action-buttons">
                            <button class="action-btn start-btn">Start Work</button>
                            <button class="action-btn details-btn">View Details</button>
                        </div>
                    </div>

                    <!-- Complaint 3 -->
                    <div class="complaint-item">
                        <div class="complaint-header">
                            <div>
                                <div class="complaint-title">Broken window in bedroom</div>
                                <div class="complaint-meta">
                                    <span><strong>Tenant:</strong> tenant1</span>
                                    <span><strong>Type:</strong> Carpentry</span>
                                    <span><strong>Urgency:</strong> Medium</span>
                                </div>
                            </div>
                            <span class="status-badge status-completed">Completed</span>
                        </div>
                        <div class="complaint-description">
                            Window glass broken due to storm. Need replacement and proper sealing.
                        </div>
                        <div class="action-buttons">
                            <button class="action-btn details-btn">View Details</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Work History -->
            <div class="work-history">
                <div class="section-header">
                    <h2>Today's Work History</h2>
                </div>
                
                <div class="history-list">
                    <div class="history-item">
                        <div class="history-header">
                            <div class="history-title">Fixed bathroom leakage</div>
                            <div class="history-date">10:30 AM</div>
                        </div>
                        <div class="history-desc">Replaced damaged pipe and sealed joints</div>
                    </div>
                    
                    <div class="history-item">
                        <div class="history-header">
                            <div class="history-title">Replaced bedroom window</div>
                            <div class="history-date">02:15 PM</div>
                        </div>
                        <div class="history-desc">Installed new glass and weather sealing</div>
                    </div>
                    
                    <div class="history-item">
                        <div class="history-header">
                            <div class="history-title">Checked kitchen wiring</div>
                            <div class="history-date">04:45 PM</div>
                        </div>
                        <div class="history-desc">Identified faulty switch, replacement needed</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Refresh button
        document.querySelector('.refresh-btn').addEventListener('click', function() {
            alert('Refreshing assigned complaints...');
            location.reload();
        });

        // Action buttons functionality
        document.querySelectorAll('.start-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                alert('Starting work on this complaint...');
                this.closest('.complaint-item').querySelector('.status-badge').className = 'status-badge status-in-progress';
                this.closest('.complaint-item').querySelector('.status-badge').textContent = 'In Progress';
            });
        });

        document.querySelectorAll('.update-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const progress = prompt('Enter progress update:');
                if (progress) {
                    alert('Progress updated: ' + progress);
                }
            });
        });

        document.querySelectorAll('.complete-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                if (confirm('Mark this complaint as completed?')) {
                    alert('Complaint marked as completed!');
                    this.closest('.complaint-item').querySelector('.status-badge').className = 'status-badge status-completed';
                    this.closest('.complaint-item').querySelector('.status-badge').textContent = 'Completed';
                }
            });
        });

        document.querySelectorAll('.details-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                alert('Showing complaint details...');
            });
        });
    </script>
</body>
</html>