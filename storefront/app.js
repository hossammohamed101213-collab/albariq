const ASSET = 'https://albariq.ae/images/';
const WA = 'https://wa.me/971552176976';

const copy = {
  en: {
    location:'Location',lightMode:'Light mode',darkMode:'Dark mode',navPerfumes:'PERFUMES',navOud:'OUD & BOKHOUR',navHome:'HOME & BODY',navGifts:'GIFTS',navBoutique:'BOUTIQUE',discover:'DISCOVER',sizeRosa:'ROSA EDP',sizeOud:'DEHN AL OUD · 12 ml',sizeBokhour:'ROYAL BOKHOUR · 50 g',sizeCambodian:'CAMBODIAN OUD · 50 g',
    manifestoLabel:'AL BARIQ. A STORY OF HERITAGE, TOLD THROUGH FRAGRANCE.',manifesto:'In Arabian culture, fragrance was never just a scent. It is hospitality, elegance and identity, and every person carries a presence of their own.',signatureLabel:'THE SIGNATURE COLLECTION',signatureTitle:'PIECES OF DISTINCTION',rosaType:'EAU DE PARFUM',rosaName:'ROSA',rosaStory:'Rose on a warm Eastern soul, in ruby glass crowned in gold. A diamond-cut bottle, a gold crown and our calligraphy seal on polished gold. Our signature perfume, and the gift our customers return for.',topNotes:'TOP',heartNotes:'HEART',baseNotes:'BASE',topNotesValue:'Rose, peony',heartNotesValue:'Soft fruits',baseNotesValue:'Musk, woods',addToBag:'ADD TO CART',enquireWhatsapp:'ENQUIRE ON WHATSAPP',craftLabel:'THE WORLD OF AL BARIQ',craftTitle:'CRAFTED WITH PATIENCE',craft1Title:'OUD AND AMBER',craft1Text:'Hand-selected agarwood and warm amber, at the heart of our blends.',craft2Title:'CONCENTRATED OILS',craft2Text:'Rich concentrations, so a single drop stays with you through the day.',craft3Title:'LASTING PRESENCE',craft3Text:'Perfumes made to be noticed when you enter, and remembered after you leave.',perfumeCount:'THIRTY-NINE PERFUMES',perfumeTitle:'THE PERFUME COLLECTION',perfumeIntro:'Three collections, each with its own bottle.',homeLabel:'FOR THE HOME AND BODY',homeTitle:'AL BARIQ AT HOME',homeIntro:'Air fresheners, sprays, mokhamrya, oud and lotion, with the same Al Bariq scents.',giftLabel:'THE ART OF GIFTING',giftTitle:'A GIFT THAT STAYS IN MEMORY',giftText:'Every order is wrapped in Al Bariq gift packaging. Tell us who it is for, and we will compose a set of perfume, oud oil and bokhour.',giftCta:'COMPOSE A GIFT',visitLabel:'VISIT US',boutiqueTitle:'THE BOUTIQUE',addressLabel:'ADDRESS',address:'Shop 9, Al Yousifi Twin Towers<br>Al Majaz 2, Sharjah, UAE',directions:'GET DIRECTIONS',phoneLabel:'PHONE & WHATSAPP',emailLabel:'EMAIL',contactTitle:'WRITE TO US',nameLabel:'NAME',mobileLabel:'MOBILE NUMBER',subjectLabel:'SUBJECT',topicProduct:'Product question',topicGift:'Gifts and occasions',topicHelp:'Help choosing a perfume',messageLabel:'MESSAGE',sendMessage:'SEND MESSAGE',footerStory:'Arabian perfumes, oud and bokhour, from our boutique in Sharjah.',footerCollections:'COLLECTIONS',footerHouse:'THE HOUSE',storyLink:'Our story',footerContact:'CONTACT',footerAddress:'Al Majaz 2, Sharjah',copyright:'Al Bariq Oud & Bokhour. All rights reserved.',backTop:'Back to top ↑',enquire:'ENQUIRE',forHer:'FOR HER',forHim:'FOR HIM',unisex:'UNISEX',oudBokhour:'OUD & BOKHOUR',explore:'EXPLORE',womenIntro:'Thirteen perfumes of rose, oud and soft vanilla.',menIntro:'Twelve perfumes of leather, amber and spice.',unisexIntro:'Fourteen perfumes of oud, amber and vanilla, shared by all.',oudIntro:'Dehn Al Oud, Cambodian oud and royal bokhour.',women:'WOMEN',men:'MEN',airFresheners:'AIR FRESHENERS',allOverSprays:'ALL-OVER SPRAYS',mokhamrya:'MOKHAMRYA',oudIncense:'OUD & INCENSE',bodyLotion:'BODY LOTION',sendSuccess:'Your message is ready in WhatsApp. Send it there to reach the boutique.',namePlaceholder:'Your name',phonePlaceholder:'+971',messagePlaceholder:'How may we help?',
    heroSlides:[
      {eyebrow:'AL BARIQ OUD & BOKHOUR',title:'THE ART OF ARABIAN FRAGRANCE',text:'Perfume, oud and bokhour, crafted with an authentic soul and a refined modern touch.',cta:'EXPLORE THE COLLECTION',href:'#perfumes',image:'hero_vano.webp',alt:'Al Bariq Vano perfume with oud wood and a golden incense burner'},
      {eyebrow:'VANO, EAU DE PARFUM',title:'BORN OF OUD AND AMBER',text:'Orange blossom and warm spice, settling on vanilla, amber and precious woods.',cta:'SHOP VANO',href:'#perfumes',image:'c_dehn.webp',alt:'Vano perfume resting on oud wood beside a golden incense burner'},
      {eyebrow:'THE ART OF GIFTING',title:'A GIFT WORTHY OF THE OCCASION',text:'Every perfume arrives in Al Bariq gift packaging, ready to give.',cta:'DISCOVER GIFTS',href:'#gifts',image:'c_bokhour.webp',alt:'Vano perfume in an engraved velvet gift box'}
    ],
    worlds:[
      {title:'FOR HER',text:'Thirteen perfumes of rose, oud and soft vanilla.',image:'s_pedestal.webp',href:'#perfumes'},
      {title:'FOR HIM',text:'Twelve perfumes of leather, amber and spice.',image:'hero_vano.webp',href:'#perfumes'},
      {title:'UNISEX',text:'Fourteen perfumes of oud, amber and vanilla, shared by all.',image:'c_cambodian.webp',href:'#perfumes'},
      {title:'OUD & BOKHOUR',text:'Dehn Al Oud, Cambodian oud and royal bokhour.',image:'m_burner.webp',href:'#signature'}
    ]
  },
  ar: {
    location:'الموقع',lightMode:'الوضع الفاتح',darkMode:'الوضع الداكن',navPerfumes:'العطور',navOud:'العود والبخور',navHome:'للبيت والجسم',navGifts:'الهدايا',navBoutique:'المتجر',discover:'اكتشف',sizeRosa:'روزا · ماء عطر',sizeOud:'دهن العود · ١٢ مل',sizeBokhour:'بخور ملكي · ٥٠ غ',sizeCambodian:'عود كمبودي · ٥٠ غ',
    manifestoLabel:'البارق... حكاية أصالة تُروى بالعطر',manifesto:'في ثقافتنا العربية، لم يكن العطر يوماً مجرد رائحة، بل عنواناً للكرم ورمزاً للأناقة وتعبيراً عن الهوية، ولكل إنسان حضورٌ يميّزه.',signatureLabel:'المجموعة المميّزة',signatureTitle:'قطعٌ استثنائية',rosaType:'ماء عطر',rosaName:'روزا',rosaStory:'وردٌ بروح شرقية دافئة، في زجاج ياقوتي متوّج بالذهب. زجاجة بنقش ماسي، وتاج ذهبي، وختم البارق بالخط العربي على ذهب مصقول. عطرنا المميّز، والهدية التي يعود إليها عملاؤنا.',topNotes:'المقدمة',heartNotes:'القلب',baseNotes:'القاعدة',topNotesValue:'ورد، فاوانيا',heartNotesValue:'فواكه ناعمة',baseNotesValue:'مسك، أخشاب',addToBag:'أضف إلى السلة',enquireWhatsapp:'استفسر عبر واتساب',craftLabel:'عالم البارق',craftTitle:'صُنع بتأنٍّ',craft1Title:'العود والعنبر',craft1Text:'عود منتقى يدوياً وعنبر دافئ في قلب خلطاتنا.',craft2Title:'زيوت مركّزة',craft2Text:'تركيز غني، فتبقى قطرة واحدة معك طوال اليوم.',craft3Title:'حضور يدوم',craft3Text:'عطور تُلفت الانتباه حين تدخل، وتبقى في الذاكرة بعد أن تغادر.',perfumeCount:'تسعة وثلاثون عطراً',perfumeTitle:'مجموعة العطور',perfumeIntro:'ثلاث مجموعات، لكل مجموعة زجاجتها الخاصة.',homeLabel:'للبيت والجسم',homeTitle:'البارق في بيتك',homeIntro:'معطرات الجو والبخاخات والمخمرية والعود واللوشن بروائح البارق نفسها.',giftLabel:'فن الإهداء',giftTitle:'هدية تبقى في الذاكرة',giftText:'كل طلب يُغلَّف بتغليف البارق للهدايا. أخبرنا لمن الهدية، ونُنسّق لك مجموعة من العطر ودهن العود والبخور.',giftCta:'نسّق هديتك',visitLabel:'زورونا',boutiqueTitle:'المتجر',addressLabel:'العنوان',address:'محل رقم ٩، أبراج اليوسفي التوأم<br>المجاز ٢، الشارقة، الإمارات',directions:'الاتجاهات',phoneLabel:'الهاتف وواتساب',emailLabel:'البريد الإلكتروني',contactTitle:'راسلنا',nameLabel:'الاسم',mobileLabel:'رقم الجوال',subjectLabel:'الموضوع',topicProduct:'استفسار عن منتج',topicGift:'هدايا ومناسبات',topicHelp:'المساعدة في اختيار عطر',messageLabel:'الرسالة',sendMessage:'إرسال الرسالة',footerStory:'عطور عربية وعود وبخور، من متجرنا في الشارقة.',footerCollections:'المجموعات',footerHouse:'الدار',storyLink:'حكايتنا',footerContact:'تواصل',footerAddress:'المجاز ٢، الشارقة',copyright:'البارق للعود والبخور. جميع الحقوق محفوظة.',backTop:'العودة للأعلى ↑',enquire:'استفسر',forHer:'لها',forHim:'له',unisex:'للجنسين',oudBokhour:'العود والبخور',explore:'اكتشف',womenIntro:'ثلاثة عشر عطراً من الورد والعود والفانيلا الناعمة.',menIntro:'اثنا عشر عطراً من الجلد والعنبر والتوابل.',unisexIntro:'أربعة عشر عطراً من العود والعنبر والفانيلا، للجميع.',oudIntro:'دهن العود، والعود الكمبودي، والبخور الملكي.',women:'نسائي',men:'رجالي',airFresheners:'معطرات الجو',allOverSprays:'بخاخات معطّرة',mokhamrya:'مخمرية',oudIncense:'عود وبخور',bodyLotion:'لوشن الجسم',sendSuccess:'رسالتك جاهزة في واتساب. اضغط إرسال لإيصالها إلى المتجر.',namePlaceholder:'الاسم',phonePlaceholder:'+971',messagePlaceholder:'كيف يمكننا مساعدتك؟',
    heroSlides:[
      {eyebrow:'البارق للعود والبخور',title:'فن العطر العربي',text:'عطور وعود وبخور، بروحٍ أصيلة ولمسة عصرية راقية.',cta:'اكتشف المجموعة',href:'#perfumes',image:'hero_vano.webp',alt:'عطر فانو مع خشب العود ومبخرة ذهبية'},
      {eyebrow:'فانو، ماء عطر',title:'وُلد من العود والعنبر',text:'زهر البرتقال والتوابل الدافئة، تستقر على الفانيلا والعنبر والأخشاب الثمينة.',cta:'تسوق فانو',href:'#perfumes',image:'c_dehn.webp',alt:'عطر فانو على خشب العود بجوار مبخرة ذهبية'},
      {eyebrow:'فن الإهداء',title:'هدية تليق بالمناسبة',text:'كل عطر يصلك في تغليف البارق للهدايا، جاهزاً للإهداء.',cta:'اكتشف الهدايا',href:'#gifts',image:'c_bokhour.webp',alt:'عطر فانو داخل علبة مخملية منقوشة'}
    ],
    worlds:[
      {title:'لها',text:'ثلاثة عشر عطراً من الورد والعود والفانيلا الناعمة.',image:'s_pedestal.webp',href:'#perfumes'},
      {title:'له',text:'اثنا عشر عطراً من الجلد والعنبر والتوابل.',image:'hero_vano.webp',href:'#perfumes'},
      {title:'للجنسين',text:'أربعة عشر عطراً من العود والعنبر والفانيلا، للجميع.',image:'c_cambodian.webp',href:'#perfumes'},
      {title:'العود والبخور',text:'دهن العود، والعود الكمبودي، والبخور الملكي.',image:'m_burner.webp',href:'#signature'}
    ]
  }
};

