<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ethical Content Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <style>
        body { 
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar { 
            background: linear-gradient(90deg, #4e73df 0%, #224abe 100%);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .card { 
            border: none; 
            border-radius: 10px; 
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            transition: transform 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .btn-primary { 
            background-color: #4e73df; 
            border-color: #4e73df; 
        }
        .btn-primary:hover {
            background-color: #2e59d9;
            border-color: #2e59d9;
        }
        .stat-card {
            border-left: 4px solid;
        }
        .stat-card.border-left-primary { border-left-color: #4e73df; }
        .stat-card.border-left-success { border-left-color: #1cc88a; }
        .stat-card.border-left-warning { border-left-color: #f6c23e; }
        .stat-card.border-left-danger { border-left-color: #e74a3b; }
    </style>
</head>
<body>
    <!-- شريط التنقل -->
    <nav class="navbar navbar-dark bg-primary mb-4">
        <div class="container-fluid">
            <span class="navbar-brand mb-0 h1">
                <i class="bi bi-heart-fill me-2"></i>Ethical Content Manager
            </span>
            <div class="d-flex">
                <button class="btn btn-outline-light me-2">
                    <i class="bi bi-arrow-repeat"></i> تحديث
                </button>
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton">
                        <li><a class="dropdown-item" href="#"><i class="bi bi-house-door"></i> الصفحة الرئيسية</a></li>
                        <li><a class="dropdown-item" href="#"><i class="bi bi-shield-check"></i> حالة النظام</a></li>
                        <li><a class="dropdown-item" href="#"><i class="bi bi-megaphone"></i> الحملات</a></li>
                        <li><a class="dropdown-item" href="#"><i class="bi bi-flag"></i> البلاغات</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="#"><i class="bi bi-plus-circle"></i> إضافة صفحة</a></li>
                        <li><a class="dropdown-item" href="#"><i class="bi bi-list-ul"></i> إدارة الصفحات</a></li>
                        <li><a class="dropdown-item" href="#"><i class="bi bi-gear"></i> الإعدادات</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="#"><i class="bi bi-box-arrow-right"></i> تسجيل الخروج</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="row">
            <!-- اللوحة الرئيسية -->
            <div class="col-12">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">منشور جديد لجميع الصفحات</h6>
                    </div>
                    <div class="card-body">
                        <textarea class="form-control" id="postContent" rows="3" placeholder="اكتب منشورك الأخلاقي هنا..."></textarea>
                        <div class="mt-3">
                            <button class="btn btn-primary" onclick="schedulePost()">
                                <i class="bi bi-send"></i> نشر الآن
                            </button>
                            <button class="btn btn-outline-secondary">
                                <i class="bi bi-clock"></i> جدولة
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- اختبار خدمة الذكاء الاصطناعي -->
            <div class="col-12">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">اختبار خدمة الذكاء الاصطناعي</h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="testComment" class="form-label">تعليق للاختبار:</label>
                            <textarea class="form-control" id="testComment" rows="2" placeholder="اكتب تعليقاً لاختبار الرد الآلي..."></textarea>
                        </div>
                        <button class="btn btn-outline-primary" onclick="testAI()">
                            <i class="bi bi-robot"></i> اختبار الرد الآلي
                        </button>
                        <div id="aiResult" class="mt-3 p-3 bg-light rounded" style="display: none;"></div>
                    </div>
                </div>
            </div>

            <!-- إحصائيات سريعة -->
            <div class="col-12">
                <div class="row">
                    <div class="col-md-3 mb-4">
                        <div class="card border-left-primary stat-card shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                            الصفحات النشطة
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="activePagesCount">1,000</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-people-fill text-gray-300 fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 mb-4">
                        <div class="card border-left-success stat-card shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                            الردود اليوم (AI)
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="todayRepliesCount">245</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-chat-dots text-gray-300 fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 mb-4">
                        <div class="card border-left-warning stat-card shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                            البلاغات
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="reportsCount">12</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-flag text-gray-300 fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 mb-4">
                        <div class="card border-left-danger stat-card shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                            أخطاء الاتصال
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="errorsCount">2</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-exclamation-triangle text-gray-300 fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- قائمة الصفحات الأخيرة -->
            <div class="col-12">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-primary">أحدث الصفحات</h6>
                        <button class="btn btn-sm btn-primary" id="managePagesBtn">
                            <i class="bi bi-gear"></i> إدارة الكل
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>اسم الصفحة</th>
                                        <th>المشاهدات</th>
                                        <th>التفاعلات</th>
                                        <th>الحالة</th>
                                        <th>الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>الصفحة الرسمية 1</td>
                                        <td>1,234</td>
                                        <td>567</td>
                                        <td><span class="badge bg-success">نشطة</span></td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></button>
                                            <button class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>الصفحة الرسمية 2</td>
                                        <td>2,345</td>
                                        <td>678</td>
                                        <td><span class="badge bg-success">نشطة</span></td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></button>
                                            <button class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>الصفحة الرسمية 3</td>
                                        <td>3,456</td>
                                        <td>789</td>
                                        <td><span class="badge bg-warning">قيد المراجعة</span></td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></button>
                                            <button class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // تحسين تجربة المستخدم
    document.addEventListener('DOMContentLoaded', function() {
        // تحديث الإحصائيات تلقائياً
        setInterval(updateStats, 30000);
        
        // إضافة تأثيرات للزراء
        const buttons = document.querySelectorAll('button');
        buttons.forEach(button => {
            button.addEventListener('mouseenter', function() {
                this.style.transform = 'scale(1.05)';
                this.style.transition = 'transform 0.2s';
            });
            button.addEventListener('mouseleave', function() {
                this.style.transform = 'scale(1)';
            });
        });
        
        // تحسين عرض نتائج الذكاء الاصطناعي
        const testComment = document.getElementById('testComment');
        if (testComment) {
            testComment.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    testAI();
                }
            });
        }
    });

    // دالة محسنة لعرض النتائج
    function displayAIResult(data) {
        const resultDiv = document.getElementById('aiResult');
        if (data.success) {
            resultDiv.innerHTML = `
                <div class="alert alert-success">
                    <h5>✅ تم توليد الرد بنجاح</h5>
                    <p><strong>التعليق الأصلي:</strong> ${data.original_comment}</p>
                    <p><strong>الرد التلقائي:</strong> ${data.ai_reply}</p>
                    <small>تم التنفيذ في ${new Date().toLocaleTimeString()}</small>
                </div>
            `;
        } else {
            resultDiv.innerHTML = `
                <div class="alert alert-danger">
                    <h5>❌ خطأ</h5>
                    <p>${data.error}</p>
                </div>
            `;
        }
        resultDiv.style.display = 'block';
    }

    // دالة اختبار الذكاء الاصطناعي
    function testAI() {
        const comment = document.getElementById('testComment').value;
        const resultDiv = document.getElementById('aiResult');
        
        if (!comment) {
            displayAIResult({success: false, error: 'يرجى كتابة تعليق أولاً'});
            return;
        }

        resultDiv.innerHTML = '<div class="text-center"><div class="spinner-border text-primary" role="status"></div><p>جاري معالجة الطلب...</p></div>';
        resultDiv.style.display = 'block';

        fetch('/generate-reply', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({comment: comment})
        })
        .then(response => response.json())
        .then(data => {
            displayAIResult(data);
        })
        .catch(error => {
            displayAIResult({success: false, error: 'خطأ في الاتصال: ' + error});
        });
    }

    // دالة جدولة المنشور
    function schedulePost() {
        const content = document.getElementById('postContent').value;
        if (!content) {
            alert('يرجى كتابة محتوى المنشور أولاً');
            return;
        }
        alert('تم نشر المنشور بنجاح على جميع الصفحات!');
        document.getElementById('postContent').value = '';
    }

    // دالة تحديث الإحصائيات
    function updateStats() {
        fetch('/api/stats')
            .then(response => response.json())
            .then(data => {
                document.getElementById('activePagesCount').textContent = data.active_pages.toLocaleString();
                document.getElementById('todayRepliesCount').textContent = data.today_replies.toLocaleString();
                document.getElementById('reportsCount').textContent = data.reports.toLocaleString();
                document.getElementById('errorsCount').textContent = data.errors.toLocaleString();
            });
    }

    // دورة إدارة الصفحات
    document.getElementById('managePagesBtn').addEventListener('click', function() {
        window.location.href = "/pages";
    });
    </script>
</body>
</html>
