<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class CollectionImport implements ToCollection
{
    /**
    * @param Collection $collection
    */
    public function collection(Collection $collection)
    {
    	$datas = [];
    	$header = [];
    	$index = 0;
    	// dd($collection);
    	foreach ($collection as $key => $collect) {
    		if ($key == 0) {
    			foreach ($collect as $column) {
    				if (!empty($column)) {
    					$header[] = $column;
    				}
    			}
    		} else if ($key > 1) {
    			foreach ($header as $k => $col) {
    				$datas[$index][$col] = $collect[$k];
    			}
    		}
    	}
        return collect($datas);
    }
}