const perfumes = {
  women: [
    ['Royal Patchouli','Orange, bergamot, grapefruit, rose, jasmine, patchouli, vetiver, vanilla, white musk'],
    ['Freedom','Lavender, mandarin orange, blackcurrant, petitgrain, orange blossom, jasmine, vanilla, cedar, musk, ambergris'],
    ['Peony','Peony, citrus, rose, osmanthus, sandalwood, patchouli'],['Rosa','Rose, peony, soft fruits, musk, woods'],
    ['Iris','Blackcurrant, pear, iris, jasmine, orange blossom, praline, vanilla, patchouli, tonka bean'],['Crystal','Fresh citrus, green notes, florals, woods, musk'],
    ['Yakut','Blackcurrant, pear, rose, freesia, vanilla, patchouli, ambroxan, woods'],['Pure','Lychee, pear, bergamot, pink pepper, Turkish rose, oud, incense, vanilla, amber, musk, woods'],
    ['Velvet','Bergamot, mandarin, peony, rose water, ylang-ylang, vanilla, tonka bean, musk'],['Bloom','Lychee, rhubarb, bergamot, nutmeg, Turkish rose, peony, musk, cashmeran, cedar, vetiver'],
    ['White','Aldehydes, white peach, bergamot, mandarin, orange blossom, lily-of-the-valley, vetiver, musk, ambroxan, woods'],['Glow','Sicilian orange, bergamot, lemon, fruits, white musk, Madagascar vanilla, amber'],
    ['Vanora','Orange blossom, bergamot, tuberose, Indian jasmine, Madagascar vanilla, white musk, cedar']
  ],
  men: [
    ['Sky','Apple, ginger, bergamot, sage, juniper berries, geranium, amberwood, tonka bean, cedar, vetiver'],['Vano','Orange blossom, bergamot, cinnamon, cardamom, vanilla, elemi, praline, ambroxan, guaiac wood, musk'],
    ['Blue Night','Grapefruit, lemon, mint, pink pepper, ginger, jasmine, nutmeg, incense, cedar, sandalwood, patchouli'],['Aman','Lavender, mint, vanilla, benzoin, honey, tobacco, tonka bean'],
    ['Royal Amber','Orange blossom, nutmeg, pimento, orris, osmanthus, vanilla, ambrofix, benzoin, patchouli'],['Aseel','Cardamom, jasmine sambac, leather, patchouli, amber, moss'],
    ['Zafran','Saffron, juniper berries, pomelo, leather, black violet, raspberry, vetiver'],['Terra','Orange, grapefruit, pepper, pelargonium, vetiver, cedar, patchouli, benzoin'],
    ['Red Wood','Bergamot, blackcurrant, apple, pineapple, birch, patchouli, jasmine, rose, musk, oakmoss, ambergris, vanilla'],['Wave','Cinnamon, nutmeg, cardamom, grapefruit, lavender, licorice, sandalwood, amber, patchouli'],
    ['Ocean','Bergamot, marine notes, jasmine, rosemary, persimmon, patchouli, cedar, white musk'],['Ember','Pink pepper, juniper, violet, toffee, cinnamon, lavender, sage, vanilla, tonka bean, amber, suede']
  ],
  unisex: [
    ['River','Lemon, saffron, black pepper, sage, Turkish rose, patchouli, cedar'],['Elegante','Violet leaf, coriander, bergamot, rose, black pepper, lily-of-the-valley, patchouli, vanilla, ambergris'],
    ['Oud Mood','Bulgarian rose, violet, strawberry, Turkish rose, oud, vanilla, amber, benzoin, caramel, cedar'],['Ofuq','Citron, bergamot, orange, neroli, ginger, cinnamon, black tea, ambroxan, guaiac wood, olibanum'],
    ['Bidayah','Amber, woods, spices, florals, musk'],['Amber','Labdanum, rose, saffron, patchouli, oud, sandalwood, cedar'],
    ['Pure Vanilla','Coconut powder, heliotrope, Madagascar vanilla, vanilla absolute, white musk, palo santo, lactones'],['Aura','Pineapple, grapefruit, bergamot, cedar, patchouli, jasmine, oakmoss, woody notes'],
    ['Voira','Mandarin orange, Sicilian orange, bergamot, ginger, ambergris'],['Vanilya','Vanilla orchid, jasmine, brown sugar, tonka bean, amber, amberwood, musk, patchouli'],
    ['Royal Oud','Saffron, nutmeg, lavender, oud, patchouli, musk'],['Orman','Rosewood, cardamom, Sichuan pepper, oud, sandalwood, vetiver, tonka bean, vanilla, amber'],
    ['Bella','Caramel, coumarin, honey, vanilla, white musk'],['Signature','Raspberry, rose, oud, benzoin, amberwood, incense, birch']
  ]
};
const homeProducts = {
  air:[['Bukhoor','o_air_bukhoor.webp'],['Fresh Vanilla','o_air_fresh_vanilla.webp'],['Crest','o_air_crest.webp'],['Lime','o_air_lime.webp']],
  spray:[['Vanora','m_spray.webp'],['Dukhoon','m_spray.webp'],['Sweet','m_spray.webp'],['Vanilya','m_spray.webp'],['Glow','m_spray.webp']],
  mokh:[['Vanilya','m_drops.webp'],['Coco','m_drops.webp'],['Glow','m_drops.webp']],
  oud:[['Majlis Oud','m_oud.webp'],['Royal Oud','m_oud.webp'],['Ember Oud','m_oud.webp'],['Amber Oud','m_oud.webp']],
  lotion:[['Vanilla','m_spray.webp'],['Coconut','m_spray.webp']]
};
const noteAr={
  aldehydes:'الألدهيدات',amber:'العنبر',ambergris:'عنبر رمادي',amberwood:'أخشاب عنبرية',ambrofix:'أمبروفيكس',ambroxan:'أمبروكسان',apple:'التفاح',benzoin:'البنزوين',bergamot:'البرغموت',birch:'البتولا',
  'black pepper':'الفلفل الأسود','black violet':'البنفسج الداكن',blackcurrant:'الكشمش الأسود','bulgarian rose':'الورد البلغاري',caramel:'الكراميل',cedar:'خشب الأرز',citrus:'الحمضيات','coconut powder':'بودرة جوز الهند',coumarin:'الكومارين',florals:'أزهار',
  freesia:'الفريزيا',geranium:'إبرة الراعي',ginger:'الزنجبيل',grapefruit:'الجريب فروت',heliotrope:'الهليوتروب',honey:'العسل',incense:'البخور','indian jasmine':'الياسمين الهندي',iris:'السوسن',jasmine:'الياسمين',
  'juniper berries':'توت العرعر',lactones:'اللاكتونات',lavender:'الخزامى',leather:'الجلد',lemon:'الليمون','lily-of-the-valley':'زنبق الوادي','madagascar vanilla':'فانيلا مدغشقر',mandarin:'اليوسفي','mandarin orange':'اليوسفي','marine notes':'نغمات بحرية',mint:'النعناع',musk:'المسك',
  nutmeg:'جوزة الطيب',oakmoss:'طحلب البلوط',orange:'البرتقال','orange blossom':'زهر البرتقال',orris:'جذور السوسن',osmanthus:'الأوسمانثوس',oud:'العود','palo santo':'بالو سانتو',patchouli:'الباتشولي',pear:'الكمثرى',peony:'الفاوانيا',persimmon:'الكاكي',petitgrain:'البيتيغرين',pimento:'الفلفل الإفرنجي',pineapple:'الأناناس',
  'pink pepper':'الفلفل الوردي',pomelo:'البوميلو',praline:'البرالين',raspberry:'التوت',rose:'الورد','rose water':'ماء الورد',rosemary:'إكليل الجبل',saffron:'الزعفران',sage:'الميرمية',sandalwood:'خشب الصندل','sicilian orange':'البرتقال الصقلي',spices:'التوابل',strawberry:'الفراولة','tonka bean':'حبوب التونكا',tuberose:'مسك الروم','turkish rose':'الورد التركي',vanilla:'الفانيلا','vanilla absolute':'خلاصة الفانيلا',vetiver:'الفيتيفر',violet:'البنفسج','white musk':'المسك الأبيض','white peach':'الخوخ الأبيض',woods:'الأخشاب','ylang-ylang':'الإيلنغ'
};
function translateNotes(value){return language==='ar'?value.split(',').map(x=>noteAr[x.trim().toLowerCase()]||x.trim()).join('، '):value}
const signature = [
  {name:'Rosa',type:'PERFUME',size:'ROSA EDP',image:'s_pedestal.webp'},
  {name:'Dehn Al Oud',type:'OUD OIL',size:'DEHN AL OUD · 12 ml',image:'c_dehn.webp'},
  {name:'Royal Bokhour',type:'BOKHOUR',size:'ROYAL BOKHOUR · 50 g',image:'c_bokhour.webp'},
  {name:'Cambodian Oud',type:'OUD',size:'CAMBODIAN OUD · 50 g',image:'c_cambodian.webp'}
];

