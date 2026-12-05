document.addEventListener('DOMContentLoaded', function () {
 document.querySelectorAll('.cp-home [data-home-track]').forEach(function(track){
  if(track.dataset.homeReady)return;track.dataset.homeReady='1';
  const wrap=document.createElement('div');wrap.className='cp-home-carousel';track.before(wrap);wrap.append(track);
  const controls=document.createElement('div');controls.className='cp-home-controls';
  const buttons=[-1,1].map(function(dir){const b=document.createElement('button');b.type='button';b.textContent=dir<0?'←':'→';b.setAttribute('aria-label',(dir<0?'Previous ':'Next ')+track.dataset.homeTrack+' story');b.addEventListener('click',function(){const child=track.firstElementChild;if(!child)return;const gap=parseFloat(getComputedStyle(track).columnGap)||0;track.scrollBy({left:dir*(child.getBoundingClientRect().width+gap),behavior:matchMedia('(prefers-reduced-motion: reduce)').matches?'auto':'smooth'});});controls.append(b);return b;});
  wrap.append(controls);function update(){const max=track.scrollWidth-track.clientWidth;controls.hidden=max<2;buttons[0].disabled=track.scrollLeft<2;buttons[1].disabled=track.scrollLeft>=max-2;}track.addEventListener('scroll',update,{passive:true});window.addEventListener('resize',update);if(window.ResizeObserver)new ResizeObserver(update).observe(track);update();
 });
});
