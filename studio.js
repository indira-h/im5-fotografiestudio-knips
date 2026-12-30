'use strict';
(() => {
  const $ = selector => document.querySelector(selector);
  const all = selector => Array.from(document.querySelectorAll(selector));
  const params = new URLSearchParams(location.search);
  const key = 'fotografie-indira-look';
  const menu = $('.menu');
  const header = $('.top');
  header.classList.add('interactive');
  const closeMenu = () => {
    $('#nav').classList.remove('open');
    menu.setAttribute('aria-expanded', 'false');
  };
  menu.onclick = () => menu.setAttribute('aria-expanded', $('#nav').classList.toggle('open'));
  for (const event of ['focusin','click']) {
    document.addEventListener(event, e => {
      if (!header.contains(e.target)) closeMenu();
    });
  }
  document.addEventListener('keydown', e => {
    if (e.key === 'Escape' && $('#nav').classList.contains('open')) {
      menu.click();
      menu.focus();
    }
  });


  // Die Bildhöhen folgen den beiden Spalten, die Leserichtung bleibt zeilenweise.
  const collection = $('.collection');
  if (collection) {
    const entries = all('.collection .series');
    if ('ResizeObserver' in window) {
      collection.classList.add('stagger');
      const resize = new ResizeObserver(items => {
        for (const {target} of items) {
          if (!target.offsetHeight) continue;
          target.style.gridRowEnd = 'span ' + Math.ceil(target.offsetHeight / 4);
        }
      });
      entries.forEach(el => resize.observe(el));
    }
    function filterBy(button) {
      all('[data-filter]').forEach(b => b.setAttribute('aria-pressed', b === button));
      const filter = button.dataset.filter;
      let count = 0;
      for (const entry of entries) {
        entry.hidden = filter !== 'all' && !entry.dataset.cat.split(' ').includes(filter);
        if (!entry.hidden) {
          entry.classList.toggle('wide', count % 4 === 1 || count % 4 === 2);
          entry.style.gridColumn = String(count % 2 + 1);
          count++;
        }
      }
    }
    all('[data-filter]').forEach(button => button.onclick = () => filterBy(button));
    filterBy($('[data-filter]'));
  }

  if ($('#finder')) {
    const worlds = [], feelings = [], steps = all('#finder>section');
    const next = $('#world-next'), result = $('#result-next'), book = $('#with-look');
    let stage = 0, offer;
    function show(n) {
      stage = n;
      steps.forEach((step,i) => step.hidden = i !== n);
      header.classList.toggle('focused', n < 2);
      header.classList.toggle('second', n === 1);
      $('footer').hidden = n < 2;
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
    const nameOf = b => b.querySelector('.label').textContent;
    const photos = () => worlds.map(b => b.querySelector('img')).filter(Boolean);
    // Alternierend ergänzen, ohne das gleiche Foto zweimal zu zeigen.
    function collage() {
      const chosen = photos();
      const extras = worlds.map(b => [...b.querySelector('template').content.querySelectorAll('img')]);
      for (let i=0;i<3;i++) {
        for (const set of extras) {
          const photo = set[i];
          if (photo && chosen.length<4 && !chosen.some(p=>p.src===photo.src)) chosen.push(photo);
        }
      }
      $('#mood').replaceChildren(...chosen.map(p=>p.cloneNode(true)));
    }
    header.classList.add('focused');
    $('footer').hidden = true;
    next.onclick = () => {
      const image = photos()[0];
      $('#portrait').replaceChildren(...(image ? [image.cloneNode(true)] : []));
      show(1);
    };
    all('[data-back]').forEach(button=>button.onclick=()=>show(stage-1));
    result.onclick = () => {
      collage();
      $('#result-title').textContent = worlds.map(nameOf).join(' und ');
      $('#mood-text').textContent = worlds.map(b=>b.dataset.text).join(' ');
      $('#feeling-copy').textContent = feelings.map(b=>b.querySelector('small').textContent).join(' ');
      $('#feel-text').textContent = feelings.map(nameOf).join(' · ');
      offer = worlds[0].dataset.offer;
      const recommendations = all('[data-recommend]');
      recommendations.forEach(box=>box.hidden=box.dataset.recommend!==offer);
      $('#no-match').hidden = recommendations.some(box=>!box.hidden);
      show(2);
    };
    book.onclick = e => {
      const data = {worlds:worlds.map(b=>b.dataset.id),feel:feelings.map(b=>b.dataset.id),
        offer,notes:$('#ideas').value,title:[...worlds,...feelings].map(nameOf).join(' · '),time:Date.now()};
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
    if (look && Array.isArray(look.worlds) && Array.isArray(look.feel) && Date.now()-look.time < 3600000) {
      fields.worlds.value = look.worlds.join(',');
      fields.feel.value = look.feel.join(',');
      fields.notes.value = look.notes;
      $('#look-summary').hidden = false;
      $('#look-summary dd').textContent = look.title;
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
  let pickedDay = '';
  function summary() {
    const record=slots.find(s=>String(s.id)===fields.slot.value);
    const choice=radios.find(b=>b.checked);
    const label=choice?.closest('label');
    $('#booking-offer').textContent = label?.querySelector('.offer-title').textContent || 'Noch offen';
    if(label) {
      const facts=label.querySelector('small').cloneNode(true);
      $('#booking-offer').append(facts);
    }
    $('#booking-day').textContent = pickedDay ? pickedDay.split('-').reverse().join('.') : 'Noch offen';
    $('#booking-hour').textContent = record ? record.starts.slice(11,16)+' Uhr' : 'Noch offen';
    const preview = all('template[data-world]').find(el=>el.dataset.world===look?.worlds[0]) ||
                    all('template[data-preview]').find(el=>el.dataset.preview===choice?.value);
    const img = preview?.content.querySelector('img');
    const currentPhoto=$('.summary-image img');
    if (img && currentPhoto.src!==img.src) currentPhoto.replaceWith(img.cloneNode(true));
  }
  radios.forEach(b=>b.onchange=()=>{
    $('#offer-error').textContent='';
    summary();
  });
  function showHours(day,available) {
    const timeButtons=available.map(s=>button(s.starts.slice(11,16)+' Uhr', b=>{
      fields.slot.value=s.id;
      all('#hours button').forEach(el=>el.setAttribute('aria-pressed',el===b));
      err.textContent='';
      $('#slot-error').textContent='';
      summary();
    }));
    all('#days button').forEach(b=>b.setAttribute('aria-pressed',b===day));
    fields.slot.value='';
    pickedDay=available[0].starts.slice(0,10);
    $('#day').textContent=new Date(pickedDay+'T12:00:00').toLocaleDateString('de-CH',
      {weekday:'long',day:'numeric',month:'long'});
    $('#slot-error').textContent='';
    hours.replaceChildren(...timeButtons);
    summary();
  }
  function month() {
    pickedDay='';
    $('#day').textContent='Wähle einen freien Tag.';
    $('#slot-error').textContent='';
    hours.replaceChildren();
    fields.slot.value='';
    summary();
    calendar.replaceChildren();
    $('#prev').disabled=current===0;
    $('#next').disabled=current>=months.length-1;
    if(!months.length){
      $('#month').textContent='Keine freien Termine mehr';
      $('#day').textContent='Bitte lade die Seite neu.';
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
  function validate(input) {
    const value=input.value.trim();
    let message='';
    if (input.name==='person' && !value) message='Gib bitte deinen Namen ein.';
    if (input.name==='email' && (!input.validity.valid || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)))
      message='Gib eine gültige E-Mail-Adresse ein.';
    if (input.name==='phone' && value && !/^[+0-9 ()./-]{5,40}$/.test(value))
      message='Prüfe bitte die Telefonnummer oder lass das Feld leer.';
    $('#'+input.name+'-error').textContent=message;
    input.setAttribute('aria-invalid',Boolean(message));
    return !message;
  }
  const contacts=[fields.person,fields.email,fields.phone];
  for (const input of contacts) {
    input.onblur=()=>validate(input);
    input.oninput=()=>{if(input.getAttribute('aria-invalid')==='true')validate(input);};
  }
  form.noValidate=true;
  form.onsubmit=async e=>{
    e.preventDefault();
    let invalid;
    if(!radios.some(b=>b.checked)){
      $('#offer-error').textContent='Wähle bitte ein Angebot.';
      invalid=radios[0];
    }
    if(!fields.slot.value){
      $('#slot-error').textContent=pickedDay?'Wähle bitte eine Uhrzeit.':'Wähle bitte einen Tag und eine Uhrzeit.';
      invalid ||= $('#hours button') || $('#days button');
    }
    for (const input of contacts) if(!validate(input)) invalid ||= input;
    if(invalid){
      invalid.focus();
      return;
    }
    const send=$('#send');
    send.disabled=true;
    err.textContent='';
    send.textContent='Anfrage wird gesendet …';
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
        if(response.status===409){
          $('#slot-error').textContent=reply.data.message;
          $('#days button')?.focus();
        }
        return;
      }
      form.hidden=true;
      try {sessionStorage.removeItem(key);} catch {}
      $('.booking-page > h1').hidden=true;
      $('#success h3').textContent=reply.data.date;
      $('#success p').textContent=(reply.data.mail?
        'Deine Anfrage ist vorgemerkt. Du bekommst eine E-Mail, die verbindliche Zusage folgt separat.':
        'Gespeichert. Der Mailversand hat nicht vollständig geklappt. Bitte frage beim Studio nach und buche nicht nochmals.');
      $('#success').hidden=false;
      $('#success').focus();
    } catch {
      err.textContent='Keine eindeutige Antwort. Bitte prüfe vor einer weiteren Anfrage deine E-Mails oder kontaktiere das Studio.';
    } finally {send.textContent="Termin anfragen";send.disabled=!months.length;}
  };
})();
