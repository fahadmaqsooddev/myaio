<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class QuickbooksCustomer extends Model
{
    use HasFactory;

    protected $table = 'quickbooks_customers';

    protected $fillable = [
        'id',
        'user_id',
        'sync_token',
        'display_name',
        'title',
        'given_name',
        'middle_name',
        'family_name',
        'suffix',
        'company_name',
        'print_on_check_name',
        'notes',
        'active',
        'primary_email',
        'mobile',
        'primary_phone',
        'alternate_phone',
        'fax',
        'web_addr',
        'taxable',
        'balance',
        'balance_with_jobs',
        'open_balance_date',
        'preferred_delivery_method',
        'resale_num',
        'gstin',
        'business_number',
        'customer_type_ref',
        'sales_term_ref',
        'payment_method_ref',
        'default_tax_code_ref',
        'ar_account_ref',
        'parent_ref',
        'job',
        'is_project',
        'currency_ref',
        'tax_exemption_reason_id',
        'source',
        'gst_registration_type',
        'fully_qualified_name',
        'level',
        'meta_data',
        'bill_addr',
        'ship_addr',
    ];

    protected $casts = [
        'id' => 'integer',
        'user_id' => 'integer',
        'active' => 'integer',
        'taxable' => 'integer',
        'job' => 'integer',
        'is_project' => 'integer',
        'tax_exemption_reason_id' => 'integer',
        'level' => 'integer',
        'meta_data' => 'array',
        'bill_addr' => 'array',
        'ship_addr' => 'array',
    ];

    protected $dates = [
        'open_balance_date',
    ];

}
