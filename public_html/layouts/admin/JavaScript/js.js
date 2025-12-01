document.addEventListener('DOMContentLoaded', () => {
    const publishSwitch = document.getElementById('publishSwitch');


    const priceEl = document.getElementById('price');
    priceEl.addEventListener('input', (e) => {
        let value = e.target.value.replace(/,/g, ''); // حذف ویرگول‌های قبلی
        if (!isNaN(value) && value !== '') {
            e.target.value = Number(value).toLocaleString('en-US'); // هر ۳ رقم جدا
        } else {
            e.target.value = '';
        }
    });


});
