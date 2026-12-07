function TCNOKontrol(TCNO) {
    var tek = 0, cift = 0, sonuc = 0, TCToplam = 0, 
        i = 0,
        hatali = [11111111110, 22222222220, 33333333330, 44444444440, 55555555550, 66666666660, 7777777770, 88888888880, 99999999990];;

    if (TCNO.length != 11) return false;
    if (isNaN(TCNO)) return false;
    if (TCNO[0] == 0) return false;

    tek = parseInt(TCNO[0]) + parseInt(TCNO[2]) + parseInt(TCNO[4]) + parseInt(TCNO[6]) + parseInt(TCNO[8]);
    cift = parseInt(TCNO[1]) + parseInt(TCNO[3]) + parseInt(TCNO[5]) + parseInt(TCNO[7]);

    tek = tek * 7;
    sonuc = Math.abs(tek - cift);
    if (sonuc % 10 != TCNO[9]) return false;

    for (var i = 0; i < 10; i++) {
    TCToplam += parseInt(TCNO[i]);
    }

    if (TCToplam % 10 != TCNO[10]) return false;

    if (hatali.toString().indexOf(TCNO) != -1) return false;

    return true;
}

const popupSettings = (msg) => {
    let popup = document.querySelector('.popup'),
        okBtn = document.querySelector('.okBtn'),
        closeBtn = document.querySelector('.containerPopup_title_closeBtn'),
        msgDiv = document.querySelector('.msgBox');
    okBtn.addEventListener('click', () => popup.style.display = 'none');
    closeBtn.addEventListener('click', () => popup.style.display = 'none');
    popup.style.display = 'block';
    msgDiv.innerText = msg;
}

function plakaRegExp(plaka){
    return /^(0[1-9]|[1-7][0-9]|8[01])(([A-PR-VYZ])(\d{4,5})|([A-PR-VYZ]{2})(\d{3,4})|([A-PR-VYZ]{3})(\d{2,3}))$/.test(plaka);
}

function phoneRegExp(phone){
    return /(05|5)[0-9][0-9][1-9]([0-9]){6}/.test(phone);
}

function spacePrevent() {
    if (event.keyCode == 32) {
        return false;
    }
}

function onlyNumberKey(evt) {
    var ASCIICode = (evt.which) ? evt.which : evt.keyCode
    if (ASCIICode > 31 && (ASCIICode < 48 || ASCIICode > 57))
        return false;
    return true;
}

function generateRandomLetter() {
    let alphabet = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz"
    return alphabet[Math.floor(Math.random() * alphabet.length)].toUpperCase();
  }
  
function generateNumber(min, max) {
    let value = Math.floor(Math.random() * (max - min)) + min;
    return value;
}

function generated(){
    return "2021" + generateNumber(100000, 999999) + generateRandomLetter() + generateRandomLetter() + generateRandomLetter() + generateNumber(1000000, 9999999);
}
