@extends('layouts.frontend')

@section('title', 'TPD Feedback for Teachers in Homa Bay | KUPPET Homabay')

@section('content')
<section class="bg-white py-10" x-data="tpdFeedbackForm()">

    <div class="container mx-auto px-4 max-w-3xl">

        {{-- Heading --}}
        <h2 class="text-2xl md:text-3xl font-bold text-green mb-4 text-center">
            TPD Feedback Report
        </h2>

        {{-- Intro --}}
        <p class="mb-4 text-gray-700 text-center">
            We value your experience with Teacher Professional Development (TPD) modules and sessions across Homa Bay County.
        </p>

        <p class="mb-6 text-gray-700 text-center">
            Please share your feedback to help KUPPET Homa Bay follow up and improve training delivery for teachers.
        </p>

        {{-- FORM --}}
        <form @submit.prevent="submitForm" class="space-y-5">

            @csrf

            {{-- Full Name --}}
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-1">
                    Full Name <span class="text-red-600">*</span>
                </label>
                <input type="text"
                       id="name"
                       name="name"
                       x-model="form.name"
                       required
                       placeholder="Enter your full name"
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-green">
                <p x-show="errors.name" x-text="errors.name?.[0]" class="text-sm text-red-600 mt-1"></p>
            </div>

            {{-- Sub County --}}
            <div>
                <label for="sub_county_id" class="block text-sm font-semibold text-gray-700 mb-1">
                    Sub County <span class="text-red-600">*</span>
                </label>
                <select id="sub_county_id"
                        name="sub_county_id"
                        x-model="form.sub_county_id"
                        required
                        class="w-full border border-gray-300 rounded px-3 py-2 bg-white focus:outline-none focus:border-green">
                    <option value="">-- Select Sub County --</option>
                    @foreach($subCounties as $subCounty)
                        <option value="{{ $subCounty->id }}">{{ $subCounty->name }}</option>
                    @endforeach
                </select>
                <p x-show="errors.sub_county_id" x-text="errors.sub_county_id?.[0]" class="text-sm text-red-600 mt-1"></p>
            </div>

            {{-- Feedback --}}
            <div>
                <label for="feedback" class="block text-sm font-semibold text-gray-700 mb-1">
                    Your TPD Feedback <span class="text-red-600">*</span>
                </label>
                <textarea id="feedback"
                          name="feedback"
                          rows="5"
                          x-model="form.feedback"
                          required
                          placeholder="Share your feedback on TPD sessions, facilitators, scheduling, or challenges..."
                          class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-green"></textarea>
                <p x-show="errors.feedback" x-text="errors.feedback?.[0]" class="text-sm text-red-600 mt-1"></p>
            </div>

            {{-- Submit Button --}}
            <div class="pt-2 flex justify-center">
                <button type="submit"
                        :disabled="submitting"
                        class="bg-gold hover:bg-gold-dark disabled:opacity-60 text-white px-6 py-2.5 rounded font-semibold transition">
                    <span x-show="!submitting">Submit Feedback</span>
                    <span x-show="submitting">Submitting...</span>
                </button>
            </div>

        </form>

    </div>

</section>

<script>
function tpdFeedbackForm() {
    return {
        form: {
            name: '',
            sub_county_id: '',
            feedback: ''
        },
        errors: {},
        submitting: false,
        async submitForm() {
            this.errors = {};
            this.submitting = true;

            try {
                const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                    || document.querySelector('input[name="_token"]')?.value;

                const response = await fetch("{{ route('tpd.feedback.store') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': token
                    },
                    body: JSON.stringify(this.form)
                });

                const data = await response.json();

                if (response.status === 422) {
                    this.errors = data.errors || {};
                    return;
                }

                if (!response.ok) {
                    throw new Error(data.message || 'Failed to submit feedback.');
                }

                this.form = { name: '', sub_county_id: '', feedback: '' };

                if (window.Swal) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Feedback Submitted',
                        text: data.message || 'Thank you for sharing your TPD feedback.'
                    });
                } else {
                    alert(data.message || 'Thank you for sharing your TPD feedback.');
                }
            } catch (err) {
                if (window.Swal) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Submission Error',
                        text: err.message || 'Something went wrong. Please try again.'
                    });
                } else {
                    alert(err.message || 'Something went wrong. Please try again.');
                }
            } finally {
                this.submitting = false;
            }
        }
    }
}
</script>
@endsection