let language = localStorage.getItem('albariq-language') || 'ar';
let activePerfume = 'women';
let activeHome = 'air';
let activeSlide = 0;
let slideTimer;
const t = (key) => copy[language][key] ?? copy.en[key] ?? key;
const whatsapp = (product, category='') => `${WA}?text=${encodeURIComponent(`Hello Al Bariq, I’d like to ask about ${product}${category ? ` (${category})` : ''}`)}`;

function applyLanguage(){
  document.documentElement.lang=language;
  document.documentElement.dir=language==='ar'?'rtl':'ltr';
  document.body.dir=language==='ar'?'rtl':'ltr';
  document.querySelectorAll('[data-i18n]').forEach(el=>{
    const value=t(el.dataset.i18n);
    if(value.includes('<br>')) el.innerHTML=value; else el.textContent=value;
  });
  document.querySelectorAll('input[name="name"]').forEach(el=>el.placeholder=t('namePlaceholder'));
  document.querySelectorAll('input[name="phone"]').forEach(el=>el.placeholder=t('phonePlaceholder'));
  document.querySelectorAll('textarea[name="message"]').forEach(el=>el.placeholder=t('messagePlaceholder'));
  document.querySelector('#lang').textContent=language==='en'?'AR':'EN';
  document.querySelector('#lang').setAttribute('aria-label',language==='en'?'Switch to Arabic':'Switch to English');
  renderHero();renderWorlds();renderSignature();renderPerfumeTabs();renderHomeTabs();document.dispatchEvent(new CustomEvent('albariq:lang',{detail:language}));
}
function renderHero(){
  const slides=t('heroSlides');
  document.querySelector('#heroSlides').innerHTML=slides.map((s,i)=>`<div class="hero-slide ${i===activeSlide?'active':''}" data-slide="${i}"><img src="${ASSET+s.image}" alt="${s.alt}" ${i===0?'fetchpriority="high"':'loading="eager"'}></div>`).join('');
  const s=slides[activeSlide]; const copyEl=document.querySelector('#heroCopy');
  copyEl.classList.add('changing');
  window.setTimeout(()=>{copyEl.innerHTML=`<span class="eyebrow">${s.eyebrow}</span><h1>${s.title}</h1><p>${s.text}</p><a class="hero-cta" href="${s.href}" ${s.href.startsWith('http')?'target="_blank" rel="noreferrer"':''}>${s.cta}</a>`;copyEl.classList.remove('changing')},130);
  document.querySelector('#count').textContent=`${String(activeSlide+1).padStart(2,'0')} / ${String(slides.length).padStart(2,'0')}`;
  document.querySelector('#dots').innerHTML=slides.map((_,i)=>`<button class="slide-dot ${i===activeSlide?'active':''}" type="button" role="tab" aria-label="Slide ${i+1}" aria-selected="${i===activeSlide}" data-slide-to="${i}"></button>`).join('');
}
function moveSlide(step){activeSlide=(activeSlide+step+t('heroSlides').length)%t('heroSlides').length;renderHero();restartSlides()}
function restartSlides(){clearInterval(slideTimer);if(window.matchMedia('(prefers-reduced-motion: reduce)').matches)return;slideTimer=setInterval(()=>{activeSlide=(activeSlide+1)%t('heroSlides').length;renderHero()},7200)}
function renderWorlds(){document.querySelector('#worlds').innerHTML=t('worlds').map(w=>`<article class="world-card"><img src="${ASSET+w.image}" alt="" loading="lazy"><div class="world-copy"><h2>${w.title}</h2><p>${w.text}</p><a href="${w.href}">${t('explore')} ↗</a></div></article>`).join('')}
let liveCatalog=null;
function catBucket(cat){
  const c=String(cat||'').toLowerCase();
  if(c.includes('women'))return 'women';
  if(c.includes('men')&&!c.includes('women'))return 'men';
  if(c.includes('unisex'))return 'unisex';
  if(c.includes('air'))return 'air';
  if(c.includes('spray'))return 'spray';
  if(c.includes('mokh'))return 'mokh';
  if(c.includes('oud')||c.includes('bokhour')||c.includes('incense'))return 'oud';
  if(c.includes('lotion')||c.includes('body'))return 'lotion';
  return 'other';
}
document?.addEventListener('albariq:catalog',e=>{
  if(Array.isArray(e.detail)){
    liveCatalog=e.detail;
    renderSignature();renderPerfumeTabs();renderHomeTabs();
  }
});

