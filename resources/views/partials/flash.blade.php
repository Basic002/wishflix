@if (session('success'))
  <div class="max-w-3xl mx-auto px-4" style="padding-top: 5.5rem; position: relative; z-index: 40;">
    <div role="alert" class="alert alert-success shadow-2xl border border-emerald-500/40 bg-emerald-950/95 text-white flex items-center gap-3">
      <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6 text-emerald-400" fill="none" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
      </svg>
      <span class="font-bold text-sm">{{ session('success') }}</span>
    </div>
  </div>
@endif

@if (session('error'))
  <div class="max-w-3xl mx-auto px-4" style="padding-top: 5.5rem; position: relative; z-index: 40;">
    <div role="alert" class="alert alert-error shadow-2xl border border-red-500/40 bg-red-950/95 text-white flex items-center gap-3">
      <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6 text-red-400" fill="none" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
      </svg>
      <span class="font-bold text-sm">{{ session('error') }}</span>
    </div>
  </div>
@endif

@if (session('info'))
  <div class="max-w-3xl mx-auto px-4" style="padding-top: 5.5rem; position: relative; z-index: 40;">
    <div role="alert" class="alert alert-info shadow-2xl border border-sky-500/40 bg-sky-950/95 text-white flex items-center gap-3">
      <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6 text-sky-400" fill="none" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
      </svg>
      <span class="font-bold text-sm">{{ session('info') }}</span>
    </div>
  </div>
@endif
