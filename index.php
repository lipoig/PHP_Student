<?php
session_start();

// Initialize students array in session if it doesn't exist
if (!isset($_SESSION['students'])) {
    $_SESSION['students'] = [];
}

$message = '';
$showList = false;
$students = [];

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];
        
                    if ($action === 'add') {
            $name = trim($_POST['name'] ?? '');
            $average = trim($_POST['average'] ?? '');
            
            if (!empty($name) && is_numeric($average)) {
                $_SESSION['students'][] = [
                    'name' => $name,
                    'average' => floatval($average)
                ];
                $message = "Student '{$name}' added successfully!";
            } else {
                $message = "Please enter a valid name and average.";
            }
        } elseif ($action === 'best') {
            if (!empty($_SESSION['students'])) {
                $best = null;
                $maxAverage = -1;
                
                foreach ($_SESSION['students'] as $student) {
                    if ($student['average'] > $maxAverage) {
                        $maxAverage = $student['average'];
                        $best = $student;
                    }
                }
                
                if ($best) {
                    $firstName = explode(' ', $best['name'])[0];
                    $message = "Best student: {$firstName}";
                }
            } else {
                $message = "No students added yet.";
            }
        } elseif ($action === 'list') {
            if (!empty($_SESSION['students'])) {
                $students = $_SESSION['students'];
                // Sort by average in descending order
                usort($students, function($a, $b) {
                    return $b['average'] <=> $a['average'];
                });
                $showList = true;
            } else {
                $message = "No students added yet.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #db13c7ff 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            max-width: 500px;
            width: 100%;
        }
        
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-weight: bold;
        }
        
        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 10px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        
        input[type="text"]:focus,
        input[type="number"]:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        
        button {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
        }
        
		button[name="action"][value="add"] {
            background: #1d24d9ff;
            color: white;
        }
        
        button[name="action"][value="add"]:hover {
            background: #282ca1ff;
        }
        
        button[name="action"][value="best"] {
            background: #de21f3ff;
            color: white;
        }
        
        button[name="action"][value="best"]:hover {
            background: #863f8eff;
        }
        
        button[name="action"][value="list"] {
            background: #ff9800;
            color: white;
        }
        
        button[name="action"][value="list"]:hover {
            background: #e68900;
        }
        
        .message {
            margin-top: 20px;
            padding: 15px;
            border-radius: 5px;
            text-align: center;
            font-weight: bold;
            background: #e3f2fd;
            color: #1976d2;
        }
        
        .student-list {
            margin-top: 20px;
        }
        
        .student-list h2 {
            color: #333;
            margin-bottom: 15px;
        }
        
        .student-item {
            padding: 12px;
            margin-bottom: 10px;
            background: #f5f5f5;
            border-radius: 5px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .student-name {
            font-weight: bold;
            color: #333;
        }
        
        .student-average {
            background: #667eea;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Student's</h1>
        
        <form method="POST">
            <div class="form-group">
                <label for="name">Student Name:</label>
                <input type="text" id="name" name="name">
            </div>
            
            <div class="form-group">
                <label for="average">Average:</label>
                <input type="number" id="average" name="average" step="0.01" min="0" max="100">
            </div>
            
            <div class="buttons">
                <button type="submit" name="action" value="add">Add</button>
                <button type="submit" name="action" value="best">Best</button>
                <button type="submit" name="action" value="list">List</button>
            </div>
        </form>
        
        <?php if (!empty($message)): ?>
            <div class="message">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        
        <?php if ($showList): ?>
            <div class="student-list">
                <h2>Students List</h2>
                <?php foreach ($students as $student): ?>
                    <div class="student-item">
                        <span class="student-name"><?php echo htmlspecialchars($student['name']); ?></span>
                        <span class="student-average"><?php echo number_format($student['average'], 2); ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>