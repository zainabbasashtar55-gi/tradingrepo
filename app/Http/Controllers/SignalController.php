<?php

namespace App\Http\Controllers;

use App\Models\signal;
use Illuminate\Http\Request;

class SignalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
   {
    $signals = Signal::all(); 
    return view('signals.index', compact('signals'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
      
       return view("newsignal");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'pair_name' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'entry_range' => 'required|string|max:255',
            'take_profit' => 'required|string|max:255',
            'stop_loss' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
        ]);
 $imagePath = $request->file('image')->store('signals', 'public');


 Signal::create([
        'pair_name'   => $request->pair_name,   
         'image' => $imagePath,
        'entry_range' => $request->entry_range,
        'take_profit' => $request->take_profit,
        'stop_loss'   => $request->stop_loss,
        'description' => $request->description,
    ]);

         return redirect("/signals")->with('success', 'Signal created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(signal $signal)
    {
       return view('signal.show', compact('signals'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
{
    $signal = Signal::findOrFail($id);
    return view('signals.edit', compact('signal'));
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, signal $signal)
    {
        $request->validate([
            'pair_name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'entry_range' => 'required|string|max:255',
            'take_profit' => 'required|string|max:255',
            'stop_loss' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('signals', 'public');
            $signal->image = $imagePath;
        }

        $signal->pair_name = $request->pair_name;
        $signal->entry_range = $request->entry_range;
        $signal->take_profit = $request->take_profit;
        $signal->stop_loss = $request->stop_loss;
        $signal->description = $request->description;
        $signal->save();

        return redirect("/signals")->with('success', 'Signal updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
   public function destroy($id)
{
    $signal = Signal::findOrFail($id);
    $signal->delete();

    return redirect()->back()->with('success', 'Signal deleted successfully');
}
}
