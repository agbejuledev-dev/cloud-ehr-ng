<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\Diagnosis;
use App\Models\Drug;
use App\Models\LaboratoryResult;
use App\Models\LaboratoryTest;
use App\Models\MedicalHistory;
use App\Models\NursingNote;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\User;
use App\Models\VitalSign;
use App\Policies\AppointmentPolicy;
use App\Policies\ConsultationPolicy;
use App\Policies\DiagnosisPolicy;
use App\Policies\DrugPolicy;
use App\Policies\LaboratoryResultPolicy;
use App\Policies\LaboratoryTestPolicy;
use App\Policies\MedicalHistoryPolicy;
use App\Policies\NursingNotePolicy;
use App\Policies\PatientPolicy;
use App\Policies\PrescriptionPolicy;
use App\Policies\UserPolicy;
use App\Policies\VitalSignPolicy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Application services are registered by module as the system grows.
    }

    public function boot(): void
    {
        if (config('security.force_https', false)) {
            URL::forceHttps();
        }

        Paginator::useBootstrapFive();
        Gate::policy(Patient::class, PatientPolicy::class);
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Appointment::class, AppointmentPolicy::class);
        Gate::policy(Consultation::class, ConsultationPolicy::class);
        Gate::policy(Diagnosis::class, DiagnosisPolicy::class);
        Gate::policy(Prescription::class, PrescriptionPolicy::class);
        Gate::policy(Drug::class, DrugPolicy::class);
        Gate::policy(LaboratoryTest::class, LaboratoryTestPolicy::class);
        Gate::policy(LaboratoryResult::class, LaboratoryResultPolicy::class);
        Gate::policy(MedicalHistory::class, MedicalHistoryPolicy::class);
        Gate::policy(VitalSign::class, VitalSignPolicy::class);
        Gate::policy(NursingNote::class, NursingNotePolicy::class);

        Password::defaults(fn (): Password => Password::min(12)
            ->letters()
            ->mixedCase()
            ->numbers()
            ->symbols());

        Model::preventLazyLoading(! app()->isProduction());
        Model::preventSilentlyDiscardingAttributes(! app()->isProduction());
        Model::preventAccessingMissingAttributes(! app()->isProduction());
    }
}
