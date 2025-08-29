<!-- resources/views/dashboard.blade.php -->
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة تحكم الصفحات</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="{{ asset('js/app.js') }}" defer></script>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f5f5; }
        header { background: #4f46e5; color: white; padding: 15px; font-size: 22px; text-align: center; }
        .container { max-width: 1200px; margin: 20px auto; background: white; padding: 20px; border-radius: 10px; }
        .page-card { border: 1px solid #ddd; padding: 15px; margin-bottom: 10px; border-radius: 8px; }
        .btn { padding: 8px 12px; background: #4f46e5; color: white; border: none; border-radius: 5px; cursor: pointer; }
        .btn:hover { background: #3730a3; }
    </style>
</head>
<body>
    <header>لوحة تحكم الصفحات</header>
    <div class="container">
        <h2>إدارة الصفحات</h2>
        <form action="/add-page" method="POST">
            @csrf
            <input type="text" name="page_name" placeholder="اسم الصفحة" required>
            <button class="btn" type="submit">أضف صفحة جديدة</button>
        </form>

        <h2>قائمة الصفحات</h2>
        @foreach($pages as $page)
            <div class="page-card">
                <strong>{{ $page->name }}</strong><br>
                <form action="/publish-post" method="POST" style="margin-top:5px;">
                    @csrf
                    <input type="hidden" name="page_id" value="{{ $page->id }}">
                    <input type="text" name="post_content" placeholder="نشر منشور جديد" required>
                    <button class="btn" type="submit">نشر</button>
                </form>
            </div>
        @endforeach
    </div>
</body>
</html>
