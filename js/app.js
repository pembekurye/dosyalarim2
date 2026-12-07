document.addEventListener('DOMContentLoaded', () => {
    let Arr = [], 
        empty,
        forDeletion = ['true'],
        legendElem = document.querySelector('.collapsed');
    
    legendElem.addEventListener('click', function () {
        this.classList.toggle('changeIcon');
        this.parentElement.nextElementSibling.classList.toggle('hidden');
    })
    
let form = document.querySelector('form'),
    TCID = form.elements[0]
    
    form.addEventListener('submit', (e) => {
        e.preventDefault();

        TCNOKontrol(TCID.value) === false ? (popupSettings('Kimlik Bilgilerinizi Eksiksiz Giriniz'), Arr = Arr.filter(item => !forDeletion.includes(item))) :
        Arr.push('true'); 

        Arr.length >= 1 ? form.submit() : empty;
    })
})

