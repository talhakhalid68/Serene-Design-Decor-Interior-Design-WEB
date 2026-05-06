@extends('admin.layouts.main')
@section('title') Dashboard | SEO @endsection

@section('content')
<div class="main-content">
  <div class="container">
    <ul class="nav nav-tabs" id="pageTabs" role="tablist">
      @foreach (['home'=>'Home','about'=>'About','services'=>'Services','project'=>'Project','blog'=>'Blog','contact'=>'Contact Us'] as $key => $label)
      <li class="nav-item" role="presentation">
        <button class="nav-link @if($loop->first) active @endif" id="{{ $key }}-tab" data-bs-toggle="tab" data-bs-target="#{{ $key }}" type="button" role="tab" aria-selected="{{ $loop->first ? 'true' : 'false' }}">{{ $label }}</button>
      </li>
      @endforeach
    </ul>

    <div class="tab-content mt-4" id="pageTabsContent">
      @foreach (['home','about','services','project','blog','contact'] as $page)
      <div class="tab-pane fade @if($loop->first) show active @endif" id="{{ $page }}" role="tabpanel" aria-labelledby="{{ $page }}-tab">
        <div class="card shadow-sm">
          <div class="card-body">
            <form class="seo-form" data-page="{{ $page }}" enctype="multipart/form-data">
              <h5 class="mb-3 text-primary">Basic SEO</h5>
              <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control" placeholder="Enter {{ ucfirst($page) }} page title"
                  value="{{ $seo[$page]->title ?? '' }}">
              </div>
              <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3" placeholder="Enter {{ ucfirst($page) }} description">{{ $seo[$page]->description ?? '' }}</textarea>
              </div>
              <div class="mb-3">
                <label class="form-label">Meta Keywords</label>
                <input type="text" name="meta_keywords" class="form-control" placeholder="Comma-separated keywords" value="{{ $seo[$page]->meta_keywords ?? '' }}">
              </div>
              <div class="mb-3">
                <label class="form-label">Canonical URL</label>
                <input type="text" name="canonical_url" class="form-control" placeholder="https://example.com/page" value="{{ $seo[$page]->canonical_url ?? '' }}">
              </div>
              <div class="mb-3">
                <label class="form-label">Meta Robots</label>
                <input type="text" name="meta_robots" class="form-control" placeholder="index, follow" value="{{ $seo[$page]->meta_robots ?? '' }}">
              </div>

              <hr>
              <h5 class="mb-3 text-primary">Open Graph (Facebook / LinkedIn)</h5>
              <div class="mb-3">
                <label class="form-label">OG Title</label>
                <input type="text" name="og_title" class="form-control" value="{{ $seo[$page]->og_title ?? '' }}">
              </div>
              <div class="mb-3">
                <label class="form-label">OG Description</label>
                <textarea name="og_description" class="form-control" rows="3">{{ $seo[$page]->og_description ?? '' }}</textarea>
              </div>
              <div class="mb-3">
                <label class="form-label">OG Type</label>
                <input type="text" name="og_type" class="form-control" placeholder="website" value="{{ $seo[$page]->og_type ?? '' }}">
              </div>
              <div class="mb-3">
                <label class="form-label">OG Image</label>
                <input type="file" name="og_image" class="form-control">
                @if(!empty($seo[$page]->og_image))
                <img src="{{ asset($seo[$page]->og_image) }}" alt="OG Image" class="mt-2" width="100">
                @endif
              </div>

              <hr>
              <h5 class="mb-3 text-primary">Twitter Card</h5>
              <div class="mb-3">
                <label class="form-label">Twitter Title</label>
                <input type="text" name="twitter_title" class="form-control" value="{{ $seo[$page]->twitter_title ?? '' }}">
              </div>
              <div class="mb-3">
                <label class="form-label">Twitter Description</label>
                <textarea name="twitter_description" class="form-control" rows="3">{{ $seo[$page]->twitter_description ?? '' }}</textarea>
              </div>
              <div class="mb-3">
                <label class="form-label">Twitter Image</label>
                <input type="file" name="twitter_image" class="form-control">
                @if(!empty($seo[$page]->twitter_image))
                <img src="{{ asset($seo[$page]->twitter_image) }}" alt="Twitter Image" class="mt-2" width="100">
                @endif
              </div>

              <hr>
              <h5 class="mb-3 text-primary">Advanced</h5>
              <div class="mb-3">
                <label class="form-label">Structured Data (JSON-LD)</label>
                <textarea name="structured_data" class="form-control" rows="5">{{ $seo[$page]->structured_data ?? '' }}</textarea>
              </div>
              <div class="mb-3">
                <label class="form-label">Extra Meta Tags</label>
                <textarea name="extra_meta" class="form-control" rows="3">{{ $seo[$page]->extra_meta ?? '' }}</textarea>
              </div>

              <button type="submit" class="btn btn-primary" style="background-color:#6f42c1;border-color:#6f42c1;">Save</button>
            </form>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.querySelectorAll('.seo-form').forEach(form => {
  form.addEventListener('submit', async function(e) {
    e.preventDefault();
    const page_name = this.dataset.page;
    const formData = new FormData(this);
    formData.append('page_name', page_name);

    const response = await fetch("{{ route('seo.update') }}", {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': '{{ csrf_token() }}'
      },
      body: formData
    });

    const data = await response.json();
    if (data.success) {
      Swal.fire({
        icon: 'success',
        title: 'Saved!',
        text: data.message,
        timer: 1500,
        showConfirmButton: false
      });
    }
  });
});
</script>
@endsection
