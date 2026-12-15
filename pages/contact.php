<section class="page-hero"><div class="container narrow"><span class="eyebrow">ارتباط با داده‌نگر</span><h1>مسئله‌تان را برای ما شرح دهید</h1><p class="lead">لازم نیست از ابتدا راه‌حل را بدانید. توضیح دهید چه کاری دشوار، زمان‌بر یا غیرقابل اعتماد شده است.</p></div></section>
<section class="section"><div class="container form-wrap"><?php if (isset($_GET["sent"])): ?><p class="notice">درخواست شما ثبت شد. از همراهی شما سپاسگزاریم.</p><?php endif; ?><form class="request-form" action="contact-submit.php" method="post">
<input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
<div class="hp-field" aria-hidden="true"><label>وب‌سایت<input name="website" tabindex="-1" autocomplete="off"></label></div>
<label>نام و نام خانوادگی<input name="name" required maxlength="120" autocomplete="name"></label>
<label>راه ارتباطی (تلفن یا ایمیل)<input name="contact" required maxlength="190"></label>
<label>موضوع درخواست<select name="topic"><option value="ارزیابی فایل‌ها و گزارش‌گیری">ارزیابی فایل‌ها و گزارش‌گیری</option><option value="اتوماسیون و بهبود فرایند">اتوماسیون و بهبود فرایند</option><option value="محصولات و آموزش">محصولات و آموزش</option><option value="سایر">سایر</option></select></label>
<label>شرح مسئله<textarea name="message" rows="6" required minlength="20" maxlength="5000" placeholder="چه چیزی اکنون دشوار است؟ چه نتیجه‌ای می‌خواهید؟"></textarea></label>
<button class="btn btn-primary" type="submit">ارسال درخواست</button><p class="micro-note">اطلاعات این فرم برای پیگیری درخواست ذخیره می‌شود و در پنل مدیریت قابل مشاهده است.</p>
</form></div></section>
