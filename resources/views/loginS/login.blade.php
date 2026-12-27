<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>citizen | ورود</title>
    <script src="{{ asset('assets/js/tailwind.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('assets/css/fontiran.css') }}">
</head>
<body class="min-h-dvh grid place-items-center bg-black p-4 font-[IRANSansX,Tahoma,sans-serif]">
    @if (session('maseage'))
    <div class="alert alert-danger text-white bg-green-500 px-5 py-3">
        {{ session('maseage') }}
    </div>
    @elseif (session('error'))
    <div class="alert alert-danger text-white bg-red-500 px-5 py-3">
        {{ session('error') }}
    </div>
    @endif
    <main class="w-full max-w-sm rounded-2xl bg-white p-6 shadow-2xl border-t-4 border-[#C8102E]">
        <a href="../" class="block text-center text-4xl font-bold font-mono tracking-tight">CITIZEN</a>

        <div class="mt-6 grid grid-cols-2 rounded-lg bg-zinc-100 p-1 text-sm">
            <button type="button" id="loginTab" class="rounded-md py-2 bg-white shadow">ورود</button>
            <button type="button" id="signupTab" class="rounded-md py-2">ثبت‌نام</button>
        </div>

        <!-- فرم ورود -->
        <form id="loginForm" action="../login" method="POST" class="mt-5 space-y-3">
            @csrf
            <input type="tel" name="phone" required pattern="09[0-9]{9}" placeholder="شماره موبایل (09123456789)" class="w-full rounded-lg border border-zinc-300 px-4 py-3 outline-none focus:border-[#C8102E] text-right">
            <input type="password" name="password" required placeholder="رمز عبور" class="w-full rounded-lg border border-zinc-300 px-4 py-3 outline-none focus:border-[#C8102E]">
            <button type="submit" class="w-full rounded-lg bg-[#C8102E] py-3 text-white hover:bg-red-800">ورود به حساب</button>
        </form>

        <!-- فرم ثبت‌نام -->
        <form id="signupForm" action="../register" method="POST" class="hidden mt-5 space-y-3">
            @csrf
            <input type="text" name="name" required placeholder="نام و نام خانوادگی" class="w-full rounded-lg border border-zinc-300 px-4 py-3 outline-none focus:border-[#C8102E]">
            <input type="tel" name="phone" required pattern="09[0-9]{9}" placeholder="شماره موبایل (09123456789)" class="w-full rounded-lg border border-zinc-300 px-4 py-3 outline-none focus:border-[#C8102E] text-right">
            <input type="password" name="password" required minlength="8" placeholder="رمز عبور" class="w-full rounded-lg border border-zinc-300 px-4 py-3 outline-none focus:border-[#C8102E]">
            <button type="submit" class="w-full rounded-lg bg-[#C8102E] py-3 text-white hover:bg-red-800">ساخت حساب</button>
        </form>
    </main>

    <div id="toast" class="hidden fixed top-4 rounded-lg bg-green-600 px-5 py-3 text-white"></div>

    <script>
        const loginTab = document.getElementById("loginTab");
        const signupTab = document.getElementById("signupTab");
        const loginForm = document.getElementById("loginForm");
        const signupForm = document.getElementById("signupForm");
        const toast = document.getElementById("toast");

        // نمایش فرم ورود
        loginTab.addEventListener("click", function () {
            loginForm.classList.remove("hidden");
            signupForm.classList.add("hidden");
            loginTab.classList.add("bg-white", "shadow");
            signupTab.classList.remove("bg-white", "shadow");
        });

        // نمایش فرم ثبت‌نام
        signupTab.addEventListener("click", function () {
            signupForm.classList.remove("hidden");
            loginForm.classList.add("hidden");
            signupTab.classList.add("bg-white", "shadow");
            loginTab.classList.remove("bg-white", "shadow");
        });

        // ارسال فرم ورود
        // loginForm.addEventListener("submit", function (event) {
        //     event.preventDefault();
        //     showToast("ورود انجام شد ✅");
        // });

        // ارسال فرم ثبت‌نام
        // signupForm.addEventListener("submit", function (event) {
        //     event.preventDefault();
        //     showToast("ثبت‌نام انجام شد ✅");
        // });

        function showToast(text) {
            toast.textContent = text;
            toast.classList.remove("hidden");
            setTimeout(function () {
                toast.classList.add("hidden");
            }, 2000);
        }
    </script>
</body>
</html>