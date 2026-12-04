/* Optional browser smoke suite: Node and Playwright are development-only. */
const assert = require('node:assert/strict');
const { pathToFileURL } = require('node:url');
const { tmpdir } = require("node:os");
const { resolve } = require('node:path');
const { chromium } = require('playwright');
(async()=>{
  const browser = await chromium.launch({
    headless:true,
    ...(process.env.CHROMIUM_PATH ? {executablePath:process.env.CHROMIUM_PATH} : {}),
    args:['--no-sandbox']
  });
  try {
    const page=await browser.newPage({viewport:{width:1280,height:900}});
    const errors=[], external=[];
    page.on('pageerror',err=>errors.push(err.toString()));
    page.on('request',req=>{if(/^https?:/.test(req.url()))external.push(req.url());});
    await page.goto(pathToFileURL(resolve(__dirname,'index.html')).href);
    assert.equal(await page.locator('.track').count(),4);
    await page.getByRole('searchbox').fill('Glass');
    assert.deepEqual(await page.locator('.track h3').allTextContents(),['Glass Arcade']);
    await page.getByRole('searchbox').clear();
    await page.getByRole('button',{name:'Ambient',exact:true}).click();
    assert.equal(await page.locator('.track').count(),2);
    await page.getByRole('button',{name:'Favorite Paper Glow'}).click();
    await page.getByRole('button',{name:'Favorites',exact:true}).click();
    assert.deepEqual(await page.locator('.track h3').allTextContents(),['Paper Glow']);
    await page.getByRole('button',{name:'Dark',exact:true}).click();
    await page.reload();
    assert.equal(await page.locator('html').getAttribute('data-theme'),'dark');
    assert.equal(await page.getByRole('button',{name:'Favorite Paper Glow'}).getAttribute('aria-pressed'),'true');
    await page.getByRole('button',{name:'Play featured track'}).click();
    await page.waitForFunction(()=>{const a=document.querySelector('audio'); return !a.paused && a.duration===10 && a.currentTime>0;});
    assert.equal(await page.getByRole('button',{name:'Pause Paper Glow'}).count(),1);
    await page.getByRole('button',{name:'Pause track',exact:true}).click();
    assert.equal(await page.locator('audio').evaluate(a=>a.paused),true);
    await page.locator('#seek').fill('4.5');
    await page.waitForFunction(()=>Math.abs(document.querySelector('audio').currentTime-4.5)<0.05);
    await page.getByRole('button',{name:'Play track',exact:true}).click();
    await page.waitForFunction(()=>document.querySelector('audio').currentTime>4.5);
    await page.getByRole('button',{name:'Next track',exact:true}).click();
    await page.waitForFunction(()=>document.querySelector('#now').textContent==='Glass Arcade' && !document.querySelector('audio').paused);
    await page.getByRole('button',{name:'Mute',exact:true}).click();
    assert.equal(await page.locator('audio').evaluate(a=>a.muted),true);
    await page.getByRole('button',{name:'Unmute',exact:true}).click();
    assert.equal(await page.locator('audio').evaluate(a=>a.muted),false);
    await page.setViewportSize({width:360,height:800});
    assert.equal(await page.evaluate(()=>document.documentElement.scrollWidth<=360),true);
    await page.screenshot({path:process.env.SOUNDSTAGE_SCREENSHOT||resolve(tmpdir(),'soundstage-mobile.png'),fullPage:true});
    assert.deepEqual(errors,[]);
    assert.deepEqual(external,[]);
    console.log('PASS: 4 tracks, search/filter, saved favorites/theme across reload, synthetic audio playing, card sync, pause/resume, seek, next, mute/unmute, 360px no overflow, zero external requests and zero page errors.');
  } finally { await browser.close(); }
})().catch(error=>{ console.error(error);process.exitCode=1; });
