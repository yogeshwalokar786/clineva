@extends('admin.layout')

@section('title', 'Newsletter Subscribers - Admin Console')
@section('page_title', 'Newsletter Subscribers')

@section('content')

    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; flex-wrap: wrap; gap: 14px;">
        <div>
            <h2 style="font-size: 20px; font-weight: 700; color: var(--dark); margin-bottom: 4px;">Newsletter Subscribers</h2>
            <p style="font-size: 13.5px; color: var(--text-muted); margin: 0;">Corporate emails collected from the Clineva website footer newsletter form.</p>
        </div>
        <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
            <form action="{{ route('admin.subscribers.index') }}" method="GET" style="display: flex; gap: 8px;">
                <input type="text" name="search" value="{{ $search }}" placeholder="Search by email..." style="padding: 8px 14px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 13.5px; width: 240px;">
                <button type="submit" class="btn-live-site" style="padding: 8px 14px;">
                    Search
                </button>
                @if($search)
                    <a href="{{ route('admin.subscribers.index') }}" class="btn-live-site" style="padding: 8px 12px; color: #EF4444;" title="Reset Filter">✕</a>
                @endif
            </form>
            @if($totalCount > 0)
                <a href="{{ route('admin.subscribers.export') }}" class="btn-live-site" style="background: var(--primary); color: #fff; border-color: var(--primary); padding: 8px 16px;">
                    <i class="icon-upload"></i>
                    <span>Export CSV</span>
                </a>
            @endif
        </div>
    </div>

    <div class="content-card">
        <div class="card-head">
            <div class="card-head-title">Collected Email Addresses</div>
            <span class="card-head-badge">{{ $subscribers->total() }} Subscribers</span>
        </div>

        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Email Address</th>
                        <th>Status</th>
                        <th>IP Address</th>
                        <th>Subscribed On</th>
                        <th style="text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($subscribers as $sub)
                        <tr>
                            <td style="color: var(--text-muted); font-size: 13px;">{{ $subscribers->firstItem() + $loop->index }}</td>
                            <td>
                                <a href="mailto:{{ $sub->email }}" style="font-weight: 600; color: var(--dark); text-decoration: none;">
                                    {{ $sub->email }}
                                </a>
                            </td>
                            <td>
                                <span style="display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 700; background: rgba(16, 185, 129, 0.12); color: #059669;">
                                    {{ ucfirst($sub->status ?? 'active') }}
                                </span>
                            </td>
                            <td style="font-size: 13px; color: var(--text-muted);">{{ $sub->ip_address ?: '—' }}</td>
                            <td style="font-size: 13px; color: var(--text-muted);">
                                {{ $sub->created_at ? $sub->created_at->format('d M Y, h:i A') : '—' }}
                            </td>
                            <td style="text-align: right;">
                                <form action="{{ route('admin.subscribers.destroy', $sub) }}" method="POST" style="display: inline;" onsubmit="return confirm('Remove {{ $sub->email }} from subscribers?');">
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
                                <div style="font-size: 15px; font-weight: 600; color: var(--dark); margin-bottom: 4px;">No Newsletter Subscribers Yet</div>
                                <div style="font-size: 13px;">Emails submitted through the website footer newsletter form will appear here.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($subscribers->hasPages())
            <div style="padding: 16px 20px; border-top: 1px solid var(--border-color);">
                {{ $subscribers->links() }}
            </div>
        @endif
    </div>

@endsection
