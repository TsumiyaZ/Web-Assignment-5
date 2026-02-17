<?php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F3E8FF] min-h-screen flex flex-col">
    <?php include 'header.php'; ?>
    
    <div class="flex-1 flex items-center justify-center px-4 py-8">
        <div class="w-full max-w-md bg-white rounded-lg shadow-xl border-2 border-[#E9D5FF] overflow-hidden">
            <div class="bg-gradient-to-r from-[#7C3AED] to-[#A78BFA] px-6 py-6 text-center">
                <h1 class="text-3xl font-bold text-white">เข้าสู่ระบบ</h1>
            </div>
            
            <form action="/login" method="POST" class="p-8">
                <?php if (!empty($data['error'])) { ?>
                    <div class="bg-red-100 border-2 border-red-400 text-red-700 px-4 py-3 rounded-md mb-6">
                        <?php echo htmlspecialchars($data['error']); ?>
                    </div>
                <?php } ?>
                
                <div class="mb-6">
                    <label class="block text-[#7C3AED] font-semibold mb-2">อีเมล</label>
                    <input type="text" name="email" placeholder="กรอกอีเมลของคุณ" required class="w-full px-4 py-2 border-2 border-[#E9D5FF] rounded-md focus:outline-none focus:border-[#7C3AED] focus:ring-2 focus:ring-[#E9D5FF]">
                </div>
                
                <div class="mb-6">
                    <label class="block text-[#7C3AED] font-semibold mb-2">รหัสผ่าน</label>
                    <input type="password" name="password" placeholder="กรอกรหัสผ่านของคุณ" required class="w-full px-4 py-2 border-2 border-[#E9D5FF] rounded-md focus:outline-none focus:border-[#7C3AED] focus:ring-2 focus:ring-[#E9D5FF]">
                </div>
                
                <button type="submit" class="w-full bg-gradient-to-r from-[#7C3AED] to-[#A78BFA] text-white font-bold py-3 rounded-md hover:from-[#A78BFA] hover:to-[#7C3AED] transition shadow-lg">เข้าสู่ระบบ</button>
            </form>
            
            
        </div>
    </div>
    <?php include 'footer.php'; ?>
</body>
</html>