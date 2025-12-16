<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\M_Item;
use App\Http\Requests\StoreM_ItemRequest;
use App\Http\Requests\UpdateM_ItemRequest;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;

class MItemController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('m_items.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    protected function currentUserId()
    {
        return optional(Auth::user())->UserID ?? 0;
    }
    public function store(StoreM_ItemRequest $request)
    {
        DB::transaction(function () use ($request) {
            $user = Auth::user();

            if (!$user) {
                abort(401, 'Login required');
            }

            $userId = $user->UserID;
            // 1️⃣ Save ITEM
            $item = M_Item::create([
                'Item_Code'  => $request->Item_Code,
                'Item_Name'  => $request->Item_Name,
                'JanCD'      => $request->JanCD,
                'MakerName'  => $request->MakerName,
                'Memo'       => $request->Memo,
                'ListPrice'  => $request->ListPrice,
                'SalePrice'  => $request->SalePrice,
                'CreatedDate' => now(),
                'UpdatedDate' => now(),
                'Createdby'  => $userId,
                'Updatedby'  => $userId,
            ]);

            // 2️⃣ Save SKUs
            if ($request->filled('skus')) {
                foreach ($request->skus as $sku) {
                    $item->skus()->create([
                        ...$sku,
                        'CreatedDate' => now(),
                        'UpdatedDate' => now(),
                        'Createdby'  => $userId,
                        'Updatedby'  => $userId,
                    ]);
                }
            }

            // 3️⃣ Save IMAGES ✅ (YOUR CODE GOES HERE)
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $index => $image) {

                    $fileName = uniqid() . '_' . $index . '.' . $image->extension();
                    $path = $image->storeAs(
                        env('ITEM_IMAGE_PATH', 'items'),
                        $fileName,
                        env('ITEM_IMAGE_DISK', 'public')
                    );

                    $item->images()->create([
                        'Image_Name' => $path,
                        'Serial_no'  => $index + 1,
                        'CreatedDate' => now(),
                        'UpdatedDate' => now(),
                        'Createdby'  => $userId,
                        'Updatedby'  => $userId,
                    ]);
                }
            }
        });

        return redirect()->route('items.index')->with('success', 'Item saved');
    }

    /**
     * Display the specified resource.
     */
    public function show(M_Item $m_Item)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(M_Item $m_Item)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateM_ItemRequest $request, M_Item $m_Item)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(M_Item $m_Item)
    {
        //
    }
}
