const loginBox = document.getElementById('loginBox');
const registerBox = document.getElementById('registerBox');
const otpBox = document.getElementById('otpBox');

function showLogin() {
    loginBox.style.display = 'block';
    registerBox.style.display = 'none';
    otpBox.style.display = 'none';
}

function showRegister() {
    loginBox.style.display = 'none';
    registerBox.style.display = 'block';
    otpBox.style.display = 'none';
}

function showOtp() {
    loginBox.style.display = 'none';
    registerBox.style.display = 'none';
    otpBox.style.display = 'block';
}

showLogin();

const csrf = document.querySelector('meta[name="csrf-token"]').content;

/* REGISTER */
registerBox.addEventListener('submit', function (e) {
    e.preventDefault();

    fetch('/dang-ky-ajax', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrf,
            'Accept': 'application/json'
        },
        body: new FormData(this)
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            alert('OTP đã gửi về email');
            showOtp();
        } else {
            alert(data.message || 'Lỗi đăng ký');
        }
    });
});

/* VERIFY OTP */
otpBox.addEventListener('submit', function (e) {
    e.preventDefault();

    fetch('/otp-verify-ajax', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrf,
            'Accept': 'application/json'
        },
        body: new FormData(this)
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            alert('Xác thực thành công, mời đăng nhập');
            showLogin();
        } else {
            alert(data.message);
        }
    });
});
