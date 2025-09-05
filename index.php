<?php
// Start session to keep tasks persistent across page reloads
session_start();

// Define all possible tasks
$possibleTasks = [
    "Task 1", "Task 2", "Task 3", "Task 4", "Task 5",
    "Task 6", "Task 7", "Task 8", "Task 9", "Task 10"
];

// Initialize task list if not set
if (!isset($_SESSION['tasks'])) {
    $_SESSION['tasks'] = ["Task 1", "Task 2", "Task 3", "Task 4", "Task 5"];
}

// Handle button click
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['add'])) {
    $currentTasks = $_SESSION['tasks'];

    // Filter out already existing tasks
    $remainingTasks = array_diff($possibleTasks, $currentTasks);

    if (!empty($remainingTasks)) {
        // Pick random task
        $randomTask = $remainingTasks[array_rand($remainingTasks)];
        $_SESSION['tasks'][] = $randomTask;
    } else {
        $message = "✅ All tasks have been added!";
    }
}

$tasks = $_SESSION['tasks'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Task Manager</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
      font-family: Arial, sans-serif;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
      background-color: #f4f4f4;
    }

    header, footer {
      background-color: #2c3e50;
      color: white;
      text-align: center;
      padding: 1rem;
    }

    main {
      flex: 1;
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 2rem;
    }

    h1 { margin-bottom: 1rem; }

    button {
      padding: 0.8rem 1.5rem;
      background-color: #3498db;
      color: white;
      font-size: 1rem;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      transition: background-color 0.3s ease;
      margin-bottom: 2rem;
    }

    button:hover { background-color: #2980b9; }

    ul { list-style-type: none; padding: 0; }

    li {
      background-color: white;
      padding: 0.8rem 1.2rem;
      margin: 0.5rem 0;
      border-radius: 8px;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
      text-align: center;
      font-weight: bold;
      min-width: 120px;
    }

    footer { font-size: 0.9rem; }
    .message { color: green; margin-bottom: 1rem; font-weight: bold; }
  </style>
</head>
<body>
  <header>
    <h1>Task Manager</h1>
  </header>

  <main>
    <!-- Show message if all tasks are added -->
    <?php if (isset($message)): ?>
      <p class="message"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <!-- Button inside form -->
    <form method="post">
      <button type="submit" name="add">Add Random Item</button>
    </form>

    <!-- Task List -->
    <ul>
      <?php foreach ($tasks as $task): ?>
        <li><?= htmlspecialchars($task) ?></li>
      <?php endforeach; ?>
    </ul>
  </main>

  <footer>
    <p>&copy; 2025 Edwin Karuki. All rights reserved.</p>
  </footer>
</body>
</html>