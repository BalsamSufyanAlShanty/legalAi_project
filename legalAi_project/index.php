<?php
session_start();
require_once 'includes/db_connect.php';
$isLoggedIn = isset($_SESSION['user_id']) ? true : false;?>


<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>المستشار القانوني - منصة الاستشارات الذكية</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <!-- النافبار -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary-dark fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#home">
                <i class="fas fa-balance-scale text-gold"></i> المستشار القانوني
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link active" href="#home">الرئيسية</a></li>
                    <li class="nav-item"><a class="nav-link" href="#services">خدماتنا</a></li>
                    <li class="nav-item"><a class="nav-link" href="#testimonials">آراء العملاء</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">من نحن</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">اتصل بنا</a></li>
                </ul>
                
                <!-- زر تسجيل الدخول/تسجيل الخروج -->
                <div class="navbar-nav">
                    <?php if($isLoggedIn && isset($_SESSION['user'])): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-gold" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user me-1"></i><?php echo htmlspecialchars($_SESSION['user']['name']); ?>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="auth/logout.php"><i class="fas fa-sign-out-alt me-2"></i>تسجيل الخروج</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="auth/login.php">
                                <i class="fas fa-sign-in-alt me-1"></i>تسجيل الدخول
                            </a>
                        </li>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- الأقسام كلها في صفحة واحدة -->

    <!-- القسم 1: الرئيسية -->
    <section id="home" class="hero-section d-flex align-items-center text-center text-white">
        <div class="container">
            <h1 class="display-4 fw-bold mb-4">حلول قانونية ذكية وموثوقة</h1>
            <p class="lead mb-4">احصل على استشارتك القانونية فورًا عبر مستشارك الذكي الذي يعمل بتقنية الذكاء الاصطناعي المتقدمة.</p>
            <button class="btn btn-gold btn-lg" onclick="toggleChat()">اسأل المستشار الذكي الآن</button>
        </div>
    </section>
    </section>
<div class="section-divider"></div>
<section id="services" class="py-5 bg-light">


    <!-- القسم 2: خدماتنا -->
    <section id="services" class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5 fw-bold text-primary-dark">خدماتنا القانونية</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card service-card h-100 text-center p-4">
                        <i class="fas fa-gavel fa-3x text-gold mb-3"></i>
                        <h4>الاستشارات الجنائية</h4>
                        <p class="text-muted">دفاع قانوني شامل واستشارات دقيقة في القضايا الجنائية.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card service-card h-100 text-center p-4">
                        <i class="fas fa-building fa-3x text-gold mb-3"></i>
                        <h4>تأسيس الشركات</h4>
                        <p class="text-muted">صياغة العقود وتأسيس الشركات وفق الأنظمة الحديثة.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card service-card h-100 text-center p-4">
                        <i class="fas fa-users fa-3x text-gold mb-3"></i>
                        <h4>الأحوال الشخصية</h4>
                        <p class="text-muted">قضايا الأسرة، الميراث، والطلاق بسرية تامة.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    </section>
<div class="section-divider"></div>
<section id="testimonials" class="py-5 bg-white">

    <!-- القسم 3: آراء العملاء -->
    <section id="testimonials" class="py-5 bg-white">
        <div class="container">
            <h2 class="text-center mb-5 text-primary-dark fw-bold">ماذا يقول عملاؤنا عن خبرتنا</h2>
            <div class="row justify-content-center">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="testimonial-card p-4 h-100 shadow-sm border-start border-5 border-gold">
                        <i class="fas fa-quote-right fa-2x text-gold mb-3 float-end"></i>
                        <p class="text-muted fst-italic">"بصراحة، الشات بوت كان نقطة تحول. حصلت على توضيح قانوني فوري ساعدني على اتخاذ قرار سريع. احترافية عالية وخدمة متطورة."</p>
                        <div class="mt-3 pt-2 border-top">
                            <h6 class="fw-bold text-primary-dark mb-0">المحامي علي القحطاني</h6>
                            <small class="text-gold">عميل استشارات</small>
                        </div>
                    </div>
                </div>
                 <div class="col-lg-4 col-md-6 mb-4">
                    <div class="testimonial-card p-4 h-100 shadow-sm border-start border-5 border-gold">
                        <i class="fas fa-quote-right fa-2x text-gold mb-3 float-end"></i>
                        <p class="text-muted fst-italic">"ساعدوني في تأسيس الشركة بالكامل. تعامل احترافي ودقة في صياغة العقود لم أجدها في مكان آخر. أوصي بهم بشدة."</p>
                        <div class="mt-3 pt-2 border-top">
                            <h6 class="fw-bold text-primary-dark mb-0">منال عبد العزيز</h6>
                            <small class="text-gold">رئيسة مجلس إدارة</small>
                        </div>
                    </div>
                </div>
                <!-- بطاقة عميل -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="testimonial-card p-4 h-100 shadow-sm border-start border-5 border-gold">
                        <i class="fas fa-quote-right fa-2x text-gold mb-3 float-end"></i>
                        <p class="text-muted fst-italic">"مكتب قانوني يجمع بين الخبرة القديمة والتقنيات الحديثة، وهذا ما نحتاجه في العصر الحالي. شكراً على المتابعة الدقيقة."</p>
                        <div class="mt-3 pt-2 border-top">
                            <h6 class="fw-bold text-primary-dark mb-0">شركة الأفق للمقاولات</h6>
                            <small class="text-gold">عميل عقود</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    </section>
