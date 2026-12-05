<?php

namespace App\Http\Controllers;

use App\Models\AgencyPayer;
use App\Models\BbfMembership;
use App\Models\ChronicIllnessInfo;
use App\Models\FacilityExperience;
use App\Models\Feedback;
use App\Models\KnecReimbursementAnnouncement;
use App\Models\TpdFeedback;
use App\Models\YouthfulTeacher;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PdfDownloadController extends Controller
{
    public function agencyPayers()
    {
        // Fetch all agency payers with their sub-county
        $agencyPayers = AgencyPayer::with('subCounty')->latest()->get();

        // Load PDF view
        $pdf = PDF::loadView('pages.backend.agency-payers-pdf', compact('agencyPayers'));

        // Return as download
        return $pdf->download('agency_payers.pdf');
    }

    public function bbfPendingApplications()
    {
        $applications = BbfMembership::with('subCounty')
            ->where('status', 'Pending')
            ->latest()
            ->get();

        $pdf = Pdf::loadView('pages.backend.bbf-pending-applications-pdf', compact('applications'));

        return $pdf->download('bbf_pending_applications_' . now()->format('Y-m-d') . '.pdf');
    }

    public function feedback()
    {
        $feedbacks = Feedback::latest()->get();

        $pdf = Pdf::loadView(
            'pages.backend.feedback-pdf',
            compact('feedbacks')
        );

        return $pdf->download('teacher_feedback_' . now()->format('Y-m-d') . '.pdf');
    }

    public function shaFacilityReports()
    {
        $reports = FacilityExperience::with('subCounty')
            ->latest()
            ->get();

        $pdf = Pdf::loadView(
            'pages.backend.sha-facility-reports-pdf',
            compact('reports')
        );

        return $pdf->download('sha_facility_reports_' . now()->format('Y-m-d') . '.pdf');
    }

    public function chronicIllnessReports()
    {
        $reports = ChronicIllnessInfo::with('subCounty')
            ->latest()
            ->get();

        $pdf = Pdf::loadView(
            'pages.backend.chronic-illness-reports-pdf',
            compact('reports')
        );

        return $pdf->download('sha_chronic_illness_reports_' . now()->format('Y-m-d') . '.pdf');
    }

    public function youthfulTeachers()
    {
        $teachers = YouthfulTeacher::with('subCounty')->latest()->get();

        $pdf = Pdf::loadView(
            'pages.backend.youthful-teachers-pdf',
            compact('teachers')
        );

        return $pdf->download('youthful_teachers_database_2026_' . now()->format('Y-m-d') . '.pdf');
    }

    public function knecReimbursementApplications($id)
    {
        $announcement = KnecReimbursementAnnouncement::findOrFail($id);

        $applications = $announcement->applications()
            ->with('subCounty')
            ->orderBy('created_at', 'asc')
            ->get();

        // Updated path to match your folder structure
        $pdf = Pdf::loadView(
            'pages.backend.knec-reimbursements.knecreimbusmentpdf',
            compact('announcement', 'applications')
        );

        $pdf->setPaper('a4', 'landscape');

        return $pdf->download('knec_reimbursements_' . $announcement->year . '_' . now()->format('Y-m-d') . '.pdf');
    }

    public function tpdFeedbackReports()
    {
        $feedbacks = TpdFeedback::with('subCounty')
            ->latest()
            ->get();

        $pdf = Pdf::loadView(
            'pages.backend.tpd.pdf',
            compact('feedbacks')
        );

        return $pdf->download('tpd_feedback_reports_' . now()->format('Y-m-d') . '.pdf');
    }
}