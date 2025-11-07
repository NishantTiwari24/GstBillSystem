<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\InvoiceMail;
use App\Models\Party;
use App\Models\Bill;
use Illuminate\Support\Facades\Validator;
use Throwable;

class BillController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 10);

        // Eager load the 'client' relationship
        $billings = Bill::where('is_deleted', 0)
                        ->with('party')
                        ->paginate($perPage)
                        ->appends(['per_page' => $perPage]);

        return view('Admin_Page.Web_pages.Gst_Billing_page.manage_bill', compact('billings', 'perPage'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $clients = Party::where('party_type', 'Client')
                        ->select('Full_name', 'id')
                        ->get();
        return view('Admin_Page.Web_pages.Gst_Billing_page.create_bill', compact('clients'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try{
            $validator = Validator::make($request->all(), [
                // Validation rules here
                'party_id' => 'required|exists:parties,id',
                'invoice_date' => 'required|date',
                'invoice_number' => 'required|string|unique:gst_bills,invoice_number',
                'item_description' => 'nullable|string',
                'total_amount' => 'required|numeric|min:0',
                'declaration' => 'nullable|string',
            ]);
            // Fetch the selected client
            $partyId = $request->input('party_id');
            $client = Party::find($partyId); // Assuming Party is your model
            $partyName = $client->Full_name;
            $partyEmail = $client->email;

            if ($validator->fails()) {
                flash()->warning('Please check your form and try again.');
                return redirect()->back()
                    ->withInput($request->input())
                    ->withErrors($validator->errors());
            }
            // Store the bill in the database
            Bill::create($request->all());
            try {
                Mail::to($partyEmail)->send(new InvoiceMail([
                    'name' => $partyName,
                ]));
            } catch (Throwable $th) {
                Log::debug('Error while sending email.');
            }
            flash()->success('Bill created successfully.');
            return redirect()->route('admin.billing.index');
        }
        catch (Throwable $th) {
            flash()->error('An error occurred while processing your request.'.$th->getMessage());
            return redirect()->route('admin.billing.create');;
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try{
            $bill = Bill::findOrFail($id);
            $bill->is_deleted = 1;
            $bill->save();

            flash()->success('GST Bill deleted successfully.');
            return redirect()->route('admin.billing.index');
        } catch (Throwable $th) {
            flash()->error('Operation failed.');
            return redirect()->route('admin.billing.index');
        }
    }

    /**
     * Fetch and display the invoice for a specific bill.
     */
    public function invoice(string $id)
    {
        $bill = Bill::where('id', $id)->with('party')->firstOrFail();
        return view('Admin_Page.Web_pages.Gst_Billing_page.invoice',compact('bill'));
    }
}
