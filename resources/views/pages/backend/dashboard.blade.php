{{-- resources/views/pages/backend/dashboard.blade.php --}}

@extends('layouts.backend')

@section('title', 'Dashboard')

@section('content')

    {{-- QUICK ACCESS --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        {{-- Ringa Security Petition Register --}}
        <a href="{{ route('admin.petitions.ringa.index') }}"
           class="bg-neutral-900 rounded-lg shadow p-6 hover:shadow-lg transition border-l-4 border-amber-500">

            <h2 class="text-xl font-bold text-white mb-2">
                Ringa Security Petition
            </h2>

            {{-- <p class="text-neutral-300">
                Review teacher petitions for Kabondo Kasipul and Rachuonyo East, verify signatures, and export CSV or PDF dossiers.
            </p> --}}

            <div class="mt-4 text-amber-400 font-semibold">
                View petitions submitted on the security situation in Kabondo Kasipul →
            </div>

        </a>

        {{-- KNEC Reimbursements Management --}}
        <a href="{{ route('admin.knec-reimbursements.index') }}"
           class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition border-l-4 border-green">

            <h2 class="text-xl font-bold text-gray-800 mb-2">
                KNEC Reimbursements
            </h2>

            <p class="text-gray-600">
                Manage reimbursement announcement portals, view submitted applications, and track active configurations.
            </p>

            <div class="mt-4 text-green font-semibold">
                Manage Portals →
            </div>

        </a>

        {{-- SHA Chronic Illness Feedback VIEW ONLY --}}
        <a href="{{ route('chronic-illness-infos.index') }}"
           class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition border-l-4 border-green">

            <h2 class="text-xl font-bold text-gray-800 mb-2">
                SHA Chronic Illness Reports
            </h2>

            <p class="text-gray-600">
                View feedback submitted by teachers regarding chronic disease management and medication.
            </p>

            <div class="mt-4 text-green font-semibold">
                View Reports →
            </div>

        </a>

        {{-- SHA Reports VIEW ONLY --}}
        <a href="{{ route('facility_experience.index') }}"
           class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition border-l-4 border-green">

            <h2 class="text-xl font-bold text-gray-800 mb-2">
                SHA Facility Reports
            </h2>

            <p class="text-gray-600">
                View reports submitted by teachers on SHA health facility experiences.
            </p>

            <div class="mt-4 text-green font-semibold">
                View Reports →
            </div>

        </a>

        {{-- TPD Feedback VIEW ONLY --}}
        <a href="{{ route('tpd-feedback.index') }}"
           class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition border-l-4 border-green">

            <h2 class="text-xl font-bold text-gray-800 mb-2">
                TPD Feedback Reports
            </h2>

            <p class="text-gray-600">
                View feedback submitted by teachers on Teacher Professional Development programs.
            </p>

            <div class="mt-4 text-green font-semibold">
                View Reports →
            </div>

        </a>

    </div>
@endsection