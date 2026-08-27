@extends('admin.layouts.app')
@section('title', ($image->exists ? 'Edit' : 'Upload') . ' Gallery Image | GIMS Admin') @section('page-title','Gallery') @section('breadcrumb','GIMS Admin | Gallery')
@section('content')
<div class="page-head"><div><h2>{{ $image->exists ? 'Edit image' : 'Upload image' }}</h2><p>Images are automatically compressed to 300-400 KB on upload.</p></div><a class="button button-muted" href="{{ route('admin.gallery.index') }}">Back</a></div>
@if($errors->any())<div class="notice" style="background:#fff1f2;border-color:#fecdd3;color:#b91c1c">Please correct the highlighted fields.</div>@endif
<form class="panel" method="post" enctype="multipart/form-data" action="{{ $image->exists ? route('admin.gallery.update', $image) : route('admin.gallery.store') }}">@csrf @if($image->exists) @method('PUT') @endif
<div class="detail-grid">
  <div class="detail-item">
    <label>Image {{ $image->exists ? '(leave empty to keep current)' : '' }}</label>
    <input type="file" name="image" accept="image/png,image/jpeg,image/webp" {{ $image->exists ? '' : 'required' }}>
    @if($image->exists && $image->image)
      <div style="margin-top:10px;">
        <img src="{{ asset($image->image) }}" alt="{{ $image->caption }}" style="max-width:240px; max-height:160px; border-radius:8px; border:1px solid var(--border); object-fit:cover;">
        <small style="display:block; margin-top:4px; color:var(--muted);">Current image</small>
      </div>
    @endif
    <small style="color:var(--muted);">Accepted: JPG, PNG, WebP. Max 10 MB. Will be compressed automatically.</small>
  </div>
  <div class="detail-item">
    <label>Caption (optional)</label>
    <input class="form-control" style="width:100%" name="caption" value="{{ old('caption', $image->caption) }}" placeholder="e.g. Hospital Reception Area">
  </div>
  <div class="detail-item">
    <label>Sort order</label>
    <input class="form-control" style="width:100%" type="number" name="sort_order" value="{{ old('sort_order', $image->sort_order ?? 0) }}" min="0" placeholder="0">
    <small style="color:var(--muted);">Lower number = appears first.</small>
  </div>
  <div class="detail-item">
    <label>&nbsp;</label>
    <label style="cursor:pointer;"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $image->exists ? $image->is_active : true))> Show in public gallery</label>
  </div>
</div>
<div style="margin-top:18px"><button class="button">{{ $image->exists ? 'Update image' : 'Upload image' }}</button></div>
</form>
@endsection
