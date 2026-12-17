<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscriber;
use Illuminate\Http\Request;

class SubscriberController extends Controller
{
    /**
     * Display a listing of newsletter subscribers.
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $query = Subscriber::latest();

        if ($search !== '') {
            $query->where('email', 'like', "%{$search}%");
        }

        $subscribers = $query->paginate(20)->withQueryString();
        $totalCount = Subscriber::count();

        return view('admin.subscribers.index', compact('subscribers', 'search', 'totalCount'));
    }

    /**
     * Export subscribers to CSV.
     */
    public function exportCsv()
    {
        $subscribers = Subscriber::latest()->get(['id', 'email', 'status', 'ip_address', 'created_at']);

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="clineva-newsletter-subscribers-' . date('Y-m-d') . '.csv"',
        ];

        $callback = function () use ($subscribers) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID', 'Email', 'Status', 'IP Address', 'Subscribed At']);
            foreach ($subscribers as $sub) {
                fputcsv($handle, [
                    $sub->id,
                    $sub->email,
                    $sub->status,
                    $sub->ip_address ?? '',
                    $sub->created_at ? $sub->created_at->format('Y-m-d H:i:s') : '',
                ]);
            }
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Remove a subscriber from the database.
     */
    public function destroy(Subscriber $subscriber)
    {
        $subscriber->delete();
        return back()->with('success', 'Subscriber removed successfully.');
    }
}
