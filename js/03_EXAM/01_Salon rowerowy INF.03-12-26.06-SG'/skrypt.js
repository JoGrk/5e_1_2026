const heightRangeE=document.getElementById('height-range');
const heightInputE=document.getElementById('height-input');

const btnE = document.querySelector('button');

const mountainE = document.getElementById('mountain');
const roadE = document.getElementById('road');
const trekkingE = document.getElementById('trekking');

heightRangeE.addEventListener('input', e=>{
    heightInputE.value = heightRangeE.value;
})

btnE.addEventListener('click', e=>{
    let size
    if(mountainE.checked){
        size = 0.26 * heightInputE.value;
    }
    else if(roadE.checked){
        size = 0.3 * heightInputE.value;
    }
    else if(trekkingE.checked){
        ...
    }
})