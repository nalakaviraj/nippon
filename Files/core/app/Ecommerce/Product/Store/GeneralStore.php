<?php

namespace App\Ecommerce\Product\Store;

use App\Models\ProductDownloadableFile;

class GeneralStore extends StoreManager
{

    public function finalizeData($product)
    {
        if (array_key_exists('schedule', $this->formattedData)) {
            $this->formattedData['sale_is_scheduled']   = $this->formattedData['schedule'] ? 1 : 0;
            $this->formattedData['schedule_sale_start'] = $this->formattedData['schedule'] ? $this->formattedData['start_time'] : null;
            $this->formattedData['schedule_sale_end']   = $this->formattedData['schedule'] ? $this->formattedData['end_time'] : null;
            unset($this->formattedData['schedule'], $this->formattedData['start_time'], $this->formattedData['end_time']);
        }
        $this->formattedData['show_tax'] = $this->formattedData['show_tax'] ? 1 : 0;

        if (array_key_exists('downloadable_file', $this->formattedData)) {
            foreach ($this->formattedData['downloadable_file'] ?? [] as $file) {
                try {
                    $fileName = fileUploader($file, getFilePath('downloadableProduct'), getFileSize('downloadableProduct'));
                } catch (\Exception $exp) {
                    continue;
                }
                $downloadableFile             = new ProductDownloadableFile();
                $downloadableFile->product_id = $product->id;
                $downloadableFile->file_path  = $fileName;
                $downloadableFile->save();
            }
            unset($this->formattedData['downloadable_file']);
        }
    }

}
