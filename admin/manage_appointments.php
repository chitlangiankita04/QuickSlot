<?php
include "../dp.php"; // Database connection
session_start();

// Database se appointments uthane ki query
$query = "SELECT * FROM appointments";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>QuickSlot | Appointments Terminal</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Poppins:wght@300;400&display=swap');

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            background-color: #0d0d0d;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 50px 20px;
            font-family: 'Poppins', sans-serif;
            color: white;
        }

        /* Ambient background glow */
        body::before {
            content: "";
            position: absolute;
            width: 400px;
            height: 400px;
            background: #f0f;
            filter: blur(180px);
            opacity: 0.1;
            z-index: -1;
            top: 10%;
            right: 10%;
        }

        h2 {
            font-family: 'Orbitron', sans-serif;
            font-size: 28px;
            margin-bottom: 30px;
            text-transform: uppercase;
            letter-spacing: 3px;
            color: #fff;
            text-shadow: 0 0 15px #f0f, 0 0 30px #f0f; /* Magenta Glow */
        }

        /* Neon Table Container */
        .table-container {
            width: 95%;
            max-width: 1000px;
            background: rgba(18, 18, 18, 0.9);
            border-radius: 15px;
            padding: 20px;
            border: 1px solid #0ff; /* Cyan Border */
            box-shadow: 0 0 20px rgba(0, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th {
            font-family: 'Orbitron', sans-serif;
            color: #f0f; /* Magenta Header Text */
            padding: 18px;
            text-align: left;
            border-bottom: 2px solid #f0f;
            text-transform: uppercase;
            font-size: 13px;
            letter-spacing: 1px;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #333;
            color: #0ff; /* Cyan Data Text */
            font-size: 14px;
            font-family: 'Poppins', sans-serif;
        }

        tr:hover {
            background: rgba(240, 0, 255, 0.05); /* Magenta hover effect */
            transition: 0.3s;
        }

        /* Status Styling */
        .status-active {
            color: #0f0;
            text-shadow: 0 0 5px #0f0;
            font-weight: bold;
        }

        /* Neon Back Button */
        .back-btn {
            align-self: flex-start;
            margin-bottom: 25px;
            text-decoration: none;
            color: #0ff;
            font-family: 'Orbitron', sans-serif;
            font-size: 13px;
            font-weight: bold;
            text-transform: uppercase;
            border: 1px solid #0ff;
            padding: 10px 20px;
            border-radius: 5px;
            transition: 0.4s;
            box-shadow: 0 0 10px #0ff;
        }

        .back-btn:hover {
            background: #0ff;
            color: #000;
            box-shadow: 0 0 30px #0ff;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { height: 6px; }
        ::-webkit-scrollbar-thumb { background: #f0f; border-radius: 10px; }
    </style>
</head>
<body>

    <a href="dashboard.php" class="back-btn">< EXIT TO DASHBOARD</a>
    
    <h2>Current Appointments</h2>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User ID</th>
                    <th>Service</th>
                    <th>Date</th>
                    <th>Time Slot</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (mysqli_num_rows($result) > 0) {
                    while($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>
                                <td>" . $row['id'] . "</td>
                                <td>" . $row['user_id'] . "</td>
                                <td>" . $row['service_id'] . "</td>
                                <td>" . $row['date'] . "</td>
                                <td>" . $row['time'] . "</td>
                                <td class='status-active'>" . strtoupper($row['status']) . "</td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='6' style='text-align:center; color:#888;'>NO SLOTS ENCRYPTED IN DATABASE</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

</body>
</html>