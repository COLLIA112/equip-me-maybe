import {chromium} from 'playwright';
import AxeBuilder from '@axe-core/playwright';
import fs from 'node:fs';
const base=process.env.QA_BASE_URL, dir=process.env.QA_ARTIFACT_DIR;
const fixtures=JSON.parse(fs.readFileSync(dir+'/fixtures.json'));
const results=[],errors=[];
const browser=await chromium.launch({executablePath:process.env.PLAYWRIGHT_CHROMIUM_EXECUTABLE||(fs.existsSync('/usr/bin/chromium')?'/usr/bin/chromium':undefined),headless:true,args:['--no-sandbox']});
function assert(v,m){if(!v)throw Error(m);}
async function check(name,fn){try{const details=await fn();results.push({name,passed:true,details});console.log('PASS '+name);}catch(e){results.push({name,passed:false,error:e.message});console.log('FAIL '+name+' '+e.message);}}
async function account(role,timezoneId='UTC'){
 const context=await browser.newContext({acceptDownloads:true,viewport:{width:1440,height:1000},timezoneId});
 const p=await context.newPage();p.setDefaultTimeout(10000);p.on('pageerror',e=>errors.push({role,message:e.message}));
 await p.goto(base+'/login');await p.locator('#email').fill(role+'1@equip.test');await p.locator('#password').fill('password');
 await Promise.all([p.waitForURL(u=>u.pathname!='/login'),p.getByRole('button',{name:'Log in',exact:true}).click()]);return p;
}
async function submit(p,button){await Promise.all([p.waitForNavigation({waitUntil:'domcontentloaded'}),button.click()]);}
async function confirm(p,button){await button.click();await submit(p,p.locator('dialog').getByRole('button',{name:'Confirm',exact:true}));}
async function downloadable(p,link,extension){const [d]=await Promise.all([p.waitForEvent('download'),link.click()]);assert(d.suggestedFilename().endsWith(extension),'Unexpected filename '+d.suggestedFilename());const path=await d.path();const text=fs.readFileSync(path,'utf8');assert(text.length>10,'Empty download');return text;}
async function theme(p,value){await p.locator('summary').filter({hasText:'Display settings'}).click();await p.locator('#display-theme').selectOption(value);await submit(p,p.getByRole('button',{name:'Save preferences'}));assert((await p.locator('html').getAttribute('data-theme'))===value,'theme not persisted');}
try{
 const s=await account('student'),f=await account('faculty'),m=await account('manager'),h=await account('head');
 await check(
    'Alt + slash shortcut focuses equipment search without typing slash',
    async () => {

        await s.goto(base + '/equipment?clear=1');

        const search = s.locator('#global-search');

        await search.waitFor({
            state: 'visible'
        });

        const originalValue = await search.inputValue();

        await s.keyboard.press('Alt+Slash');

        assert(
            await search.evaluate(
                element => document.activeElement === element
            ),
            'Equipment search was not focused'
        );

        assert(
            (await search.inputValue()) === originalValue,
            'Keyboard shortcut unexpectedly typed a character'
        );

        await search.fill(fixtures.markall.code);

        await submit(
            s,
            s.getByRole('button', {
                name: 'Search',
                exact: true
            })
        );

        const equipmentLink = s.getByRole('link', {
            name: 'QA Extras Markall',
            exact: true
        });

        await equipmentLink.waitFor({
            state: 'visible'
        });

        assert(
            await equipmentLink.count() === 1,
            'QR search did not find the expected equipment'
        );
    }
 );
 await check(
    'breadcrumbs preserve filters and weekly calendar navigation',
    async () => {

        // Start independently of the preceding test.

        await s.goto(base + '/equipment?clear=1');

        await s.locator('#global-search')
            .fill(fixtures.markall.code);

        await submit(
            s,
            s.getByRole('button', {
                name: 'Search',
                exact: true
            })
        );

        const equipmentLink = s.getByRole('link', {
            name: 'QA Extras Markall',
            exact: true
        });

        await equipmentLink.waitFor({
            state: 'visible'
        });

        await equipmentLink.click();

        const backLink = s.getByRole('link', {
            name: 'Back to list',
            exact: true
        });

        const backHref = await backLink.getAttribute('href');

        assert(
            backHref,
            'Back to list destination is missing'
        );

        const backUrl = new URL(backHref, base);

        assert(
            backUrl.searchParams.get('q') === fixtures.markall.code,
            'Equipment search filter was not preserved'
        );

        assert(
            await s.getByRole('region', {
                name: 'Weekly equipment bookings'
            }).count() === 1,
            'Weekly equipment bookings calendar is missing'
        );

        await s.getByRole('link', {
            name: /Next week starting/
        }).click();

        assert(
            new URL(s.url()).searchParams.has('week'),
            'Weekly calendar navigation failed'
        );
    }
 );
 await check('mark-all stays disabled until both required PDFs downloaded',async()=>{await s.goto(base+`/equipment/${fixtures.markall.equipment}`);const button=s.getByRole('button',{name:'Mark all as read',exact:true});assert(await button.isDisabled(),'mark-all enabled before download');for(const id of fixtures.markall.documents){await Promise.all([s.waitForEvent('download'),s.locator(`a[href$="/documents/${id}/download"]`).click()]);}await s.reload();assert(await button.isEnabled(),'downloads did not enable mark-all');await submit(s,button);assert((await s.locator('progress').getAttribute('value'))==='2','progress not complete');});
 await check('checklist progress reflects acknowledged documents',async()=>{await s.goto(base+'/documents/checklist?clear=1');const progress=s.locator('progress');assert(await progress.count()===1,'checklist progress missing');assert(Number(await progress.getAttribute('value'))>=2,'acknowledged count not updated');});
 await check('wishlist saves unavailable item for faculty',async()=>{await f.goto(base+`/equipment/${fixtures.active.equipment}`);await submit(f,f.getByRole('button',{name:'Save to wishlist'}));await f.goto(base+'/wishlist');assert((await f.locator('main').innerText()).includes('QA Browser Active'),'saved item missing');});
 await check('bulk approve preserves compliance per row',async()=>{await m.goto(base+'/queue?status=pending&sort=starts_at&direction=asc');for(const item of [fixtures.bulkready,fixtures.bulkblocked])await m.locator(`input[name="reservation_ids[]"][value="${item.reservation}"]`).check();await m.locator('#bulk-action').selectOption('approve');await confirm(m,m.getByRole('button',{name:'Apply to selected (maximum 50)'}));assert((await m.locator('body').innerText()).includes('1 succeeded, 1 skipped'),'partial result not shown');assert((await m.locator('body').innerText()).includes('QA bulkblocked safety 1'),'missing-document reason not shown');});
 await check('approved reservation downloads a valid calendar file',async()=>{await s.goto(base+`/reservations/${fixtures.bulkready.reservation}`);const text=await downloadable(s,s.getByRole('link',{name:'Add to calendar (.ics)'}),'.ics');assert(text.includes('BEGIN:VCALENDAR')&&text.includes('DTSTART:')&&text.includes('STATUS:CONFIRMED'),'invalid calendar');});
 await check('Reserve again pre-fills future date and original duration',async()=>{await s.goto(base+`/reservations/${fixtures.past.reservation}`);await s.getByRole('link',{name:'Reserve again'}).click();const start=await s.locator('#starts_at').inputValue(),end=await s.locator('#ends_at').inputValue();assert(start&&end,'prefill missing');assert(Date.parse(end+'Z')-Date.parse(start+'Z')===7200000,'original two-hour duration not preserved');});
 await check('manager overview cards link to the correct lists and due-today is keyboard reachable',async()=>{
  await m.goto(base+'/dashboard');
  const cards=m.locator('[data-dashboard-stat-link]');
  assert(await cards.count()===6,'expected six linked manager statistics');
  const links=await cards.evaluateAll(elements=>elements.map(element=>({label:element.innerText,href:element.href})));
  const byLabel=label=>links.find(link=>link.label.includes(label));
  const equipment=new URL(byLabel('Equipment in my lab').href);
  const pending=new URL(byLabel('Needs approval').href);
  const due=new URL(byLabel('Due today').href);
  const overdue=new URL(byLabel('Overdue returns').href);
  const repair=new URL(byLabel('Under repair').href);
  const checkout=new URL(byLabel('Active checkouts').href);
  assert(equipment.pathname==='/equipment'&&equipment.searchParams.has('lab_id'),'equipment card missing assigned lab filter');
  assert(pending.pathname==='/queue'&&pending.searchParams.get('status')==='pending','pending card destination incorrect');
  assert(due.pathname==='/queue'&&due.searchParams.get('due_today')==='1','due-today card destination incorrect');
  assert(overdue.pathname==='/queue'&&overdue.searchParams.get('overdue')==='1','overdue card destination incorrect');
  assert(repair.pathname==='/equipment'&&repair.searchParams.has('lab_id')&&repair.searchParams.get('status')==='under_repair','repair card destination incorrect');
  assert(checkout.pathname==='/queue'&&checkout.searchParams.get('status')==='checked_out','checkout card destination incorrect');
  const dueCard=m.locator('[data-dashboard-stat-link]').filter({hasText:'Due today'});
  await dueCard.focus();
  const focusStyle=await dueCard.evaluate(element=>({visible:element.matches(':focus-visible'),outline:getComputedStyle(element).outlineWidth}));
  assert(focusStyle.visible&&focusStyle.outline==='3px','keyboard focus ring is not visible '+JSON.stringify(focusStyle));
  await Promise.all([m.waitForURL(url=>url.pathname==='/queue'&&url.searchParams.get('due_today')==='1'),m.keyboard.press('Enter')]);
  assert(await m.locator('#queue-due-today').inputValue()==='1','keyboard navigation did not select the due-today filter');
 });
 await check('counter shows grouped active lists and searches by reservation number',async()=>{
  await m.goto(base+'/counter');
  assert(await m.getByRole('heading',{name:'Approved reservations for handover'}).isVisible(),'handover group missing from default counter');
  assert(await m.getByRole('heading',{name:'Checked-out reservations for return'}).isVisible(),'return group missing from default counter');
  await m.locator('#counter-search').fill(String(fixtures.active.reservation));
  await Promise.all([m.waitForURL(url=>url.pathname==='/counter'&&url.searchParams.get('q')===String(fixtures.active.reservation)),m.getByRole('button',{name:'Search reservations'}).click()]);
  assert(await m.locator(`[data-counter-reservation="${fixtures.active.reservation}"]`).count()===1,'reservation-number search missed the active checkout');
 });
 await check('counter reports malformed input and identifies lowercase QR text',async()=>{
  await m.goto(base+'/counter');
  const code=m.locator('#counter-code'),find=m.getByRole('button',{name:'Find booking'});
  await code.fill('wrong format');await submit(m,find);
  assert((await m.locator('#counter-code-error').innerText()).includes('Enter an equipment code'),'invalid code feedback missing');
  await code.fill(fixtures.active.code.toLowerCase());await submit(m,find);
  assert((await m.locator('main').innerText()).includes('Reservation #'+fixtures.active.reservation),'counter did not find checkout');
 });
 await check('camera permission failure keeps manual QR entry available',async()=>{
  await m.evaluate(()=>{navigator.mediaDevices.getUserMedia=async()=>{throw new DOMException('Denied','NotAllowedError');};});
  await m.getByRole('button',{name:'Scan QR with camera'}).click();
  await m.waitForFunction(()=>document.querySelector('[data-counter-scan-status]').textContent.includes('Could not start'));
  assert(await m.locator('#counter-code').isVisible(),'text fallback missing');
 });
 await check('camera stops, recovers from a disconnect, and scans a real equipment label',async()=>{
  await m.goto(base+`/equipment/${fixtures.active.equipment}/qr-label`);
  const label=m.getByRole('img',{name:'QR code for '+fixtures.active.code}).locator('svg');
  const svg=await label.evaluate(el=>new XMLSerializer().serializeToString(el));
  await m.goto(base+'/counter');
  await m.evaluate(async svg=>{
   const image=new Image();
   const url=URL.createObjectURL(new Blob([svg],{type:'image/svg+xml'}));
   image.src=url;await image.decode();URL.revokeObjectURL(url);
   const canvas=document.createElement('canvas');canvas.width=canvas.height=400;
   const context=canvas.getContext('2d');context.imageSmoothingEnabled=false;
   window.drawLabel=false;
   navigator.mediaDevices.getUserMedia=async()=>{
    const stream=canvas.captureStream(12);window.testCamera=stream;
    const timer=setInterval(()=>{
     if(!stream.active){clearInterval(timer);return;}
     context.fillStyle='white';context.fillRect(0,0,400,400);
     if(window.drawLabel)context.drawImage(image,24,24,352,352);
    },80);
    return stream;
   };
  },svg);
  const start=m.getByRole('button',{name:'Scan QR with camera'});
  await start.click();
  await m.waitForFunction(()=>document.querySelector('[data-counter-scan-status]').textContent.includes('Point the camera'));
  await m.getByRole('button',{name:'Stop camera'}).click();
  assert(await m.evaluate(()=>window.testCamera.getTracks().every(track=>track.readyState==='ended')),'camera track did not stop');

  await start.click();
  await m.waitForFunction(()=>document.querySelector('[data-counter-scan-status]').textContent.includes('Point the camera'));
  await m.evaluate(()=>{
   const [track]=window.testCamera.getVideoTracks();
   track.stop();
   track.dispatchEvent(new Event('ended'));
  });
  await m.waitForFunction(()=>document.querySelector('[data-counter-scan-status]').textContent.includes('Camera disconnected'));
  assert(await m.locator('[data-counter-video]').isHidden(),'preview remained visible after disconnect');
  assert(await m.locator('#counter-code').isEnabled(),'manual code entry unavailable after disconnect');
  assert(await start.evaluate(button=>document.activeElement===button),'scan button did not regain focus');

  await m.evaluate(()=>{window.drawLabel=true;});
  await submit(m,start);
  assert((await m.locator('main').innerText()).includes('Reservation #'+fixtures.active.reservation),'decoded label did not identify its checkout');
 });
 await check('damaged return creates an open linked maintenance record',async()=>{await m.locator('[name=return_condition]').selectOption('damaged');await m.locator('[name=return_notes]').fill('QA return damage: cracked lens mount');await confirm(m,m.getByRole('button',{name:'Receive return'}));await m.goto(base+'/maintenance?status=open');assert((await m.locator('main').innerText()).includes('QA return damage: cracked lens mount'),'damage log missing');await f.goto(base+`/equipment/${fixtures.active.equipment}`);assert((await f.locator('main').innerText()).includes('Under repair'),'damaged equipment not under repair');});
 await check('resolving repair sends wishlist availability notification',async()=>{const row=m.locator('tr').filter({hasText:'QA return damage: cracked lens mount'});await confirm(m,row.getByRole('button',{name:'Resolve',exact:true}));await f.goto(base+'/notifications');assert((await f.locator('main').innerText()).includes('Wishlist item available'),'availability notification missing');});
 await check('notification bell and mark-all-read work through the actual form',async()=>{assert(await f.getByRole('link',{name:/Notifications, [1-9]/}).count()===1,'bell unread count missing');await submit(f,f.getByRole('button',{name:'Mark all as read',exact:true}));assert(await f.getByRole('link',{name:'Notifications, 0 unread'}).count()===1,'mark-all did not clear unread');});
 await check('CSV import and scoped export work in browser',async()=>{await m.goto(base+'/equipment-tools');await m.locator('#equipment-csv').setInputFiles({name:'qa.csv',mimeType:'text/csv',buffer:Buffer.from('name,serial_number\nQA CSV Browser Import,QA-CSV-BROWSER\n')});await submit(m,m.getByRole('button',{name:'Validate and import CSV'}));assert((await m.locator('body').innerText()).includes('1 equipment items imported'),'import feedback missing');const text=await downloadable(m,m.getByRole('link',{name:'Export equipment CSV'}),'.csv');assert(text.includes('QA-CSV-BROWSER'),'export does not include import');});
 await check('clone requires a new serial and gets its own QR code',async()=>{const form=m.locator(`form[action$="/equipment/${fixtures.markall.equipment}/clone"]`);await form.locator('[name=name]').fill('QA Browser Clone');await form.locator('[name=serial_number]').fill('QA-BROWSER-CLONE');await submit(m,form.getByRole('button',{name:'Clone equipment'}));assert((await m.locator('main').innerText()).includes('QA-BROWSER-CLONE'),'clone missing');const main=await m.locator('main').innerText();assert(!main.includes(fixtures.markall.code),'clone reused original QR');});
 await check('bulk QR printing lets users choose multiple labels and prints only their selection',async()=>{
  await m.goto(base+'/equipment-tools');
  await m.getByRole('link',{name:'Choose QR labels to print'}).click();
  const options=m.getByRole('checkbox',{name:/Select label for/});
  const print=m.getByRole('button',{name:'Print selected labels'});
  const count=await options.count();assert(count>=3,'expected three or more scoped labels');
  assert(await print.isDisabled(),'print enabled before choosing labels');
  await m.getByRole('button',{name:'Select all'}).click();
  assert(await options.and(m.locator(':checked')).count()===count,'select all did not select every label');
  await m.getByRole('button',{name:'Clear selection'}).click();
  assert(await print.isDisabled(),'clear selection did not disable printing');
  await options.nth(0).check();await options.nth(2).check();
  assert(await m.getByRole('status').filter({hasText:`2 of ${count} labels selected`}).isVisible(),'selection count incorrect');
  const articles=m.getByRole('article',{name:/Label for/});
  const selected=[await articles.nth(0).getAttribute('aria-label'),await articles.nth(2).getAttribute('aria-label')];
  await m.evaluate(()=>{window.print=()=>{window.labelPrintRequested=true;};});
  await print.click();
  assert(await m.evaluate(()=>window.labelPrintRequested),'print button did not open print flow');
  await m.emulateMedia({media:'print'});
  try {
   assert(await articles.count()===2,'print view did not contain exactly two labels');
   for(const name of selected)assert(await m.getByRole('article',{name,exact:true}).isVisible(),'chosen label absent from print view');
   assert(!await m.locator('aside').isVisible(),'sidebar prints');
  } finally {await m.emulateMedia({media:'screen'});}
 });
 await check('lab closure form blocks intersecting borrower request',async()=>{await m.goto(base+'/lab-closures');const start=new Date(Date.now()+40*86400000);start.setUTCHours(10,0,0,0);const end=new Date(start.getTime()+7200000);const value=d=>d.toISOString().slice(0,16);const form=m.locator('form[action$="/lab-closures"]').first();await form.locator('[name=lab_id]').selectOption(String(fixtures.lab_id));await form.locator('[name=starts_at]').fill(value(start));await form.locator('[name=ends_at]').fill(value(end));await form.locator('[name=reason]').fill('QA campus exam closure');await submit(m,form.getByRole('button',{name:'Schedule closure'}));assert((await m.locator('main').innerText()).includes('QA campus exam closure'),'closure not created');await s.goto(base+`/equipment/${fixtures.markall.equipment}/reserve`);await s.locator('#starts_at').fill(value(start));await s.locator('#ends_at').fill(value(end));await submit(s,s.getByRole('button',{name:'Request reservation'}));assert((await s.locator('body').innerText()).includes('QA campus exam closure'),'closure did not block reservation');});
 await check('department period, charts, exports and print report work',async()=>{await h.goto(base+'/department?clear=1');await Promise.all([h.waitForNavigation(),h.locator('#report-period').selectOption('week')]);assert((await h.locator('main').innerText()).includes('Breakdown trend'),'chart missing');assert((await h.locator('main').innerText()).includes('Utilization'),'utilization missing');const text=await downloadable(h,h.getByRole('link',{name:'Usage CSV',exact:true}),'.csv');assert(text.includes('Utilization percent'),'report export missing utilization');await h.getByRole('link',{name:'Print usage',exact:true}).click();assert(await h.getByRole('button',{name:'Print report',exact:true}).count()===1,'print report missing');await h.emulateMedia({media:'print'});assert(!await h.locator('aside').isVisible(),'report sidebar prints');await h.emulateMedia({media:'screen'});});
 await check('activity history shows actors and recorded actions',async()=>{await m.goto(base+'/activities');const body=await m.locator('main').innerText();assert(body.includes('Equipment cloned')&&body.includes('QA Browser Clone'),'clone activity missing');assert(body.includes('Equipment imported'),'import activity missing');});
 await check('reservation date minimum uses Manila time regardless of device timezone',async()=>{const remote=await account('student','Asia/Manila');await remote.goto(base+`/equipment/${fixtures.markall.equipment}/reserve`);const min=await remote.locator('#starts_at').getAttribute('min');const parts=Object.fromEntries(new Intl.DateTimeFormat('en-CA',{timeZone:'Asia/Manila',year:'numeric',month:'2-digit',day:'2-digit',hour:'2-digit',minute:'2-digit',hourCycle:'h23'}).formatToParts(new Date(Date.now()+60000)).map(({type,value})=>[type,value]));const expected=`${parts.year}-${parts.month}-${parts.day}T${parts.hour}:${parts.minute}`;assert(min===expected,`Manila form minimum ${min} differs from ${expected}`);});
 await check('dark mode persists after reload',async()=>{await s.goto(base+'/profile');await theme(s,'dark');await s.reload();assert(await s.locator('html').evaluate(el=>el.classList.contains('dark')),'dark class missing');const bg=await s.locator('body').evaluate(el=>getComputedStyle(el).backgroundColor);const channels=bg.match(/[0-9]+/g)?.slice(0,3).map(Number);assert(channels?.length===3&&channels.every(channel=>channel<80),'dark background missing: '+bg);});
 for(const [p,name,paths] of [[s,'student',['/equipment',`/equipment/${fixtures.markall.equipment}`,'/notifications','/wishlist']],[m,'manager',['/queue','/counter','/equipment-tools','/lab-closures']],[h,'head',['/department']]]){
  if(p!==s)await theme(p,'dark');
  for(const path of paths)await check('dark accessibility '+name+' '+path,async()=>{await p.goto(base+path);const scan=await new AxeBuilder({page:p}).withTags(['wcag2a','wcag2aa','wcag21aa']).analyze();const issues=scan.violations.map(v=>({id:v.id,count:v.nodes.length,targets:v.nodes.flatMap(n=>n.target)}));fs.writeFileSync(dir+'/axe-dark-'+name+path.replaceAll('/','-')+'.json',JSON.stringify(scan,null,2));assert(!issues.length,JSON.stringify(issues));});
 }
 for(const [p,paths] of [[s,['/wishlist','/notifications','/activities',`/equipment/${fixtures.markall.equipment}`]],[m,['/equipment-tools','/lab-closures','/counter']],[h,['/department']]])for(const path of paths)await check('375px extra layout '+path,async()=>{await p.setViewportSize({width:375,height:812});await p.goto(base+path);const size=await p.evaluate(()=>({width:document.documentElement.scrollWidth,viewport:innerWidth}));assert(size.width<=size.viewport+1,'horizontal page overflow '+JSON.stringify(size));await p.screenshot({path:dir+'/extra-mobile'+path.replaceAll('/','-')+'.png',fullPage:true});});
 await check('extra actions have no JavaScript exceptions',async()=>{assert(!errors.length,JSON.stringify(errors));});
}catch(e){results.push({name:'suite setup',passed:false,error:e.message});console.error(e.message);}
finally{await browser.close();const summary={passed:results.filter(r=>r.passed).length,failed:results.filter(r=>!r.passed).length};fs.writeFileSync(dir+'/extras-results.json',JSON.stringify({results,errors,...summary},null,2));console.log('SUMMARY '+JSON.stringify(summary));process.exitCode=summary.failed?1:0;}
