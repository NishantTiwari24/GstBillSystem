<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Throwable;
use App\Models\Party;

class PartyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Get 'per_page' from request, default to 10
        $perPage = $request->input('per_page');

        // Fetch parties with pagination
        $parties = Party::paginate($perPage)->appends(['per_page' => $perPage]);
        

        return view('Admin_Page.Web_pages.Parties_page.manage_client', compact('parties', 'perPage'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Admin_Page.Web_pages.Parties_page.add_new_client');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {   try {
            $validator = Validator::make($request->all(), [
                'full_name' => 'required|string|min:3',
                'party_type' => 'required|string',
                'phone_no' => 'required|string|min:10|max:20',
                'address' => 'required|string|min:5',
                'email' => 'required|email|unique:parties,email',
                'account_holder_name' => 'required|string|min:3',
                'bank_name' => 'required|string|min:3',
                'account_number' => 'required|string|min:3|max:20|unique:parties,account_number',
                'ifsc_code' => 'required|string|min:10|max:20',
                'branch_address' => 'required|string|min:5',
            ]);

            if ($validator->fails()) {
                flash()->warning('Please check your form and try again.');
                return redirect()->back()
                    ->withInput($request->input())
                    ->withErrors($validator->errors());
            }

            Party::create($request->all());

            flash()->success('Operation completed successfully.');
            return redirect()->route('admin.parties.index');
        } catch (Throwable $th) {
            flash()->error('Operation failed.');
            return redirect()->route('admin.parties.create');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $party = Party::findOrFail($id);

        //dd( $party);
        return view('Admin_Page.Web_pages.Parties_page.edit_client', compact('party'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'full_name' => 'required|string|min:3',
                'party_type' => 'required|string',
                'phone_no' => 'required|string|min:10|max:20',
                'address' => 'required|string|min:5',
                'account_holder_name' => 'required|string|min:3',
                'bank_name' => 'required|string|min:3',
                'account_number' => 'required|string|min:3|max:20|unique:parties,account_number,'.$id,
                'ifsc_code' => 'required|string|min:10|max:20',
                'branch_address' => 'required|string|min:5',
            ]);

            if ($validator->fails()) {
                flash()->warning('Please check your form and try again.');
                return redirect()->back()
                    ->withInput($request->input())
                    ->withErrors($validator->errors());
            }

            $party = Party::findOrFail($id);
            $party->update($request->all());

            flash()->success('Client Update successfully.');
            return redirect()->route('admin.parties.index');
        } catch (Throwable $th) {
            flash()->error('Operation failed.');
            return redirect()->route('admin.parties.edit', $id);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $party = Party::findOrFail($id);
            $party->delete();

            flash()->success('Client deleted successfully.');
            return redirect()->route('admin.parties.index');
        } catch (Throwable $th) {
            flash()->error('Operation failed.');
            return redirect()->route('admin.parties.index');
        }
    }
}
