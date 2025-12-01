document.addEventListener('alpine:init', () => {
    // فقط یک بار تعریف کن
    Alpine.data('otpHandler', (otp = ['', '', '', '', '', '']) => ({
        otp,

        init() {
            this.$nextTick(() => this.$refs.otp0.focus());
        },

        handleInput(e, index) {
            e.target.value = e.target.value.replace(/[^0-9]/g, '');
            this.otp[index] = e.target.value;

            if (e.target.value && index < 5) {
                this.$nextTick(() => this.$refs[`otp${index + 1}`].focus());
            }
        },

        handleKeydown(e, index) {
            const key = e.key;

            if (key === 'Backspace') {
                if (!this.otp[index] && index > 0) {
                    this.$refs[`otp${index - 1}`].focus();
                    this.otp[index - 1] = '';
                } else {
                    this.otp[index] = '';
                }
            } else if (key === 'ArrowLeft' && index > 0) {
                this.$refs[`otp${index - 1}`].focus();
            } else if (key === 'ArrowRight' && index < 5) {
                this.$refs[`otp${index + 1}`].focus();
            } else if (/^[0-9]$/.test(key)) {
                this.otp[index] = key;
                if (index < 5) {
                    this.$nextTick(() => this.$refs[`otp${index + 1}`].focus());
                }
                e.preventDefault();
            } else if (key === 'Enter') {
                if (this.otp.every(v => v)) {
                    this.$el.closest('form').dispatchEvent(new Event('submit', { bubbles: true }));
                }
            }
        }
    }));

    // تایمر OTP
    Alpine.data('otpTimer', () => ({
        timeLeft: 3,
        expired: false,
        timer: null,

        get formattedTime() {
            const min = Math.floor(this.timeLeft / 60);
            const sec = this.timeLeft % 60;
            return `${min}:${sec.toString().padStart(2, '0')}`;
        },

        init() {
            this.startTimer();
        },

        startTimer() {
            if (this.timer) clearInterval(this.timer);
            this.expired = false;

            this.timer = setInterval(() => {
                if (this.timeLeft > 0) {
                    this.timeLeft--;
                } else {
                    clearInterval(this.timer);
                    this.expired = true;
                }
            }, 1000);
        },

        restartTimer() {
            clearInterval(this.timer);
            this.timeLeft = 3;
            this.expired = false;
            this.startTimer();
        }
    }));
});

// ارتباط با Livewire
document.addEventListener('livewire:init', () => {
    Livewire.on('otp-resent', () => {
        const timerEl = document.querySelector('[x-data="otpTimer()"]');
        if (!timerEl) return;

        const timerComponent = Alpine.$data(timerEl);
        if (timerComponent && typeof timerComponent.restartTimer === 'function') {
            timerComponent.restartTimer();
        }
    });
});
