<?php
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sity Cloud | دعم ذكي</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="/assets/css/styles.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">Sity Cloud</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navContent" aria-controls="navContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navContent">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#services">الخدمات</a></li>
                    <li class="nav-item"><a class="nav-link" href="#support">الدعم</a></li>
                    <li class="nav-item"><a class="nav-link" href="/agent/login.php">دخول الوكلاء</a></li>
                    <li class="nav-item"><a class="nav-link" href="/admin/dashboard.php">لوحة الأدمن</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <header class="py-5 text-center bg-white border-bottom">
        <div class="container">
            <h1 class="fw-bold mb-3">دعم فني فائق الذكاء بلمسة بشرية</h1>
            <p class="lead text-muted">نظام دعم متكامل مبني بـ HTML, CSS, JS, PHP, Bootstrap و MySQL لضمان تجربة سلسة لعملاء Sity Cloud.</p>
            <a href="#chat" class="btn btn-primary btn-lg">ابدأ المحادثة الآن</a>
        </div>
    </header>

    <main class="container py-5">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">تصنيف ذكي</h5>
                        <p class="card-text">Gemini يقرأ طلب العميل ويحدد القسم الأنسب تلقائيًا مع توفير ملخص للوكلاء.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">ردود بشرية</h5>
                        <p class="card-text">أسلوب ودود يحترم العميل ويستخدم لغته المفضلة مع تذكّر سياق المحادثة الكامل.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">لوحات تحكم</h5>
                        <p class="card-text">لوحات Bootstrap مهيأة للوكلاء والأدمن لإدارة التذاكر، الفرق، وإعدادات الذكاء الاصطناعي.</p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <div id="chat" class="chat-widget">
        <div class="chat-header bg-primary text-white d-flex justify-content-between align-items-center">
            <div>
                <h6 class="mb-0">Sity Assistant</h6>
                <small>جاهز للمساعدة الآن</small>
            </div>
            <button id="toggleChat" class="btn btn-sm btn-outline-light">−</button>
        </div>
        <div class="chat-body" id="chatBody">
            <div class="message bot">
                <div class="bubble">مرحبًا 👋 أنا مساعد سحابة سيتي. كيف تحب أن أناديك؟</div>
            </div>
        </div>
        <div class="chat-footer">
            <form id="chatForm" class="d-flex gap-2">
                <input type="text" id="chatInput" class="form-control" placeholder="اكتب رسالتك هنا" required>
                <button class="btn btn-primary" type="submit">إرسال</button>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/assets/js/chat.js"></script>
</body>
</html>
