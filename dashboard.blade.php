<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم</title>

    <!-- ربط ملف CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header>
        <h1>مرحبا بك في لوحة التحكم</h1>
    </header>

    <main>
        <p>هذا هو محتوى الصفحة الرئيسية.</p>

        <!-- مثال على تعليق المستخدم -->
        <div id="comments">
            <p>تعليق تجريبي من المستخدم.</p>
        </div>

        <!-- خانة لإدخال تعليق جديد -->
        <form id="commentForm">
            <input type="text" name="comment" placeholder="أدخل تعليقك">
            <button type="submit">إرسال</button>
        </form>
    </main>

    <!-- ربط ملف JS -->
    <script src="{{ asset('js/main.js') }}"></script>

    <script>
        // مثال بسيط للتعامل مع النموذج
        const form = document.getElementById('commentForm');
        form.addEventListener('submit', function(e){
            e.preventDefault();
            const comment = form.comment.value;
            const div = document.createElement('p');
            div.textContent = comment;
            document.getElementById('comments').appendChild(div);
            form.reset();
        });
    </script>
</body>
</html>
