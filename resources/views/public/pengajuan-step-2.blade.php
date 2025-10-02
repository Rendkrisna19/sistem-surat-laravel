<x-public-layout :title="'Document Upload - Step 2'">
  @push('head')
    <style>
      /* === Stroke look untuk input/textarea/select === */
      .stroke-input{
        border-radius: 0.75rem;
        border: 1.5px solid #e5e7eb; /* gray-300 */
        background:
          linear-gradient(#fff,#fff) padding-box,
          linear-gradient(135deg,#e5e7eb,#f3f4f6) border-box;
        box-shadow:
          inset 0 1px 0 rgba(255,255,255,.9),
          0 1px 2px rgba(0,0,0,.04);
        transition: box-shadow .2s, border-color .2s;
      }
      .stroke-input:hover{ border-color:#d1d5db; }
      .stroke-input:focus{
        outline:none;
        border-color:#4f46e5; /* brand-600 */
        box-shadow:
          0 0 0 4px rgba(79,70,229,.12),
          inset 0 1px 0 rgba(255,255,255,.9),
          0 2px 6px rgba(79,70,229,.15);
      }
      .select-pad{ padding-right: 2.25rem; }

      /* === Radio pill === */
      .radio-pill{
        display:inline-flex;align-items:center;gap:.5rem;
        border:1.5px solid #e5e7eb;border-radius:9999px;
        padding:.5rem .8rem;background:#fff;cursor:pointer;
        transition: border-color .2s, box-shadow .2s, background .2s;
      }
      .radio-pill:hover{ border-color:#d1d5db; }
      input[type="radio"]:checked + .radio-pill{
        border-color:#4f46e5;
        box-shadow:0 0 0 4px rgba(79,70,229,.12);
      }

      /* === Dropzone === */
      .dropzone{
        position:relative;border:2px dashed #d1d5db;border-radius:1rem;
        background:linear-gradient(#fafafa,#fff); transition:border-color .2s, background .2s;
      }
      .dropzone.dragover{ border-color:#4f46e5; background:#f5f7ff; }
      .file-list li{ display:flex; align-items:center; justify-content:space-between; gap:.5rem; }
      .file-chip{
        display:inline-flex;align-items:center;gap:.5rem;
        padding:.25rem .6rem;border-radius:.75rem;
        background:#eef2ff;color:#3730a3;font-size:.75rem;
      }
      .hint-chip{
        display:inline-flex;align-items:center;gap:.4rem;
        padding:.3rem .6rem;border-radius:.5rem;border:1px solid #e5e7eb;background:#fff;
        font-size:.75rem;color:#4b5563;
      }
      .step-dot{
        width:.5rem;height:.5rem;border-radius:9999px;background:#a5b4fc;
      }
      .step-dot.active{ background:#4338ca; }
    </style>
  @endpush>

  <section class="max-w-3xl mx-auto">
    {{-- Header progress ringan --}}
    <div class="mb-4 flex items-center gap-3 text-sm text-gray-600">
      <span class="step-dot"></span><span>Step 1</span>
      <span class="opacity-40">—</span>
      <span class="step-dot active"></span><span class="font-medium text-gray-800">Step 2</span>
      <span class="opacity-40">—</span>
      <span class="step-dot"></span><span>Done</span>
    </div>

    <div class="rounded-2xl border bg-white shadow-sm overflow-hidden">
      <div class="p-6 border-b bg-gradient-to-r from-gray-50 to-white text-center">
          <img src="{{ asset('images/logo.png') }}" alt="Logo" class="mx-auto h-14 w-auto mb-3">
        <h2 class="text-2xl font-bold">Upload Document</h2>
        <p class="text-sm text-gray-600 mt-1">Lengkapi metadata & unggah berkas pendukung</p>
        <div class="mt-3 flex flex-wrap items-center justify-center gap-2">
          <span class="hint-chip">PDF/DOC/DOCX/JPG/PNG/ZIP</span>
          <span class="hint-chip">Max 10MB/file</span>
          <span class="hint-chip">Max 5 files</span>
        </div>
      </div>

      <form method="POST" action="{{ route('public.surat.submit') }}" enctype="multipart/form-data" class="p-6 space-y-7" id="uploadForm">
        @csrf

        @if ($errors->any())
          <div class="rounded-xl border border-red-200 bg-red-50 text-red-800 px-4 py-3 text-sm">
            <ul class="list-disc pl-5 space-y-1">
              @foreach ($errors->all() as $err) <li>{{ $err }}</li> @endforeach
            </ul>
          </div>
        @endif

        {{-- Data Surat (opsional) --}}
        <div class="grid md:grid-cols-2 gap-4">
          <div class="md:col-span-2">
            <label class="block text-sm font-medium">Perihal/Judul</label>
            <input type="text" name="perihal" value="{{ old('perihal') }}"
                   placeholder="Contoh: Permohonan Sponsorship Kegiatan X"
                   class="stroke-input mt-1 w-full rounded-xl px-3 py-2">
          </div>
          <div>
            <label class="block text-sm font-medium">Tanggal Surat</label>
            <input type="date" name="tanggal_surat" value="{{ old('tanggal_surat') }}"
                   class="stroke-input mt-1 w-full rounded-xl px-3 py-2">
          </div>
        </div>

        <div>
          <label class="block text-sm font-medium">Ringkasan/Isi</label>
          <textarea name="isi" rows="4"
                    class="stroke-input mt-1 w-full rounded-xl px-3 py-2"
                    placeholder="Tuliskan ringkasan atau inti surat di sini...">{{ old('isi') }}</textarea>
        </div>

        <div>
          <label class="block text-sm font-medium mb-2">Type Document</label>
          <div class="flex flex-wrap gap-2">
            @foreach (['LPJ','Nota Dinas','Proposal'] as $opt)
              <label class="cursor-pointer">
                <input type="radio" name="tipe_dokumen" value="{{ $opt }}" class="peer sr-only" required
                       {{ old('tipe_dokumen')===$opt ? 'checked' : '' }}>
                <span class="radio-pill peer-checked:border-brand-600">{{ $opt }}</span>
              </label>
            @endforeach
          </div>
        </div>

        {{-- Dropzone + preview --}}
        <div>
          <label class="block text-sm font-medium mb-2">File Upload <span class="text-red-500">*</span></label>

          <div id="dz" class="dropzone p-6 text-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto h-9 w-9 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 15a4 4 0 004 4h10a4 4 0 004-4M7 10l5-5m0 0l5 5m-5-5v12"/>
            </svg>
            <p class="mt-2 text-sm text-gray-600">Drag & drop file ke sini</p>

            <label class="mt-3 inline-block cursor-pointer rounded-xl bg-white border px-4 py-2 hover:bg-gray-50">
              Browse Files
              <input id="fileInput" type="file" name="lampiran[]" multiple
                     accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.zip" class="hidden" required>
            </label>

            <p class="mt-2 text-xs text-gray-500">PDF/DOC/DOCX/JPG/PNG/ZIP · Maks 10MB per file · Maks 5 file</p>
          </div>

          {{-- Preview daftar file --}}
          <ul id="fileList" class="file-list mt-3 space-y-2 text-sm"></ul>
        </div>

        <div class="flex items-center justify-between">
          <a href="{{ route('public.surat.step1') }}" class="rounded-lg border px-5 py-2.5 hover:bg-gray-50">Back</a>
          <button class="rounded-xl bg-green-600 hover:bg-green-700 text-white px-6 py-2.5 shadow-sm">Submit</button>
        </div>
      </form>
    </div>
  </section>

  {{-- JS ringan untuk drag&drop + preview nama file (front-end only) --}}
  <script>
    (function(){
      const dz = document.getElementById('dz');
      const input = document.getElementById('fileInput');
      const list = document.getElementById('fileList');
      const MAX_FILES = 5;
      const MAX_SIZE = 10 * 1024 * 1024; // 10MB

      function render(files){
        list.innerHTML = '';
        [...files].forEach((f,i)=>{
          const li = document.createElement('li');
          li.className = 'rounded-lg border px-3 py-2 hover:bg-gray-50';
          li.innerHTML = `
            <span class="truncate">${f.name}</span>
            <span class="file-chip">${(f.size/1024/1024).toFixed(2)} MB</span>
          `;
          list.appendChild(li);
        });
      }

      function validate(files){
        if(files.length > MAX_FILES){
          alert('Maksimal 5 file.');
          return false;
        }
        for(const f of files){
          if(f.size > MAX_SIZE){
            alert('Ukuran file melebihi 10MB: ' + f.name);
            return false;
          }
        }
        return true;
      }

      dz.addEventListener('dragover', e => {
        e.preventDefault(); dz.classList.add('dragover');
      });
      dz.addEventListener('dragleave', () => dz.classList.remove('dragover'));
      dz.addEventListener('drop', e => {
        e.preventDefault(); dz.classList.remove('dragover');
        const files = e.dataTransfer.files;
        if(!validate(files)) return;
        input.files = files; render(files);
      });
      input.addEventListener('change', e => {
        const files = e.target.files;
        if(!validate(files)) { input.value=''; list.innerHTML=''; return; }
        render(files);
      });
    })();
  </script>
</x-public-layout>
