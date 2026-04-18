<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class QuickBooksBalanceSheetReportHeader extends Model
{
    use HasFactory;

    protected $table = 'QuickBooks_balance_sheet_report_headers';

    protected $fillable = [
        'id',
        'user_id',
        'report_name',
        'accounting_standard',
        'no_report_data',
        'report_basis',
        'DEFAULT',
        'summarize_columns_by',
        'DEFAULT',
        'currency',
        'start_period',
        'end_period',
        'time',
        'customer',
        'vendor',
        'department',
        'employee',
        'item',
        'class',
    ];

    protected $casts = [
        'id' => 'integer',
        'user_id' => 'integer',
    ];

    protected $dates = [
        'time',
    ];

}
