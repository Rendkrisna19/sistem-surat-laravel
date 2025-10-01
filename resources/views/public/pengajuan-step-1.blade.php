<x-public-layout :title="'Document Submission Form - Step 1'">
  @push('head')
    <style>
      /* Stroke / bordered, glossy-lite */
      .stroke-input{
        border-radius: 0.75rem;              /* rounded-xl feel */
        border: 1.5px solid #e5e7eb;         /* gray-200/300 */
        background:
          linear-gradient(#fff,#fff) padding-box,
          linear-gradient(135deg,#e5e7eb,#f3f4f6) border-box;
        box-shadow:
          inset 0 1px 0 rgba(255,255,255,.9),
          0 1px 2px rgba(0,0,0,.04);
        transition: box-shadow .2s, border-color .2s, transform .02s;
      }
      .stroke-input:focus{
        outline: none;
        border-color: #4f46e5;               /* brand-600 */
        box-shadow:
          0 0 0 4px rgba(79,70,229,.12),     /* soft ring */
          inset 0 1px 0 rgba(255,255,255,.9),
          0 2px 6px rgba(79,70,229,.15);
      }
      /* Hover subtle */
      .stroke-input:hover{ border-color:#d1d5db; }
      /* For <select> to keep height consistent */
      .stroke-input.select{ padding-right:2.25rem; }
    </style>
  @endpush

  <section class="max-w-2xl mx-auto">
    <div class="rounded-2xl border bg-white shadow-sm overflow-hidden">
      <div class="p-6 border-b bg-gradient-to-r from-gray-50 to-white">
        <h1 class="text-2xl md:text-3xl font-bold text-center">Document Submission Form</h1>
        <p class="text-center text-gray-600 mt-1">Submission for proposals and accountability reports</p>
      </div>

      <form method="POST" action="{{ route('public.surat.step1.store') }}" class="p-6 space-y-6">
        @csrf

        @if ($errors->any())
          <div class="rounded-lg border border-red-200 bg-red-50 text-red-800 px-4 py-3 text-sm">
            <ul class="list-disc pl-5 space-y-1">
              @foreach ($errors->all() as $err) <li>{{ $err }}</li> @endforeach
            </ul>
          </div>
        @endif

        <div>
          <label class="block text-sm font-medium">Name <span class="text-red-500">*</span></label>
          <div class="mt-2 grid grid-cols-1 sm:grid-cols-3 gap-3">
            <input name="first_name"  value="{{ old('first_name') }}"  placeholder="First Name"  required
                   class="stroke-input rounded-xl px-3 py-2 focus:ring-0">
            <input name="middle_name" value="{{ old('middle_name') }}" placeholder="Middle Name"
                   class="stroke-input rounded-xl px-3 py-2 focus:ring-0">
            <input name="last_name"   value="{{ old('last_name') }}"   placeholder="Last Name"   required
                   class="stroke-input rounded-xl px-3 py-2 focus:ring-0">
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium">Gender <span class="text-red-500">*</span></label>
            <select name="gender" required
                    class="stroke-input select mt-2 w-full rounded-xl px-3 py-2 focus:ring-0">
              <option value="" disabled {{ old('gender') ? '' : 'selected' }}>Select...</option>
              <option {{ old('gender')==='Male'?'selected':'' }}>Male</option>
              <option {{ old('gender')==='Female'?'selected':'' }}>Female</option>
            </select>
          </div>

          <div>
            <label class="block text-sm font-medium">E-mail <span class="text-red-500">*</span></label>
            <input type="email" name="email" value="{{ old('email') }}" required
                   placeholder="ex: myname@example.com"
                   class="stroke-input mt-2 w-full rounded-xl px-3 py-2 focus:ring-0">
            <p class="text-xs text-gray-500 mt-1">Make sure the Gmail address is correct</p>
          </div>
        </div>

        <div class="flex justify-end">
          <button class="rounded-xl bg-brand-600 hover:bg-brand-700 text-white px-6 py-2.5 shadow-sm">
            Next
          </button>
        </div>
      </form>
    </div>
  </section>
</x-public-layout>