function renderSignature(){
  const skus=['women-rosa','oud-dehn-al-oud','bokhour-royal-bokhour','oud-cambodian-oud'];
  const list=liveCatalog?signature.filter((p,i)=>liveCatalog.some(lc=>lc.sku===skus[i]||lc.name.toLowerCase().includes(p.name.toLowerCase()))):signature;
  const sigSec=document.querySelector('#signature');
  if(sigSec)sigSec.style.display=list.length?'':'none';
  return document.querySelector('#sigGrid').innerHTML=list.map((p)=>{
    const idx=signature.indexOf(p);
    const size=t(['sizeRosa','sizeOud','sizeBokhour','sizeCambodian'][idx]);
    const sku=skus[idx];
    const lp=liveCatalog&&liveCatalog.find(lc=>lc.sku===sku||lc.name.toLowerCase().includes(p.name.toLowerCase()));
    const title=(lp&&language==='ar'&&lp.name_ar)?lp.name_ar:(lp?lp.name:p.name);
    const imgSrc=(lp&&lp.image)?lp.image:(ASSET+p.image);
    const notes=(lp&&(language==='ar'?lp.notes_ar:lp.notes_en))||size;
    return `<article class="signature-card" data-sku="${sku}"><button class="abq-wish-btn" type="button" data-wish="${sku}" aria-label="Wishlist"><svg viewBox="0 0 24 24"><path d="M12 21s-7-4.35-9.5-8.4C.6 9.5 2.2 5.5 6 5.1c2.1-.2 4 .9 5 2.4 1-1.5 2.9-2.6 5-2.4 3.8.4 5.4 4.4 3.5 7.5C19 16.65 12 21 12 21z"/></svg></button><div class="product-photo"><img src="${imgSrc}" alt="${title}" loading="lazy"></div><div class="card-copy"><small>${t(p.type==='PERFUME'?'rosaType':p.type==='OUD OIL'?'oudBokhour':'oudBokhour')}</small><h3>${title}</h3><p>${notes}</p><div class="abq-card-foot"><span class="abq-card-price" data-price-sku="${sku}"></span><button class="add-cart abq-plus-btn" type="button" data-add="${sku}" aria-label="${language==='ar'?'أضف إلى السلة':'Add to Cart'}">+</button></div></div></article>`;
  }).join('');
}
function renderPerfumeTabs(){
  if(liveCatalog){
    const grouped={women:[],men:[],unisex:[]};
    liveCatalog.forEach(p=>{const b=catBucket(p.category);if(grouped[b])grouped[b].push(p);});
    const tabs=[['women',t('women'),grouped.women.length],['men',t('men'),grouped.men.length],['unisex',t('unisex'),grouped.unisex.length]];
    document.querySelector('#pTabs').innerHTML=tabs.map(([id,label,n])=>`<button class="tab-button ${activePerfume===id?'active':''}" role="tab" aria-selected="${activePerfume===id}" type="button" data-perfume-tab="${id}">${label}<span class="tab-count">${n}</span></button>`).join('');
    const group=t(activePerfume==='women'?'women':activePerfume==='men'?'men':'unisex');
    const defImg=ASSET+(activePerfume==='women'?'b_women.webp':activePerfume==='men'?'m_man.webp':'m_unisex.webp');
    document.querySelector('#pGrid').innerHTML=(grouped[activePerfume]||[]).map(p=>{
      const title=(language==='ar'&&p.name_ar)?p.name_ar:p.name;
      const notes=(language==='ar'?(p.notes_ar||translateNotes(p.notes_en||'')):(p.notes_en||''))||'';
      const sku=p.sku||('wc-'+p.id);
      const img=p.image||defImg;
      return `<article class="product-card" data-sku="${sku}"><button class="abq-wish-btn" type="button" data-wish="${sku}" aria-label="Wishlist"><svg viewBox="0 0 24 24"><path d="M12 21s-7-4.35-9.5-8.4C.6 9.5 2.2 5.5 6 5.1c2.1-.2 4 .9 5 2.4 1-1.5 2.9-2.6 5-2.4 3.8.4 5.4 4.4 3.5 7.5C19 16.65 12 21 12 21z"/></svg></button><div class="product-photo"><img src="${img}" alt="${title}" loading="lazy"></div><div class="product-info"><span class="product-category">${group}</span><h3>${title}</h3><p>${notes}</p><div class="abq-card-foot"><span class="abq-card-price" data-price-sku="${sku}"></span><button class="add-cart abq-plus-btn" type="button" data-add="${sku}" aria-label="${language==='ar'?'أضف إلى السلة':'Add to Cart'}">+</button></div></div></article>`;
    }).join('');
    return;
  }
  const tabs=[['women',t('women'),13],['men',t('men'),12],['unisex',t('unisex'),14]];
  document.querySelector('#pTabs').innerHTML=tabs.map(([id,label,n])=>`<button class="tab-button ${activePerfume===id?'active':''}" role="tab" aria-selected="${activePerfume===id}" type="button" data-perfume-tab="${id}">${label}<span class="tab-count">${n}</span></button>`).join('');
  document.querySelector('#pGrid').innerHTML=perfumes[activePerfume].map(([name,notes])=>{
    const group=t(activePerfume==='women'?'women':activePerfume==='men'?'men':'unisex');
    const image=activePerfume==='women'?'b_women.webp':activePerfume==='men'?'m_man.webp':'m_unisex.webp';
    const sku=(activePerfume+'-'+name).toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g,'').replace(/[^a-z0-9]+/g,'-').replace(/^-|-$/g,'');
    return `<article class="product-card" data-sku="${sku}"><button class="abq-wish-btn" type="button" data-wish="${sku}" aria-label="Wishlist"><svg viewBox="0 0 24 24"><path d="M12 21s-7-4.35-9.5-8.4C.6 9.5 2.2 5.5 6 5.1c2.1-.2 4 .9 5 2.4 1-1.5 2.9-2.6 5-2.4 3.8.4 5.4 4.4 3.5 7.5C19 16.65 12 21 12 21z"/></svg></button><div class="product-photo"><img src="${ASSET+image}" alt="${name}" loading="lazy"></div><div class="product-info"><span class="product-category">${group}</span><h3>${name}</h3><p>${translateNotes(notes)}</p><div class="abq-card-foot"><span class="abq-card-price" data-price-sku="${sku}"></span><button class="add-cart abq-plus-btn" type="button" data-add="${sku}" aria-label="${language==='ar'?'أضف إلى السلة':'Add to Cart'}">+</button></div></div></article>`
  }).join('');
}
function renderHomeTabs(){
  if(liveCatalog){
    const grouped={air:[],spray:[],mokh:[],oud:[],lotion:[]};
    liveCatalog.forEach(p=>{const b=catBucket(p.category);if(grouped[b])grouped[b].push(p);});
    const categories=[['air','airFresheners',grouped.air.length],['spray','allOverSprays',grouped.spray.length],['mokh','mokhamrya',grouped.mokh.length],['oud','oudIncense',grouped.oud.length],['lotion','bodyLotion',grouped.lotion.length]];
    document.querySelector('#oTabs').innerHTML=categories.map(([id,key,count])=>`<button class="tab-button ${activeHome===id?'active':''}" role="tab" aria-selected="${activeHome===id}" type="button" data-home-tab="${id}">${t(key)}<span class="tab-count">${count}</span></button>`).join('');
    const category=t(categories.find(([id])=>id===activeHome)[1]);
    const defImg=ASSET+'c_bokhour.webp';
    document.querySelector('#oGrid').innerHTML=(grouped[activeHome]||[]).map(p=>{
      const title=(language==='ar'&&p.name_ar)?p.name_ar:p.name;
      const sku=p.sku||('wc-'+p.id);
      const img=p.image||defImg;
      return `<article class="product-card" data-sku="${sku}"><button class="abq-wish-btn" type="button" data-wish="${sku}" aria-label="Wishlist"><svg viewBox="0 0 24 24"><path d="M12 21s-7-4.35-9.5-8.4C.6 9.5 2.2 5.5 6 5.1c2.1-.2 4 .9 5 2.4 1-1.5 2.9-2.6 5-2.4 3.8.4 5.4 4.4 3.5 7.5C19 16.65 12 21 12 21z"/></svg></button><div class="product-photo"><img src="${img}" alt="${title}" loading="lazy"></div><div class="product-info"><span class="product-category">${category}</span><h3>${title}</h3><div class="abq-card-foot"><span class="abq-card-price" data-price-sku="${sku}"></span><button class="add-cart abq-plus-btn" type="button" data-add="${sku}" aria-label="${language==='ar'?'أضف إلى السلة':'Add to Cart'}">+</button></div></div></article>`;
    }).join('');
    return;
  }
  const categories=[['air','airFresheners',4],['spray','allOverSprays',5],['mokh','mokhamrya',3],['oud','oudIncense',4],['lotion','bodyLotion',2]];
  document.querySelector('#oTabs').innerHTML=categories.map(([id,key,count])=>`<button class="tab-button ${activeHome===id?'active':''}" role="tab" aria-selected="${activeHome===id}" type="button" data-home-tab="${id}">${t(key)}<span class="tab-count">${count}</span></button>`).join('');
  const category=t(categories.find(([id])=>id===activeHome)[1]);
  document.querySelector('#oGrid').innerHTML=homeProducts[activeHome].map(([name,image])=>{const sku=(activeHome+'-'+name).toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g,'').replace(/[^a-z0-9]+/g,'-').replace(/^-|-$/g,'');return `<article class="product-card" data-sku="${sku}"><button class="abq-wish-btn" type="button" data-wish="${sku}" aria-label="Wishlist"><svg viewBox="0 0 24 24"><path d="M12 21s-7-4.35-9.5-8.4C.6 9.5 2.2 5.5 6 5.1c2.1-.2 4 .9 5 2.4 1-1.5 2.9-2.6 5-2.4 3.8.4 5.4 4.4 3.5 7.5C19 16.65 12 21 12 21z"/></svg></button><div class="product-photo"><img src="${ASSET+image}" alt="${name}" loading="lazy"></div><div class="product-info"><span class="product-category">${category}</span><h3>${name}</h3><div class="abq-card-foot"><span class="abq-card-price" data-price-sku="${sku}"></span><button class="add-cart abq-plus-btn" type="button" data-add="${sku}" aria-label="${language==='ar'?'أضف إلى السلة':'Add to Cart'}">+</button></div></div></article>`}).join('');
}

