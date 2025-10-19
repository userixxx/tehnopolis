<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Vacancy;
use App\Models\Internship;
use App\Models\Specialization;
use App\Services\VacancyService;
use Illuminate\Http\Request;

class VacancyController extends Controller
{
    public function __construct(
        private VacancyService $vacancyService
    ) {
        //
    }

    /**
     * Show public vacancies catalog.
     */
    public function public(Request $request)
    {
        $vacancies = $this->vacancyService->getFilteredPublicVacancies($request);
        $specializations = Specialization::all();
        $platforms = \App\Models\Platform::all();

        return view('public.vacancies', compact('vacancies', 'specializations', 'platforms'));
    }

    /**
     * Show single vacancy.
     */
    public function show(Vacancy $vacancy)
    {
        $vacancy = $this->vacancyService->getPublicVacancy($vacancy);
        $similarVacancies = $this->vacancyService->getSimilarVacancies($vacancy);

        return view('public.vacancy.show', compact('vacancy', 'similarVacancies'));
    }

    /**
     * Show public internships catalog.
     */
    public function publicInternships(Request $request)
    {
        $query = Internship::where('status', 'approved')
            ->with(['company', 'specialization']);

        // Фильтрация
        if ($request->has('spec_tag') && $request->spec_tag !== '') {
            $query->where('specialization_id', $request->spec_tag);
        }

        if ($request->has('company') && $request->company !== '') {
            $query->where('company_id', $request->company);
        }

        if ($request->has('is_remote') && $request->is_remote !== '') {
            $query->where('is_remote', $request->boolean('is_remote'));
        }

        if ($request->has('search') && $request->search !== '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%")
                  ->orWhereHas('company', function($q2) use ($search) {
                      $q2->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $internships = $query->orderBy('created_at', 'desc')->paginate(12);
        $specializations = Specialization::all();
        $companies = \App\Models\Company::query()->get();

        return view('public.internships', compact('internships', 'specializations', 'companies'));
    }

    /**
     * Show single internship.
     */
    public function showInternship(Internship $internship)
    {
        if ($internship->status !== 'approved') {
            abort(404);
        }

        $internship->load(['company', 'specialization']);
        $similarInternships = Internship::where('status', 'approved')
            ->where('id', '!=', $internship->id)
            ->where(function($query) use ($internship) {
                $query->where('specialization_id', $internship->specialization_id)
                      ->orWhere('company_id', $internship->company_id);
            })
            ->with(['company', 'specialization'])
            ->limit(4)
            ->get();

        return view('public.internship.show', compact('internship', 'similarInternships'));
    }
}
