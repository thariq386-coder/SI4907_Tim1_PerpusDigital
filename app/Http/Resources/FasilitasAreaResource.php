<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class FasilitasAreaResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'           => $this->id,
            'kode'         => $this->kode,
            'jenis'        => $this->jenis,
            'nama_area'    => $this->nama_area,
            'nomor_lantai' => $this->nomor_lantai,
            'fasilitas'    => [
                'stopkontak' => $this->stopkontak,
                'wifi'       => $this->wifi,
            ],
            'status'       => $this->status,
        ];
    }
}