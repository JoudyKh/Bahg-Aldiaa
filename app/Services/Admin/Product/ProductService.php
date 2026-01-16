<?php

namespace App\Services\Admin\Product;

use App\Http\Requests\Api\Admin\Product\StoreProductRequest;
use App\Http\Requests\Api\Admin\Product\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Models\Section;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Str;

class ProductService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function store(StoreProductRequest $request, Section $parentSection)
    {
        $data = $request->validated();
        if ($parentSection->parent_id) {
            if ($request->hasFile('image')) {
                $data['image'] = $request->file('image')->storePublicly('products/images', 'public');
            }
            $data['name'] = [
                'ar' => $data['ar_name'],
                'en' => $data['en_name']
            ];
            $data['description'] = [
                'ar' => $data['ar_description'],
                'en' => $data['en_description']
            ];
            $product = $parentSection->products()->create($data);
            $frontendBaseUrl = env('FRONTEND_URL'); 
            $productUrl = $frontendBaseUrl . '/products/preview/' . $parentSection->id . '/' . $product->id;
            $qrCode = QrCode::format('png')
                ->size(250)
                ->style('round')
                ->errorCorrection('H')
                ->generate($productUrl);

            $filename = preg_replace('/[^a-zA-Z0-9]/', '-', $parentSection->id . time() . Str::random(10)) . '.png';
            $qrImagePath = storage_path('app/public/qr_codes/' . $filename);
            $path = storage_path('app/public/qr_codes');

            if (!file_exists($path)) {
                mkdir($path, 0755, true);
            }

            file_put_contents($qrImagePath, $qrCode);
            $qrRelativePath = 'qr_codes/' . $filename;
            $product->update(['qr' => $qrRelativePath]);
            return ProductResource::make($product);
        } else {
            throw new \Exception(__('messages.invalid_section'), 404);
        }

    }

    public function update(UpdateProductRequest $request, $parentSection, Product $product)
    {
        $data = $request->validated();
        if ($parentSection->parent_id) {
            $product = Product::with('section')->find($product->id);
            if ($request->hasFile('image')) {
                $data['image'] = $request->file('image')->storePublicly('products/images', 'public');
                if (Storage::exists("public/$product->image")) {
                    Storage::delete("public/$product->image");
                }
            }
            if (isset($data['ar_name'])) {
                $data['name']['ar'] = $data['ar_name'];
            }
            if (isset($data['en_name'])) {
                $data['name']['en'] = $data['en_name'];
            }
            if (isset($data['ar_description'])) {
                $data['description']['ar'] = $data['ar_description'];
            }
            if (isset($data['en_description'])) {
                $data['description']['en'] = $data['en_description'];
            }
            $product->update($data);
            $product->section()->sync(['parent_id' => $parentSection->id]);
            return ProductResource::make($product);
        } else {
            throw new \Exception(__('messages.invalid_section'), 404);
        }
    }

    public function delete($id, $parentSection, $force = null)
    {
        if ($force) {
            $product = Product::onlyTrashed()->findOrFail($id);
            if (Storage::exists("public/$product->image"))
                Storage::delete("public/$product->image");
            if (Storage::exists("public/$product->qr"))
                Storage::delete("public/$product->qr");
            $product->forceDelete();
        } else {
            $product = Product::where('id', $id)->delete();
        }
        return true;
    }

    public function restore($id)
    {
        $product = Product::withTrashed()->find($id);

        if ($product && $product->trashed()) {
            $product->restore();
            return true;
        }
        throw new \Exception(__('messages.not_found'), 404);
    }
}
