// ==== أ. التنقل الناعم بين الأقسام ====
document.addEventListener('DOMContentLoaded', function() {
    // إضافة event listeners لروابط النافبار
    document.querySelectorAll('nav a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;
            
            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                // حساب الموقع مع مراعاة النافبار الثابت
                const navbarHeight = document.querySelector('.navbar').offsetHeight;
                const targetPosition = targetElement.offsetTop - navbarHeight;
                
                // scroll ناعم
                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
                
                // تحديث النشاط في النافبار
                updateActiveNavLink(targetId);
            }
        });
    });
    
    // تحديث النشاط أثناء التمرير
    window.addEventListener('scroll', function() {
        updateActiveNavLinkOnScroll();
    });
});

// تحديث الرابط النشط في النافبار
function updateActiveNavLink(sectionId) {
    document.querySelectorAll('.navbar-nav .nav-link').forEach(link => {
        link.classList.remove('active');
        if (link.getAttribute('href') === sectionId) {
            link.classList.add('active');
        }
    });
}

// تحديث النشاط أثناء التمرير
function updateActiveNavLinkOnScroll() {
    const sections = document.querySelectorAll('section[id]');
    const navbarHeight = document.querySelector('.navbar').offsetHeight;
    
    let currentSection = '';
    
    sections.forEach(section => {
        const sectionTop = section.offsetTop - navbarHeight - 100;
        const sectionHeight = section.clientHeight;
        
        if (window.scrollY >= sectionTop && window.scrollY < sectionTop + sectionHeight) {
            currentSection = '#' + section.getAttribute('id');
        }
    });
    
    if (currentSection) {
        updateActiveNavLink(currentSection);
    }
}

// ==== ب. الشات بوت ====
function toggleChat() {
    console.log('تم النقر على زر المحادثة');
    
    const chat = document.getElementById('chatbot');
    if (chat) {
        chat.classList.toggle('open');
        console.log('حالة الشات الآن:', chat.classList.contains('open'));
    }
    return false;
}

// ==== ج. إرسال رسالة مع التحقق من تسجيل الدخول ====
function sendMessage() {
    console.log('محاولة إرسال رسالة - حالة التسجيل:', window.isLoggedIn);
    
    if (!window.isLoggedIn) {
        // احفظ السؤال قبل الانتقال
        const userInput = document.getElementById('userInput');
        if (userInput && userInput.value.trim()) {
            localStorage.setItem('pendingLegalQuestion', userInput.value.trim());
            console.log('تم حفظ السؤال:', userInput.value.trim());
        }
        
        alert("يجب تسجيل الدخول أولًا لطرح السؤال!");
        window.location.href = 'auth/login.php';
        return false;
    }

    const userInput = document.getElementById('userInput');
    const message = userInput.value.trim();
    
    if (!message) {
        alert("يرجى كتابة سؤال قبل الإرسال!");
        return false;
    }

    const chatBody = document.getElementById('chatBody');

    // إضافة رسالة المستخدم
    const userMsg = document.createElement('div');
    userMsg.className = 'message user-message';
    userMsg.textContent = message;
    chatBody.appendChild(userMsg);

    userInput.value = '';
    chatBody.scrollTop = chatBody.scrollHeight;

    // إضافة رسالة البوت
    const botMsg = document.createElement('div');
    botMsg.className = 'message bot-message';
    botMsg.textContent = '... جاري البحث عن استشارة قانونية ذكية ...';
    chatBody.appendChild(botMsg);
    chatBody.scrollTop = chatBody.scrollHeight;

    // محاكاة استجابة البوت بعد تأخير
    setTimeout(() => {
        botMsg.textContent = `رد آلي: شكراً لسؤالك عن "${message}". يرجى العلم بأن المادة القانونية ذات الصلة قد تكون ... يفضل دائماً التواصل مع محامٍ بشري لتفاصيل حالتك.`;
        chatBody.scrollTop = chatBody.scrollHeight;
        
        // مسح السؤال المحفوظ بعد الإجابة
        localStorage.removeItem('pendingLegalQuestion');
    }, 2000);
    
    return false;
}

// إرسال عند الضغط على Enter
function handleEnter(event) {
    if (event.key === 'Enter') {
        sendMessage();
        event.preventDefault();
    }
}

// ==== د. عند تحميل الصفحة ====
document.addEventListener('DOMContentLoaded', function() {
    console.log('تم تحميل الصفحة بنجاح');
    
    // التحقق من وجود إشارة تسجيل دخول ناجح
    const urlParams = new URLSearchParams(window.location.search);
    const loginSuccess = urlParams.get('login');
    const registerSuccess = urlParams.get('register');
    
    if ((loginSuccess === 'success' || registerSuccess === 'success') && window.isLoggedIn) {
        console.log('تم تسجيل الدخول بنجاح - جاري التحقق من الأسئلة المحفوظة');
        
        const savedQuestion = localStorage.getItem('pendingLegalQuestion');
        if (savedQuestion) {
            console.log('تم العثور على سؤال محفوظ:', savedQuestion);
            
            setTimeout(() => {
                // افتح الشات تلقائياً
                const chat = document.getElementById('chatbot');
                if (chat) {
                    chat.classList.add('open');
                }
                
                // املأ حقل الإدخال
                const userInput = document.getElementById('userInput');
                if (userInput) {
                    userInput.value = savedQuestion;
                }
                
                window.history.replaceState({}, document.title, window.location.pathname);
            }, 1000);
        }
    }
});

