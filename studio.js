'use strict';
(() => {
  const $ = selector => document.querySelector(selector);
  const all = selector => Array.from(document.querySelectorAll(selector));
  const params = new URLSearchParams(location.search);
  const key = 'knips-look-v2';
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
    const mobile=matchMedia('(max-width:720px)');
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
        entry.hidden = (mobile.matches && ['28','mutig2'].includes(entry.dataset.motif)) ||
          (filter!=='all' && !entry.dataset.cat.split(' ').includes(filter));
        if (!entry.hidden) {
          entry.classList.toggle('wide', count % 4 === 1 || count % 4 === 2);
          entry.style.gridColumn = String(count % 2 + 1);
          count++;
        }
      }
    }
    all('[data-filter]').forEach(button => button.onclick = () => filterBy(button));
    filterBy($('[data-filter]'));
    mobile.addEventListener('change',()=>filterBy($('[data-filter][aria-pressed=true]')));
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
    function choices(selector, list, output) {
      const controls = all(selector);
      function update() {
        for (const item of controls) {
          const index = list.indexOf(item);
          item.setAttribute('aria-pressed',index !== -1);
          item.querySelector('.frame')?.setAttribute('data-order',index+1);
        }
        output.className = 'counter';
        output.textContent = list.length ? list.length+' von 2 ausgewählt' : '';
      }
      for (const item of controls) item.onclick = () => {
        const index = list.indexOf(item);
        if (index !== -1) list.splice(index,1);
        else if (list.length < 2) list.push(item);
        else {
          output.className='limit';
          output.textContent='Zwei sind genug. Nimm zuerst eine Auswahl weg, dann kannst du eine andere antippen.';
          output.scrollIntoView({block:'nearest'});
          return;
        }
        update();
      };
      update();
      return controls;
    }
    const tiles = choices('button.world',worlds,$('#n-world'));
    const energyTiles=choices('.feelings button',feelings,$('#n-feel'));
    tiles.find(b => b.dataset.id === params.get('welt'))?.click();
    if(params.has('editlook')){
      try{
        const draft=JSON.parse(sessionStorage.getItem(key));
        if(draft && Date.now()-draft.time<3600000){
          draft.worlds.forEach(id=>tiles.find(t=>t.dataset.id===id)?.click());
          draft.feel.forEach(id=>energyTiles.find(t=>t.dataset.id===id)?.click());
          $('#ideas').value=draft.notes;
        }
      }catch{}
    }
    const nameOf = b => b.querySelector('.label').textContent;
    const photos = () => worlds.map(b => b.querySelector('img')).filter(Boolean);
    function need(output, message) {
      output.className='error';
      output.textContent=message;
    }
    function pair(world, feeling) {
      const template=[...world.querySelectorAll('template')].find(t=>t.dataset.key===feeling.dataset.key);
      return {
        scene:template?.dataset.scene || world.dataset.text,
        end:template?.dataset.end || feeling.querySelector('small').textContent,
        photo:template?.content.querySelector('img')
      };
    }
    function collage(first,last) {
      const chosen=new Map();
      const add=photo=>{
        if(photo && chosen.size<4) chosen.set(photo.src, photo.cloneNode(true));
      };
      const extra=key=>document.querySelector('template[data-extra="'+key+'"]')?.content.querySelector('img');
      const sides=worlds.map(b=>b.dataset.side).join('+');
      if(sides==='frei+mutig'){
        add(extra('20'));
        add(last.photo);
        add(extra('22'));
        add(extra('23'));
      }else if(sides==='frei'){
        add(first.photo);
        for(const key of ['frei2','frei3','frei4'])add(extra(key));
      }
      add(first.photo);
      add(last.photo);
      photos().forEach(add);
      for(const feeling of feelings) for(const world of worlds) add(pair(world,feeling).photo);
      for(const world of worlds) world.querySelectorAll('template').forEach(t=>add(t.content.querySelector('img')));
      $('#mood').replaceChildren(...chosen.values());
    }
    header.classList.add('focused');
    $('footer').hidden = true;
    next.onclick = () => {
      if (!worlds.length) return need($('#n-world'),'Nimm mindestens eine Seite, dann geht es weiter.');
      show(1);
    };
    all('[data-back]').forEach(button=>button.onclick=()=>show(stage-1));
    result.onclick = () => {
      if (!feelings.length) return need($('#n-feel'),'Nimm mindestens eine Ausstrahlung, dann geht es weiter.');
      const first=pair(worlds[0],feelings[0]);
      const last=pair(worlds.at(-1),feelings.at(-1));
      collage(first,last);
      $('#result-title').textContent = worlds.map(nameOf).join(' und ');
      $('#result-title').classList.toggle('single',worlds.length===1);
      $('#mood-text').textContent = [first.scene, worlds.length===2?'Und danach: '+last.scene:'',last.end].filter(Boolean).join(' ');
      $('#feel-text').textContent = 'mit '+feelings.map(nameOf).join(' und ');
      offer = worlds[0].dataset.offer;
      const recommendations = all('[data-recommend]');
      recommendations.forEach(box=>box.hidden=box.dataset.recommend!==offer);
      $('#no-match').hidden = recommendations.some(box=>!box.hidden);
      for (const p of all('.reason')) {
        p.dataset.short ||= p.textContent;
        p.textContent = worlds.length===2?'Vorgeschlagen, weil du '+nameOf(worlds[0])+' zuerst gewählt hast.':p.dataset.short;
      }
      show(2);
    };
    const initialFeeling=energyTiles.find(b=>b.dataset.id===params.get('ausstrahlung'));
    if(worlds.length && initialFeeling && !params.has('editlook')){
      initialFeeling.click();
      result.click();
    }
    book.onclick = e => {
      const data = {worlds:worlds.map(b=>b.dataset.id),feel:feelings.map(b=>b.dataset.id),
        sides:worlds.map(nameOf).join(' und '),energy:feelings.map(nameOf).join(' und '),offer,notes:$('#ideas').value,title:[...worlds,...feelings].map(nameOf).join(' · '),time:Date.now()};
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
    question.noValidate=true;
    const required=[question.elements.person,question.elements.email,question.elements.notes];
    for(const input of required)input.oninput=()=>{
      if(input.getAttribute('aria-invalid')==='true'){
        validate(input);
        if(!question.querySelector('[aria-invalid=true]'))$('#question [role=alert]').textContent='';
      }
    };
    question.onsubmit=async e=>{
      e.preventDefault();
      const status=$('#question [role=alert]'), send=$('#question button');
      const errors=required.filter(input=>!validate(input));
      if(errors.length){
        status.textContent='Deine Nachricht ist noch nicht weg. Bitte prüfe die markierten Angaben. Dein Text bleibt stehen.';
        errors[0].focus();
        return;
      }
      status.textContent='';
      send.disabled=true;
      send.textContent='Wird gesendet …';
      try {
        const response=await fetch(question.getAttribute('action'),{method:'POST',body:new FormData(question)});
        const reply=await response.json();
        status.textContent=reply.data.message;
        if(reply.success) {
          $('#sent span').textContent=question.elements.person.value.trim().split(/\s+/)[0];
          question.reset();
          $('#write').hidden=true;
          $('#sent').hidden=false;
          $('#sent').focus();
          try { sessionStorage.removeItem(key); } catch {}
        } else send.disabled=false;
      } catch {
        status.textContent='Keine eindeutige Antwort. Bitte prüfe deine Verbindung.';
        send.disabled=false;
      } finally {send.textContent='Nachricht senden';}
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
      $('#feel-summary').hidden = false;
      $('#edit-look').hidden = false;
      $('#edit-look').onclick=()=>{
        look.notes=fields.notes.value;
        try{sessionStorage.setItem(key,JSON.stringify(look));}catch{}
      };
      $('#unsure').hidden = true;
      $('#look-summary dd').textContent = look.sides;
      $('#feel-summary dd').textContent = look.energy;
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
    $('#booking-day').textContent = pickedDay ? new Date(pickedDay+'T12:00:00').toLocaleDateString('de-CH',{weekday:'long',day:'numeric',month:'long',year:'numeric'}) : 'Noch offen';
    $('#booking-hour').textContent = record ? record.starts.slice(11,16)+' Uhr' : 'Noch offen';
  }
  radios.forEach(b=>b.onchange=()=>{
    $('#offer-error').textContent='';
    if(fields.slot.value && !form.querySelector('[aria-invalid=true]'))err.textContent='';
    summary();
  });
  function showHours(day,available) {
    const timeButtons=available.map(s=>button(s.starts.slice(11,16), b=>{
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
      $('.calendar').hidden=true;
      $('#no-times').hidden=false;
      $('#personal').hidden=true;
      $('.submit').hidden=true;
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
    if (input.name==='person' && !value) message='Bitte gib deinen Namen ein.';
    if (input.name==='email' && (!input.validity.valid || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)))
      message='Die Adresse ist unvollständig, zum Beispiel name@example.ch.';
    if (input.name==='notes' && !value) message='Bitte schreib mir eine Nachricht.';
    if (input.name==='phone' && value && !/^[+0-9 ()./-]{5,40}$/.test(value))
      message='Prüfe bitte die Telefonnummer oder lass das Feld leer.';
    $('#'+input.name+'-error').textContent=message;
    input.setAttribute('aria-invalid',Boolean(message));
    return !message;
  }
  const contacts=[fields.person,fields.email,fields.phone];
  for (const input of contacts) {
    input.onblur=()=>validate(input);
    input.oninput=()=>{
      if(input.getAttribute('aria-invalid')==='true'){
        validate(input);
        if(!form.querySelector('[aria-invalid=true]') && fields.offer.value && fields.slot.value)err.textContent='';
      }
    };
  }
  form.noValidate=true;
  form.onsubmit=async e=>{
    e.preventDefault();
    let invalid;
    if(!radios.some(b=>b.checked)){
      $('#offer-error').textContent='Wähle bitte ein Angebot.';
      invalid=radios[0];
    }
    if(!months.length)return;
    if(!fields.slot.value){
      $('#slot-error').textContent=pickedDay?'Wähle bitte eine Uhrzeit.':'Wähle bitte einen Tag und eine Uhrzeit.';
      invalid ||= $('#hours button') || $('#days button');
    }
    for (const input of contacts) if(!validate(input)) invalid ||= input;
    if(invalid){
      err.textContent='Dein Termin ist noch nicht gebucht. Bitte prüfe die markierten Angaben. Deine Eingaben bleiben erhalten.';
      invalid.focus();
      return;
    }
    const send=$('#send');
    send.disabled=true;
    err.textContent='';
    send.textContent='Wird gesendet …';
    const data=new FormData(form);
    try {
      const response=await fetch(form.getAttribute('action'),{method:'POST',body:data});
      const reply=await response.json();
      if(!reply.success){
        if(response.status===409){
          slots=slots.filter(s=>String(s.id)!==data.get('slot'));
          months=[...new Set(slots.map(s=>s.starts.slice(0,7)))];
          const sameDay=slots.filter(s=>s.starts.startsWith(pickedDay));
          current=Math.max(0,months.indexOf(pickedDay.slice(0,7)));
          const active=$('#days button[aria-pressed=true]');
          if(sameDay.length && active)showHours(active,sameDay);
          else month();
          $('#booking-hour').textContent='Bitte neu wählen';
        }
        err.textContent=reply.data.message;
        if(response.status!==409)err.scrollIntoView({block:'center'});
        if(response.status===409){
          $('#slot-error').textContent=reply.data.message;
          ($('#hours button') || $('#days button') || $('#slot-error')).focus();
        }
        return;
      }
      form.hidden=true;
      try {sessionStorage.removeItem(key);} catch {}
      $('.booking-page > h1').hidden=true;
      $('#success h1 span').textContent=data.get('person').trim().split(/\s+/)[0];
      const time=slots.find(s=>String(s.id)===data.get('slot')).starts;
      const date=new Date(time.slice(0,10)+'T12:00:00').toLocaleDateString('de-CH',
        {weekday:'long',day:'numeric',month:'long',year:'numeric'});
      $('#success p').textContent=date+' um '+time.slice(11,16)+' Uhr ist für dich reserviert. '+(reply.data.mail?
        'Deine Anfrage ist gespeichert. Die Bestätigung folgt separat per E-Mail. Falls du keine Nachricht erhältst, frag bitte beim Studio nach und buche nicht erneut.':
        'Der Mailversand hat nicht vollständig geklappt. Bitte frage beim Studio nach und buche nicht nochmals.');
      for(const id of ['#booking-offer','#look-summary dd','#feel-summary dd']){
        const entry=$(id).parentElement;
        if(entry.hidden)continue;
        const copy=entry.cloneNode(true);
        copy.removeAttribute('id');
        copy.querySelector('dd').removeAttribute('id');
        copy.querySelector('small')?.remove();
        $('#success dl').append(copy);
      }
      form.reset();
      $('#success').hidden=false;
      $('#success').focus();
    } catch {
      err.textContent='Keine eindeutige Antwort. Bitte prüfe vor einer weiteren Anfrage deine E-Mails oder kontaktiere das Studio.';
      err.scrollIntoView({block:'center'});
    } finally {send.textContent="Termin buchen";send.disabled=!months.length;}
  };
})();
