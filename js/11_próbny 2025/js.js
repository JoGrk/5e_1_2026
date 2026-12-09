// const d1E = document.getElementById('d1')
// const d2E = document.getElementById('d2')
// const p1E = document.getElementById('p1') 


const dishAllE = document.querySelectorAll('.left img');
const pAllE = document.querySelectorAll('.dish'); 


// d1E.addEventListener('click', e=> {
//     if(d1E.classList.contains('border')){
//         d1E.classList.remove('border')
//         p1E.style.display ='none'
//     }
//     else{
//         d1E.classList.add('border')
//         p1E.style.display ='block'
//     }
// })



dishAllE.forEach((img,idx) => {
    img.addEventListener('click', e=> {
    if(img.classList.contains('border')){
        img.classList.remove('border')
        pAllE[idx].style.display ='none'
    }
    else{
        img.classList.add('border')
        pAllE[idx].style.display ='block'
    }
})
})