document?.addEventListener('click',e=>{
  const slide=e.target.closest('[data-slide-to]'); if(slide){activeSlide=Number(slide.dataset.slideTo);renderHero();restartSlides();return}
  const perfume=e.target.closest('[data-perfume-tab]');if(perfume){activePerfume=perfume.dataset.perfumeTab;renderPerfumeTabs();return}
  const home=e.target.closest('[data-home-tab]');if(home){activeHome=home.dataset.homeTab;renderHomeTabs();return}
  const jump=e.target.closest('[data-cat-jump]');if(jump){
    const spec=jump.dataset.catJump||'';
    const [kind,val]=spec.split(':');
    if(kind==='perfume'&&val){activePerfume=val;renderPerfumeTabs();document.querySelector('#perfumes')?.scrollIntoView({behavior:'smooth'});}
    else if(kind==='home'&&val){activeHome=val;renderHomeTabs();document.querySelector('#home-body')?.scrollIntoView({behavior:'smooth'});}
    else if(kind==='section'&&val){document.querySelector(val)?.scrollIntoView({behavior:'smooth'});}
    document.dispatchEvent(new CustomEvent('albariq:drawer-close'));
  }
});
document.querySelector('#prev')?.addEventListener('click',()=>moveSlide(-1));
document.querySelector('#next')?.addEventListener('click',()=>moveSlide(1));
document.querySelector('#lang')?.addEventListener('click',()=>{language=language==='en'?'ar':'en';localStorage.setItem('albariq-language',language);applyLanguage()});
document.querySelector('#theme')?.addEventListener('click',e=>{document.body.classList.toggle('light-theme');const light=document.body.classList.contains('light-theme');e.currentTarget.setAttribute('aria-label',light?t('darkMode'):t('lightMode'));e.currentTarget.querySelector('.sr-only').textContent=light?t('darkMode'):t('lightMode')});
document.querySelector('#menuToggle')?.addEventListener('click',e=>{const nav=document.querySelector('#mainNav'),open=nav.classList.toggle('open');e.currentTarget.setAttribute('aria-expanded',String(open))});
document.querySelectorAll('#mainNav a').forEach(a=>a?.addEventListener('click',()=>{document.querySelector('#mainNav')?.classList.remove('open');document.querySelector('#menuToggle')?.setAttribute('aria-expanded','false')}));
document.querySelector('#contactForm')?.addEventListener('submit',e=>{e.preventDefault();const form=new FormData(e.currentTarget);const topicLabel=e.currentTarget.querySelector(`[value="${form.get('topic')}"]`)?.textContent||form.get('topic');const message=`${language==='ar'?'الاسم':'Name'}: ${form.get('name')}\n${language==='ar'?'رقم الجوال':'Mobile'}: ${form.get('phone')}\n${language==='ar'?'الموضوع':'Subject'}: ${topicLabel}\n${language==='ar'?'الرسالة':'Message'}: ${form.get('message')}`;document.querySelector('#fnote').textContent=t('sendSuccess');window.open(`${WA}?text=${encodeURIComponent(message)}`,'_blank','noopener,noreferrer')});
if(document.querySelector('#year'))document.querySelector('#year').textContent=new Date().getFullYear();
applyLanguage();restartSlides();
