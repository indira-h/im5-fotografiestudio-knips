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
    const filters=all('[data-filter]');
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
        entry.hidden = filter!=='all' && !entry.dataset.cat.split(' ').includes(filter);
        if (!entry.hidden) {
          entry.classList.toggle('wide', count % 4 === 1 || count % 4 === 2);
          entry.style.gridColumn = String(count % 2 + 1);
          count++;
        }
      }
      $('#series-count').textContent=count===1?'Eine Serie sichtbar.':count+' Serien sichtbar.';
    }
    filters.forEach(button => button.onclick = () => {
      filterBy(button);
      const url=new URL(location.href);
      if(button.dataset.filter==='all') url.searchParams.delete('kategorie');
      else url.searchParams.set('kategorie',button.dataset.filter);
      history.replaceState(history.state,'',url);
    });
    filterBy(filters.find(b=>b.dataset.filter===params.get('kategorie'))||filters[0]);
  }

  // Kontaktdaten und Termin bleiben beim Bearbeiten im bestehenden Formular.
  // Der temporäre Entwurf enthält nur die Auswahl und die freiwilligen Wünsche.
  function readLook() {
    try {
      const data=JSON.parse(sessionStorage.getItem(key));
      if(data && Date.now()-data.time<3600000 && Array.isArray(data.worlds) && Array.isArray(data.feel))return data;
      sessionStorage.removeItem(key);
    } catch {}
    return null;
  }
  function setupFinder(draft=null, onApply=null) {
    const worlds = [], feelings = [], steps = all('#finder>section');
    const next = $('#world-next'), result = $('#result-next'), book = $('#with-look');
    let stage = 0, offer;
    function show(n) {
      stage = n;
      steps.forEach((step,i) => step.hidden = i !== n);
      header.classList.toggle('focused', !!onApply || n < 2);
      $('.progress').hidden=n===2;
      header.classList.toggle('second', n === 1);
      $('footer').hidden = !!onApply || n < 2;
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
    const overview=$('#finder .all-link a');
    if(overview){
      const active=new Set(energyTiles.map(b=>b.dataset.key));
      const total=all('#finder .world template').filter(t=>active.has(t.dataset.key)).length;
      if(total>1)overview.textContent='Alle '+total+' Looks ansehen';
    }
    if(draft){
      draft.worlds.forEach(id=>tiles.find(t=>t.dataset.id===id)?.click());
      draft.feel.forEach(id=>energyTiles.find(t=>t.dataset.id===id)?.click());
      $('#ideas').value=draft.notes || '';
    } else if(!onApply) tiles.find(b=>b.dataset.id===params.get('welt'))?.click();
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
    show(0);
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
    if(!onApply && worlds.length && initialFeeling && !params.has('editlook')){
      initialFeeling.click();
      result.click();
    }
    book.onclick = e => {
      const data = {worlds:worlds.map(b=>b.dataset.id),feel:feelings.map(b=>b.dataset.id),
        sides:worlds.map(nameOf).join(' und '),energy:feelings.map(nameOf).join(' und '),offer,notes:$('#ideas').value,title:[...worlds,...feelings].map(nameOf).join(' · '),time:Date.now()};
      if(onApply) return onApply(data);
      try { sessionStorage.setItem(key,JSON.stringify(data)); }
      catch {
        if (!confirm('Dein Browser blockiert die Übernahme. Ohne gespeicherten Look weiter?')) e.preventDefault();
      }
    };
  }

  if($('#finder')) setupFinder(params.has('editlook')?readLook():null);
  const question = $('#question');
  if (question) {
    if(params.has('look')){
      const draft=readLook();
      if(draft)question.elements.notes.value=(draft.title+'\n'+draft.notes).slice(0,2000);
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
      if(send.disabled)return;
      const errors=required.filter(input=>!validate(input));
      if(errors.length){
        status.textContent='Deine Nachricht ist noch nicht weg. Bitte prüfe die markierten Angaben. Dein Text bleibt stehen.';
        errors[0].focus();
        return;
      }
      status.textContent='';
      send.disabled=true;
      send.textContent='Wird gesendet …';
      const data=new FormData(question);
      required.forEach(input=>input.readOnly=true);
      try {
        const response=await fetch(question.getAttribute('action'),{method:'POST',body:data});
        const reply=await response.json();
        status.textContent=reply.data.message;
        if(reply.success) {
          $('#sent span').textContent=data.get('person').trim().split(/\s+/)[0];
          question.reset();
          $('#write').hidden=true;
          $('#sent').hidden=false;
          $('#sent').focus();
          try { sessionStorage.removeItem(key); } catch {}
        } else send.disabled=false;
      } catch {
        status.textContent='Keine eindeutige Antwort. Bitte prüfe deine Verbindung.';
        send.disabled=false;
      } finally {required.forEach(input=>input.readOnly=false);send.textContent='Nachricht senden';}
    };
  }
  const form = $('#booking');
  if (!form) return;
  const fields = form.elements;
  let look=null;
  const radios = all('input[name="offer"]');
  const review=$('#review');
  function applyLook(data) {
    const offer=radios.find(r=>r.value===data.offer);
    // Eine bewusst abweichende Angebotswahl bleibt bei einer Korrektur erhalten.
    if(offer && (!fields.offer.value || fields.offer.value===look?.offer))offer.checked=true;
    look=data;
    fields.worlds.value=data.worlds.join(',');
    fields.feel.value=data.feel.join(',');
    fields.notes.value=data.notes;
    $('#look-summary').hidden=$('#feel-summary').hidden=$('#edit-look').hidden=false;
    $('#unsure').hidden=true;
    $('#look-summary dd').textContent=data.sides;
    $('#feel-summary dd').textContent=data.energy;
    if(fields.offer.value)$('#offer-error').textContent='';
    const contact=$('#no-times a');
    if(contact){
      const url=new URL(contact.href);
      url.searchParams.set('look','1');
      contact.href=url.href;
      contact.onclick=()=>{
        try{sessionStorage.setItem(key,JSON.stringify({...look,notes:fields.notes.value}));}catch{}
      };
    }
  }
  const incoming=params.has('look')?readLook():null;
  if(incoming)applyLook(incoming);
  else {
    const preset=radios.find(r=>r.value===params.get('angebot'));
    if(preset)preset.checked=true;
  }
  function editLook(event) {
    event.preventDefault();
    const page=$('.booking-page'),trigger=event.currentTarget;
    const back=$('.top .close');
    const startY=window.scrollY;
    page.hidden=true;
    page.after($('#edit-finder').content.cloneNode(true));
    const close=(updated=null)=>{
      $('#finder').remove();
      page.hidden=false;
      header.classList.remove('focused','second');
      $('footer').hidden=false;
      back.onclick=null;
      document.removeEventListener('keydown',escape);
      if(updated){
        applyLook(updated);
        try{sessionStorage.setItem(key,JSON.stringify(updated));}catch{}
        summary();
        clearHint();
        $('#look-status').textContent='Dein Look wurde übernommen. '+updated.sides+' mit '+updated.energy+'.';
      }
      window.scrollTo(0,startY);
      (updated?$('#edit-look'):trigger).focus({preventScroll:true});
    };
    const escape=e=>{if(e.key==='Escape')close();};
    document.addEventListener('keydown',escape);
    back.onclick=()=>close();
    all('[data-cancel]').forEach(b=>b.onclick=()=>close());
    const draft=look || {worlds:[],feel:[]};
    setupFinder({...draft,notes:fields.notes.value},close);
  }
  $('#edit-look').onclick=editLook;
  $('#add-look').onclick=editLook;
  let slots = JSON.parse($('.calendar').dataset.slots);
  const monthSelect=$('#month');
  const byDay=new Map();
  let months=[];
  function indexSlots() {
    byDay.clear();
    for(const slot of slots){
      const day=slot.starts.slice(0,10);
      if(!byDay.has(day))byDay.set(day,[]);
      byDay.get(day).push(slot);
    }
    months=[...new Set([...byDay.keys()].map(day=>day.slice(0,7)))].sort();
    monthSelect.replaceChildren(...months.map(prefix=>{
      const date=new Date(prefix+'-01T12:00:00');
      return new Option(date.toLocaleDateString('de-CH',{month:'long',year:'numeric'}),prefix);
    }));
  }
  indexSlots();
  let current = 0;
  const err = $('#booking-error');
  const hours = $('#hours');
  const calendar = $('#days');
  function clearHint(){
    if(fields.slot.value && fields.offer.value && !form.querySelector('[aria-invalid=true]'))err.textContent='';
  }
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
    clearHint();
    summary();
  });
  function showHours(day,available) {
    const timeButtons=available.map(s=>button(s.starts.slice(11,16), b=>{
      fields.slot.value=s.id;
      all('#hours button').forEach(el=>el.setAttribute('aria-pressed',el===b));
      clearHint();
      $('#slot-error').textContent='';
      summary();
    }));
    all('#days button').forEach(b=>b.setAttribute('aria-pressed',b===day));
    fields.slot.value='';
    pickedDay=available[0].starts.slice(0,10);
    $('#day').textContent=new Date(pickedDay+'T12:00:00').toLocaleDateString('de-CH',
      {weekday:'long',day:'numeric',month:'long'});
    $('#slot-error').textContent='';
    if(timeButtons.length && err.textContent)$('#slot-error').textContent='Wähle bitte eine Uhrzeit.';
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
    monthSelect.value=prefix;
    const labelText=monthSelect.selectedOptions[0].textContent;
    $('#month-status').textContent=labelText;
    for (const label of ['Mo','Di','Mi','Do','Fr','Sa','So']) {
      const h=document.createElement('strong');
      h.textContent=label;
      calendar.append(h);
    }
    for(let j=0;j<(first.getDay()+6)%7;j++) calendar.append(document.createElement('span'));
    for(let d=1;d<=new Date(year,m,0).getDate();d++){
      const date=prefix+'-'+String(d).padStart(2,'0');
      const available=byDay.get(date)??[];
      const el=available.length?button(d,b=>showHours(b,available)):document.createElement('span');
      el.textContent=d;
      if(available.length)el.setAttribute('aria-label',d+'. '+labelText);
      calendar.append(el);
    }
  }
  monthSelect.onchange=()=>{current=monthSelect.selectedIndex;month();};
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
    if (input.name==='phone' && value && (!/^[+0-9 ()./-]{5,40}$/.test(value) || value.replace(/\D/g,'').length<5))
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
        clearHint();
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
    if(send.disabled)return;
    send.disabled=true;
    err.textContent='';
    send.textContent='Wird gesendet …';
    const data=new FormData(form);
    // Während der Anfrage darf die sichtbare Auswahl nicht von den gesendeten Daten abweichen.
    const lock=busy=>{
      form.setAttribute('aria-busy',String(busy));
      $('.booking-fields').inert=busy;
      review.inert=busy;
    };
    lock(true);
    try {
      const response=await fetch(form.getAttribute('action'),{method:'POST',body:data});
      const reply=await response.json();
      if(!reply.success){
        lock(false);
        err.textContent=reply.data.message;
        if(response.status===409){
          // Die komplette freie Liste ist massgeblich, auch bei Änderungen aus einem zweiten Tab.
          const previous=pickedDay;
          slots=reply.data.slots??slots.filter(s=>String(s.id)!==data.get('slot'));
          indexSlots();
          current=Math.max(0,months.indexOf(previous.slice(0,7)));
          month();
          const sameDay=byDay.get(previous)??[];
          if(sameDay.length){
            const sameButton=all('#days button').find(b=>Number(b.textContent)===Number(previous.slice(-2)));
            if(sameButton)showHours(sameButton,sameDay);
          }
          if(months.length){
            $('#slot-error').textContent=reply.data.message;
            ($('#hours button') || $('#days button') || $('#slot-error')).focus();
          }else{
            $('#no-times a').focus();
          }
        }else err.scrollIntoView({block:'center'});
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
    } finally {lock(false);send.textContent="Termin buchen";send.disabled=!months.length;}
  };
})();
