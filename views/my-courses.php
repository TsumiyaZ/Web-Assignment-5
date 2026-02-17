<?php
    $courses = getEnrollmentsByStudentId($_SESSION['user']['id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายวิชาของฉัน</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F3E8FF] min-h-screen">
    <?php include 'header.php'; ?>
    <div class="max-w-6xl mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold text-[#7C3AED] mb-8">รายวิชาของฉัน</h1>
        <?php if (empty($courses)) { ?>
            <div class="bg-[#E9D5FF] border-2 border-[#A78BFA] rounded-lg p-6 text-center">
                <p class="text-[#7C3AED] text-lg">คุณยังไม่ได้ลงทะเบียนรายวิชาใดเลย</p>
                <a href="/courses" class="inline-block mt-4 bg-[#7C3AED] text-white px-6 py-2 rounded-md font-semibold hover:bg-[#A78BFA] transition">ไปลงทะเบียนเรียน</a>
            </div>
        <?php } else { ?>
            <div class="space-y-4">
                <?php foreach ($courses as $course) { ?>
                    <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition border-l-4 border-[#7C3AED] overflow-hidden">
                        <div class="p-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                            <div class="flex-1">
                                <h3 class="text-xl font-bold text-[#7C3AED] mb-2"><?php echo htmlspecialchars($course['course_name']); ?></h3>
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm text-[#A78BFA]">
                                    <div><span class="font-semibold">รหัส: </span><?php echo htmlspecialchars($course['course_code']); ?></div>
                                    <div><span class="font-semibold">อาจารย์: </span><?php echo htmlspecialchars($course['instructor']); ?></div>
                                    <div><span class="font-semibold">วันลงทะเบียน: </span><?php echo htmlspecialchars($course['enrollment_date']); ?></div>
                                </div>
                            </div>
                            <a href="/cancel-enrollment?enrollment_id=<?php echo $course['enrollment_id']; ?>" class="bg-[#A78BFA] text-white px-6 py-2 rounded-md font-semibold hover:bg-[#7C3AED] transition text-center">ยกเลิก</a>
                        </div>
                    </div>
                <?php } ?>
            </div>
        <?php } ?>
    </div>
    <?php include 'footer.php'; ?>
</body>
</html>