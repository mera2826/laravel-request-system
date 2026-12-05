<?php

namespace App\Http\Controllers;

use App\Models\ServiceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ServiceRequestController extends Controller
{
    /**
     * Display the requests available to the authenticated user.
     */
    public function index(Request $request)
    {
        Gate::authorize('viewAny', ServiceRequest::class);

        $user = $request->user();

        $query = ServiceRequest::query();

        if (! $user->isAdministrator()) {
            $query->where('user_id', $user->id);
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();

            $query->where(function ($q) use ($search) {
                $q->where('item_name', 'like', "%{$search}%")
                    ->orWhere('purpose', 'like', "%{$search}%");
            });
        }

        $requests = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('requests.index', compact('requests'));
    }

    /**
     * Display a specific service request.
     */
    public function show(Request $request, ServiceRequest $serviceRequest)
    {
        Gate::authorize('view', $serviceRequest);

        return view('requests.show', compact('serviceRequest'));
    }

    /**
     * Display the request creation form.
     */
    public function create()
    {
        Gate::authorize('create', ServiceRequest::class);

        return view('requests.create');
    }

    /**
     * Store a new service request.
     */
    public function store(Request $request)
    {
        // Preserve administrator-only restrictions.
        Gate::authorize('create', ServiceRequest::class);

        // Validate the submitted request.
        $validated = $request->validate([
            'item_name' => ['required', 'string', 'max:150'],
            'quantity' => ['required', 'integer', 'min:1'],
            'purpose' => ['required', 'string', 'max:2000'],
        ]);

        $user = $request->user();

        // Generate a unique identifier for this operation.
        $requestId = (string) Str::uuid();

        // Create the request first.
        $record = ServiceRequest::create([
            'user_id' => $user->id,
            'requester_name' => $user->name,
            'requester_email' => $user->email,
            'item_name' => $validated['item_name'],
            'quantity' => $validated['quantity'],
            'purpose' => $validated['purpose'],
            'status' => 'pending',
        ]);

        // Log only after the database operation succeeds.
        // Do not include personal or sensitive information.
        Log::info('request.created', [
            'timestamp' => now()->toIso8601String(),
            'request_id' => $requestId,
            'record_id' => $record->id,
            'outcome' => 'success',
        ]);

        return redirect()
            ->route('requests.index')
            ->with('success', 'Request submitted successfully.');
    }

    /**
     * Update the status of a service request.
     */
    public function updateStatus(Request $request, ServiceRequest $serviceRequest)
    {
        // Only administrators may update request statuses.
        Gate::authorize('updateStatus', $serviceRequest);

        // Validate the requested status.
        $validated = $request->validate([
            'status' => ['required', 'in:pending,approved,rejected'],
        ]);

        // Generate a unique identifier for this operation.
        $requestId = (string) Str::uuid();

        // Update the record first.
        $serviceRequest->update([
            'status' => $validated['status'],
        ]);

        // Log only after the database operation succeeds.
        Log::info('request.status_updated', [
            'timestamp' => now()->toIso8601String(),
            'request_id' => $requestId,
            'record_id' => $serviceRequest->id,
            'outcome' => 'success',
        ]);

        return redirect()
            ->route('requests.show', $serviceRequest)
            ->with('success', 'Request status updated successfully.');
    }
}
