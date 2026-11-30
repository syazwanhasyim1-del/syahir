const $ = (s, root=document) => root.querySelector(s);
$('#mobileMenu')?.addEventListener('click',()=>$('.main-nav')?.classList.toggle('open'));
const today = new Date(); today.setHours(0,0,0,0);
document.querySelectorAll('input[type="date"][data-default-days]').forEach(input=>{if(!input.value){const d=new Date(today);d.setDate(d.getDate()+Number(input.dataset.defaultDays));input.value=`${d.getFullYear()}-${String(d.getMonth()+1).padStart(2,'0')}-${String(d.getDate()).padStart(2,'0')}`;}input.min=`${today.getFullYear()}-${String(today.getMonth()+1).padStart(2,'0')}-${String(today.getDate()).padStart(2,'0')}`;});
document.querySelectorAll('.flash').forEach(el=>setTimeout(()=>el.remove(),4500));
