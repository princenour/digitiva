<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\Site\StoreEnrollmentRequest;
use App\Models\AcademyCourse;
use App\Services\EnrollmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AcademyController extends Controller
{
    public function index(): View
    {
        return view('site.academy.index', [
            'courses' => AcademyCourse::with('cover')->orderByDesc('is_open')->orderBy('starts_at')->get(),
        ]);
    }

    public function show(AcademyCourse $course): View
    {
        return view('site.academy.show', ['course' => $course->load('cover')]);
    }

    public function enroll(StoreEnrollmentRequest $request, AcademyCourse $course, EnrollmentService $service): RedirectResponse
    {
        try {
            $enrollment = $service->enroll($course, $request->safe()->only(['full_name', 'email', 'phone', 'motivation']));
        } catch (\DomainException $e) {
            return back()->withInput()->withErrors(['form' => $e->getMessage()]);
        }

        return redirect()->route('academy.show', $course)->with('success', $enrollment->status->value === 'waitlisted'
            ? __('Formation complète : vous êtes sur liste d\'attente. Un e-mail de confirmation vous a été envoyé.')
            : __('Inscription enregistrée ! Un e-mail de confirmation vous a été envoyé.'));
    }
}
