<?php
function renderHeader($user)
{
    $display = $user ? htmlspecialchars($user, ENT_QUOTES, 'UTF-8') : null;
?>

    <header class="bg-gradient-to-r from-[#7C3AED] via-[#6D28D9] to-[#7C3AED] shadow-lg">
    <div class="flex flex-col sm:flex-row items-center justify-between px-6 py-4 gap-4">

        <nav class="flex items-center gap-4">
            
            <div class="font-bold text-white text-xl tracking-wide">
                <a href="/home" class="hover:text-[#A78BFA] transition">
                    ระบบจัดการข้อมูลนักเรียน
                </a>
            </div>

            <a href="/home"
                class="text-white px-4 py-2 rounded-md font-medium transition 
                       hover:bg-white/20 hover:shadow-md">
                หน้าแรก
            </a>

            <a href="/login"
                class="text-white px-4 py-2 rounded-md font-medium transition 
                       hover:bg-white/20 hover:shadow-md">
                เข้าสู่ระบบ
            </a>
            
            <a href="/courses"
                class="text-white px-4 py-2 rounded-md font-medium transition 
                       hover:bg-white/20 hover:shadow-md">
                ลงทะเบียนเรียน
            </a>    

            <a href="/my-courses"
                class="text-white px-4 py-2 rounded-md font-medium transition 
                       hover:bg-white/20 hover:shadow-md">
                รายวิชาของฉัน
            </a>
        </nav>

        <div class="flex items-center gap-4">
            <?php if ($display) { ?>
                <div class="text-[#F39EB6] font-semibold hidden sm:block">
                    สวัสดี, <?php echo $display; ?>
                </div>

                <a href="/logout"
                    class="bg-[#A78BFA] text-white px-4 py-2 rounded-md font-semibold 
                           hover:bg-[#E9D5FF] hover:text-[#7C3AED] transition shadow">
                    ออกจากระบบ
                </a>
            <?php } ?>
        </div>

    </div>
</header>


<?php
}

renderHeader($_SESSION['user']['username'] ?? null);
?>