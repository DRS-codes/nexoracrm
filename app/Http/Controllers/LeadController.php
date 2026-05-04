<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreLeadRequest;
use App\Http\Requests\UpdateLeadRequest;
use App\Models\Lead;

class LeadController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() {
        return view('leads.index', ['leads' => Lead::latest()->get()]);
    }

    public function store(StoreLeadRequest $request) {
        Lead::create($request->validated());
        return redirect()->route('leads.index')->with('success', 'Lead created!');
    }

    public function update(UpdateLeadRequest $request, Lead $lead) {
        $lead->update($request->validated());
        return redirect()->route('leads.index')->with('success', 'Lead updated!');
    }

    public function destroy(Lead $lead) {
        $lead->delete();
        return redirect()->route('leads.index');
    }
}
