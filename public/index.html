<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>مدير المحتوى الأخلاقي — نسخة مطورة</title>
  <!-- Bootstrap RTL CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    :root{
      --primary:#198754;
      --accent:#0d6efd;
      --card-bg:#fff;
      --muted:#6c757d;
    }
    body{background:#f8fbfb;color:#222;font-family: 'Segoe UI', Tahoma, Arial, sans-serif;padding:18px}
    .app-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:18px}
    .app-title{display:flex;align-items:center;gap:12px}
    .app-title h1{font-size:20px;margin:0}
    .card{box-shadow:0 6px 18px rgba(20,20,20,0.04)}
    .nav-tabs .nav-link{border:1px solid #e7eef2;border-bottom:0;background:#fff;margin-left:8px}
    .nav-tabs .nav-link.active{background:linear-gradient(90deg,var(--primary),#28a745);color:#fff}
    .small-muted{color:var(--muted);font-size:13px}
    /* Pages management */
    .page-item{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:10px;border-bottom:1px dashed #eef3f3}
    .page-meta{display:flex;flex-direction:column}
    .page-actions button{margin-left:6px}
    /* responsive */
    @media (max-width:780px){
      .app-header{flex-direction:column;align-items:flex-start;gap:10px}
    }
  </style>
</head>
<body>
  <div class="container-fluid">
    <div class="app-header">
      <div class="app-title">
        <i class="bi bi-brush fs-3 text-success"></i>
        <div>
          <h1>مدير المحتوى الأخلاقي</h1>
          <div class="small-muted">أداتك لنشر وادارة المحتوى الأخلاقي — مطورة</div>
        </div>
      </div>
      <div>
        <button class="btn btn-outline-secondary" id="openSettingsBtn"><i class="bi bi-gear"></i> الإعدادات المتقدمة</button>
      </div>
    </div>

    <div class="row">
      <div class="col-lg-8">
        <!-- Content creation + AI -->
        <div class="card mb-3">
          <div class="card-body">
            <h5 class="card-title">الخطوة 1: اكتب منشورك الأخلاقي</h5>
            <textarea id="postContent" class="form-control" rows="4" placeholder="مثال: شاركنا اليوم..."></textarea>
            <div class="row mt-3">
              <div class="col-md-6 mb-2">
                <input id="postLink" class="form-control" type="url" placeholder="رابط اختياري">
              </div>
              <div class="col-md-6 mb-2">
                <select id="aiService" class="form-select">
                  <option value="openai">OpenAI GPT (متوازن)</option>
                  <option value="bard">Google Gemini</option>
                  <option value="claude">Anthropic Claude</option>
                  <option value="none">بدون ذكاء اصطناعي</option>
                </select>
              </div>
            </div>
            <div class="mt-2 d-flex gap-2">
              <input id="aiInstruction" class="form-control" placeholder="تعليمات إضافية للذكاء الاصطناعي (اختياري)">
              <button class="btn btn-success" onclick="generateContent()"><i class="bi bi-lightning-fill"></i> توليد المحتوى</button>
            </div>

            <div id="generatedArea" class="mt-3" style="display:none">
              <div class="alert alert-success" id="aiOutput" style="white-space:pre-wrap"></div>
              <div class="d-flex gap-2">
                <button class="btn btn-primary" onclick="useGeneratedContent()">استخدم للمشاركة</button>
                <button class="btn btn-outline-secondary" onclick="copyGenerated()">نسخ النص</button>
              </div>
            </div>
          </div>
        </div>

        <!-- Publish / schedule -->
        <div class="card mb-3">
          <div class="card-body">
            <h5 class="card-title">الخطوة 2: النشر والجدولة</h5>
            <div class="row g-2">
              <div class="col-md-6">
                <select id="publishOption" class="form-select">
                  <option value="now">نشر فوري</option>
                  <option value="schedule">جدولة</option>
                  <option value="copy">نسخ للنشر اليدوي</option>
                </select>
              </div>
              <div class="col-md-6" id="scheduleWrapper" style="display:none">
                <input id="scheduleTime" type="datetime-local" class="form-control">
              </div>
            </div>

            <div class="mt-3">
              <label class="small-muted">اختر المنصات:</label>
              <div class="d-flex gap-2 flex-wrap mt-2">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" value="facebook" id="platFb">
                  <label class="form-check-label" for="platFb">فيسبوك</label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" value="twitter" id="platTw">
                  <label class="form-check-label" for="platTw">تويتر</label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" value="instagram" id="platIg">
                  <label class="form-check-label" for="platIg">انستغرام</label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" value="linkedin" id="platLn">
                  <label class="form-check-label" for="platLn">لينكدإن</label>
                </div>
              </div>
            </div>

            <div class="mt-3">
              <button class="btn btn-success" onclick="publishContent()">نشر / نسخ المحتوى</button>
            </div>
          </div>
        </div>

        <!-- Help / stats -->
        <div class="card mb-3">
          <div class="card-body">
            <h5 class="card-title">المساعدة في الانتشار و الإحصائيات</h5>
            <div class="row">
              <div class="col-md-8">
                <select id="helpRequest" class="form-select">
                  <option value="">-- اختر نوع المساعدة --</option>
                  <option value="promote">ترويج المنشور</option>
                  <option value="collab">البحث عن متعاونين</option>
                  <option value="analysis">تحليل الأداء</option>
                </select>
              </div>
              <div class="col-md-4">
                <button class="btn btn-primary w-100" onclick="requestHelp()">طلب المساعدة</button>
              </div>
            </div>

            <div class="mt-3 small-muted">
              عدد المنشورات التي أنشئت: <strong id="statPosts">1247</strong> — مستخدمو الأداة: <strong id="statUsers">568</strong>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-4">
        <!-- Side: quick actions + pages summary -->
        <div class="card mb-3">
          <div class="card-body">
            <h6 class="card-title">أوامر سريعة</h6>
            <button class="btn btn-outline-primary w-100 mb-2" onclick="downloadSampleCSV()"><i class="bi bi-download"></i> تحميل نموذج CSV</button>
            <button class="btn btn-outline-secondary w-100" onclick="clearAllPages()"><i class="bi bi-trash"></i> مسح كل الصفحات (Local)</button>
          </div>
        </div>

        <div class="card">
          <div class="card-body">
            <h6 class="card-title">ملخص الصفحات المحفوظة</h6>
            <div>عدد الصفحات: <strong id="pagesCount">0</strong></div>
            <div class="mt-2">
              <input id="searchPages" class="form-control" placeholder="بحث بالاسم أو الرابط" oninput="renderPages(1)">
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Settings Modal (contains the 8 tabs) -->
    <div class="modal fade" id="settingsModal" tabindex="-1">
      <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title"><i class="bi bi-gear"></i> الإعدادات المتقدمة</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <ul class="nav nav-tabs mb-3" id="settingsTabs" role="tablist">
              <li class="nav-item" role="presentation"><button class="nav-link active" id="ads-tab" data-bs-toggle="tab" data-bs-target="#adsTab">الإعلانات</button></li>
              <li class="nav-item" role="presentation"><button class="nav-link" id="promo-tab" data-bs-toggle="tab" data-bs-target="#promoTab">ترويج المنشورات</button></li>
              <li class="nav-item" role="presentation"><button class="nav-link" id="pages-tab" data-bs-toggle="tab" data-bs-target="#pagesTab">إدارة الصفحات</button></li>
              <li class="nav-item" role="presentation"><button class="nav-link" id="interacts-tab" data-bs-toggle="tab" data-bs-target="#interactsTab">التفاعلات</button></li>
              <li class="nav-item" role="presentation"><button class="nav-link" id="aires-tab" data-bs-toggle="tab" data-bs-target="#aiResTab">ردود الذكاء الاصطناعي</button></li>
              <li class="nav-item" role="presentation"><button class="nav-link" id="report-tab" data-bs-toggle="tab" data-bs-target="#reportTab">الإبلاغ عن صفحات</button></li>
              <li class="nav-item" role="presentation"><button class="nav-link" id="social-tab" data-bs-toggle="tab" data-bs-target="#socialTab">ربط حسابات التواصل</button></li>
              <li class="nav-item" role="presentation"><button class="nav-link" id="general-tab" data-bs-toggle="tab" data-bs-target="#generalTab">الإعدادات العامة</button></li>
            </ul>

            <div class="tab-content">
              <!-- Ads -->
              <div class="tab-pane fade show active" id="adsTab">
                <div class="card">
                  <div class="card-body">
                    <h6>إدارة الإعلانات</h6>
                    <div class="row g-2">
                      <div class="col-md-6"><input id="adBudget" class="form-control" type="number" placeholder="ميزانية الإعلان"></div>
                      <div class="col-md-6"><select id="adAudience" class="form-select"><option value="all">الجميع</option><option value="men">رجال</option><option value="women">نساء</option><option value="youth">الشباب 18-35</option></select></div>
                    </div>
                    <div class="mt-2"><input id="adSchedule" type="datetime-local" class="form-control"></div>
                    <div class="mt-3 text-end"><button class="btn btn-success" onclick="saveAdSettings()">حفظ</button></div>
                  </div>
                </div>
              </div>

              <!-- Promotion -->
              <div class="tab-pane fade" id="promoTab">
                <div class="card">
                  <div class="card-body">
                    <h6>ترويج المنشورات عبر مجموعة صفحات</h6>
                    <div class="row g-2">
                      <div class="col-md-4"><input id="promotionBudget" type="number" class="form-control" placeholder="ميزانية"></div>
                      <div class="col-md-4"><input id="promotionDuration" type="number" class="form-control" placeholder="مدة بالأيام"></div>
                      <div class="col-md-4"><select id="promotionTarget" class="form-select"><option value="all">جميع المتابعين</option><option value="new">جدد</option><option value="active">متفاعلين</option></select></div>
                    </div>
                    <div class="mt-3 text-end"><button class="btn btn-success" onclick="startPromotion()">بدء الترويج</button></div>
                  </div>
                </div>
              </div>

              <!-- Pages management (detailed) -->
              <div class="tab-pane fade" id="pagesTab">
                <div class="card mb-2">
                  <div class="card-body">
                    <h6>إضافة وإدارة الصفحات (دعم CSV / حفظ محلي)</h6>
                    <div class="mb-2">
                      <label class="form-label">استيراد ملف CSV (كل سطر: url, name, category اختياري)</label>
                      <input type="file" id="fileImportTab" class="form-control" accept=".csv">
                      <div class="mt-2 d-flex gap-2">
                        <button class="btn btn-primary" onclick="importPagesFromInput('fileImportTab')">استيراد</button>
                        <button class="btn btn-outline-secondary" onclick="downloadSampleCSV()">تحميل نموذج</button>
                      </div>
                    </div>

                    <hr>

                    <div class="mb-2 row g-2">
                      <div class="col-md-9"><input id="manualUrlTab" class="form-control" placeholder="رابط الصفحة"></div>
                      <div class="col-md-3"><input id="manualNameTab" class="form-control" placeholder="اسم (اختياري)"></div>
                    </div>
                    <div class="text-end"><button class="btn btn-success" onclick="addPageFromTab()">إضافة يدويًا</button></div>
                  </div>
                </div>

                <div class="card">
                  <div class="card-body">
                    <h6>قائمة الصفحات</h6>
                    <div class="mb-2"><input id="searchTabPages" class="form-control" placeholder="بحث" oninput="renderPages(1)"></div>
                    <div class="mb-2 d-flex gap-2 align-items-center">
                      <label class="small-muted mb-0">حجم الصفحة:</label>
                      <select id="pageSize" class="form-select w-auto" onchange="renderPages(1)"><option value="10">10</option><option value="25" selected>25</option><option value="50">50</option><option value="100">100</option></select>
                      <div class="ms-auto small-muted">الصفحات المحفوظة: <strong id="totalPagesCount">0</strong></div>
                    </div>
                    <div id="pagesContainer" style="max-height:380px;overflow:auto;border:1px solid #eef3f3;padding:8px;border-radius:6px"></div>
                    <nav class="mt-2"><ul class="pagination justify-content-center" id="pagesPagination"></ul></nav>
                  </div>
                </div>
              </div>

              <!-- Interactions -->
              <div class="tab-pane fade" id="interactsTab">
                <div class="card"><div class="card-body">
                  <h6>عرض التفاعلات</h6>
                  <div class="mb-2"><input id="interactionDateModal" type="date" class="form-control"></div>
                  <div class="text-end"><button class="btn btn-primary" onclick="loadInteractionsModal()">عرض</button></div>
                  <div id="interactionsModalList" class="mt-2"></div>
                </div></div>
              </div>

              <!-- AI responses -->
              <div class="tab-pane fade" id="aiResTab">
                <div class="card"><div class="card-body">
                  <h6>سجل ردود الذكاء الاصطناعي</h6>
                  <div class="mb-2"><input id="aiResponseDateModal" type="date" class="form-control"></div>
                  <div class="text-end"><button class="btn btn-primary" onclick="loadAIResponsesModal()">عرض</button></div>
                  <div id="aiResponsesModalList" class="mt-2"></div>
                </div></div>
              </div>

              <!-- Report -->
              <div class="tab-pane fade" id="reportTab">
                <div class="card"><div class="card-body">
                  <h6>إبلاغ عن صفحة</h6>
                  <input id="reportPageIdModal" class="form-control mb-2" placeholder="معرف الصفحة (ID)">
                  <select id="reportReasonModal" class="form-select mb-2"><option value="spam">مزعج</option><option value="inappropriate">غير لائق</option><option value="fake">مزوَّر</option></select>
                  <textarea id="reportDetailsModal" class="form-control mb-2" rows="3" placeholder="تفاصيل"></textarea>
                  <div class="text-end"><button class="btn btn-danger" onclick="submitReportModal()">إرسال البلاغ</button></div>
                </div></div>
              </div>

              <!-- Social connections -->
              <div class="tab-pane fade" id="socialTab">
                <div class="card"><div class="card-body">
                  <h6>ربط حسابات التواصل</h6>
                  <div class="d-flex gap-2 flex-wrap">
                    <div class="form-check"><input id="connectFb" class="form-check-input" type="checkbox"><label class="form-check-label">فيسبوك</label></div>
                    <div class="form-check"><input id="connectTw" class="form-check-input" type="checkbox"><label class="form-check-label">تويتر</label></div>
                    <div class="form-check"><input id="connectIg" class="form-check-input" type="checkbox"><label class="form-check-label">انستغرام</label></div>
                    <div class="form-check"><input id="connectTt" class="form-check-input" type="checkbox"><label class="form-check-label">تيك توك</label></div>
                  </div>
                  <div class="mt-2 text-end"><button class="btn btn-success" onclick="saveSocialConnectionsModal()">حفظ</button></div>
                </div></div>
              </div>

              <!-- General -->
              <div class="tab-pane fade" id="generalTab">
                <div class="card"><div class="card-body">
                  <h6>الإعدادات العامة</h6>
                  <div class="row g-2">
                    <div class="col-md-4"><select id="langSelect" class="form-select"><option value="ar">العربية</option><option value="en">English</option></select></div>
                    <div class="col-md-4"><select id="notifSelect" class="form-select"><option value="all">جميع الإشعارات</option><option value="important">المهمة فقط</option><option value="none">لا إشعارات</option></select></div>
                    <div class="col-md-4"><select id="themeSelect" class="form-select"><option value="light">فاتح</option><option value="dark">داكن</option><option value="auto">تلقائي</option></select></div>
                  </div>
                  <div class="mt-3 text-end"><button class="btn btn-success" onclick="saveGeneralSettingsModal()">حفظ</button></div>
                </div></div>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>

  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // --- UI interactions ---
    const settingsModal = new bootstrap.Modal(document.getElementById('settingsModal'));
    document.getElementById('openSettingsBtn').addEventListener('click', ()=>settingsModal.show());

    document.getElementById('publishOption').addEventListener('change', (e)=>{
      document.getElementById('scheduleWrapper').style.display = (e.target.value==='schedule')? 'block':'none';
    })

    // --- AI simulation ---
    function generateContent(){
      const base = document.getElementById('postContent').value.trim();
      const service = document.getElementById('aiService').value;
      const ins = document.getElementById('aiInstruction').value.trim();
      if(!base){alert('ادخل بعض المحتوى أولاً');return}
      let out = '';
      if(service==='none') out = base;
      else{
        out = `[محتوى محسّن بواسطة ${service.toUpperCase()}]\n\n`;
        if(service==='openai') out += `معًا نُحيي البيئة: ${base}. انضموا إلينا.`;
        if(service==='bard') out += `قصة صغيرة: ${base}. شارك وانشر الأمل.`;
        if(service==='claude') out += `دعوة للتفكير: ${base}. مسؤوليتنا مشتركة.`;
        if(ins) out += '\n\n' + ins;
        out += '\n\n#الأخلاق #نشر_خير';
      }
      document.getElementById('aiOutput').textContent = out;
      document.getElementById('generatedArea').style.display = 'block';
    }
    function useGeneratedContent(){
      const text = document.getElementById('aiOutput').textContent;
      document.getElementById('postContent').value = text;
      settingsModal.hide();
      alert('تم وضع المحتوى في محرر النشر');
    }
    function copyGenerated(){navigator.clipboard.writeText(document.getElementById('aiOutput').textContent).then(()=>alert('نسخ إلى الحافظة'))}

    function publishContent(){
      const opt = document.getElementById('publishOption').value;
      const platforms = [];
      ['platFb','platTw','platIg','platLn'].forEach(id=>{if(document.getElementById(id).checked) platforms.push(document.getElementById(id).value)});
      if(opt!=='copy' && platforms.length===0){alert('اختر منصة على الأقل');return}
      if(opt==='now'){navigator.clipboard.writeText(document.getElementById('postContent').value).catch(()=>{});alert('تم (محاكاة) النشر/النسخ')}
      else if(opt==='schedule'){const t=document.getElementById('scheduleTime').value;alert('تم جدولة (محاكاة) للنشر في '+t)}
      else alert('تم نسخ النص يمكنك لصقه في المنصات');
    }

    function requestHelp(){const h=document.getElementById('helpRequest').value;if(!h){alert('اختر نوع المساعدة');return}alert('تم إرسال طلب المساعدة')}

    // --- Pages management (global) ---
    let pages = JSON.parse(localStorage.getItem('ecm_pages')||'[]');
    function savePages(){localStorage.setItem('ecm_pages', JSON.stringify(pages));document.getElementById('pagesCount').textContent = pages.length;document.getElementById('totalPagesCount').textContent = pages.length}

    function isValidUrl(str){try{new URL(str);return true}catch(e){return false}}

    function renderPages(page=1){
      const container = document.getElementById('pagesContainer');
      const search = (document.getElementById('searchPages')?.value || document.getElementById('searchTabPages')?.value || '').trim().toLowerCase();
      const pageSize = parseInt(document.getElementById('pageSize').value||25);
      const filtered = pages.filter(p=> (p.url + ' ' + (p.name||'')).toLowerCase().includes(search));
      const total = filtered.length; const totalPages = Math.max(1, Math.ceil(total/pageSize));
      if(page>totalPages) page = totalPages;
      const start=(page-1)*pageSize; const slice = filtered.slice(start, start+pageSize);
      container.innerHTML = '';
      if(slice.length===0){container.innerHTML = '<div class="small-muted p-2">لا توجد نتائج.</div>'; renderPagination(totalPages,page); return}
      slice.forEach((p,idx)=>{
        const el=document.createElement('div');el.className='page-item';
        el.innerHTML = `<div class="page-meta"><div><a href="${p.url}" target="_blank">${p.name?escapeHtml(p.name):p.url}</a></div><div class="small-muted">${p.category?escapeHtml(p.category):''}</div></div>
          <div class="page-actions">
            <button class="btn btn-sm btn-outline-secondary" onclick="editPage(${start+idx})"><i class="bi bi-pencil"></i></button>
            <button class="btn btn-sm btn-danger" onclick="removePage(${start+idx})"><i class="bi bi-trash"></i></button>
          </div>`;
        container.appendChild(el);
      });
      renderPagination(totalPages,page);
    }

    function renderPagination(totalPages,current){
      const ul = document.getElementById('pagesPagination'); ul.innerHTML = '';
      function pageBtn(i, active){
        const li = document.createElement('li'); li.className = 'page-item' + (active? ' active':'');
        li.innerHTML = `<a class="page-link" href="#" onclick="renderPages(${i});return false;">${i}</a>`; ul.appendChild(li);
      }
      const maxShow = 7; let start = Math.max(1, current - Math.floor(maxShow/2)); let end = Math.min(totalPages, start + maxShow -1); if(end - start < maxShow-1) start = Math.max(1, end - maxShow + 1);
      for(let i=start;i<=end;i++) pageBtn(i, i===current);
    }

    function addPage(){ const url = document.getElementById('pageUrl').value.trim(); if(!isValidUrl(url)){alert('رابط غير صحيح');return} pages.push({url, name:'', category:''}); savePages(); renderPages(1); document.getElementById('pageUrl').value=''; }
    function addPageFromTab(){ const u=document.getElementById('manualUrlTab').value.trim(); const n=document.getElementById('manualNameTab').value.trim(); if(!isValidUrl(u)){alert('رابط غير صحيح');return} pages.push({url:u,name:n,category:''}); savePages(); renderPages(1); document.getElementById('manualUrlTab').value=''; document.getElementById('manualNameTab').value=''; }

    function removePage(index){ if(!confirm('هل تريد حذف هذه الصفحة؟')) return; pages.splice(index,1); savePages(); renderPages(1); }
    function editPage(index){ const p=pages[index]; const newName = prompt('اسم الصفحة:', p.name||'') ; if(newName===null) return; pages[index].name=newName; savePages(); renderPages(1); }

    function importPages(){ const input = document.getElementById('pageFile'); importPagesFromInputElement(input); }
    function importPagesFromInput(id){ const input = document.getElementById(id); importPagesFromInputElement(input); }
    function importPagesFromInputElement(input){ const file = input.files && input.files[0]; if(!file){alert('اختر ملف CSV');return} const reader=new FileReader(); reader.onload = (e)=>{ const text=e.target.result; parseCSVText(text); savePages(); renderPages(1); alert('تم الاستيراد (محلي)'); }; reader.readAsText(file,'utf-8'); }

    function parseCSVText(text){ const lines = text.split(/\r?\n/).map(l=>l.trim()).filter(Boolean); let count=0; for(const ln of lines){ // expect: url[,name[,category]]
      const parts = ln.split(/,\s*/);
      const url = parts[0] ? parts[0].trim() : null; if(!url) continue; if(!isValidUrl(url)) continue; const name = parts[1] ? parts[1].trim() : '' ; const cat = parts[2] ? parts[2].trim() : '' ; pages.push({url,name,category:cat}); count++; if(count>=2000) break; }
      savePages(); document.getElementById('pagesCount').textContent = pages.length; document.getElementById('totalPagesCount').textContent = pages.length; }

    function downloadSampleCSV(){ const sample = Array.from({length:10}).map((_,i)=>`https://example.com/page${i+1},صفحة ${i+1},news`).join('\n'); const blob=new Blob([sample],{type:'text/csv'}); const url=URL.createObjectURL(blob); const a=document.createElement('a'); a.href=url; a.download='sample_pages.csv'; document.body.appendChild(a); a.click(); a.remove(); URL.revokeObjectURL(url); }

    function clearAllPages(){ if(!confirm('مسح كل الصفحات من التخزين المحلي؟')) return; pages=[]; savePages(); renderPages(1); }

    function escapeHtml(s){ return s? s.replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c])) : '' }

    // --- Modal helpers (ads/promo/report) ---
    function saveAdSettings(){ alert('تم حفظ إعدادات الإعلان (محاكاة)'); }
    function startPromotion(){ alert('تم بدء الترويج (محاكاة)'); }
    function loadInteractionsModal(){ const d=document.getElementById('interactionDateModal').value||new Date().toISOString().slice(0,10); document.getElementById('interactionsModalList').innerHTML = `<div class=\"small-muted\">تفاعلات تجريبية - ${d}</div>` }
    function loadAIResponsesModal(){ const d=document.getElementById('aiResponseDateModal').value||new Date().toISOString().slice(0,10); document.getElementById('aiResponsesModalList').innerHTML = `<div class=\"small-muted\">ردود ذكاء اصطناعي تجريبية - ${d}</div>` }
    function submitReportModal(){ const id=document.getElementById('reportPageIdModal').value.trim(); if(!id){alert('أدخل معرف الصفحة');return} alert('تم إرسال البلاغ (محاكاة)'); document.getElementById('reportPageIdModal').value=''; document.getElementById('reportDetailsModal').value=''; }
    function saveSocialConnectionsModal(){ const con=[]; if(document.getElementById('connectFb').checked) con.push('فيسبوك'); if(document.getElementById('connectTw').checked) con.push('تويتر'); if(document.getElementById('connectIg').checked) con.push('انستغرام'); if(document.getElementById('connectTt').checked) con.push('تيك توك'); alert('تم حفظ الربط: '+con.join(', ')); }
    function saveGeneralSettingsModal(){ alert('تم حفظ الإعدادات العامة'); }

    // init
    (function(){ savePages(); renderPages(1); document.getElementById('pagesCount').textContent = pages.length; document.getElementById('totalPagesCount').textContent = pages.length; })();
  </script>
</body>
</html>
