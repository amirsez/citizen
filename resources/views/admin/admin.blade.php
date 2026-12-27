<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>citizen | پنل مدیریت</title>
    <script src="{{ asset('assets/js/tailwind.js') }}"></script>
    <link rel="stylesheet" href="/assets/css/fontiran.css">
    <style type="text/tailwindcss">
        .field { @apply w-full rounded-lg border border-zinc-300 bg-white px-3 py-2; }
        .btn { @apply rounded-lg bg-[#C8102E] px-5 py-2 text-white; }
        .tab { @apply rounded-lg px-4 py-2 text-right; }
        .box { @apply grid gap-3 rounded-xl bg-white p-4 shadow; }
    </style>
</head>
<body class="min-h-screen bg-zinc-100 md:flex font-[IRANSansX,Tahoma,sans-serif]">

    <nav class="flex flex-wrap gap-2 bg-black p-4 text-white md:w-52 md:flex-col">
        <h1 class="w-full text-2xl font-bold">CITIZEN</h1>
        <button class="tab bg-[#C8102E]" data-page="banners">بنرها</button>
        <button class="tab" data-page="products">محصولات</button>
        <button class="tab" data-page="categories">دسته‌بندی‌ها</button>
        <button class="tab" data-page="users">کاربران</button>
    </nav>

    <main class="flex-1 p-4 md:p-8">

        <section id="banners" class="page space-y-4">
            <h2 class="text-xl font-bold">بنر صفحه‌ها</h2>
            <form action="/banners" method="post" enctype="multipart/form-data" class="box">
                @csrf
                <select name="page" class="field"><option value="home">صفحه اصلی</option></select>
                <label class="text-sm">عکس<input name="image" type="file" accept="image/*" required class="field"></label>
                <button class="btn">عوض کردن بنر</button>
            </form>
            <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='64' height='64'%3E%3Crect width='64' height='64' fill='%23d4d4d8'/%3E%3C/svg%3E" alt="" class="h-40 w-full rounded-lg object-cover">
        </section>

        <!-- ===== محصولات ===== -->
        <section id="products" class="page hidden space-y-4">
            <h2 class="text-xl font-bold">محصولات</h2>
            <form action="/products" method="post" enctype="multipart/form-data" class="box">
                @csrf
                <input name="title" type="text" value="" placeholder="نام محصول" required class="field">
                <input name="price" type="number" value="" placeholder="قیمت (تومان)" required class="field">
                <select name="category_id" required class="field"><option value="1">مردانه</option></select>
                <label class="text-sm">عکس<input name="image" type="file" accept="image/*" required class="field"></label>
                <button class="btn">ساخت محصول</button>
            </form>

            <!-- این ردیف رو با foreach تکرار کن -->
            <div class="flex items-center gap-3 rounded-xl bg-white p-3 shadow">
                <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='64' height='64'%3E%3Crect width='64' height='64' fill='%23d4d4d8'/%3E%3C/svg%3E" alt="" class="h-14 w-14 rounded-lg object-cover">
                <div class="flex-1"><p class="font-bold">ساعت نمونه</p><p class="text-sm text-zinc-500">۱۲٬۵۰۰٬۰۰۰ تومان | مردانه</p></div>
                <button type="button" data-page="productEdit" class="text-[#C8102E]">ویرایش</button>
            </div>
        </section>

        <!-- صفحه تکی محصول -->
        <section id="productEdit" class="page hidden space-y-4">
            <button type="button" data-page="products">→ برگشت</button>
            <h2 class="text-xl font-bold">ویرایش محصول</h2>
            <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='64' height='64'%3E%3Crect width='64' height='64' fill='%23d4d4d8'/%3E%3C/svg%3E" alt="" class="h-40 w-40 rounded-lg object-cover">
            <form action="/products/1" method="post" enctype="multipart/form-data" class="box">
                @csrf
                @method('PUT')
                <input name="title" type="text" value="ساعت نمونه" placeholder="" required class="field">
                <input name="price" type="number" value="12500000" placeholder="" required class="field">
                <select name="category_id" required class="field"><option value="1">مردانه</option></select>
                <textarea name="description" placeholder="توضیحات" class="field">توضیحات نمونه</textarea>
                <label class="text-sm">عکس<input name="image" type="file" accept="image/*"  class="field"></label>
                <button class="btn">ذخیره تغییرات</button>
            </form>
            <form action="/products/1" method="post" onsubmit="return confirm('مطمئنی پاک بشه؟')">
                @csrf
                @method('DELETE')
                <button class="w-full rounded-lg border border-red-600 py-2 text-red-600">پاک کردن محصول</button>
            </form>
        </section>

        <!-- ===== دسته‌بندی‌ها ===== -->
        <section id="categories" class="page hidden space-y-4">
            <h2 class="text-xl font-bold">دسته‌بندی‌ها</h2>
            <form action="/categories" method="post" enctype="multipart/form-data" class="box">
                @csrf
                <input name="title" type="text" value="" placeholder="نام دسته‌بندی" required class="field">
                <label class="text-sm">عکس<input name="image" type="file" accept="image/*" required class="field"></label>
                <button class="btn">ساخت دسته‌بندی</button>
            </form>

            <!-- این ردیف رو با foreach تکرار کن -->
            <div class="flex items-center gap-3 rounded-xl bg-white p-3 shadow">
                <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='64' height='64'%3E%3Crect width='64' height='64' fill='%23d4d4d8'/%3E%3C/svg%3E" alt="" class="h-14 w-14 rounded-lg object-cover">
                <div class="flex-1"><p class="font-bold">مردانه</p><p class="text-sm text-zinc-500">۱ محصول</p></div>
                <button type="button" data-page="categoryEdit" class="text-[#C8102E]">ویرایش</button>
            </div>
        </section>

        <!-- صفحه تکی دسته‌بندی -->
        <section id="categoryEdit" class="page hidden space-y-4">
            <button type="button" data-page="categories">→ برگشت</button>
            <h2 class="text-xl font-bold">ویرایش دسته‌بندی</h2>
            <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='64' height='64'%3E%3Crect width='64' height='64' fill='%23d4d4d8'/%3E%3C/svg%3E" alt="" class="h-40 w-40 rounded-lg object-cover">
            <form action="/categories/1" method="post" enctype="multipart/form-data" class="box">
                @csrf
                @method('PUT')
                <input name="title" type="text" value="مردانه" placeholder="" required class="field">
                <label class="text-sm">عکس<input name="image" type="file" accept="image/*"  class="field"></label>
                <button class="btn">ذخیره تغییرات</button>
            </form>
            <form action="/categories/1" method="post" onsubmit="return confirm('مطمئنی پاک بشه؟')">
                @csrf
                @method('DELETE')
                <button class="w-full rounded-lg border border-red-600 py-2 text-red-600">پاک کردن دسته‌بندی</button>
            </form>
        </section>

        <!-- ===== کاربران ===== -->
        <section id="users" class="page hidden space-y-4">
            <h2 class="text-xl font-bold">کاربران</h2>
            <form action="/users" method="post" enctype="multipart/form-data" class="box">
                @csrf
                <input name="name" type="text" value="" placeholder="نام" required class="field">
                <input name="phone" type="tel" value="" placeholder="شماره موبایل" required class="field">
                <input name="password" type="password" value="" placeholder="رمز عبور" required class="field">
                <label class="text-sm">عکس<input name="image" type="file" accept="image/*" required class="field"></label>
                <button class="btn">ساخت کاربر</button>
            </form>

            <!-- این ردیف رو با foreach تکرار کن -->
            <div class="flex items-center gap-3 rounded-xl bg-white p-3 shadow">
                <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='64' height='64'%3E%3Crect width='64' height='64' fill='%23d4d4d8'/%3E%3C/svg%3E" alt="" class="h-14 w-14 rounded-lg object-cover">
                <div class="flex-1"><p class="font-bold">علی رضایی</p><p class="text-sm text-zinc-500">09123456789</p></div>
                <a href="" type="button" data-page="userEdit" class="text-[#C8102E]">ویرایش</a>
                <a href="" type="button" data-page="userDelete" class="text-[#C8102E]">حذف</a>
            </div>
        </section>

        <!-- صفحه تکی کاربر -->
        <section id="userEdit" class="page hidden space-y-4">
            <button type="button" data-page="users">→ برگشت</button>
            <h2 class="text-xl font-bold">ویرایش کاربر</h2>
            <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='64' height='64'%3E%3Crect width='64' height='64' fill='%23d4d4d8'/%3E%3C/svg%3E" alt="" class="h-40 w-40 rounded-lg object-cover">
            <form action="/users/1" method="post" enctype="multipart/form-data" class="box">
                @csrf
                @method('PUT')
                <input name="name" type="text" value="علی رضایی" placeholder="" required class="field">
                <input name="phone" type="tel" value="09123456789" placeholder="" required class="field">
                <input name="password" type="password" value="" placeholder="رمز جدید (اختیاری)"  class="field">
                <label class="text-sm">عکس<input name="image" type="file" accept="image/*"  class="field"></label>
                <button class="btn">ذخیره تغییرات</button>
            </form>
            <form action="/users/1" method="post" onsubmit="return confirm('مطمئنی پاک بشه؟')">
                @csrf
                @method('DELETE')
                <button class="w-full rounded-lg border border-red-600 py-2 text-red-600">پاک کردن کاربر</button>
            </form>
        </section>
    </main>

    <script>
        // فقط جابه‌جایی بین صفحه‌ها
        document.querySelectorAll("[data-page]").forEach(function (button) {
            button.addEventListener("click", function () {
                document.querySelectorAll(".page").forEach(function (page) {
                    page.classList.add("hidden");
                });
                document.getElementById(button.dataset.page).classList.remove("hidden");

                if (button.classList.contains("tab")) {
                    document.querySelectorAll(".tab").forEach(function (tab) {
                        tab.classList.remove("bg-[#C8102E]");
                    });
                    button.classList.add("bg-[#C8102E]");
                }
            });
        });
    </script>
</body>
</html>
