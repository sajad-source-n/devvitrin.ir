<div>
    <div id="Support">

        <button id="supportBtn" aria-label="پشتیبانی" title="پشتیبانی">
            <svg viewBox="0 0 24 24" fill="currentColor">
                <path
                    d="M21 6h-2v9H6v2c0 .55.45 1 1 1h11l4 4V7c0-.55-.45-1-1-1zm-4 6V3c0-.55-.45-1-1-1H3c-.55 0-1 .45-1 1v14l4-4h10c.55 0 1-.45 1-1z"/>
            </svg>
        </button>
        <div id="backdrop"></div>

        <aside id="supportPanel" role="dialog" aria-modal="true" aria-labelledby="spTitle">
            <div class="panel-header">
                <span class="badge-dot"></span>
                <div class="title" id="spTitle">پشتیبانی آنلاین</div>
                <button class="close-btn" id="closePanel" aria-label="بستن">
                    <svg viewBox="0 0 24 24" fill="currentColor">
                        <path
                            d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/>
                    </svg>
                </button>
            </div>
            <div class="tabs">
                <button class="tab-btn active" data-tab="tabForm">فرم درخواست</button>
                <button class="tab-btn" data-tab="tabChat">چت آنلاین</button>
            </div>
            <div class="panel-body">
                <section id="tabForm">
                    <form id="supportForm" class="form-grid" novalidate>
                        <div class="row">
                            <input class="input" id="fullname" name="fullname" type="text"
                                   placeholder="نام کامل"
                                   autocomplete="name" required>
                            <input class="input" id="email" name="email" type="email"
                                   placeholder="آدرس ایمیل"
                                   required
                                   autocomplete="email">
                        </div>
                        <div class="row">
                            <input class="input" id="phone" name="phone" type="tel"
                                   placeholder="شماره تماس (اختیاری)"
                                   autocomplete="tel" pattern="^0?9\d{9}$">
                        </div>

                        <input class="input" id="topic" name="topic" type="text"
                               placeholder="موضوع درخواست"
                               required
                               autocomplete="off">
                        <textarea class="textarea" id="message" name="message"
                                  placeholder="شرح دقیق درخواست خود را بنویسید..."
                                  required autocomplete="off"></textarea>
                        <div class="actions">
                            <button type="reset" class="btn secondary">پاک کردن فرم</button>
                            <button type="submit" class="btn">ارسال درخواست</button>
                        </div>
                        <div id="statusOk" class="status ok">✅ درخواست شما با موفقیت ثبت شد. کد پیگیری:
                            <b
                                id="ticketId"></b>
                        </div>
                        <div id="statusErr" class="status err">⚠️ لطفاً تمام فیلدهای الزامی را به درستی
                            تکمیل
                            کنید.
                        </div>
                    </form>
                </section>
                <section id="tabChat" hidden>
                    <div class="chat-wrap">
                        <div class="chat-messages" id="chatMessages">
                            <div class="msg support">سلام! 👋 به پشتیبانی آنلاین خوش آمدید. چگونه
                                می‌توانم به شما
                                کمک
                                کنم؟
                            </div>
                        </div>
                        <div class="chat-input">
                            <input id="chatInput" type="text" placeholder="پیام خود را اینجا بنویسید..."
                                   aria-label="متن پیام">
                            <button id="sendBtn" class="chat-send" aria-label="ارسال پیام">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M22 2L11 13M22 2L15 22L11 13M11 13L2 9"
                                          stroke="currentColor"
                                          stroke-width="2"
                                          stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </section>
            </div>
        </aside>
    </div>
</div>
