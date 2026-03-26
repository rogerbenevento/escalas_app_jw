<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Person;
use App\Models\PersonRestriction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PersonRestrictionWebController extends Controller
{
    public function index(): View
    {
        $restrictions = PersonRestriction::query()
            ->with(['personA', 'personB'])
            ->orderBy('id')
            ->get();

        $people = Person::query()->orderBy('name')->get();

        return view('restrictions.index', [
            'restrictions' => $restrictions,
            'people' => $people,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'person_a_id' => ['required', 'integer', 'exists:people,id'],
            'person_b_id' => ['required', 'integer', 'exists:people,id', 'different:person_a_id'],
        ]);

        $a = (int) min($data['person_a_id'], $data['person_b_id']);
        $b = (int) max($data['person_a_id'], $data['person_b_id']);

        PersonRestriction::query()->firstOrCreate(
            [
                'person_a_id' => $a,
                'person_b_id' => $b,
            ],
        );

        return redirect()
            ->route('restrictions.index')
            ->with('success', 'Restrição registrada.');
    }

    public function destroy(PersonRestriction $restriction): RedirectResponse
    {
        $restriction->delete();

        return redirect()
            ->route('restrictions.index')
            ->with('success', 'Restrição removida.');
    }
}
