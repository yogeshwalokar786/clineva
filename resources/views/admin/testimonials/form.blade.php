@extends('admin.layout')

@section('title', ($isEdit ? 'Edit Testimonial' : 'Add Testimonial') . ' - Admin Console')
@section('page_title', $isEdit ? 'Edit Testimonial' : 'Add Testimonial')

@section('content')

    <div style="margin-bottom: 20px;">
        <a href="{{ route('admin.testimonials.index') }}" class="btn-live-site" style="padding: 7px 14px;">
            <i class="icon-arrow-left"></i>
            <span>Back to Testimonials</span>
        </a>
    </div>

    <div class="content-card" style="max-width: 820px;">
        <div class="card-head">
            <div class="card-head-title">{{ $isEdit ? 'Update Testimonial' : 'New Testimonial' }}</div>
        </div>

        <form action="{{ $isEdit ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store') }}" method="POST" style="padding: 24px;">
            @csrf
            @if($isEdit)
                @method('PUT')
            @endif

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 18px; margin-bottom: 18px;">
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: var(--dark); margin-bottom: 6px;">Author Name *</label>
                    <input type="text" name="author_name" value="{{ old('author_name', $testimonial->author_name) }}" required placeholder="e.g., Dr. Rajesh Varma" style="width: 100%; padding: 10px 14px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 14px;">
                    @error('author_name') <div style="color: #EF4444; font-size: 12px; margin-top: 4px;">{{ $message }}</div> @enderror
                </div>

                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: var(--dark); margin-bottom: 6px;">Role / Organization</label>
                    <input type="text" name="author_role" value="{{ old('author_role', $testimonial->author_role) }}" placeholder="e.g., VP, Clinical Operations • Global BioPharma" style="width: 100%; padding: 10px 14px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 14px;">
                    @error('author_role') <div style="color: #EF4444; font-size: 12px; margin-top: 4px;">{{ $message }}</div> @enderror
                </div>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 18px; margin-bottom: 18px;">
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: var(--dark); margin-bottom: 6px;">Quote Headline *</label>
                    <input type="text" name="headline" value="{{ old('headline', $testimonial->headline) }}" required placeholder="e.g., Flawless Protocol Execution & High-Speed SDV" style="width: 100%; padding: 10px 14px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 14px;">
                    @error('headline') <div style="color: #EF4444; font-size: 12px; margin-top: 4px;">{{ $message }}</div> @enderror
                </div>

                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: var(--dark); margin-bottom: 6px;">Category Badge</label>
                    <input type="text" name="badge" value="{{ old('badge', $testimonial->badge) }}" placeholder="e.g., Phase II Oncology, CDSCO Audit" style="width: 100%; padding: 10px 14px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 14px;">
                    @error('badge') <div style="color: #EF4444; font-size: 12px; margin-top: 4px;">{{ $message }}</div> @enderror
                </div>
            </div>

            <div style="margin-bottom: 18px;">
                <label style="display: block; font-size: 13px; font-weight: 600; color: var(--dark); margin-bottom: 6px;">Testimonial Quote *</label>
                <textarea name="quote" rows="4" required placeholder="Write the sponsor or investigator feedback..." style="width: 100%; padding: 10px 14px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 14px; line-height: 1.6;">{{ old('quote', $testimonial->quote) }}</textarea>
                @error('quote') <div style="color: #EF4444; font-size: 12px; margin-top: 4px;">{{ $message }}</div> @enderror
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 18px; margin-bottom: 24px; align-items: center;">
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: var(--dark); margin-bottom: 6px;">Star Rating *</label>
                    <select name="rating" style="width: 100%; padding: 10px 14px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 14px; background: #fff;">
                        @for($r = 5; $r >= 1; $r--)
                            <option value="{{ $r }}" {{ (int) old('rating', $testimonial->rating ?? 5) === $r ? 'selected' : '' }}>{{ $r }} Star{{ $r > 1 ? 's' : '' }}</option>
                        @endfor
                    </select>
                </div>

                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: var(--dark); margin-bottom: 6px;">Display Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $testimonial->sort_order ?? 0) }}" min="0" max="9999" style="width: 100%; padding: 10px 14px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 14px;">
                </div>

                <div style="padding-top: 22px;">
                    <label style="display: inline-flex; align-items: center; gap: 8px; cursor: pointer; font-size: 14px; font-weight: 600; color: var(--dark);">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $testimonial->is_active ?? true) ? 'checked' : '' }} style="width: 17px; height: 17px;">
                        <span>Visible on Home Page</span>
                    </label>
                </div>
            </div>

            <div style="display: flex; gap: 10px;">
                <button type="submit" class="btn-live-site" style="background: var(--primary); color: #fff; border-color: var(--primary); padding: 10px 22px; font-size: 14px;">
                    <span>{{ $isEdit ? 'Save Changes' : 'Create Testimonial' }}</span>
                </button>
                <a href="{{ route('admin.testimonials.index') }}" class="btn-live-site" style="padding: 10px 18px; font-size: 14px;">Cancel</a>
            </div>
        </form>
    </div>

@endsection
