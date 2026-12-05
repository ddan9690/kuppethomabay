@extends('layouts.backend')

@section('title', 'TPD Feedback Submissions | KUPPET Homabay')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">TPD Feedback Submissions</h1>
            <p class="text-sm text-gray-600">Review feedback submitted by teachers across Homa Bay County sub-counties.</p>
        </div>

        <a href="{{ route('tpd-feedback.pdf') }}"
           class="inline-flex items-center gap-2 bg-green hover:bg-green-dark text-white px-4 py-2 rounded font-semibold transition">
            Download PDF Report
        </a>
    </div>

    <div class="bg-white shadow rounded overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left font-semibold text-gray-700">Date Submitted</th>
                    <th class="px-4 py-3 text-left font-semibold text-gray-700">Name</th>
                    <th class="px-4 py-3 text-left font-semibold text-gray-700">Sub County</th>
                    <th class="px-4 py-3 text-left font-semibold text-gray-700">Feedback</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($feedbacks as $item)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-gray-500 whitespace-nowrap">{{ $item->created_at->setTimezone('Africa/Nairobi')->format('d-m-y') }}</td>
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $item->name }}</td>
                        <td class="px-4 py-3 text-gray-700">{{ $item->subCounty->name ?? 'N/A' }}</td>
                        <td class="px-4 py-3 text-gray-700 whitespace-pre-line">{{ $item->feedback }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-center text-gray-500">
                            No TPD feedback submissions found yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $feedbacks->links() }}
    </div>
</div>
@endsection