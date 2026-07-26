<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Invoice #{{ $invoice->invoice_number }}</h2>
            <a href="{{ route('billing.invoices.pdf', $invoice->id) }}" class="px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white font-bold rounded-lg text-sm shadow">Download PDF Receipt</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Invoice Details Box -->
            <div class="bg-white p-6 rounded-xl shadow space-y-4">
                <div class="flex justify-between items-start border-b pb-4">
                    <div>
                        <div class="font-bold text-lg text-gray-900">Billed Patient: {{ $invoice->patient->full_name }}</div>
                        <div class="text-xs text-gray-500">Patient Code: {{ $invoice->patient->patient_code }} | Phone: {{ $invoice->patient->phone }}</div>
                    </div>
                    <div class="text-right">
                        <span class="px-3 py-1 rounded text-xs font-bold uppercase {{ $invoice->status === 'paid' ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">{{ $invoice->status }}</span>
                        <div class="text-xs text-gray-400 mt-1">Type: {{ strtoupper($invoice->invoice_type) }}</div>
                    </div>
                </div>

                <!-- Line Items Table -->
                <table class="w-full text-left text-sm border-collapse">
                    <thead class="bg-gray-100 uppercase text-xs text-gray-600">
                        <tr><th class="p-2">Description</th><th class="p-2 text-center">Qty</th><th class="p-2 text-right">Unit Price</th><th class="p-2 text-right">Amount</th></tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($invoice->items as $item)
                            <tr>
                                <td class="p-2 font-medium">{{ $item->description }}</td>
                                <td class="p-2 text-center">{{ $item->quantity }}</td>
                                <td class="p-2 text-right">₹{{ number_format($item->unit_price, 2) }}</td>
                                <td class="p-2 text-right font-bold">₹{{ number_format($item->amount, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="border-t pt-3 space-y-1 text-sm text-right">
                    <div>Subtotal: ₹{{ number_format($invoice->subtotal, 2) }}</div>
                    <div>Tax (18%): ₹{{ number_format($invoice->tax, 2) }}</div>
                    <div class="text-lg font-black text-gray-900">Total Billed: ₹{{ number_format($invoice->total_amount, 2) }}</div>
                    <div class="text-emerald-700 font-bold">Amount Paid: ₹{{ number_format($invoice->paid_amount, 2) }}</div>
                    <div class="text-red-600 font-black text-base">Balance Due: ₹{{ number_format($invoice->balance_due, 2) }}</div>
                </div>
            </div>

            <!-- Record Payment Form (if balance due > 0) -->
            @if($invoice->balance_due > 0)
                <div class="bg-white p-6 rounded-xl shadow border-l-4 border-emerald-500">
                    <h3 class="font-bold text-gray-900 mb-4 text-base">Record Payment Entry</h3>
                    <form method="POST" action="{{ route('billing.invoices.payment', $invoice->id) }}" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold uppercase text-gray-700 mb-1">Amount to Collect (₹) *</label>
                            <input type="number" step="0.01" name="amount" value="{{ $invoice->balance_due }}" max="{{ $invoice->balance_due }}" required class="w-full rounded-lg border-gray-300 text-sm font-bold">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-gray-700 mb-1">Payment Mode *</label>
                            <select name="mode" required class="w-full rounded-lg border-gray-300 text-sm">
                                <option value="cash">Cash</option>
                                <option value="card">Credit / Debit Card</option>
                                <option value="upi">UPI / QR Code</option>
                                <option value="insurance">Insurance Claim</option>
                                <option value="bank_transfer">Bank Transfer</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-gray-700 mb-1">Ref / Txn No</label>
                            <input type="text" name="reference_no" placeholder="UPI Txn / Card Auth Code" class="w-full rounded-lg border-gray-300 text-sm">
                        </div>
                        <button type="submit" class="w-full py-3 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white font-extrabold rounded-xl text-xs shadow-lg shadow-emerald-600/30 transition hover:scale-[1.02] flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            <span>Confirm Payment & Update Invoice</span>
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
