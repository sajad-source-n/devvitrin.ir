document.addEventListener('DOMContentLoaded', () => {


    (() => {
        const body = document.body;
        const sun = document.querySelector('.sun-icon');
        const moon = document.querySelector('.moon-icon');

        function setTheme(mode) {
            body.classList.toggle('dark-mode', mode === 'dark');
            body.classList.toggle('light-mode', mode === 'light');
            localStorage.setItem('theme', mode);
            sun.style.display = mode === 'dark' ? 'inline' : 'none';
            moon.style.display = mode === 'light' ? 'inline' : 'none';
        }

        setTheme(localStorage.getItem('theme') === 'dark' ? 'dark' : 'light');
        sun.addEventListener('click', () => setTheme('light'));
        moon.addEventListener('click', () => setTheme('dark'));
    })();


    (() => {
        const searchBox = document.getElementById('searchBox');
        const searchInput = document.getElementById('searchInput');
        const overlay = document.querySelector('.overlay');
        let savedScrollY = 0;

        if (!searchInput) return;

        searchInput.addEventListener('focus', () => {
            searchBox.classList.add('focused');
            overlay.classList.add('active');
            savedScrollY = window.scrollY;

            document.body.style.position = 'fixed';
            document.body.style.top = `-${savedScrollY}px`;
            document.body.style.width = '100%';
        });

        searchInput.addEventListener('blur', () => {
            searchBox.classList.remove('focused');
            overlay.classList.remove('active');

            document.body.style.position = '';
            document.body.style.top = '';
            document.body.style.width = '';
            window.scrollTo(0, savedScrollY);

            if (searchInput.value === '') {
                searchInput.placeholder = searchInput.dataset.placeholder || searchInput.placeholder;
            }
        });

        overlay.addEventListener('click', () => searchInput.blur());

        searchInput.addEventListener('keydown', e => {
            if (e.key === 'Enter') {
                e.preventDefault();
                const query = searchInput.value.trim();
                if (query) window.location.href = `/search?q=${encodeURIComponent(query)}`;
            }
        });
    })();


    (() => {
        const slides = [...document.querySelectorAll('.slide')].filter(s => s.src?.trim());
        if (!slides.length) return;

        const dotsContainer = document.getElementById('dots');
        const sliderContainer = document.getElementById('slider-container');
        const prevBtn = document.querySelector('.nav-img.prev');
        const nextBtn = document.querySelector('.nav-img.next');

        let index = 0;
        let interval;

        const show = i => {
            slides[index].classList.remove('active');
            dots[index].classList.remove('active');
            index = (i + slides.length) % slides.length;
            slides[index].classList.add('active');
            dots[index].classList.add('active');
        };

        const next = () => show(index + 1);
        const prev = () => show(index - 1);

        dotsContainer.innerHTML = '';
        slides.forEach((_, i) => {
            const dot = document.createElement('span');
            dot.className = `dot${i === 0 ? ' active' : ''}`;
            dot.onclick = () => show(i);
            dotsContainer.appendChild(dot);
        });

        const dots = [...dotsContainer.querySelectorAll('.dot')];
        prevBtn.onclick = prev;
        nextBtn.onclick = next;

        const start = () => (interval = setInterval(next, 4000));
        const stop = () => clearInterval(interval);

        sliderContainer.onmouseenter = () => {
            stop();
            dotsContainer.style.opacity = '1';
        };
        sliderContainer.onmouseleave = () => {
            start();
            dotsContainer.style.opacity = '0';
        };

        start();
    })();


    (() => {
        const menu = document.getElementById('menu');
        if (!menu) return;

        let sliderHeight = document.querySelector('.slider-container')?.offsetHeight || 500;

        // روی موبایل ارتفاع رو دستی می‌ذاریم
        if (window.innerWidth < 600) {
            sliderHeight = window.innerWidth * 0.55; // نسبت سالم
        }
        let lastScroll = 0;

        window.addEventListener('scroll', () => {
            const scrollY = window.scrollY;
            if (scrollY > sliderHeight) {
                menu.classList.toggle('hide', scrollY > lastScroll);
            } else {
                menu.classList.remove('hide');
            }
            lastScroll = scrollY;
        });
    })();


    (() => {
        const body = document.body;
        const openBtn = document.getElementById('supportBtn');
        const closeBtn = document.getElementById('closePanel');
        const backdrop = document.getElementById('backdrop');
        const panel = document.getElementById('supportPanel');
        if (!openBtn || !panel) return;

        let scrollPos = 0;

        const togglePanel = show => {
            if (show) {
                scrollPos = window.pageYOffset;
                body.classList.add('open');
                document.documentElement.style.overflow = 'hidden';
                document.body.style.position = 'fixed';
                document.body.style.top = `-${scrollPos}px`;
                document.body.style.width = '100%';
            } else {
                body.classList.remove('open');
                document.documentElement.style.removeProperty('overflow');
                document.body.style.removeProperty('position');
                document.body.style.removeProperty('top');
                document.body.style.removeProperty('width');
                window.scrollTo(0, scrollPos);
            }
        };

        [openBtn, closeBtn, backdrop].forEach(btn => {
            btn?.addEventListener('click', e => {
                e.preventDefault();
                togglePanel(!body.classList.contains('open') && btn === openBtn ? true : false);
            });
        });

        panel.addEventListener('wheel', e => e.stopPropagation());
    })();


    (() => {
        const form = document.getElementById('supportForm');
        if (!form) return;

        const ok = document.getElementById('statusOk');
        const err = document.getElementById('statusErr');
        const ticket = document.getElementById('ticketId');
        const messages = document.getElementById('chatMessages');
        const chatInput = document.getElementById('chatInput');
        const sendBtn = document.getElementById('sendBtn');
        const tabs = document.querySelectorAll('.tab-btn');
        const pages = {
            tabForm: document.getElementById('tabForm'),
            tabChat: document.getElementById('tabChat')
        };

        const createRipple = e => {
            const btn = e.currentTarget;
            const circle = document.createElement('span');
            const d = Math.max(btn.clientWidth, btn.clientHeight);
            const r = d / 2;
            circle.style.width = circle.style.height = `${d}px`;
            circle.style.left = `${e.clientX - btn.getBoundingClientRect().left - r}px`;
            circle.style.top = `${e.clientY - btn.getBoundingClientRect().top - r}px`;
            circle.classList.add('ripple');
            btn.querySelector('.ripple')?.remove();
            btn.appendChild(circle);
        };

        tabs.forEach(btn => {
            btn.addEventListener('click', e => {
                createRipple(e);
                tabs.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                Object.keys(pages).forEach(k => (pages[k].hidden = btn.dataset.tab !== k));
                if (btn.dataset.tab === 'tabChat') setTimeout(() => chatInput.focus(), 300);
            });
        });

        form.addEventListener('submit', e => {
            e.preventDefault();
            ok.style.display = err.style.display = 'none';

            if (!form.checkValidity()) {
                err.style.display = 'block';
                form.animate([{transform: 'translateX(-5px)'}, {transform: 'translateX(5px)'}, {transform: 'none'}], {duration: 200});
                return;
            }

            ticket.textContent = 'T-' + Math.random().toString(36).substring(2, 8).toUpperCase();
            ok.style.display = 'block';
            setTimeout(() => form.reset(), 2000);
        });

        const addMsg = (text, who = 'user') => {
            const msg = document.createElement('div');
            msg.className = `msg ${who}`;
            msg.textContent = text;
            messages.appendChild(msg);
            messages.scrollTo({top: messages.scrollHeight, behavior: 'smooth'});
        };

        const sendUser = () => {
            const text = chatInput.value.trim();
            if (!text) return;
            addMsg(text, 'user');
            chatInput.value = '';

            setTimeout(() => {
                const replies = [
                    'پیام شما دریافت شد. لطفاً منتظر بمانید...',
                    'چطور می‌توانم کمکتان کنم؟',
                    'در حال بررسی درخواست شما هستم...',
                    'لطفاً توضیح بیشتری بدهید.',
                    'مشکل شما را متوجه شدم، در حال حل آن هستم.'
                ];
                addMsg(replies[Math.floor(Math.random() * replies.length)], 'support');
                chatInput.focus();
            }, 1000 + Math.random() * 1500);
        };

        sendBtn.addEventListener('click', e => {
            createRipple(e);
            sendUser();
        });
        chatInput.addEventListener('keydown', e => {
            if (e.key === 'Enter') {
                e.preventDefault();
                sendUser();
            }
        });

        if (localStorage.getItem('supportFormData')) {
            try {
                const data = JSON.parse(localStorage.getItem('supportFormData'));
                Object.keys(data).forEach(k => (form.elements[k] ? (form.elements[k].value = data[k]) : null));
            } catch {
                localStorage.removeItem('supportFormData');
            }
        }

        form.addEventListener('input', () => {
            const d = {
                fullname: form.elements.fullname.value,
                email: form.elements.email.value,
                phone: form.elements.phone.value,
                topic: form.elements.topic.value
            };
            localStorage.setItem('supportFormData', JSON.stringify(d));
        });
    })();


    (() => {
        document.getElementById('copyYear').textContent = new Date().getFullYear();

        document.querySelector('.to-top')?.addEventListener('click', () => {
            window.scrollTo({top: 0, behavior: 'smooth'});
        });

        const nlInput = document.getElementById('nl');
        if (nlInput) {
            nlInput.addEventListener('input', function () {
                const pattern = /^[a-zA-Z0-9._%+-]+@gmail\.com$/i;
                this.style.borderBottom = pattern.test(this.value.trim())
                    ? '2px solid limegreen'
                    : '2px solid crimson';
            });
        }
    })();


});
