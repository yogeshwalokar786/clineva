@extends('admin.layout')

@section('title', 'Testimonials - Admin Console')
@section('page_title', 'Testimonials')

@section('content')

    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; flex-wrap: wrap; gap: 14px;">
        <div>
            <h2 style="font-size: 20px; font-weight: 700; color: var(--dark); margin-bottom: 4px;">Sponsor &amp; Investigator Endorsements</h2>
            <p style="font-size: 13.5px; color: var(--text-muted); margin: 0;">Manage testimonials displayed in the scrollable carousel on the Clineva home page.</p>
        </div>
        <div>
            <a href="{{ route('admin.testimonials.create') }}" class="btn-live-site" style="background: var(--primary); color: #fff; border-color: var(--primary); padding: 9px 18px;">
                <i class="icon-plus"></i>
                <span>Add Testimonial</span>
            </a>
        </div>
    </div>

    <div class="content-card">
        <div class="card-head">
            <div class="card-head-title">Testimonials List</div>
            <span class="card-head-badge">{{ $stats['active'] }} Active / {{ $stats['total'] }} Total</span>
        </div>

        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Author</th>
                        <th>Headline &amp; Category</th>
                        <th>Rating</th>
                        <th>Status</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($testimonials as $item)
                        <tr>
                            <td style="font-weight: 700; color: var(--text-muted); width: 70px;">#{{ $item->sort_order }}</td>
                            <td>
                                <div style="font-weight: 700; color: var(--dark);">{{ $item->author_name }}</div>
                                @if($item->author_role)
                                    <div style="font-size: 12px; color: var(--text-muted);">{{ $item->author_role }}</div>
                                @endif
                            </td>
                            <td>
                                <div style="font-weight: 600; color: var(--dark); font-size: 13.5px;">{{ $item->headline }}</div>
                                @if($item->badge)
                                    <span style="display: inline-block; margin-top: 3px; font-size: 11px; font-weight: 700; background: rgba(0, 119, 200, 0.1); color: var(--primary); padding: 2px 8px; border-radius: 999px;">{{ $item->badge }}</span>
                                @endif
                            </td>
                            <td style="color: #F59E0B; font-weight: 700; white-space: nowrap;">{{ $item->rating }} / 5 ★</td>
                            <td>
                                <form action="{{ route('admin.testimonials.toggle', $item) }}" method="POST" style="display: inline;">
                                    @csrf
                                    <button type="submit" style="border: none; cursor: pointer; padding: 4px 11px; border-radius: 999px; font-size: 12px; font-weight: 700; {{ $item->is_active ? 'background: rgba(16, 185, 129, 0.12); color: #059669;' : 'background: rgba(100, 116, 139, 0.15); color: #475569;' }}">
                                        {{ $item->is_active ? 'Active' : 'Hidden' }}
                                    </button>
                                </form>
                            </td>
                            <td style="text-align: right; white-space: nowrap;">
                                <a href="{{ route('admin.testimonials.edit', $item) }}" style="display: inline-block; background: rgba(0, 119, 200, 0.1); color: var(--primary); padding: 6px 12px; border-radius: 7px; font-size: 12.5px; font-weight: 600; text-decoration: none; margin-right: 6px;">
                                    Edit
                                </a>
                                <form action="{{ route('admin.testimonials.destroy', $item) }}" method="POST" style="display: inline;" onsubmit="return confirm('Delete testimonial from {{ $item->author_name }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background: rgba(239, 68, 68, 0.1); color: #EF4444; border: none; padding: 6px 12px; border-radius: 7px; font-size: 12.5px; font-weight: 600; cursor: pointer;">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 48px 20px; color: var(--text-muted);">
                                <div style="font-size: 15px; font-weight: 600; color: var(--dark); margin-bottom: 4px;">No Testimonials Added Yet</div>
                                <div style="font-size: 13px; margin-bottom: 14px;">Add sponsor or investigator endorsements here to show the Testimonials carousel on the home page.</div>
                                <a href="{{ route('admin.testimonials.create') }}" class="btn-live-site" style="background: var(--primary); color: #fff; border-color: var(--primary); padding: 8px 16px;">
                                    <i class="icon-plus"></i>
                                    <span>Add First Testimonial</span>
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection
