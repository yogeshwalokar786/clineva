@extends('admin.layout')

@section('title', ($isEdit ? 'Edit Team Member' : 'Add Team Member') . ' - Admin Console')
@section('page_title', $isEdit ? 'Edit Team Member' : 'Add Team Member')

@section('content')

    <div style="margin-bottom: 20px;">
        <a href="{{ route('admin.team.index') }}" class="btn-live-site" style="padding: 7px 14px;">
            <i class="icon-arrow-left"></i>
            <span>Back to Team Members</span>
        </a>
    </div>

    <div class="content-card" style="max-width: 760px;">
        <div class="card-head">
            <div class="card-head-title">{{ $isEdit ? 'Update Team Member' : 'New Team Member' }}</div>
        </div>

        <form action="{{ $isEdit ? route('admin.team.update', $member) : route('admin.team.store') }}" method="POST" enctype="multipart/form-data" style="padding: 24px;">
            @csrf
            @if($isEdit)
                @method('PUT')
            @endif

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 18px; margin-bottom: 18px;">
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: var(--dark); margin-bottom: 6px;">Full Name *</label>
                    <input type="text" name="name" value="{{ old('name', $member->name) }}" required placeholder="e.g., Dr. Ananya Kulkarni" style="width: 100%; padding: 10px 14px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 14px;">
                    @error('name') <div style="color: #EF4444; font-size: 12px; margin-top: 4px;">{{ $message }}</div> @enderror
                </div>

                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: var(--dark); margin-bottom: 6px;">Designation / Role *</label>
                    <input type="text" name="designation" value="{{ old('designation', $member->designation) }}" required placeholder="e.g., Head of Clinical Operations" style="width: 100%; padding: 10px 14px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 14px;">
                    @error('designation') <div style="color: #EF4444; font-size: 12px; margin-top: 4px;">{{ $message }}</div> @enderror
                </div>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 18px; margin-bottom: 18px;">
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: var(--dark); margin-bottom: 6px;">Upload Profile Photo</label>
                    <input type="file" name="image_file" accept="image/*" style="width: 100%; padding: 8px 12px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 13.5px; background: #fff;">
                    <div style="font-size: 12px; color: var(--text-muted); margin-top: 4px;">Recommended: square portrait JPG/PNG/WebP (max 5MB).</div>
                    @error('image_file') <div style="color: #EF4444; font-size: 12px; margin-top: 4px;">{{ $message }}</div> @enderror
                </div>

                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: var(--dark); margin-bottom: 6px;">Or Image Path / URL</label>
                    <input type="text" name="image" value="{{ old('image', $member->image) }}" placeholder="e.g., image/team-item/team-item-1.jpg" style="width: 100%; padding: 10px 14px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 14px;">
                    @error('image') <div style="color: #EF4444; font-size: 12px; margin-top: 4px;">{{ $message }}</div> @enderror
                </div>
            </div>

            @if($isEdit && $member->image)
                <div style="margin-bottom: 18px; display: flex; align-items: center; gap: 12px;">
                    <img src="{{ $member->image_url }}" alt="{{ $member->name }}" style="width: 64px; height: 64px; border-radius: 50%; object-fit: cover; border: 1px solid var(--border-color);">
                    <span style="font-size: 12.5px; color: var(--text-muted);">Current photo: <code>{{ $member->image }}</code></span>
                </div>
            @endif

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 18px; margin-bottom: 24px; align-items: center;">
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: var(--dark); margin-bottom: 6px;">Display Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $member->sort_order ?? 0) }}" min="0" max="9999" style="width: 100%; padding: 10px 14px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 14px;">
                </div>

                <div style="padding-top: 22px;">
                    <label style="display: inline-flex; align-items: center; gap: 8px; cursor: pointer; font-size: 14px; font-weight: 600; color: var(--dark);">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $member->is_active ?? true) ? 'checked' : '' }} style="width: 17px; height: 17px;">
                        <span>Visible on Home Page</span>
                    </label>
                </div>
            </div>

            <div style="display: flex; gap: 10px;">
                <button type="submit" class="btn-live-site" style="background: var(--primary); color: #fff; border-color: var(--primary); padding: 10px 22px; font-size: 14px;">
                    <span>{{ $isEdit ? 'Save Changes' : 'Create Team Member' }}</span>
                </button>
                <a href="{{ route('admin.team.index') }}" class="btn-live-site" style="padding: 10px 18px; font-size: 14px;">Cancel</a>
            </div>
        </form>
    </div>

@endsection
