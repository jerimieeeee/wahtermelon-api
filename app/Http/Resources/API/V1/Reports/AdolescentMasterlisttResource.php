<?php

namespace App\Http\Resources\API\V1\Reports;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AdolescentMasterlisttResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'patient_opd_id' => $this->patient->id,
            'initials' =>
                (isset($this->patient->last_name) ? strtoupper(substr($this->patient->last_name, 0, 1)) . '.' : '') .
                (isset($this->patient->first_name) ? ' ' . strtoupper(substr($this->patient->first_name, 0, 1)) . '.' : '') .
                (isset($this->patient->middle_name) ? ' ' . strtoupper(substr($this->patient->middle_name, 0, 1)) . '.' : ''),
            'age' => ! empty($this->patient->birthdate) ? Carbon::parse($this->patient->birthdate)->diff($this->assessment_date ?? '')->y.' Year(s), '.Carbon::parse($this->patient->birthdate)->diff($this->assessment_date ?? '')->m.' Month(s), '.Carbon::parse($this->patient->birthdate)->diff($this->assessment_date ?? '')->d.' Day(s)' : '',
            'gender' => $this->patient->gender,
            'gender_identity' => $this->patient->genderIdentity->desc ?? null,
            'birthdate' => $this->patient->birthdate->format('m/d/Y'),
            'living_arrangement' => $this->livingArrangementType->desc ?? null,
            'area_of_residence' => $this->patient->householdFolder->barangay->name,
            'mobile_number' => $this->patient->mobile_number,
            'client_type' => $this->client_type,
            'mode_of_referral' => $this->clientTypes->desc ?? null,
            'education' => $this->patient->education->education_desc,
            'occupation' => $this->patient->occupation->occupation_desc,
            'complaint' => $this->consult?->consultNotes->complaints,
            'history_of_current_illness' => $this->consult?->consultNotes->history,
            'alcohol_use' => isset($this->patient->socialHistory->alcohol) ? ($this->patient->socialHistory->alcohol === 'Y' ? 'YES' : 'NO') : null,
            'tobacco_vape_use' => isset($this->patient->socialHistory->smoking) ? ($this->patient->socialHistory->smoking === 'Y' ? 'YES' : 'NO') : null,
            'illicit_drug_use' => isset($this->patient->socialHistory->illicit_drugs) ? ($this->patient->socialHistory->illicit_drugs === 'Y' ? 'YES' : 'NO') : null,
            'self_harm' => isset($this->comprehensive->self_harm) ? ($this->comprehensive->self_harm ? 'YES' : 'NO') : null,
            'sexually_active' => isset($this->patient->socialHistory->sexually_active) ? ($this->patient->socialHistory->sexually_active === 'Y' ? 'YES' : 'NO') : null,
            'risky_behavior' => isset($this->patient->socialHistory->risky_behavior) ? ($this->patient->socialHistory->risky_behavior ? 'YES' : 'NO') : null,
            'with_family_planning' => isset($this->patient->pregnancyHistory->with_family_planning) ? ($this->patient->pregnancyHistory->with_family_planning === 'Y' ? 'YES' : 'NO') : null,
            'abuse_history' => isset($this->answersQuestion3)
                ? ($this->answersQuestion3->answer === '1'
                    ? 'YES'
                    : (in_array(optional($this->consult?->consultNotes->finaldx->first())->icd10_code, ['T74.1', 'T74.2', 'T74.3']) ? 'YES' : 'NO'))
                : 'NO',
            'menarche' => $this->patient->menstrualHistory->menarche ?? null,
            'interval_of_menses' => $this->patient->menstrualHistory->cycle ?? null,
            'lmp' => $this->patient?->patientMcLatest?->preRegister?->lmp_date?->format('m/d/Y'),
            'age_of_gestation' => ! empty($this->patient?->patientMcLatest?->preRegister?->lmp_date)
                ? (function () {
                    $lmp = Carbon::parse($this->patient?->patientMcLatest?->preRegister?->lmp_date);
                    $assessmentDate = Carbon::parse($this->assessment_date ?? now());
                    $totalDays = $lmp->diffInDays($assessmentDate);
                    $weeks = intdiv($totalDays, 7);
                    $days = $totalDays % 7;
                    return "$weeks Week(s) and $days Day(s)";
                })()
                : '',
            'gravida_parity' => $this->patient?->patientMcLatest?->preRegister?->initial_gravidity. '|' .$this->patient?->patientMcLatest?->preRegister?->initial_parity,
            'height' => $this->patient->vitalsAsrh->patient_height ?? null,
            'weight' => $this->patient->vitalsAsrh->patient_weight ?? null,
            'bmi' => $this->patient->vitalsAsrh->patient_bmi ?? null,
            'bmi_class' => $this->patient->vitalsAsrh->patient_bmi_class ?? null,
            'blood_pressure' => isset($this->patient->vitalsAsrh) && $this->patient->vitalsAsrh->bp_systolic && $this->patient->vitalsAsrh->bp_diastolic
                ? $this->patient->vitalsAsrh->bp_systolic . '/' . $this->patient->vitalsAsrh->bp_diastolic
                : null,
            'heart_rate' => $this->patient->vitalsAsrh->patient_heart_rate ?? null,
            'physical_exam' => $this->consult?->consultNotes->physicalExam ?? null,
            'diagnosis' => $this->consult?->consultNotes->finaldx ?? null,
            'management' => $this->consult?->consultNotes->plan ?? null,
        ];
    }
}
