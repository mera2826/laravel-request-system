<x-app-layout>
    <div class="min-h-screen bg-slate-50">
        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

            @php
                $isAdmin = auth()->user()->isAdministrator();
            @endphp

            <!-- Welcome Section -->
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-blue-700 to-indigo-700 px-8 py-10 shadow-lg">
                <div class="relative z-10 flex flex-col justify-between gap-6 md:flex-row md:items-center">
                    <div>
                        <p class="mb-2 text-sm font-medium tracking-wide text-blue-100">
                            REQUEST MANAGEMENT PORTAL
                        </p>

                        <h1 class="text-3xl font-bold text-white sm:text-4xl">
                            Welcome back, {{ auth()->user()->name }}!
                        </h1>

                        <p class="mt-3 max-w-xl text-sm leading-6 text-blue-100 sm:text-base">
                            @if ($isAdmin)
                                Manage submitted service requests, review their details,
                                and process request approvals in one convenient place.
                            @else
                                Create new service requests, review your submissions,
                                and keep track of their current status.
                            @endif
                        </p>
                    </div>

                    <a href="{{ route('requests.index') }}"
                       class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-semibold text-blue-700 shadow transition hover:bg-blue-50">
                        @if ($isAdmin)
                            Manage Requests
                        @else
                            View My Requests
                        @endif
                    </a>
                </div>

                <div class="absolute -right-16 -top-20 h-64 w-64 rounded-full bg-white opacity-5"></div>
                <div class="absolute -bottom-28 right-40 h-64 w-64 rounded-full bg-white opacity-5"></div>
            </div>

            <!-- Section Heading -->
            <div class="mt-10">
                <h2 class="text-xl font-bold text-slate-800">
                    {{ $isAdmin ? 'Request Management Workspace' : 'Your Request Workspace' }}
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    @if ($isAdmin)
                        Review and manage service requests submitted by users.
                    @else
                        Everything you need to submit and track your service requests.
                    @endif
                </p>
            </div>

            <!-- Main Action Cards -->
            <div class="mt-6 grid grid-cols-1 gap-6 md:grid-cols-2">

                <!-- View Requests: Available to both roles -->
                <a href="{{ route('requests.index') }}"
                   class="group rounded-2xl border border-slate-200 bg-white p-7 shadow-sm transition duration-200 hover:-translate-y-1 hover:border-blue-300 hover:shadow-lg">

                    <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-blue-50 text-blue-600 transition group-hover:bg-blue-600 group-hover:text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7"
                             fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="1.8"
                                  d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9h6m-6 4h6"/>
                        </svg>
                    </div>

                    <h3 class="mt-6 text-xl font-bold text-slate-800">
                        {{ $isAdmin ? 'Manage Service Requests' : 'My Service Requests' }}
                    </h3>

                    <p class="mt-2 text-sm leading-6 text-slate-500">
                        @if ($isAdmin)
                            View all submitted requests, inspect request details,
                            and manage their approval or rejection status.
                        @else
                            View your submitted requests, review their details,
                            and check their current status.
                        @endif
                    </p>

                    <div class="mt-6 flex items-center gap-2 text-sm font-semibold text-blue-600">
                        {{ $isAdmin ? 'Open Request Management' : 'View My Submissions' }}
                        <span class="transition group-hover:translate-x-1">&rarr;</span>
                    </div>
                </a>

                @if (! $isAdmin)
                    <!-- Create Request: Regular users only -->
                    <a href="{{ route('requests.create') }}"
                       class="group rounded-2xl border border-slate-200 bg-white p-7 shadow-sm transition duration-200 hover:-translate-y-1 hover:border-emerald-300 hover:shadow-lg">

                        <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 transition group-hover:bg-emerald-600 group-hover:text-white">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7"
                                 fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="1.8" d="M12 4v16m8-8H4"/>
                            </svg>
                        </div>

                        <h3 class="mt-6 text-xl font-bold text-slate-800">
                            Create New Request
                        </h3>

                        <p class="mt-2 text-sm leading-6 text-slate-500">
                            Submit a new service request by providing the
                            necessary information and details.
                        </p>

                        <div class="mt-6 flex items-center gap-2 text-sm font-semibold text-emerald-600">
                            Submit a Request
                            <span class="transition group-hover:translate-x-1">&rarr;</span>
                        </div>
                    </a>
                @endif

            </div>

            <!-- Information Section -->
            <div class="mt-8 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                <div class="flex items-start gap-4">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6"
                             fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="1.8"
                                  d="M13 16h-1v-4h-1m1-4h.01M12 18a6 6 0 100-12 6 6 0 000 12z"/>
                        </svg>
                    </div>

                    <div>
                        <h3 class="font-semibold text-slate-800">
                            {{ $isAdmin ? 'Administrator Reminder' : 'Need to submit a request?' }}
                        </h3>

                        <p class="mt-1 text-sm leading-6 text-slate-500">
                            @if ($isAdmin)
                                Review submitted request information carefully before
                                approving or rejecting a request. Keep request records
                                accurate and updated.
                            @else
                                Provide accurate information and a clear purpose
                                when submitting your request. You can return to
                                your request list anytime to review your submissions.
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="mt-10 border-t border-slate-200 py-5 text-center">
                <p class="text-xs text-slate-400">
                    Service Request Management System
                </p>
            </div>

        </div>
    </div>
</x-app-layout>
