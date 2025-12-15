{{-- resources/views/admin/withdrawals/index.blade.php --}}
@extends('layouts.admin')

@section('title', 'Withdrawal Management')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold mb-4">Withdrawal Management</h1>
    
    <form method="GET" class="flex gap-4">
        <select name="status" class="border rounded px-4 py-2">
            <option value="">All Status</option>
            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
            <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
        </select>
        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Filter</button>
    </form>
</div>

<div class="bg-white rounded-lg shadow">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Store</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Bank Details</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($withdrawals as $withdrawal)
                <tr>
                    <td class="px-6 py-4 font-mono text-sm">#{{ $withdrawal->id }}</td>
                    <td class="px-6 py-4">
                        <div>
                            <p class="font-semibold">{{ $withdrawal->store->name }}</p>
                            <p class="text-sm text-gray-500">{{ $withdrawal->store->user->name }}</p>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="font-bold text-lg">Rp {{ number_format($withdrawal->amount, 0, ',', '.') }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm">
                            <p><strong>{{ $withdrawal->bank_name }}</strong></p>
                            <p>{{ $withdrawal->account_number }}</p>
                            <p class="text-gray-500">{{ $withdrawal->account_name }}</p>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 text-xs rounded-full font-semibold
                            @if($withdrawal->status == 'pending') bg-yellow-100 text-yellow-800
                            @elseif($withdrawal->status == 'completed') bg-green-100 text-green-800
                            @else bg-red-100 text-red-800
                            @endif">
                            {{ ucfirst($withdrawal->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm">
                            <p>{{ $withdrawal->created_at->format('d M Y') }}</p>
                            <p class="text-gray-500">{{ $withdrawal->created_at->format('H:i') }}</p>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        @if($withdrawal->status == 'pending')
                            <button onclick="openApproveModal({{ $withdrawal->id }}, '{{ $withdrawal->store->name }}', '{{ number_format($withdrawal->amount, 0, ',', '.') }}')" 
                                    class="text-green-600 hover:text-green-800 mr-3">
                                Approve
                            </button>
                            <button onclick="openRejectModal({{ $withdrawal->id }}, '{{ $withdrawal->store->name }}')" 
                                    class="text-red-600 hover:text-red-800">
                                Reject
                            </button>
                        @else
                            <button onclick="showDetails({{ json_encode($withdrawal) }})" class="text-blue-600 hover:text-blue-800">
                                View Details
                            </button>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-4 text-center text-gray-500">No withdrawal requests found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-6">
        {{ $withdrawals->links() }}
    </div>
</div>

{{-- Approve Modal --}}
<div id="approveModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4">
        <h3 class="text-xl font-bold mb-4">Approve Withdrawal</h3>
        <div class="mb-4">
            <p class="text-gray-600 mb-2">Store: <span id="approveStoreName" class="font-semibold"></span></p>
            <p class="text-gray-600">Amount: <span id="approveAmount" class="font-semibold text-green-600"></span></p>
        </div>
        <form id="approveForm" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Notes (Optional)</label>
                <textarea name="notes" rows="3" class="w-full border rounded px-3 py-2" placeholder="Add any notes..."></textarea>
            </div>
            <div class="flex gap-4">
                <button type="submit" class="flex-1 bg-green-600 text-white py-2 rounded hover:bg-green-700">
                    Approve & Process
                </button>
                <button type="button" onclick="closeModal('approveModal')" class="flex-1 bg-gray-200 text-gray-700 py-2 rounded hover:bg-gray-300">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Reject Modal --}}
<div id="rejectModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4">
        <h3 class="text-xl font-bold mb-4">Reject Withdrawal</h3>
        <div class="mb-4">
            <p class="text-gray-600 mb-2">Store: <span id="rejectStoreName" class="font-semibold"></span></p>
            <div class="bg-yellow-50 border border-yellow-200 rounded p-3 text-sm text-yellow-800">
                ⚠️ Please provide a reason for rejection
            </div>
        </div>
        <form id="rejectForm" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Reason *</label>
                <textarea name="notes" rows="4" required class="w-full border rounded px-3 py-2" placeholder="Explain why this withdrawal is rejected..."></textarea>
            </div>
            <div class="flex gap-4">
                <button type="submit" class="flex-1 bg-red-600 text-white py-2 rounded hover:bg-red-700">
                    Reject Withdrawal
                </button>
                <button type="button" onclick="closeModal('rejectModal')" class="flex-1 bg-gray-200 text-gray-700 py-2 rounded hover:bg-gray-300">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Details Modal --}}
<div id="detailsModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4">
        <h3 class="text-xl font-bold mb-4">Withdrawal Details</h3>
        <div id="detailsContent" class="space-y-3">
            <!-- Content will be populated by JavaScript -->
        </div>
        <button type="button" onclick="closeModal('detailsModal')" class="w-full bg-gray-200 text-gray-700 py-2 rounded hover:bg-gray-300 mt-4">
            Close
        </button>
    </div>
</div>

<script>
function openApproveModal(id, storeName, amount) {
    document.getElementById('approveStoreName').textContent = storeName;
    document.getElementById('approveAmount').textContent = 'Rp ' + amount;
    document.getElementById('approveForm').action = '/admin/withdrawals/' + id + '/approve';
    document.getElementById('approveModal').classList.remove('hidden');
}

function openRejectModal(id, storeName) {
    document.getElementById('rejectStoreName').textContent = storeName;
    document.getElementById('rejectForm').action = '/admin/withdrawals/' + id + '/reject';
    document.getElementById('rejectModal').classList.remove('hidden');
}

function showDetails(withdrawal) {
    const content = document.getElementById('detailsContent');
    const statusClass = withdrawal.status === 'completed' ? 'text-green-600' : 'text-red-600';
    
    content.innerHTML = `
        <div class="flex justify-between"><span class="text-gray-600">ID:</span><span class="font-mono">#${withdrawal.id}</span></div>
        <div class="flex justify-between"><span class="text-gray-600">Amount:</span><span class="font-bold">Rp ${new Intl.NumberFormat('id-ID').format(withdrawal.amount)}</span></div>
        <div class="flex justify-between"><span class="text-gray-600">Bank:</span><span>${withdrawal.bank_name}</span></div>
        <div class="flex justify-between"><span class="text-gray-600">Account:</span><span>${withdrawal.account_number}</span></div>
        <div class="flex justify-between"><span class="text-gray-600">Name:</span><span>${withdrawal.account_name}</span></div>
        <div class="flex justify-between"><span class="text-gray-600">Status:</span><span class="font-semibold ${statusClass}">${withdrawal.status.toUpperCase()}</span></div>
        ${withdrawal.notes ? `<div class="border-t pt-3"><span class="text-gray-600">Notes:</span><p class="mt-1">${withdrawal.notes}</p></div>` : ''}
        ${withdrawal.processed_at ? `<div class="text-sm text-gray-500">Processed: ${new Date(withdrawal.processed_at).toLocaleDateString('id-ID')}</div>` : ''}
    `;
    
    document.getElementById('detailsModal').classList.remove('hidden');
}

function closeModal(modalId) {
    document.getElementById(modalId).classList.add('hidden');
}

// Close modal when clicking outside
document.querySelectorAll('[id$="Modal"]').forEach(modal => {
    modal.addEventListener('click', function(e) {
        if (e.target === this) {
            closeModal(this.id);
        }
    });
});
</script>
@endsection