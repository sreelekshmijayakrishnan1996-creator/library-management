<?php

namespace App\Exports;

use App\Models\Borrow;
use Maatwebsite\Excel\Concerns\FromCollection;

class BorrowExport implements FromCollection
{
    public function collection()
    {
        return Borrow::with('book', 'member.user')->get();
    }
}