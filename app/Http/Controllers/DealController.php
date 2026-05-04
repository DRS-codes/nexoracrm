<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Lead;
use App\Models\PipelineStage;
use App\Models\Deal;
use App\Http\Requests\StoreDealRequest;
use App\Http\Requests\UpdateDealRequest;

class DealController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() {
        $stages = \App\Models\PipelineStage::with('deals')->get();
        return view('deals.index', compact('stages'));
    }

    public function create() {
        $leads = Lead::all();
        $stages = PipelineStage::all();
        return view('deals.create', compact('leads', 'stages'));
    }

    public function store(StoreDealRequest $request) {
        Deal::create($request->validated());
        return redirect()->route('deals.index')->with('success', 'Deal created!');
    }

    public function edit(Deal $deal) {
        $leads = Lead::all();
        $stages = PipelineStage::all();
        return view('deals.edit', compact('deal', 'leads', 'stages'));
    }

    public function update(UpdateDealRequest $request, Deal $deal) {
        $deal->update($request->validated());
        return redirect()->route('deals.index')->with('success', 'Deal updated!');
    }

    public function destroy(Deal $deal) {
        $deal->delete();
        return redirect()->route('deals.index');
    }
    
}
