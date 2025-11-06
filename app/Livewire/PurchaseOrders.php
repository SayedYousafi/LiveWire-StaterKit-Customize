<?php
namespace App\Livewire;

use App\Models\po;
use Livewire\Component;
use App\Models\Supplier;
use App\Models\PurchaseOrder;
use App\Models\Supplier_order;
use App\Services\OrderItemService;

class PurchaseOrders extends Component
{
    public $supplierOrderId;
    public $orderedItems;
    public $model = [];
    public $supplier_id, $item_id, $qty, $price;
    public $desc, $comment1, $comment2, $comment3, $comment4, $comment5, $comment6;
    public $editor    = null;
    public $viewingPo = null;
    public $pos;

    protected OrderItemService $orderItemService;

    public function boot(OrderItemService $orderItemService)
    {
        $this->orderItemService = $orderItemService;
    }

    public function render()
    {
        
        if (! $this->editor) {
            $this->orderedItems = $this->orderItemService->getItemOrders($this->supplierOrderId)
                ->get();
        }

        // $thisSupplierId = $this->orderedItems->first()->SUPPID ?? null;
        // dd($this->supplier_id, $thisSupplierId);
        $this->pos = $this->supplier_id ? po::with('supplier', 'purchaseOrders')->where('supplier_id', $this->supplier_id)->latest()->get() : collect();

        $getPOS = $this->pos->first();
        $this->desc     = $getPOS->desc ?? "";
        $this->comment1 = $getPOS->comment1 ?? "";
        $this->comment2 = $getPOS->comment2 ?? "";
        $this->comment3 = $getPOS->comment3 ?? "";
        $this->comment4 = $getPOS->comment4 ?? "";
        $this->comment5 = $getPOS->comment5 ?? "";
        $this->comment6 = $getPOS->comment6 ?? "";

        return view('livewire.purchase-orders')->with([
            'orderedItems' => $this->orderedItems,
            'pos'          => $this->pos,
        ]);
    }

    public function save()
    {
        $this->validate([
            'desc'     => 'nullable|string',
            'comment1' => 'nullable|string',
            'comment2' => 'nullable|string',
            'comment3' => 'nullable|string',
            'comment4' => 'nullable|string',
            'comment5' => 'nullable|string',
            'comment6' => 'nullable|string',
            'model.*'  => 'nullable|string',
        ]);

        $po = po::updateOrCreate(['id' => $this->editor], [
            'supplier_id' => $this->supplier_id,
            'soid' => $this->supplierOrderId,
            'desc'        => $this->desc,
            'comment1'    => $this->comment1,
            'comment2'    => $this->comment2,
            'comment3'    => $this->comment3,
            'comment4'    => $this->comment4,
            'comment5'    => $this->comment5,
            'comment6'    => $this->comment6,
            'status'      => 2,
        ]);

        // Delete existing PurchaseOrders for this PO to avoid duplicates
        PurchaseOrder::where('po_id', $po->id)->delete();

        // Create new PurchaseOrder records for each item
        foreach ($this->orderedItems as $index => $item) {
            PurchaseOrder::create([
                'po_id'   => $po->id,
                'item_id' => $item->item_id,
                'qty'     => $item->qty,
                'price'   => $item->price_rmb,
                'model'   => $this->model[$index] ?? null,
            ]);
        }

        $this->model    = [];
        $this->desc     = '';
        $this->comment1 = '';
        $this->comment2 = '';
        $this->comment3 = '';
        $this->comment4 = '';
        $this->comment5 = '';
        $this->comment6 = '';

        $isUpdate     = $this->editor ? true : false;
        $this->editor = null;

        $this->orderedItems = $this->orderItemService->getItemOrders($this->supplierOrderId)
            ->get();

        session()->flash('success', $isUpdate ? 'Purchase order updated successfully!' : 'Purchase orders created successfully!');
        $this->setSupplierOrderStatusToCreatedPO();
    }

    public function edit($id)
    {
        $this->editor = $id;
        $po           = po::with(['purchaseOrders.item', 'supplier'])->findOrFail($id);

        $this->supplier_id = $po->supplier_id;
        $this->desc     = $po->desc;
        $this->comment1 = $po->comment1;
        $this->comment2 = $po->comment2;
        $this->comment3 = $po->comment3;
        $this->comment4 = $po->comment4;
        $this->comment5 = $po->comment5;
        $this->comment6 = $po->comment6;

        $this->model = $po->purchaseOrders->pluck('model')->toArray();

        // Load orderedItems from the po's PurchaseOrders
        $this->orderedItems = $po->purchaseOrders->map(function ($purchaseOrder) use ($po) {
            return (object) [
                'SUPPID'       => $po->supplier_id,
                'supplierName' => $po->supplier ? ($po->supplier->name ?? 'N/A') : 'N/A',
                'item_id'      => $purchaseOrder->item_id,
                'item_name'    => $purchaseOrder->item ? ($purchaseOrder->item->item_name ?? 'N/A') : 'N/A',
                'qty'          => $purchaseOrder->qty,
                'price_rmb'    => $purchaseOrder->price,
            ];
        });
    }

    public function view($id)
    {
        $this->viewingPo = po::with([
            'purchaseOrders.item.attachments',
            'purchaseOrders.item.itemQualities',
            'supplier',
        ])->findOrFail($id);
    }

    public function closeView()
    {
        $this->viewingPo = null;
    }

    public function close($id)
    {
        $close = po::findOrFail($id);
        $close->update([
            // 0 = open, 1 = created, 2 = closed, 3 = updated
            'status' => 3,
        ]);

        session()->flash('success', 'PO closed successfully');
    }

    public function setSupplierOrderStatusToCreatedPO()
    {
        Supplier_Order::where('id', $this->supplierOrderId)->update([
            'is_po_created' => 1,
        ]);

        // PO::where('soid', $this->supplierOrderId)->update([
        //     'is_po_created' => 1,
        // ]);
    }
}