<div class="section-divider"></div>
<section id="about" class="py-5 bg-light">

    <!-- القسم 4: من نحن -->
    <section id="about" class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5 fw-bold text-primary-dark">من نحن</h2>
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h3 class="text-primary-dark mb-4">مكتب المستشار القانوني</h3>
                    <p class="lead text-muted">نحن منصة قانونية رائدة تجمع بين الخبرة القانونية العميقة وتقنيات الذكاء الاصطناعي المتطورة لتقديم حلول قانونية شاملة ومبتكرة.</p>
                    <p class="text-muted">تأسس مكتبنا بهدف تبسيط الإجراءات القانونية وجعل الاستشارات القانونية في متناول الجميع، مع الحفاظ على أعلى معايير الجودة والاحترافية.</p>
                </div>
                <div class="col-md-6">
                    <div class="about-image bg-primary-dark text-white text-center p-5 rounded">
                        <i class="fas fa-balance-scale fa-5x text-gold mb-4"></i>
                        <h4>الريادة في الخدمات القانونية الذكية</h4>
                    </div>
                </div>
            </div>
        </div>
    </section>
    </section>
<div class="section-divider"></div>
<section id="contact" class="py-5">

    <!-- القسم 5: اتصل بنا -->
    <section id="contact" class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card shadow-lg border-0">
                        <div class="card-body p-5">
                            <h3 class="text-center mb-4 text-primary-dark fw-bold">تواصل معنا رسمياً</h3>
                            <p class="text-center text-muted mb-4">املأ النموذج وسنقوم بالرد على استشارتك في أقرب وقت ممكن.</p>
                            <form>
                                <div class="mb-3"><input type="text" class="form-control" placeholder="الاسم الكامل" required></div>
                                <div class="mb-3"><input type="email" class="form-control" placeholder="البريد الإلكتروني" required></div>
                                <div class="mb-3"><input type="tel" class="form-control" placeholder="رقم الهاتف (اختياري)"></div>
                                <div class="mb-3"><textarea class="form-control" rows="4" placeholder="تفاصيل القضية أو الاستشارة" required></textarea></div>
                                <button type="submit" class="btn btn-primary-dark btn-lg w-100">إرسال الطلب</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <button class="chat-toggler" onclick="toggleChat()"><i class="fas fa-comments"></i></button>
    
    <div class="chatbot-container" id="chatbot">
        <div class="chatbot-header d-flex justify-content-between align-items-center">
            <span><i class="fas fa-robot me-2"></i> المستشار الذكي</span>
            <button class="btn-close btn-close-white" onclick="toggleChat()"></button>
        </div>
        
        <div class="chatbot-body" id="chatBody">
            <div class="message bot-message">
                مرحباً بك! أنا مساعدك القانوني الذكي. كيف يمكنني خدمتك اليوم في مسألتك القانونية؟
            </div>
        </div>
        
        <div class="chatbot-footer">
            <div class="mb-2">
                <select class="form-select" id="legalCategory">
                    <option value="عام">-- اختر نوع الاستشارة القانونية --</option>
                    <option value="قضايا العمل والعمال">قضايا العمل والعمال</option>
                    <option value="الأحوال الشخصية والأسرة">الأحوال الشخصية والأسرة</option>
                    <option value="الشركات والعقود التجارية">الشركات والعقود التجارية</option>
                    <option value="القضايا الجنائية">القضايا الجنائية</option>
                    <option value="العقارات والأملاك">العقارات والأملاك</option>
                </select>
            </div>
            
            <div class="input-group">
                <input type="text" id="userInput" class="form-control" placeholder="اكتب سؤالك القانوني هنا..." onkeypress="handleEnter(event)">
                <button class="btn btn-primary-dark" onclick="sendMessage()"><i class="fas fa-paper-plane"></i></button>
            </div>
            <div class="text-center mt-2">
                <small class="text-muted" style="font-size: 10px;">
                    * هذا الرد يتم بواسطة الذكاء الاصطناعي ويعتبر استشارة أولية فقط.
                </small>
            </div>
        </div>
    </div>
    
    <a href="https://wa.me/+972599495918" target="_blank" class="whatsapp-btn"><i class="fab fa-whatsapp"></i></a>

    <footer class="bg-primary-dark text-white text-center py-3">
        <p class="mb-0">جميع الحقوق محفوظة © 2024 مكتب المستشار القانوني</p>
    </footer>
 

<script>
    // تعريف متغير تسجيل الدخول من PHP
    window.isLoggedIn = <?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>;
    console.log('✅ حالة تسجيل الدخول:', window.isLoggedIn);
</script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>


</body>
</html>
