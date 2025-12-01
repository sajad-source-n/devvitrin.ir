<?php

namespace App\Livewire\Admin\Products\Content\Upload;

use Illuminate\Http\Request;
use App\Models\Product;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\WebpEncoder;

class Index
{

    public function __invoke(Request $request, $p_code)
    {

        $product = Product::where('p_code', $p_code)->firstOrFail();

        if ($request->hasFile('upload')) {
            $file = $request->file('upload');

            $manager = new ImageManager(new Driver());
            $image = $manager->read($file->getRealPath());

            $encoded = $image->encode(new WebpEncoder(90));

            // مسیر ذخیره: products/{id}/content
            $folder = "products/{$product->id}/content";
            $filename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME) . '-' . time() . ".webp";
            $path = public_path("{$folder}/{$filename}");

            if (!file_exists(dirname($path))) {
                mkdir(dirname($path), 0777, true);
            }

            file_put_contents($path, (string)$encoded);

            return response()->json([
                'uploaded' => true,
                'url' => asset("{$folder}/{$filename}")
            ]);

        }

        return response()->json(['error' => 'No file uploaded'], 400);
    }
}
