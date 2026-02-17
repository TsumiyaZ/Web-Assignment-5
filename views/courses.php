<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ลงทะเบียนเรียน</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F3E8FF] min-h-screen">
    <?php include 'header.php'; ?>
    <div class="max-w-6xl mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold text-[#7C3AED] mb-8">ลงทะเบียนเรียน</h1>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($data['courses'] as $course) { ?>
                <div class="bg-white rounded-lg shadow-md hover:shadow-xl transition border-2 border-[#E9D5FF] overflow-hidden">
                    <div class="bg-gradient-to-r from-[#7C3AED] to-[#A78BFA] px-6 py-4">
                        <h2 class="text-white font-bold text-lg">รหัส: <?php echo htmlspecialchars($course['course_code']); ?></h2>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-[#7C3AED] mb-2"><?php echo htmlspecialchars($course['course_name']); ?></h3>
                        <p class="text-[#A78BFA] mb-4"><span class="font-semibold">อาจารย์: </span><?php echo htmlspecialchars($course['instructor']); ?></p>
                        <a href="/enroll-course?course_id=<?= $course['course_id'] ?>" class="w-full inline-block text-center bg-[#7C3AED] text-white px-4 py-2 rounded-md font-semibold hover:bg-[#A78BFA] transition">ลงทะเบียนเรียน</a>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
    <?php include 'footer.php'; ?>
</body>
</html>