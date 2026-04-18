<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class QuickbooksInvoice extends Model
{
    use HasFactory;

    protected $table = 'quickbooks_invoices';

    protected $fillable = [
        'id',
        'user_id',
        'sync_token',
        'doc_number',
        'txn_date',
        'due_date',
        'customer_ref_id',
        'customer_ref_name',
        'currency_ref',
        'total_amount',
        'balance',
        'private_note',
        'email_status',
        'print_status',
        'deposit',
        'allow_online_credit_card_payment',
        'allow_online_ach_payment',
        'apply_tax_after_discount',
        'global_tax_calculation',
        'customer_memo',
        'bill_email',
        'bill_addr',
        'ship_addr',
        'meta_data',
        'custom_fields',
        'txn_tax_detail',
        'linked_txn',
        'line_items',
        'project_ref',
        'department_ref',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $casts = [
        'id' => 'integer',
        'user_id' => 'integer',
        'allow_online_credit_card_payment' => 'integer',
        'allow_online_ach_payment' => 'integer',
        'apply_tax_after_discount' => 'integer',
        'bill_email' => 'array',
        'bill_addr' => 'array',
        'ship_addr' => 'array',
        'meta_data' => 'array',
        'custom_fields' => 'array',
        'txn_tax_detail' => 'array',
        'linked_txn' => 'array',
        'line_items' => 'array',
        'project_ref' => 'array',
        'department_ref' => 'array',
    ];

    protected $dates = [
        'txn_date',
        'due_date',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

}
