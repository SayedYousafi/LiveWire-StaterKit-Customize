<div>
    @if (session('success'))
    <flux:callout icon="check-circle" variant="success" heading="{{ session('success') }}" class="mx-125 mb-2" />
    @endif
   
    @if ($editor !=null)

    <table class="table-default">
        <caption>Updating Purchasing Order</caption>
        <thead>
            <tr>
                <th>#</th>
                <th>ID Supplier name</th>
                <th>ID - Item name</th>
                <th>Model</th>
                <th>QTY</th>
                <th>Price (RMB)</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
    @php
    $gt = 0;
    @endphp
    @forelse ($orderedItems as $index => $item)
    <tr>
        @php
        $q = $item->qty;
        $p = $item->price_rmb;
        $t = $p * $q;
        $gt += $t;
        @endphp
        <td>{{ $loop->iteration }}</td>
        <td>{{ $desiredSupplier = $item->SUPPID }} - {{ $desiredSupplierName =$item->supplierName }}</td>
        <td>{{ $item->item_id }} - {{ $item->item_name }}</td>
        <td>
            <flux:input wire:model='model.{{ $index }}' size='sm' autofocus />
        </td>
        <td>{{ $q }}</td>
        <td>{{ number_format($p, 2) }}</td>
        <td>{{ number_format($t, 2) }}</td>
    </tr>
    @empty
    <tr>
        <td colspan="7" class="border px-4 py-2 text-center">No ordered items found for this supplier order
            <strong>({{ $supplierOrderId }})</strong>.
        </td>
    </tr>
    @endforelse
    <tr>
        <th colspan="6">Grand total</th>
        <td>{{ number_format($gt, 2) }}</td>
    </tr>
    </tbody>
    </table>

    <div class="grid grid-cols-3 md:grid-cols-3 lg:grid-cols-3 gap-3 mt-4">
        <flux:textarea wire:model='desc' label="Description" size='sm' autofocus />
        <flux:textarea wire:model='comment1' label="Comment below item table" size='sm' autofocus />
        <flux:textarea wire:model='comment2' label="Comment below attachments" size='sm' autofocus />
        <flux:textarea wire:model='comment3' label="Comment below quality criteria" size='sm' autofocus />
        <flux:textarea wire:model='comment4' label="Comment below delivery" size='sm' autofocus />
        <flux:textarea wire:model='comment5' label="Comment below delivery" size='sm' autofocus />
    </div>
    <div class="flex justify-center mt-4">
        <flux:button icon='plus-circle' size='sm' class="!bg-blue-700 !text-white hover:!bg-blue-600" wire:click='save'>
            {{ $editor ? 'Update Purchase Order' : 'Create Purchase Order' }}
        </flux:button>
    </div>
    @endif

    {{-- Header with Back, Title and Search --}}
    <div class="flex justify-between mt-0 items-center mb-4">
        <flux:button icon="backspace" onclick="history.back()" class="bg-blue-800! text-white! hover:bg-blue-700!">
            Back
        </flux:button>

        <flux:text color="blue" class="text-base">{{ $title }}</flux:text>

        <div class="flex">
            <flux:input class="md:w-50" wire:model.live="search" icon="magnifying-glass"
                placeholder="Search purchase orders" />

        </div>
    </div>
     
    <table class="table-default">
        <thead>
            <tr>
                <th>ID</th>
                <th>Date created</th>
                <th>PO No.</th>
                <th>SOID</th>
                <th>Supplier</th>
                <th>Description</th>
                <th>Total RMB</th>
                <th>Status</th>
                <th colspan="3">Actions</th>
            </tr>
        </thead>
        <tbody>
            @php
            $grandTotal = 0;
            @endphp
            @foreach ($POS as $ps )
            <tr>
                <td>{{ $ps->id }}</td>
                <td>{{ $ps->created_at }}</td>
                @php
                $y = \Carbon\Carbon::parse($ps->created_at)->format('y');
                $ponumber = "PO{$y}0{$ps->id}";
                @endphp
                <td>{{ $ponumber }}

                </td>
                <td>{{ $ps->soid }}</td>
                <td>{{ $ps->supplier_id }} - {{ $ps->supplier->name }}</td>
                <td>{{ $ps->desc}}</td>
                <td>
                    {{ number_format($ps->purchaseOrders->sum(fn($x) => $x->qty * $x->price), 2) }}
                </td>

                <td>
                    @if ($ps->status ===2)
                    <flux:text color='green'>PO Created</flux:text>
                    @elseif ($ps->status ===3)
                    <flux:text color='red'>PO Closed</flux:text>
                    @else
                    Open
                    @endif
                </td>
                <td>
                    @if ($ps->status ===2 || $ps->status===0)
                    <flux:button size='sm' class="!bg-blue-700 !text-white hover:!bg-blue-600"
                        wire:click='edit({{ $ps->id }})'>Edit</flux:button>

                    @endif
                </td>
                <td>
                    @if ($ps->status ===2)
                    <flux:button size='sm' variant='danger' wire:click='close({{ $ps->id }})'
                        wire:confirm='Are you sure?'>Close</flux:button>

                    @endif

                </td>
                <td>
                    <flux:button href="{{ route('po', $ps->id) }}" size='sm'
                        class="!bg-green-700 !text-white hover:!bg-green-600">Download</flux:button>
                </td>
            </tr>
            @endforeach

        </tbody>
    </table>
</div>