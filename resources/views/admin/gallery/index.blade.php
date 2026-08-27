@extends('admin.layouts.app')
@section('title','Gallery | GIMS Admin') @section('page-title','Gallery') @section('breadcrumb','GIMS Admin | Gallery')
@section('content')
<div class="page-head"><div><h2>Gallery</h2><p>Upload and manage hospital gallery images.</p></div><a class="button" href="{{ route('admin.gallery.create') }}">Upload image</a></div>
@if(session('success'))<div class="notice">{{ session('success') }}</div>@endif
<form class="filters" method="get"><input name="search" value="{{ request('search') }}" placeholder="Search by caption"><select name="status"><option value="">All statuses</option><option value="active" @selected(request('status') === 'active')>Active</option><option value="inactive" @selected(request('status') === 'inactive')>Inactive</option></select><button class="button">Filter</button></form>

<div class="panel">
  <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(220px, 1fr)); gap:16px; padding:4px 0;">
    @forelse($images as $img)
      <div style="border:1px solid var(--border); border-radius:10px; overflow:hidden; background:#fff;">
        <div style="height:160px; overflow:hidden; background:#f1f5f9; display:flex; align-items:center; justify-content:center;">
          @if($img->image)
            <img src="{{ asset($img->image) }}" alt="{{ $img->caption }}" style="width:100%; height:100%; object-fit:cover;">
          @else
            <span style="color:var(--muted); font-size:12px;">No image</span>
          @endif
        </div>
        <div style="padding:12px;">
          <div style="font-weight:600; font-size:13px; color:var(--text); margin-bottom:4px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ $img->caption ?: 'No caption' }}</div>
          <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:8px;">
            <span class="pill {{ $img->is_active ? 'success' : 'warning' }}">{{ $img->is_active ? 'Active' : 'Inactive' }}</span>
            <span style="font-size:11px; color:var(--muted);">Order: {{ $img->sort_order }}</span>
          </div>
          <div style="display:flex; gap:6px;">
            <a class="button button-muted" style="flex:1; text-align:center; text-decoration:none; font-size:12px;" href="{{ route('admin.gallery.edit', $img) }}">Edit</a>
            <form style="flex:1;" method="post" action="{{ route('admin.gallery.destroy', $img) }}">@csrf @method('DELETE')<button class="button" style="width:100%; font-size:12px;" onclick="return confirm('Delete this image?')">Delete</button></form>
          </div>
        </div>
      </div>
    @empty
      <div class="empty" style="grid-column:1/-1; text-align:center; padding:40px 0;">No gallery images yet. Click "Upload image" to get started.</div>
    @endforelse
  </div>
</div>
<div style="margin-top:14px;">{{ $images->links() }}</div>
@endsection
