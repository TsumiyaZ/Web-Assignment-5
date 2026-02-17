<?php
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F3E8FF] min-h-screen">
    <?php include 'header.php'; ?>
    <div class="max-w-6xl mx-auto px-4 py-12">
        <div class="bg-gradient-to-br from-[#E9D5FF] to-[#F3E8FF] rounded-lg shadow-lg p-8 border-2 border-[#7C3AED]">
            <h1 class="text-4xl font-bold text-[#7C3AED] mb-4">ยินดีต้อนรับ</h1>
            <p class="text-[#A78BFA] text-lg mb-6">ยินดีต้อนรับสู่ระบบจัดการข้อมูลนักเรียนและการลงทะเบียนเรียน</p>
            <div class="grid md:grid-cols-2 gap-6">
                <div class="bg-white rounded-lg p-6 shadow border-l-4 border-[#7C3AED]">
                    <h2 class="text-xl font-bold text-[#7C3AED] mb-2">ลงทะเบียนเรียน</h2>
                    <p class="text-[#A78BFA] mb-4">ค้นหาและลงทะเบียนรายวิชาที่คุณต้องการเรียน</p>
                    <a href="/courses" class="inline-block bg-[#7C3AED] text-white px-4 py-2 rounded-md font-semibold hover:bg-[#A78BFA] transition">ลงทะเบียนเรียน</a>
                </div>
                <div class="bg-white rounded-lg p-6 shadow border-l-4 border-[#7C3AED]">
                    <h2 class="text-xl font-bold text-[#7C3AED] mb-2">รายวิชาของฉัน</h2>
                    <p class="text-[#A78BFA] mb-4">ดูรายวิชาที่คุณลงทะเบียนไว้และสามารถยกเลิกได้</p>
                    <a href="/my-courses" class="inline-block bg-[#7C3AED] text-white px-4 py-2 rounded-md font-semibold hover:bg-[#A78BFA] transition">ดูรายวิชา</a>
                </div>
            </div>
        </div>
    </div>
    <?php include 'footer.php'; ?>
</body>
</html>

