@extends('layouts.backend')

@section('title', 'Ringa Security Petition Register | KUPPET Homa Bay')

@section('content')
<section class="bg-neutral-950 text-neutral-100 py-8 min-h-screen">
    <div class="container mx-auto px-4 max-w-6xl">

        {{-- Header --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 border-b border-neutral-800 pb-5 mb-6">
            <div>
                <h1 class="text-xl md:text-2xl font-bold text-white">
                    Kabondo Kasipul &amp; Rachuonyo East Security Petition
                </h1>
                <p class="text-xs md:text-sm text-neutral-400 mt-1">
                    Petitions submitted by teachers of Homa Bay on the security situation in Kabondo Kasipul.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.petitions.ringa.csv') }}"
                   class="bg-neutral-900 hover:bg-neutral-800 text-neutral-100 border border-neutral-700 text-xs uppercase tracking-wider px-3.5 py-2 rounded-sm transition">
                    Export CSV
                </a>
                <a href="{{ route('admin.petitions.ringa.pdf', request()->only(['sub_county_id', 'school_level'])) }}"
                   class="bg-white hover:bg-neutral-200 text-neutral-950 font-bold text-xs uppercase tracking-wider px-3.5 py-2 rounded-sm transition">
                    Download PDF Dossier
                </a>
            </div>
        </div>

        {{-- Flash Feedback --}}
        @if (session('success'))
            <div class="mb-6 border border-emerald-800/80 bg-emerald-950/50 text-emerald-200 px-4 py-3 rounded-sm text-sm">
                {{ session('success') }}
            </div>
        @endif

        {{-- Summary Metrics (single row on mobile) --}}
        <div class="grid grid-cols-3 gap-2 sm:gap-4 mb-6">
            <div class="bg-neutral-900 border border-neutral-800 p-2.5 sm:p-4 rounded-sm min-w-0">
                <div class="text-[10px] sm:text-xs uppercase tracking-wider text-neutral-400 truncate">Total Petitions</div>
                <div class="text-lg sm:text-2xl font-bold text-white mt-1">{{ number_format($stats['total'] ?? 0) }}</div>
            </div>
            <div class="bg-neutral-900 border border-neutral-800 p-2.5 sm:p-4 rounded-sm min-w-0">
                <div class="text-[10px] sm:text-xs uppercase tracking-wider text-neutral-400 truncate">Junior School</div>
                <div class="text-lg sm:text-2xl font-bold text-amber-400 mt-1">{{ number_format($stats['junior_school'] ?? 0) }}</div>
            </div>
            <div class="bg-neutral-900 border border-neutral-800 p-2.5 sm:p-4 rounded-sm min-w-0">
                <div class="text-[10px] sm:text-xs uppercase tracking-wider text-neutral-400 truncate">Senior School</div>
                <div class="text-lg sm:text-2xl font-bold text-neutral-100 mt-1">{{ number_format($stats['senior_school'] ?? 0) }}</div>
            </div>
        </div>

        {{-- Filters --}}
        <form method="GET" action="{{ route('admin.petitions.ringa.index') }}"
              class="bg-neutral-900 border border-neutral-800 p-4 rounded-sm mb-6 grid grid-cols-1 md:grid-cols-4 gap-3">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Search name or TSC number..."
                   class="bg-neutral-950 border border-neutral-700 text-white text-sm px-3 py-2 rounded-sm focus:outline-none focus:border-amber-500">

            <select name="sub_county_id"
                    class="bg-neutral-950 border border-neutral-700 text-white text-sm px-3 py-2 rounded-sm focus:outline-none focus:border-amber-500">
                <option value="">All Sub-Counties</option>
                @foreach ($subCounties as $subCounty)
                    <option value="{{ $subCounty->id }}" @selected((string) request('sub_county_id') === (string) $subCounty->id)>
                        {{ $subCounty->name }}
                    </option>
                @endforeach
            </select>

            <select name="school_level"
                    class="bg-neutral-950 border border-neutral-700 text-white text-sm px-3 py-2 rounded-sm focus:outline-none focus:border-amber-500">
                <option value="">All School Levels</option>
                <option value="junior_school" @selected(request('school_level') === 'junior_school')>Junior School</option>
                <option value="senior_school" @selected(request('school_level') === 'senior_school')>Senior School</option>
            </select>

            <div class="flex items-center gap-2">
                <button type="submit"
                        class="flex-1 bg-amber-500 hover:bg-amber-400 text-neutral-950 font-semibold text-xs uppercase tracking-wider px-4 py-2.5 rounded-sm transition">
                    Filter
                </button>
                <a href="{{ route('admin.petitions.ringa.index') }}"
                   class="px-3 py-2.5 text-xs uppercase tracking-wider text-neutral-300 border border-neutral-700 hover:border-neutral-500 rounded-sm transition">
                    Reset
                </a>
            </div>
        </form>

        {{-- Petitions Table --}}
        <div class="bg-neutral-900 border border-neutral-800 rounded-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs font-sans divide-y divide-neutral-800">
                    <thead class="bg-neutral-950 uppercase tracking-wider text-neutral-400">
                        <tr>
                            <th class="px-4 py-3 font-medium whitespace-nowrap">Date</th>
                            <th class="px-4 py-3 font-medium whitespace-nowrap">Ref</th>
                            <th class="px-4 py-3 font-medium whitespace-nowrap">Petitioner</th>
                            <th class="px-4 py-3 font-medium whitespace-nowrap">Statement</th>
                            <th class="px-4 py-3 font-medium whitespace-nowrap">TSC No.</th>
                            <th class="px-4 py-3 font-medium whitespace-nowrap">Sub-County</th>
                            <th class="px-4 py-3 font-medium whitespace-nowrap">School Level</th>
                            <th class="px-4 py-3 font-medium whitespace-nowrap">Phone</th>
                            <th class="px-4 py-3 font-medium whitespace-nowrap">Signature</th>
                            <th class="px-4 py-3 font-medium whitespace-nowrap text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-800 text-neutral-300">
                        @forelse ($signatures as $row)
                            <tr class="hover:bg-neutral-950/60 align-middle">
                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    {{ optional($row->created_at)->format('m-d.y') }}
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    {{ strtoupper(substr($row->integrity_hash, 0, 12)) }}
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    {{ $row->full_name }}
                                </td>
                                <td class="px-4 py-3.5 min-w-[220px] max-w-sm">
                                    @if ($row->comment)
                                        <span class="line-clamp-2" title="{{ $row->comment }}">{{ $row->comment }}</span>
                                    @else
                                        <span class="text-neutral-500">—</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    {{ $row->tsc_number }}
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    {{ optional($row->subCounty)->name ?? 'N/A' }}
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    {{ $row->school_level_label }}
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    {{ $row->phone_number }}
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    @if ($row->signature_base64)
                                        <img src="{{ $row->signature_base64 }}"
                                             alt="Signature of {{ $row->full_name }}"
                                             class="h-10 w-24 object-contain bg-white p-1 rounded-sm border border-neutral-700">
                                    @else
                                        <span class="text-neutral-500">None</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                    <form method="POST"
                                          action="{{ route('admin.petitions.ringa.destroy', $row) }}"
                                          onsubmit="return confirm('Remove this petition entry and its signature file?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="uppercase tracking-wider text-red-400 hover:text-red-300 border border-red-900/70 bg-red-950/40 px-2.5 py-1.5 rounded-sm transition">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="px-4 py-10 text-center text-neutral-400">
                                    No petition entries match the current filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pagination --}}
        <div class="mt-5">
            {{ $signatures->links() }}
        </div>

    </div>
</section>
@endsection