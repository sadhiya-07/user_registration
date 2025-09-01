<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="max-w-7xl mx-auto p

-8">
        <h1 class="text-3xl font-bold mb-6 text-center text-gray-800">Teacher Dashboard</h1>
        
        <?php
        include 'database.php';
        try {
            $pdo = getDbConnection();
            $stmt = $pdo->prepare("SELECT * FROM users WHERE user_type = 'teacher' ORDER BY created_at DESC");
            $stmt->execute();
            $teachers = $stmt->fetchAll();
        } catch (PDOException $e) {
            echo "<div class='text-red-500 text-center'>Error: " . $e->getMessage() . "</div>";
            exit;
        }
        ?>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php if (empty($teachers)): ?>
                <div class="text-center text-gray-600 col-span-full">No teachers registered yet.</div>
            <?php else: ?>
                <?php foreach ($teachers as $teacher): ?>
                    <div class="bg-gradient-to-r from-blue-50 to-white p-6 rounded-lg shadow-md hover:shadow-lg transition">
                        <div class="flex flex-col">
                            <h3 class="text-lg font-semibold text-gray-800">Name: <?php echo htmlspecialchars($teacher['name']); ?></h3>
                            <p class="text-gray-600">Username: <?php echo htmlspecialchars($teacher['username']); ?></p>
                            <p class="text-gray-600">Email: <?php echo htmlspecialchars($teacher['email']); ?></p>
                            <p class="text-gray-600">Courses:</p>
                            <ul class="list-disc list-inside">
                                <?php foreach (explode(',', $teacher['courses']) as $course): ?>
                                    <li><?php echo htmlspecialchars(ucfirst($course)); ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <p class="text-gray-600">User Type: <?php echo htmlspecialchars(ucfirst($teacher['user_type'])); ?></p>
                            <p class="text-gray-600">Degree: <?php echo htmlspecialchars(strtoupper($teacher['degree'])); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>