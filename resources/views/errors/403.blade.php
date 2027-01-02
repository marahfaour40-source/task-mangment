<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 - غير مصرّح</title>
    <style>
        body { font-family: Tahoma, Arial, sans-serif; background: #f3f4f6; margin: 0; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .box { background: #fff; padding: 40px 48px; border-radius: 10px; box-shadow: 0 1px 4px rgba(0,0,0,.1); text-align: center; max-width: 420px; }
        .code { font-size: 64px; font-weight: bold; color: #b91c1c; margin: 0; }
        h1 { font-size: 22px; margin: 8px 0; color: #111827; }
        p { color: #4b5563; line-height: 1.7; }
        a { display: inline-block; margin-top: 16px; background: #1f2937; color: #fff; padding: 10px 22px; border-radius: 6px; text-decoration: none; }
    </style>
</head>
<body>
    <div class="box">
        <p class="code">403</p>
        <h1>ليس لديك صلاحية للوصول إلى هذه الصفحة</h1>
        <p>حسابك لا يملك الصلاحية المطلوبة لعرض هذا المحتوى. إذا كنت تعتقد أن هذا خطأ، تواصل مع مدير النظام.</p>
        <a href="{{ auth()->check() ? route('dashboard') : url('/') }}">العودة إلى لوحة التحكم</a>
    </div>
</body>
</html>
