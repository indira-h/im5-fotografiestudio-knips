'use strict';
(() => {
  const $ = selector => document.querySelector(selector);
  const all = selector => Array.from(document.querySelectorAll(selector));
  const params = new URLSearchParams(location.search);
  const key = 'fotografie-indira-look';
  const menu = $('.menu');
  menu.onclick = () => menu.setAttribute('aria-expanded', $('#nav').classList.toggle('open'));
  document.addEventListener('keydown', e => {
    if (e.key === 'Escape' && $('#nav').classList.contains('open')) {
      menu.click();
      menu.focus();
    }
  });

  all('[data-filter]').forEach(button => button.onclick = () => {
    all('[data-filter]').forEach(b => b.setAttribute('aria-pressed', b === button));
    const filter = button.dataset.filter;
    all('[data-cat]').forEach(a => a.hidden = filter !== 'all' && !a.dataset.cat.split(' ').includes(filter));
  });

  if ($('#finder')) {
    const worlds = [], feelings = [], steps = all('#finder>section');
    const next = $('#world-next'), result = $('#result-next'), book = $('#with-look');
    const offers = JSON.parse(book.dataset.offers);
    let stage = 0, offer;
    function show(n) {
      stage = n;
      steps.forEach((step,i) => step.hidden = i !== n);
      steps[n].querySelector('h1').focus({preventScroll:true});
      window.scrollTo(0,0);
    }
    function choices(selector, list, limit, minimum, button, output) {
      const controls = all(selector);
      function update() {
        for (const item of controls) {
          const index = list.indexOf(item);
          item.disabled = index === -1 && list.length === limit;
          item.setAttribute('aria-pressed',index !== -1);
          item.querySelector('.frame')?.setAttribute('data-order',index+1);
        }
        button.disabled = list.length < minimum;
        output.textContent = list.length+' von '+limit+' ausgewählt';
      }
      for (const item of controls) item.onclick = () => {
        const index = list.indexOf(item);
        if (index !== -1) list.splice(index,1);
        else if (list.length < limit) list.push(item);
        update();
      };
      update();
      return controls;
    }
    const tiles = choices('button.world',worlds,2,1,next,$('#n-world'));
    choices('.feelings button',feelings,3,2,result,$('#n-feel'));
    tiles.find(b => b.dataset.id === params.get('welt'))?.click();
    const images = () => worlds.map(b => b.querySelector('img')?.cloneNode(true)).filter(Boolean);
    const titles = () => [...worlds.map(b=>b.querySelector('.label').textContent),...feelings.map(b=>b.textContent)];
    next.onclick = () => {
      $('#portrait').replaceChildren(...images().slice(0,1));
      show(1);
    };
    all('[data-back]').forEach(button=>button.onclick=()=>show(stage-1));
    result.onclick = () => {
      $('#mood').replaceChildren(...images());
      $('#result-title').textContent = titles().slice(0,worlds.length).join(' & ');
      $('#mood-text').textContent = worlds.map(b=>b.dataset.text).join(' ');
      $('#feel-text').textContent = feelings.map(b=>b.dataset.text).join(' ');
      offer = worlds[0].dataset.offer;
      $('#recommend').textContent = offers[offer] ? 'Passend dazu: '+offers[offer] : 'Wähle dein Angebot bei der Buchung.';
      show(2);
    };
    book.onclick = e => {
      const data = {worlds:worlds.map(b=>b.dataset.id),feel:feelings.map(b=>b.dataset.id),
        offer,notes:$('#ideas').value,title:titles().join(' · '),time:Date.now()};
      try { sessionStorage.setItem(key,JSON.stringify(data)); }
      catch {
        if (!confirm('Dein Browser blockiert die Übernahme. Ohne gespeicherten Look weiter?')) e.preventDefault();
      }
    };
  }

  const question = $('#question');
  if (question) {
    if (params.has('look')) {
      try {
        const draft=JSON.parse(sessionStorage.getItem(key));
        if (draft && Date.now()-draft.time < 3600000)
          question.elements.notes.value=(draft.title+'\n'+draft.notes).slice(0,2000);
      } catch {}
    }
    question.onsubmit=async e=>{
      e.preventDefault();
      const status=$('#question [role=status]'), send=$('#question button');
      send.disabled=true;
      try {
        const response=await fetch(question.getAttribute('action'),{method:'POST',body:new FormData(question)});
        const reply=await response.json();
        status.textContent=reply.data.message;
        if(reply.success) {
          question.reset();
          try { sessionStorage.removeItem(key); } catch {}
        } else send.disabled=false;
      } catch {
        status.textContent='Keine eindeutige Antwort. Bitte prüfe deine Verbindung.';
        send.disabled=false;
      }
    };
  }
  const form = $('#booking');
  if (!form) return;
  const fields = form.elements;
  let look;
  if (params.has('look')) {
    try {look = JSON.parse(sessionStorage.getItem(key));} catch {}
    if (look && Date.now()-look.time < 3600000) {
      fields.worlds.value = look.worlds.join(',');
      fields.feel.value = look.feel.join(',');
      fields.notes.value = look.notes;
      $('#look-summary').hidden = false;
      $('#look-summary').textContent = 'Dein Look · '+look.title;
    } else look = null;
  }
  const radios = all('input[name="offer"]');
  const preset = look?.offer || params.get('angebot');
  const selected = radios.find(b=>b.value===preset);
  if (selected) selected.checked = true;
  let slots = JSON.parse($('.calendar').dataset.slots);
  let months = [...new Set(slots.map(s=>s.starts.slice(0,7)))];
  let current = 0;
  const err = $('#booking-error');
  const hours = $('#hours');
  const calendar = $('#days');
  function button(text,click) {
    const b = document.createElement('button');
    b.type='button';
    b.textContent=text;
    b.setAttribute('aria-pressed',false);
    b.onclick=()=>click(b);
    return b;
  }
  function summary() {
    const record=slots.find(s=>String(s.id)===fields.slot.value);
    const choice=radios.find(b=>b.checked);
    $('#review').textContent=record ? (choice ? choice.parentElement.textContent.trim()+' · ' : '')+
      record.starts.slice(0,10).split('-').reverse().join('.')+' · '+record.starts.slice(11,16)+' Uhr' : '';
  }
  radios.forEach(b=>b.onchange=summary);
  function showHours(day,available) {
    const timeButtons=available.map(s=>button(s.starts.slice(11,16)+' Uhr', b=>{
      fields.slot.value=s.id;
      all('#hours button').forEach(el=>el.setAttribute('aria-pressed',el===b));
      err.textContent='';
      summary();
    }));
    all('#days button').forEach(b=>b.setAttribute('aria-pressed',b===day));
    fields.slot.value='';
    hours.replaceChildren(...timeButtons);
    summary();
  }
  function month() {
    fields.slot.value='';
    summary();
    calendar.replaceChildren();
    hours.textContent='Wähle einen markierten Tag.';
    $('#prev').disabled=current===0;
    $('#next').disabled=current>=months.length-1;
    if(!months.length){
      $('#month').textContent='Keine freien Termine mehr';
      hours.textContent='Bitte lade die Seite neu.';
      $('#send').disabled=true;
      return;
    }
    const prefix=months[current];
    const [year,m]=prefix.split('-').map(Number);
    const first=new Date(year,m-1,1);
    $('#month').textContent=first.toLocaleDateString('de-CH',{month:'long',year:'numeric'});
    for (const label of ['Mo','Di','Mi','Do','Fr','Sa','So']) {
      const h=document.createElement('strong');
      h.textContent=label;
      calendar.append(h);
    }
    for(let j=0;j<(first.getDay()+6)%7;j++) calendar.append(document.createElement('span'));
    for(let d=1;d<=new Date(year,m,0).getDate();d++){
      const date=prefix+'-'+String(d).padStart(2,'0');
      const available=slots.filter(s=>s.starts.startsWith(date));
      const el=available.length?button(d,b=>showHours(b,available)):document.createElement('span');
      el.textContent=d;
      if(available.length)el.setAttribute('aria-label',d+'. '+$('#month').textContent);
      calendar.append(el);
    }
  }
  $('#prev').onclick=()=>{current--;month();};
  $('#next').onclick=()=>{current++;month();};
  month();
  form.onsubmit=async e=>{
    e.preventDefault();
    if(!fields.slot.value){
      err.textContent='Wähle bitte einen Tag und eine Uhrzeit.';
      $('#days button')?.focus();
      return;
    }
    const send=$('#send');
    send.disabled=true;
    err.textContent='Anfrage wird gesendet …';
    const data=new FormData(form);
    try {
      const response=await fetch(form.getAttribute('action'),{method:'POST',body:data});
      const reply=await response.json();
      if(!reply.success){
        if(response.status===409){
          slots=slots.filter(s=>String(s.id)!==data.get('slot'));
          months=[...new Set(slots.map(s=>s.starts.slice(0,7)))];
          current=0;
          month();
        }
        err.textContent=reply.data.message;
        return;
      }
      form.hidden=true;
      try {sessionStorage.removeItem(key);} catch {}
      $('#success p').textContent=reply.data.date+' · '+(reply.data.mail?
        'Deine Anfrage ist vorgemerkt. Du bekommst eine E-Mail, die verbindliche Zusage folgt separat.':
        'Gespeichert. Der Mailversand hat nicht vollständig geklappt. Bitte frage beim Studio nach und buche nicht nochmals.');
      $('#success').hidden=false;
      $('#success').focus();
    } catch {
      err.textContent='Keine eindeutige Antwort. Bitte prüfe vor einer weiteren Anfrage deine E-Mails oder kontaktiere das Studio.';
    } finally {send.disabled=!months.length;}
  };
})();
