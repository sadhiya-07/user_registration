<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex justify-center items-center min-h-screen">
    <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-md">
        <h2 class="text-2xl font-bold mb-6 text-center text-gray-800">Register</h2>
        
        <?php if (isset($_GET['error'])): ?>
            <div class="text-red-500 mb-4"><?php echo htmlspecialchars($_GET['error']); ?></div>
        <?php endif; ?>
        
        <form method="POST" action="register.php">
            <div class="mb-4">
                <label for="name" class="block text-gray-700">Name</label>
                <input type="text" id="name" name="name" required 
                       class="w-full p-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            
            <div class="mb-4">
                <label for="username" class="block text-gray-700">Username</label>
                <input type="text" id="username" name="username" required 
                       class="w-full p-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            
            <div class="mb-4">
                <label for="email" class="block text-gray-700">Email</label>
                <input type="email" id="email" name="email" required 
                       class="w-full p-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            
            <div class="mb-4">
                <label for="password" class="block text-gray-700">Password</label>
                <input type="password" id="password" name="password" required 
                       class="w-full p-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            
            <div class="mb-4">
                <label for="confirm_password" class="block text-gray-700">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" required 
                       class="w-full p-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700">Select Courses</label>
                <div class="flex flex-wrap gap-2">
                    <?php
                    $courses = ['php', 'laravel', 'angular', 'react', 'dsa', 'python', 'java'];
                    foreach ($courses as $course): ?>
                        <label class="inline-flex items-center">
                            <input type="checkbox" name="courses[]" value="<?php echo $course; ?>" 
                                   class="form-checkbox h-5 w-5 text-blue-500">
                            <span class="ml-2 text-gray-700"><?php echo ucfirst($course); ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <div class="mb-4">
                <label for="user_type" class="block text-gray-700">User Type</label>
                <select id="user_type" name="user_type" required 
                        class="w-full p-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Select User Type</option>
                    <option value="student">Student</option>
                    <option value="teacher">Teacher</option>
                </select>
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700">Degree</label>
                <div class="flex gap-4">
                    <?php
                    $degrees = ['mtech', 'btech', 'degree', 'intermediate'];
                    foreach ($degrees as $degree): ?>
                        <label class="inline-flex items-center">
                            <input type="radio" name="degree" value="<?php echo $degree; ?>" required 
                                   class="form-radio h-5 w-5 text-blue-500">
                            <span class="ml-2 text-gray-700"><?php echo strtoupper($degree); ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <button type="submit" 
                    class="w-full bg-blue-500 text-white p-2 rounded hover:bg-blue-600 transition duration-200">
                Register
            </button>
        </form>
    </div>
</body>
</html>