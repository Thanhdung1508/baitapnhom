document.addEventListener('DOMContentLoaded', () => {
    const colorInput = document.getElementById('selectedColor');
    const sizeInput  = document.getElementById('selectedSize');

    document.querySelectorAll('.color-option').forEach(item => {
        item.addEventListener('click', () => {
            document.querySelectorAll('.color-option')
                .forEach(i => i.classList.remove('active'));

            item.classList.add('active');
            if (colorInput) colorInput.value = item.dataset.color;
        });
    });

    document.querySelectorAll('.size-option').forEach(item => {
        item.addEventListener('click', () => {
            document.querySelectorAll('.size-option')
                .forEach(i => i.classList.remove('active'));

            item.classList.add('active');
            if (sizeInput) sizeInput.value = item.dataset.size;
        });
    });
});

function moGioHang(){
    document.getElementById('khung-gio-hang').classList.add('hien')
    document.getElementById('overlay-gio-hang').classList.add('hien')
    document.body.classList.add('lock-scroll')
}
function dongGioHang(){
    document.getElementById('khung-gio-hang').classList.remove('hien')
    document.getElementById('overlay-gio-hang').classList.remove('hien')
    document.body.classList.remove('lock-scroll')
}
function themVaoGioHang(btn) {
    const colorInput = document.getElementById('selectedColor');
    const sizeInput  = document.getElementById('selectedSize');

    const mau  = colorInput ? colorInput.value : null;
    const size = sizeInput ? sizeInput.value : null;

    if (colorInput && !mau) {
        alert('Chọn màu');
        return;
    }
    if (sizeInput && !size) {
        alert('Chọn size');
        return;
    }

    fetch('/gio-hang/them', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document
                .querySelector('meta[name="csrf-token"]')
                .getAttribute('content')
        },
        body: JSON.stringify({
            id: btn.dataset.id,
            mau: mau,
            size: size
        })
    })
    .then(res => res.json())
    .then(data => {
    capNhatSoLuong(data.count)
    capNhatMiniCart(data.item)
    document.querySelector('.gio-tong b').innerText = data.tong + 'đ'
    moGioHang()
})
    .catch(err => {
        console.error(err);
        alert('Lỗi thêm giỏ hàng');
    });
}

function capNhatSoLuong(count) {
    const badge = document.querySelector('.cart-count');
    if (badge) {
        badge.innerText = count;
    }
}
function capNhatSoLuongSP(key, action){
   fetch('/gio-hang/cap-nhat',{
        method:'POST',
        headers:{
            'Content-Type':'application/json',
            'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content
        },
        body:JSON.stringify({key,action})
    })
    .then(r=>r.json())
    .then(data=>{
        if(!data.success)return
        const row=document.querySelector(`[data-key="${key}"]`)
        if(data.soluong===0){
            row.remove()
        }else{
            row.querySelector('.qty').innerText=data.soluong
        }
        document.querySelector('.summary-row b').innerText=data.tong+'đ'
        if(document.querySelectorAll('.cart-item').length===0)location.reload()
    })
}

function capNhatMiniCart(item){
    let list = document.getElementById('gio-hang-list')
    if(!list) return

    let key = item.key
    let exist = list.querySelector(`[data-key="${key}"]`)

    if(exist){
        let sl = exist.querySelector('.soluong')
        sl.innerText = 'x' + item.soluong
    } else {
        let div = document.createElement('div')
        div.className = 'gio-item'
        div.setAttribute('data-key', key)
        div.innerHTML = `
            <img src="${item.hinh}">
            <div>
                <p class="ten">${item.ten}</p>
                <small>${item.mau ?? ''} ${item.size ?? ''}</small>
                <p class="soluong">x${item.soluong}</p>
            </div>
        `
        list.appendChild(div)
    }
}





