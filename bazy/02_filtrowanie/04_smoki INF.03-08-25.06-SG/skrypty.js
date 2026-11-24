// const nDivs = document.querySelectorAll('nav > div');
// const mSec = document.querySelectorAll('main > section');

const nDiv1E = document.querySelector('.ndiv1');
const nDiv2E = document.querySelector('.ndiv2');
const nDiv3E = document.querySelector('.ndiv3');

const msec1E = document.querySelector('.msec1');
const msec2E = document.querySelector('.msec2');
const msec3E = document.querySelector('.msec3');



nDiv1E.addEventListener('click', e=>{
    nDiv1E.style.backgroundColor = 'MistyRose';
    nDiv2E.style.backgroundColor = '#FFAEA5';
    nDiv3E.style.backgroundColor = '#FFAEA5';

    msec1E.style.display = 'block';
    msec2E.style.display = 'none';
    msec3E.style.display = 'none';
})


nDiv2E.addEventListener('click', e=>{
    nDiv2E.style.backgroundColor = 'MistyRose';
    nDiv1E.style.backgroundColor = '#FFAEA5';
    nDiv3E.style.backgroundColor = '#FFAEA5';

    msec2E.style.display = 'block';
    msec1E.style.display = 'none';
    msec3E.style.display = 'none';
})


nDiv3E.addEventListener('click', e=>{
    nDiv3E.style.backgroundColor = 'MistyRose';
    nDiv2E.style.backgroundColor = '#FFAEA5';
    nDiv1E.style.backgroundColor = '#FFAEA5';

    msec3E.style.display = 'block';
    msec2E.style.display = 'none';
    msec1E.style.display = 'none';
})

