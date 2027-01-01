const timer=document.getElementById('clock');
if(timer){
 const end=Date.now()+Number(timer.dataset.left)*1000;
 function tick(){
  const left=Math.max(0,Math.ceil((end-Date.now())/1000));
  timer.textContent=Math.floor(left/60)+':'+String(left%60).padStart(2,'0');
  if(left===0)document.querySelector('input[value="submit"]').form.requestSubmit();
  else setTimeout(tick,500);
 }
 tick();
}
for(const el of document.querySelectorAll('.confirm')) el.form.addEventListener('submit',e=>{
 if(!confirm('Discard your changes and restore the fictional data?'))e.preventDefault();
});
for(const button of document.querySelectorAll('.sample')) button.addEventListener('click',()=>{
 const fields=button.form.elements,task=fields.op.value==='task';
 fields.namedItem('name').value=task?'Design a library database':'A guide to primary keys';
 fields.body.value=task?'List three tables for a library and explain how they relate. Identify the primary key for each.':'A primary key identifies one row. For example, a library can use a book ID to distinguish books that share the same title.';
});
