@extends('admin.layout')

@section('title', 'Team Members - Admin Console')
@section('page_title', 'Team Members')

@section('content')

    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; flex-wrap: wrap; gap: 14px;">
        <div>
            <h2 style="font-size: 20px; font-weight: 700; color: var(--dark); margin-bottom: 4px;">Meet Our Experts (Homepage Team)</h2>
            <p style="font-size: 13.5px; color: var(--text-muted); margin: 0;">Manage the clinical research experts displayed on the Clineva home page.</p>
        </div>
        <div>
            <a href="{{ route('admin.team.create') }}" class="btn-live-site" style="background: var(--primary); color: #fff; border-color: var(--primary); padding: 9px 18px;">
                <i class="icon-plus"></i>
                <span>Add Team Member</span>
            </a>
        </div>
    </div>

    <div class="content-card">
        <div class="card-head">
            <div class="card-head-title">Team Directory</div>
            <span class="card-head-badge">{{ $stats['active'] }} Active / {{ $stats['total'] }} Total</span>
        </div>

        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Expert</th>
                        <th>Designation / Role</th>
                        <th>Status</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($members as $member)
                        <tr>
                            <td style="font-weight: 700; color: var(--text-muted); width: 70px;">#{{ $member->sort_order }}</td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <img src="{{ $member->image_url }}" alt="{{ $member->name }}" style="width: 44px; height: 44px; border-radius: 50%; object-fit: cover; border: 1px solid var(--border-color); flex-shrink: 0;">
                                    <span style="font-weight: 700; color: var(--dark);">{{ $member->name }}</span>
                                </div>
                            </td>
                            <td style="color: var(--text-muted); font-size: 13.5px;">{{ $member->designation }}</td>
                            <td>
                                <form action="{{ route('admin.team.toggle', $member) }}" method="POST" style="display: inline;">
                                    @csrf
                                    <button type="submit" style="border: none; cursor: pointer; padding: 4px 11px; border-radius: 999px; font-size: 12px; font-weight: 700; {{ $member->is_active ? 'background: rgba(16, 185, 129, 0.12); color: #059669;' : 'background: rgba(100, 116, 139, 0.15); color: #475569;' }}">
                                        {{ $member->is_active ? 'Active' : 'Hidden' }}
                                    </button>
                                </form>
                            </td>
                            <td style="text-align: right; white-space: nowrap;">
                                <a href="{{ route('admin.team.edit', $member) }}" style="display: inline-block; background: rgba(0, 119, 200, 0.1); color: var(--primary); padding: 6px 12px; border-radius: 7px; font-size: 12.5px; font-weight: 600; text-decoration: none; margin-right: 6px;">
                                    Edit
                                </a>
                                <form action="{{ route('admin.team.destroy', $member) }}" method="POST" style="display: inline;" onsubmit="return confirm('Delete {{ $member->name }}?');">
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
                            <td colspan="5" style="text-align: center; padding: 48px 20px; color: var(--text-muted);">
                                <div style="font-size: 15px; font-weight: 600; color: var(--dark); margin-bottom: 4px;">No Team Members Added Yet</div>
                                <div style="font-size: 13px; margin-bottom: 14px;">Add your clinical research experts here to display them in the "Meet Our Experts" section on the home page.</div>
                                <a href="{{ route('admin.team.create') }}" class="btn-live-site" style="background: var(--primary); color: #fff; border-color: var(--primary); padding: 8px 16px;">
                                    <i class="icon-plus"></i>
                                    <span>Add First Expert</span>
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection
