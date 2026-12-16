<?php

namespace App\Services;

use App\Enums\EnrollmentStatus;
use App\Mail\EnrollmentReceived;
use App\Models\AcademyCourse;
use App\Models\Enrollment;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class EnrollmentService
{
    /**
     * Inscription avec contrôle de places dans une transaction (verrou sur la formation).
     * Formation complète => liste d'attente.
     *
     * @throws \DomainException formation fermée ou déjà inscrit
     */
    public function enroll(AcademyCourse $course, array $data): Enrollment
    {
        try {
            $enrollment = DB::transaction(function () use ($course, $data) {
                $locked = AcademyCourse::whereKey($course->id)->lockForUpdate()->firstOrFail();

                if (! $locked->is_open) {
                    throw new \DomainException(__('Les inscriptions à cette formation sont fermées.'));
                }
                if ($locked->enrollments()->where('email', mb_strtolower($data['email']))->exists()) {
                    throw new \DomainException(__('Cette adresse e-mail est déjà inscrite à cette formation.'));
                }

                return $locked->enrollments()->create([
                    'full_name' => $data['full_name'],
                    'email' => mb_strtolower($data['email']),
                    'phone' => $data['phone'] ?? null,
                    'motivation' => $data['motivation'] ?? null,
                    'status' => $locked->remainingSeats() > 0
                        ? EnrollmentStatus::Pending->value : EnrollmentStatus::Waitlisted->value,
                ]);
            });
        } catch (UniqueConstraintViolationException) {
            throw new \DomainException(__('Cette adresse e-mail est déjà inscrite à cette formation.'));
        }

        try {
            Mail::to($enrollment->email)->send(new EnrollmentReceived($enrollment->load('course')));
        } catch (\Throwable $e) {
            Log::warning('Envoi e-mail inscription impossible : '.$e->getMessage());
        }

        return $enrollment;
    }
}
