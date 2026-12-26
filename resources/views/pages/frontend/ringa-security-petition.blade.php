@extends('layouts.frontend')

@section('title', 'Petition on Escalating Insecurity in Kabondo Kasipul | KUPPET Homa Bay')

@section('content')
    <section class="bg-neutral-950 text-neutral-100 py-12 min-h-screen" x-data="ringaPetitionForm()">
        <div class="container mx-auto px-4 max-w-4xl">

            {{-- Formal Memorial and Petition Header --}}
            <div class="border border-neutral-800 bg-neutral-900/90 p-6 md:p-10 rounded-sm shadow-2xl mb-8">
                <div
                    class="flex flex-col md:flex-row md:items-start md:justify-between gap-4 border-b border-neutral-800 pb-5 mb-6">
                    <div>
                        <p class="text-xs uppercase tracking-[0.22em] text-amber-400 font-semibold">
                            Kenya Union of Post-Primary Education Teachers (KUPPET), Homa Bay Branch
                        </p>
                        <h1 class="text-2xl md:text-3xl font-bold text-white mt-2 leading-tight">
                            Petition on Escalating Insecurity Targeting Teachers and Their Families
                        </h1>
                    </div>
                    <span
                        class="inline-block text-xs uppercase tracking-wider px-3 py-1.5 border border-red-800/80 bg-red-950/60 text-red-300 shrink-0">
                        Urgent Security Action
                    </span>
                </div>

                <div class="space-y-4 text-sm md:text-base text-neutral-300 leading-relaxed">
                    <p>
                        <strong class="text-white">To:</strong> The Deputy County Commissioner Kabondo Kasipul,
                        Sub-County Police Commander and the Directorate of Criminal Investigations (DCI)
                    </p>
                    <p>
                        We, the undersigned teachers in Homa Bay County, stand in solemn mourning and firm solidarity
                        against the sustained wave of violent attacks targeting teachers and their families across
                        <strong class="text-white">Kabondo Kasipul</strong>.
                    </p>
                    <p>
                        This petition formally registers our grief and demand for decisive state intervention following
                        multiple brutal killings and severe violent assaults targeting teachers, their dependents, and
                        other residents across Kabondo Kasipul and surrounding areas.
                    </p>

                    <div class="border-l-2 border-amber-500 pl-4 py-2 text-neutral-200 bg-neutral-950/80">
                        <p class="font-semibold text-amber-400 text-sm uppercase tracking-wider mb-1.5">Formal Demands</p>
                        <ul class="list-disc list-inside space-y-1 text-sm text-neutral-300">
                            <li>Concrete measures to guarantee the safety and security of teachers and their families in Kabondo Kasipul.</li>
                            <li>Expedited investigations, arrests, and prosecutions for all perpetrators.</li>
                            <li>Sustained intelligence-led patrols across Kabondo Kasipul and surrounding residential
                                corridors.</li>
                            <li>Rapid-response security coordination to protect teachers across Homa Bay County, with
                                immediate priority in Kabondo Kasipul.</li>
                        </ul>
                    </div>
                </div>
            </div>

            {{-- Petition Signing Form --}}
            <div class="border border-neutral-800 bg-neutral-900 p-6 md:p-10 rounded-sm shadow-2xl">
                <h2 class="text-xl font-bold text-white mb-1">Append Your Official Petition</h2>

                <form @submit.prevent="submitForm" class="space-y-5 mt-5" novalidate>
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-neutral-200 mb-2">Name</label>
                            <input type="text" x-model="form.full_name" required placeholder=""
                                class="w-full bg-neutral-950 border border-neutral-700 text-white p-3 rounded-sm focus:outline-none focus:border-amber-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-neutral-200 mb-2">TSC Number</label>
                            <input type="text" x-model="form.tsc_number" required inputmode="numeric"
                                placeholder=""
                                class="w-full bg-neutral-950 border border-neutral-700 text-white p-3 rounded-sm focus:outline-none focus:border-amber-500">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-neutral-200 mb-2">Sub-County</label>
                            <select x-model="form.sub_county_id" required
                                class="w-full bg-neutral-950 border border-neutral-700 text-white p-3 rounded-sm focus:outline-none focus:border-amber-500">
                                <option value="">-- Select Sub-County --</option>
                                @foreach ($subCounties as $subCounty)
                                    <option value="{{ $subCounty->id }}">{{ $subCounty->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-neutral-200 mb-2">Phone Number</label>
                            <input type="tel" x-model="form.phone_number" required
                                placeholder=""
                                class="w-full bg-neutral-950 border border-neutral-700 text-white p-3 rounded-sm focus:outline-none focus:border-amber-500">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-neutral-200 mb-2">School Level</label>
                        <select x-model="form.school_level" required
                            class="w-full bg-neutral-950 border border-neutral-700 text-white p-3 rounded-sm focus:outline-none focus:border-amber-500">
                            <option value="">-- Select Level --</option>
                            <option value="junior_school">Junior School</option>
                            <option value="senior_school">Senior School</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-neutral-200 mb-2">Statement</label>
                        <textarea rows="4" x-model="form.comment" maxlength="600"
                            placeholder=""
                            class="w-full bg-neutral-950 border border-neutral-700 text-white p-3 rounded-sm focus:outline-none focus:border-amber-500"></textarea>
                        <p class="text-xs text-amber-300/90 mt-1.5 leading-relaxed">
                            Please use professional, factual, and respectful language. This statement forms part of an official petition to be submitted to relevant state and security authorities.
                        </p>
                    </div>

                    {{-- Digital Signature Pad --}}
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label class="block text-sm font-medium text-neutral-200">Signature</label>
                            <button type="button" @click="clearSignature"
                                class="text-xs uppercase tracking-wider text-amber-400 hover:text-amber-300">
                                Clear Pad
                            </button>
                        </div>
                        <div class="border border-neutral-700 bg-white rounded-sm overflow-hidden">
                            <canvas x-ref="sigCanvas" class="w-full h-40 block touch-none"></canvas>
                        </div>
                        <p class="text-xs text-neutral-400 mt-1.5">
                            Draw your signature using your finger, stylus, or mouse.
                        </p>
                    </div>

                    {{-- Formal Declaration --}}
                    <label class="flex items-start gap-3 text-sm text-neutral-300 cursor-pointer pt-1">
                        <input type="checkbox" x-model="form.consent_given" required
                            class="mt-1 rounded border-neutral-600 bg-neutral-950 text-amber-500 focus:ring-amber-500">
                        <span>
                            I confirm that the details provided are accurate and that I am signing this petition
                            voluntarily.
                        </span>
                    </label>

                    <div class="pt-2">
                        <button type="submit" :disabled="submitting"
                            class="w-full bg-white hover:bg-neutral-200 text-neutral-950 font-bold py-3.5 px-6 rounded-sm transition disabled:opacity-50 tracking-wide uppercase text-sm">
                            <span x-text="submitting ? 'Submitting Petition...' : 'Sign and Submit Petition'"></span>
                        </button>
                    </div>
                </form>
            </div>

            {{-- Recent Masked Endorsements --}}
            @php
                $maskTsc = function ($value) {
                    $str = preg_replace('/\s+/', '', (string) $value);
                    $len = strlen($str);
                    if ($len === 0) {
                        return '—';
                    }
                    if ($len <= 3) {
                        return substr($str, 0, 1) . str_repeat('*', $len - 1);
                    }
                    $keepStart = min(2, $len - 2);
                    $keepEnd = 2;
                    $stars = max(1, $len - $keepStart - $keepEnd);
                    return substr($str, 0, $keepStart) . str_repeat('*', $stars) . substr($str, -$keepEnd);
                };
            @endphp

            <div class="mt-10 border border-neutral-800 bg-neutral-900/60 p-6 rounded-sm">
                <h3 class="text-xs uppercase tracking-wider text-neutral-400 font-semibold mb-4">
                    Recent Petition Submissions
                </h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs divide-y divide-neutral-800">
                        <thead class="text-[11px] uppercase tracking-wider text-neutral-400">
                            <tr>
                                <th class="py-2 pr-3 font-medium whitespace-nowrap">Ref</th>
                                <th class="py-2 px-3 font-medium whitespace-nowrap">Name</th>
                                <th class="py-2 px-3 font-medium whitespace-nowrap">TSC No.</th>
                                <th class="py-2 px-3 font-medium whitespace-nowrap">Sub-County</th>
                                <th class="py-2 pl-3 font-medium whitespace-nowrap">Level</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-neutral-800/80 text-neutral-300">
                            @forelse ($recentSignatories->take(15) as $row)
                                <tr>
                                    <td class="py-2.5 pr-3 font-mono text-amber-300/90 whitespace-nowrap">
                                        {{ strtoupper(substr($row->integrity_hash, 0, 12)) }}
                                    </td>
                                    <td class="py-2.5 px-3 text-white font-medium whitespace-nowrap">
                                        {{ $row->public_name ?? $row->full_name }}
                                    </td>
                                    <td class="py-2.5 px-3 font-mono text-neutral-300 whitespace-nowrap">
                                        {{ $maskTsc($row->tsc_number) }}
                                    </td>
                                    <td class="py-2.5 px-3 whitespace-nowrap">
                                        {{ optional($row->subCounty)->name ?? '—' }}
                                    </td>
                                    <td class="py-2.5 pl-3 whitespace-nowrap">
                                        {{ $row->school_level_label }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-4 text-neutral-500 text-xs">
                                        No petition submissions recorded yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>
    <script>
        function ringaPetitionForm() {
            return {
                submitting: false,
                pad: null,
                form: {
                    full_name: '',
                    tsc_number: '',
                    sub_county_id: '',
                    phone_number: '',
                    school_level: '',
                    comment: '',
                    signature_b64: '',
                    consent_given: false,
                },

                getFirstName() {
                    const cleaned = (this.form.full_name || '').trim();
                    if (!cleaned) {
                        return 'Member';
                    }
                    const firstToken = cleaned.split(/\s+/)[0];
                    return firstToken.charAt(0).toUpperCase() + firstToken.slice(1).toLowerCase();
                },

                escapeHtml(value) {
                    return String(value ?? '')
                        .replace(/&/g, '&amp;')
                        .replace(/</g, '&lt;')
                        .replace(/>/g, '&gt;')
                        .replace(/"/g, '&quot;')
                        .replace(/'/g, '&#039;');
                },

                init() {
                    const canvas = this.$refs.sigCanvas;
                    const resize = () => {
                        const ratio = Math.max(window.devicePixelRatio || 1, 1);
                        const rect = canvas.getBoundingClientRect();
                        canvas.width = rect.width * ratio;
                        canvas.height = rect.height * ratio;
                        canvas.getContext('2d').scale(ratio, ratio);
                        if (this.pad) {
                            this.pad.clear();
                        }
                    };

                    this.pad = new SignaturePad(canvas, {
                        backgroundColor: 'rgb(255, 255, 255)',
                        penColor: 'rgb(15, 23, 42)',
                    });

                    resize();
                    window.addEventListener('resize', resize);
                },

                clearSignature() {
                    if (this.pad) {
                        this.pad.clear();
                    }
                },

                resetForm() {
                    this.form.full_name = '';
                    this.form.tsc_number = '';
                    this.form.sub_county_id = '';
                    this.form.phone_number = '';
                    this.form.school_level = '';
                    this.form.comment = '';
                    this.form.signature_b64 = '';
                    this.form.consent_given = false;
                    this.clearSignature();
                },

                submitForm() {
                    if (!this.pad || this.pad.isEmpty()) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Signature Required',
                            text: 'Please draw your signature on the pad before submitting your petition.',
                            background: '#171717',
                            color: '#f5f5f5',
                        });
                        return;
                    }

                    this.form.signature_b64 = this.pad.toDataURL('image/png');
                    this.submitting = true;

                    fetch("{{ route('petitions.ringa.store') }}", {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/json",
                                "Accept": "application/json",
                                "X-CSRF-TOKEN": "{{ csrf_token() }}"
                            },
                            body: JSON.stringify(this.form)
                        })
                        .then(async response => {
                            const data = await response.json();
                            this.submitting = false;

                            if (response.ok) {
                                const firstName = this.escapeHtml(this.getFirstName());
                                const reference = this.escapeHtml(data.reference || '');

                                Swal.fire({
                                    icon: 'success',
                                    title: 'Petition Submitted',
                                    html: `
                                        <div class="text-left text-sm leading-relaxed space-y-2 text-neutral-200">
                                            <p>Dear <strong>${firstName}</strong>, your petition has been successfully captured.</p>
                                            <p>Thank you for participating in this petition. Your submission is now on the <strong>KUPPET Homa Bay petition register</strong>.</p>
                                            <p class="pt-1 text-xs uppercase tracking-wider text-amber-400">Ref: <span class="text-white font-semibold">${reference}</span></p>
                                        </div>
                                    `,
                                    confirmButtonText: 'OK',
                                    background: '#171717',
                                    color: '#f5f5f5',
                                }).then(() => {
                                    this.resetForm();
                                    window.location.assign("{{ route('petitions.ringa.create') }}");
                                });
                            } else {
                                const errors = data.errors || {};
                                const tscErrors = Array.isArray(errors.tsc_number) ? errors.tsc_number : [];
                                const isDuplicate = tscErrors.some(msg =>
                                    String(msg).toLowerCase().includes('already submitted')
                                );
                                const messages = Object.values(errors).flat().join('\n');

                                Swal.fire({
                                    icon: isDuplicate ? 'info' : 'error',
                                    title: isDuplicate ? 'Already Submitted' : 'Unable to Submit',
                                    text: messages || data.message || 'Please check your details and try again.',
                                    background: '#171717',
                                    color: '#f5f5f5',
                                });
                            }
                        })
                        .catch(() => {
                            this.submitting = false;
                            Swal.fire({
                                icon: 'error',
                                title: 'Submission Error',
                                text: 'Something went wrong while submitting your petition. Please try again.',
                                background: '#171717',
                                color: '#f5f5f5',
                            });
                        });
                }
            }
        }
    </script>
@endsection