<?php

function t(string $key): string {
    $language = $GLOBALS['app_language'] ?? 'en';

    $translations = [
        'en' => [
            'add_to_purchase' => 'Add to Purchase',
            'product' => 'Product',
            'cost' => 'Cost',
            'subtotal' => 'Subtotal',
            'total' => 'Total',
            'select_supplier' => 'Select supplier',
            'auto_generated_empty' => 'Auto-generated if empty',
            'please_select_product' => 'Please select a product',
            'unit_cost' => 'Unit Cost',
            'purchase_items' => 'Purchase Items',
            'purchase_date' => 'Purchase Date',
            'reference_number' => 'Reference Number',
            'create_purchase' => 'Create Purchase',
            'search_customers' => 'Search customers...',
            'search_suppliers' => 'Search suppliers...',
            'search_name_email' => 'Search name or email...',
            'all' => 'All',
            'save_customer' => 'Save Customer',
            'save_supplier' => 'Save Supplier',
            'company_name' => 'Company Name',
            'contact_person' => 'Contact Person',
            'website' => 'Website',
            'first_name' => 'First Name',
            'last_name' => 'Last Name',
            'role' => 'Role',
            'select_role' => 'Select Role',
            'password' => 'Password',
            'confirm_password' => 'Confirm Password',
            'create_user' => 'Create User',
            'add_customer' => 'Add Customer',
            'add_supplier' => 'Add Supplier',
            'add_user' => 'Add User',
            'dashboard' => 'Dashboard',
            'products' => 'Products',
            'suppliers' => 'Suppliers',
            'categories' => 'Categories',
            'inventory' => 'Inventory',
            'sales' => 'Sales',
            'purchases' => 'Purchases',
            'total_purchases' => 'Total Purchases',
            'daily_purchases' => 'Daily Purchases',
            'top_suppliers' => 'Top Suppliers',
            'customers' => 'Customers',
            'reports' => 'Reports',
            'users' => 'Users',
            'settings' => 'Settings',
            'profile' => 'Profile',
            'logout' => 'Logout',
            'business_workspace' => 'BUSINESS WORKSPACE',
            'notifications' => 'Notifications',
            'no_notifications' => 'No new notifications',
            'business_settings' => 'Business Settings',
            'business_name' => 'Business Name',
            'address' => 'Address',
            'phone' => 'Phone',
            'email' => 'Email',
            'tax_number' => 'Tax Number',
            'currency' => 'Currency',
            'currency_conversion' => 'Currency Conversion',
            'current_currency' => 'Current Currency',
            'target_currency' => 'Target Currency',
            'exchange_rate' => 'Exchange Rate',
            'preview_conversion' => 'Preview Conversion',
            'confirm_conversion' => 'Confirm Conversion',
            'conversion_warning' => 'This action converts existing financial records and cannot be casually reversed.',
            'no_conversion_yet' => 'No currency conversion has been performed yet.',
            'select_target_currency' => 'Select target currency',
            'conversion_history' => 'Conversion History',
            'display_language' => 'Display Language',
            'language_applies' => 'This language applies to all users in this business.',
            'save_changes' => 'Save Changes',
            'all_rights_reserved' => 'All rights reserved.',
            'total_products' => 'Total Products',
            'today_sales' => "Today's Sales",
            'inventory_value' => 'Inventory Value',
            'low_stock' => 'Low Stock',
            'yesterday' => 'vs yesterday',
            'sales_overview' => 'Sales Overview (Last 30 Days)',
            'view_reports' => 'View Reports',
            'low_stock_alerts' => 'Low Stock Alerts',
            'no_low_stock' => 'No low stock items',
            'top_selling_products' => 'Top Selling Products',
            'product' => 'Product',
            'quantity_sold' => 'Qty Sold',
            'revenue' => 'Revenue',
            'no_sales_data' => 'No sales data yet',
            'recent_activity' => 'Recent Activity',
            'no_recent_activity' => 'No recent activity',
            'by' => 'by',
            'sales_chart_label' => 'Sales',
            'manage_categories' => 'Manage Categories',
            'add_category' => 'Add Category',
            'category_name' => 'Name',
            'category_description' => 'Description',
            'category_products' => 'Products',
            'category_actions' => 'Actions',
            'no_categories' => 'No categories found',
            'delete_category_confirm' => 'Delete this category?',
            'cancel' => 'Cancel',
            'save' => 'Save',
            'edit_category' => 'Edit Category',
            'update' => 'Update',
            'out_of_stock' => 'Out of Stock',
            'search_inventory' => 'Search inventory...',
            'stock_movements' => 'Stock Movements',
            'current_stock' => 'Current Stock',
            'minimum_stock' => 'Min Stock',
            'ok' => 'OK',
            'adjust' => 'Adjust',
            'adjust_stock' => 'Adjust Stock',
            'adjustment_type' => 'Adjustment Type',
            'add_stock' => 'Add Stock (+)',
            'remove_stock' => 'Remove Stock (-)',
            'quantity' => 'Quantity',
            'reason' => 'Reason',
            'stock_reason_placeholder' => 'e.g. Damaged goods, donation...',
            'stock_movements_title' => 'Stock Movements',
            'search_reference_product' => 'Search reference or product...',
            'back_inventory' => 'Back to Inventory',
            'date' => 'Date',
            'type' => 'Type',
            'reference' => 'Reference',
            'user' => 'User',
            'no_stock_movements' => 'No stock movements found',
            'stock_in' => 'In',
            'stock_out' => 'Out',
            'invoice_customer_search' => 'Invoice # or customer...',
            'all_status' => 'All Status',
            'completed' => 'Completed',
            'pending' => 'Pending',
            'cancelled' => 'Cancelled',
            'new_sale' => 'New Sale',
            'invoice_number' => 'Invoice #',
            'customer' => 'Customer',
            'total' => 'Total',
            'walk_in' => 'Walk-in',
            'no_sales_found' => 'No sales found',
            'add_items' => 'Add Items',
            'select_product' => 'Select Product',
            'choose_product' => 'Choose a product...',
            'add_to_sale' => 'Add to Sale',
            'sale_items' => 'Sale Items',
            'price' => 'Price',
            'subtotal' => 'Subtotal',
            'sale_details' => 'Sale Details',
            'walk_in_customer' => 'Walk-in Customer',
            'sale_date' => 'Sale Date',
            'notes' => 'Notes',
            'complete_sale' => 'Complete Sale',
            'sale' => 'Sale',
            'unit_price' => 'Unit Price',
            'qty' => 'Qty',
            'back_to_sales' => 'Back to Sales',
            'print_invoice' => 'Print Invoice',
            'invoice' => 'Invoice',
            'sales_invoice' => 'Sales Invoice',
            'back_to_sale' => 'Back to Sale',
            'bill_to' => 'Bill To',
            'invoice_details' => 'Invoice Details',
            'date' => 'Date',
            'status' => 'Status',
            'item' => 'Item',
            'discount' => 'Discount',
            'tax' => 'Tax',
            'grand_total' => 'Grand Total',
            'thank_you' => 'Thank you for your business!',

            'select_product_alert' => 'Please select a product',
            'insufficient_stock_alert' => 'Insufficient stock! Available: ',





            'search_products' => 'Search products...',
            'all_categories' => 'All Categories',
            'all_status' => 'All Status',
            'active' => 'Active',
            'inactive' => 'Inactive',
            'add_product' => 'Add Product',
            'edit_product' => 'Edit Product',
            'product_name' => 'Product Name',
            'select_category' => 'Select category',
            'barcode' => 'Barcode',
            'purchase_price' => 'Purchase Price',
            'selling_price' => 'Selling Price',
            'initial_stock' => 'Initial Stock',
            'minimum_stock_level' => 'Minimum Stock Level',
            'product_image' => 'Product Image',
            'description' => 'Description',
            'save_product' => 'Save Product',
            'update_product' => 'Update Product',
            'product_details' => 'Product Details',
            'total_sold' => 'Total Sold',
            'total_purchased' => 'Total Purchased',
            'view_inventory' => 'View Inventory',
            'manage_products_description' => 'Manage your products, prices and stock levels.',
            'sku' => 'SKU',
            'stock' => 'Stock',
            'price' => 'Price',
            'actions' => 'Actions',
            'company' => 'Company',
            'contact' => 'Contact',
            'no_suppliers_found' => 'No suppliers found',
            'edit_supplier' => 'Edit Supplier',
            'supplier_details' => 'Supplier Details',
            'update_supplier' => 'Update Supplier',
            'back' => 'Back',
            'edit' => 'Edit',
            'name' => 'Name',
            'joined' => 'Joined',
            'no_customers_found' => 'No customers found',
            'delete_product' => 'Delete this product?',
            'no_products_found' => 'No products found',
            'search_purchases' => 'Reference # or supplier...',
            'supplier' => 'Supplier',
            'new_purchase' => 'New Purchase',
            'ordered' => 'Ordered',
            'partial' => 'Partial',
            'received' => 'Received',
            'receive' => 'Receive',
            'receive_purchase_confirm' => 'Mark this purchase as fully received?',
            'cancel_purchase_confirm' => 'Cancel this purchase?',
            'no_purchases_found' => 'No purchases found',
            'sales_report' => 'Sales Report',
            'total_sales' => 'Total Sales',
            'total_orders' => 'Total Orders',
            'avg_order' => 'Average Order',
            'total_items' => 'Total Items',
            'daily_sales' => 'Daily Sales',
            'top_products' => 'Top Products',
            'sales_by_category' => 'Sales by Category',
            'category' => 'Category',
            'uncategorized' => 'Uncategorized',
            'sales_report_description' => 'View sales trends, revenue breakdowns, and top products.',
            'purchase_report' => 'Purchase Report',
            'purchase_report_description' => 'Track purchase orders, supplier performance, and costs.',
            'stock_report' => 'Stock Report',
            'stock_value' => 'Stock Value',
            'low_stock_items' => 'Low Stock Items',
            'movements_today' => 'Movements Today',
            'minimum' => 'Minimum',
            'all_stock_healthy' => 'All stock levels healthy',
            'recent_stock_movements' => 'Recent Stock Movements',
            'na' => 'N/A',
            'stock_report_description' => 'Monitor stock levels, valuations, and movement history',
            'purchase_details' => 'Purchase Details',
            'received_quantity' => 'Received Quantity',
            'back_to_purchases' => 'Back to Purchases',


        ],
        'rw' => [
            'add_to_purchase' => 'Ongeraho mu byo ugura',
            'product' => 'Igicuruzwa',
            'cost' => 'Igiciro',
            'subtotal' => 'Igiteranyo cy’agace',
            'total' => 'Igiteranyo',
            'select_supplier' => 'Hitamo utanga ibicuruzwa',
            'auto_generated_empty' => 'Yikora iyo usize ubusa',
            'please_select_product' => 'Banza uhitemo igicuruzwa',
            'unit_cost' => 'Igiciro kuri kimwe',
            'purchase_items' => 'Ibicuruzwa byaguzwe',
            'purchase_date' => 'Itariki yo kugura',
            'reference_number' => 'Nomero y’inyandiko',
            'create_purchase' => 'Kora igikorwa cyo kugura',
            'search_customers' => 'Shakisha abakiriya...',
            'search_suppliers' => 'Shakisha abatanga ibicuruzwa...',
            'search_name_email' => 'Shakisha izina cyangwa imeri...',
            'all' => 'Byose',
            'save_customer' => 'Bika umukiriya',
            'save_supplier' => 'Bika utanga ibicuruzwa',
            'company_name' => 'Izina ry’ikigo',
            'contact_person' => 'Umuntu wo kuvugana na we',
            'website' => 'Urubuga',
            'first_name' => 'Izina rya mbere',
            'last_name' => 'Izina ry’umuryango',
            'role' => 'Uruhare',
            'select_role' => 'Hitamo uruhare',
            'password' => 'Ijambo ry’ibanga',
            'confirm_password' => 'Emeza ijambo ry’ibanga',
            'create_user' => 'Ongeraho ukoresha',
            'add_customer' => 'Ongeramo umukiriya',
            'add_supplier' => 'Ongeramo umuhereza',
            'add_user' => 'Ongeramo ukoresha',
            'dashboard' => 'Incamake',
            'products' => 'Ibicuruzwa',
            'suppliers' => 'Abatanga ibicuruzwa',
            'categories' => 'Amatsinda y’ibicuruzwa',
            'inventory' => 'Ububiko',
            'sales' => 'Ibyagurishijwe',
            'purchases' => 'Ibyaguzwe',
            'total_purchases' => "Amafaranga yose yakoreshejwe mu kugura",
            'daily_purchases' => "Ibyaguzwe buri munsi",
            'top_suppliers' => "Abatanga ibicuruzwa bakomeye",
            'customers' => 'Abakiriya',
            'reports' => 'Raporo',
            'users' => 'Abakoresha',
            'settings' => 'Igenamiterere',
            'profile' => 'Umwirondoro',
            'logout' => 'Gusohoka',
            'business_workspace' => 'AHO UBUCURUZI BUKORERA',
            'notifications' => 'Ubutumwa bw\'imenyesha',
            'no_notifications' => 'Nta butumwa bushya bw\'imenyesha',
            'business_settings' => 'Igenamiterere ry\'ubucuruzi',
            'business_name' => 'Izina ry\'ubucuruzi',
            'address' => 'Aderesi',
            'phone' => 'Telefoni',
            'email' => 'Imeyili',
            'tax_number' => 'Nimero y\'umusoro',
            'currency' => 'Ifaranga',
            'currency_conversion' => 'Guhindura ifaranga',
            'current_currency' => 'Ifaranga rikoreshwa ubu',
            'target_currency' => 'Ifaranga rishya',
            'exchange_rate' => 'Igipimo cy’ivunjisha',
            'preview_conversion' => 'Banza urebe uko bizahinduka',
            'confirm_conversion' => 'Emeza ihindurwa',
            'conversion_warning' => 'Iki gikorwa gihindura amafaranga ari mu nyandiko z’ubucuruzi kandi kigomba kwemezwa witonze.',
            'no_conversion_yet' => 'Nta ihindurwa ry’ifaranga rirakorwa.',
            'select_target_currency' => 'Hitamo ifaranga rishya',
            'conversion_history' => 'Amateka y’ihindurwa ry’ifaranga',
            'display_language' => 'Ururimi rugaragara',
            'language_applies' => 'Uru rurimi rukoreshwa n\'abakoresha bose b\'ubu bucuruzi.',
            'save_changes' => 'Bika impinduka',
            'all_rights_reserved' => 'Uburenganzira bwose burabitswe.',
            'total_products' => 'Ibicuruzwa byose',
            'today_sales' => 'Ibyagurishijwe uyu munsi',
            'inventory_value' => 'Agaciro k\'ibiri mu bubiko',
            'low_stock' => 'Ibicuruzwa biri hafi gushira',
            'yesterday' => 'ugereranyije n\'ejo',
            'sales_overview' => 'Incamake y\'ibicuruzwa byagurishijwe (iminsi 30 ishize)',
            'view_reports' => 'Reba raporo',
            'low_stock_alerts' => 'Imenyesha ry\'ibicuruzwa biri hafi gushira',
            'no_low_stock' => 'Nta bicuruzwa biri hafi gushira',
            'top_selling_products' => 'Ibicuruzwa byagurishijwe cyane',
            'product' => 'Igicuruzwa',
            'quantity_sold' => 'Ingano yagurishijwe',
            'revenue' => 'Amafaranga yinjijwe',
            'no_sales_data' => 'Nta makuru y\'ibyagurishijwe arahari',
            'recent_activity' => 'Ibikorwa biheruka',
            'no_recent_activity' => 'Nta gikorwa giheruka',
            'by' => 'byakozwe na',
            'sales_chart_label' => 'Ibyagurishijwe',
            'manage_categories' => 'Genzura amatsinda yibicuruzwa',
            'add_category' => 'Ongeraho itsinda',
            'category_name' => 'Izina',
            'category_description' => 'Ibisobanuro',
            'category_products' => 'Ibicuruzwa',
            'category_actions' => 'Ibikorwa',
            'no_categories' => 'Nta matsinda ahari',
            'delete_category_confirm' => 'Urashaka gusiba iri tsinda?',
            'cancel' => 'Kureka',
            'save' => 'Bika',
            'edit_category' => 'Hindura itsinda',
            'update' => 'Vugurura',
            'out_of_stock' => 'Byashize mu bubiko',
            'search_inventory' => 'Shakisha mu bubiko...',
            'stock_movements' => 'Impinduka z\'ububiko',
            'current_stock' => 'Ibiri mu bubiko ubu',
            'minimum_stock' => 'Ingano ntarengwa',
            'ok' => 'Ni byiza',
            'adjust' => 'Hindura',
            'adjust_stock' => 'Hindura ibiri mu bubiko',
            'adjustment_type' => 'Ubwoko bw\'ihinduka',
            'add_stock' => 'Ongeramo ibicuruzwa (+)',
            'remove_stock' => 'Kuramo ibicuruzwa (-)',
            'quantity' => 'Ingano',
            'reason' => 'Impamvu',
            'stock_reason_placeholder' => 'Urugero: Ibicuruzwa byangiritse, impano...',
            'stock_movements_title' => 'Impinduka z\'ububiko',
            'search_reference_product' => 'Shakisha kode cyangwa igicuruzwa...',
            'back_inventory' => 'Subira ku bubiko',
            'date' => 'Itariki',
            'type' => 'Ubwoko',
            'reference' => 'Kode',
            'user' => 'Ukoresha',
            'no_stock_movements' => 'Nta mpinduka z\'ububiko zihari',
            'stock_in' => 'Byinjijwe',
            'stock_out' => 'Byasohotse',
            'invoice_customer_search' => 'Nimero ya fagitire cyangwa umukiriya...',
            'all_status' => 'Imiterere yose',
            'completed' => 'Byarangiye',
            'pending' => 'Bitegereje',
            'cancelled' => 'Byahagaritswe',
            'new_sale' => 'Igurisha rishya',
            'invoice_number' => 'Nimero ya fagitire',
            'customer' => 'Umukiriya',
            'total' => 'Igiteranyo',
            'walk_in' => 'Umukiriya utanditswe',
            'no_sales_found' => 'Nta byagurishijwe bibonetse',
            'add_items' => 'Ongeramo ibicuruzwa',
            'select_product' => 'Hitamo igicuruzwa',
            'choose_product' => 'Hitamo igicuruzwa...',
            'add_to_sale' => 'Ongeraho mu igurisha',
            'sale_items' => 'Ibicuruzwa bigurishwa',
            'price' => 'Igiciro',
            'subtotal' => 'Igiteranyo cy\'agateganyo',
            'sale_details' => 'Ibisobanuro by\'igurisha',
            'walk_in_customer' => 'Umukiriya utanditswe',
            'sale_date' => 'Itariki y\'igurisha',
            'notes' => 'Icyitonderwa',
            'complete_sale' => 'Rangiza igurisha',
            'sale' => 'Igurisha',
            'unit_price' => 'Igiciro kuri kimwe',
            'qty' => 'Ingano',
            'back_to_sales' => 'Subira ku byagurishijwe',
            'print_invoice' => 'Capisha fagitire',
            'invoice' => 'Fagitire',
            'sales_invoice' => 'Fagitire y\'igurisha',
            'back_to_sale' => 'Subira ku igurisha',
            'bill_to' => 'Bishyurwe na',
            'invoice_details' => 'Ibisobanuro bya fagitire',
            'date' => 'Itariki',
            'status' => 'Imiterere',
            'item' => 'Igicuruzwa',
            'discount' => 'Igabanyirizwa',
            'tax' => 'Umusoro',
            'grand_total' => 'Igiteranyo rusange',
            'thank_you' => 'Murakoze gukorana natwe!',

            'select_product_alert' => 'Banza uhitemo igicuruzwa',
            'insufficient_stock_alert' => 'Ibicuruzwa biri mu bubiko ntibihagije! Ibisigaye: ',





            'search_products' => 'Shakisha ibicuruzwa...',
            'all_categories' => 'Amatsinda yose',
            'all_status' => 'Imiterere yose',
            'active' => 'Gikora',
            'inactive' => 'Kidakora',
            'add_product' => 'Ongeraho igicuruzwa',
            'edit_product' => 'Hindura igicuruzwa',
            'product_name' => "Izina ry'igicuruzwa",
            'select_category' => 'Hitamo itsinda',
            'barcode' => "Kode y'ibicuruzwa",
            'purchase_price' => 'Igiciro cyo kugura',
            'selling_price' => 'Igiciro cyo kugurisha',
            'initial_stock' => "Umubare w'ibicuruzwa utangiriraho",
            'minimum_stock_level' => "Umubare ntarengwa w'ibicuruzwa",
            'product_image' => "Ifoto y'igicuruzwa",
            'description' => 'Ibisobanuro',
            'save_product' => 'Bika igicuruzwa',
            'update_product' => 'Vugurura igicuruzwa',
            'product_details' => "Ibisobanuro by'igicuruzwa",
            'total_sold' => "Umubare w'ibyagurishijwe",
            'total_purchased' => "Umubare w'ibyaguzwe",
            'view_inventory' => 'Reba ububiko',
            'manage_products_description' => "Genzura ibicuruzwa byawe, ibiciro n'imibare y'ibiri mu bubiko.",
            'sku' => 'Kode y\'igicuruzwa',
            'stock' => 'Ububiko',
            'price' => 'Igiciro',
            'actions' => 'Ibikorwa',
            'company' => 'Ikigo',
            'contact' => 'Uwo twavugana',
            'no_suppliers_found' => 'Nta bahereza babonetse',
            'edit_supplier' => 'Hindura umuherereza',
            'supplier_details' => "Ibisobanuro by'umuhereza",
            'update_supplier' => 'Vugurura umuhereza',
            'back' => 'Subira inyuma',
            'edit' => 'Hindura',
            'name' => 'Izina',
            'joined' => 'Itariki yinjiyeho',
            'no_customers_found' => 'Nta bakiriya babonetse',
            'delete_product' => 'Urashaka gusiba iki gicuruzwa?',
            'no_products_found' => 'Nta bicuruzwa byabonetse',
            'sales_report' => "Raporo y'ibyagurishijwe",
            'total_sales' => "Amafaranga yose y'ibyagurishijwe",
            'total_orders' => "Umubare w'ibicuruzwa byagurishijwe",
            'avg_order' => "Impuzandengo y'igicuruzwa cyagurishijwe",
            'total_items' => "Umubare w'ibicuruzwa",
            'daily_sales' => "Ibyagurishijwe buri munsi",
            'top_products' => "Ibicuruzwa byagurishijwe cyane",
            'sales_by_category' => "Ibyagurishijwe hakurikijwe amatsinda",
            'category' => 'Itsinda',
            'uncategorized' => 'Ibitarashyizwe mu itsinda',
            'sales_report_description' => "Reba uko ibyagurishijwe bihinduka, amafaranga yinjijwe n'ibicuruzwa byagurishijwe cyane.",
            'purchase_report' => "Raporo y'ibyo twaguze",
            'purchase_report_description' => "Kurikirana ibyo wategetse kugura, imikorere y'abatanga ibicuruzwa n'ibiciro.",
            'stock_report' => "Raporo y'ububiko",
            'stock_value' => "Agaciro k'ibiri mu bubiko",
            'low_stock_items' => "Ibicuruzwa biri hafi gushira",
            'movements_today' => "Ibyahindutse mu bubiko uyu munsi",
            'minimum' => "Ingano ntarengwa",
            'all_stock_healthy' => "Ibicuruzwa byose biri ku rwego rwiza mu bubiko",
            'recent_stock_movements' => "Ibyahindutse mu bubiko vuba aha",
            'na' => 'Ntabwo bihari',
            'stock_report_description' => "Kurikirana ingano y'ibicuruzwa biri mu bubiko, agaciro kabyo n'amateka y'ihinduka ry'ububiko.",
            'purchase_details' => 'Ibisobanuro ku byo twaguze',
            'received_quantity' => 'Ingano yakiriwe',
            'back_to_purchases' => 'Subira ku byo twaguze',



        ],
        'fr' => [
            'add_to_purchase' => 'Ajouter à l’achat',
            'product' => 'Produit',
            'cost' => 'Coût',
            'subtotal' => 'Sous-total',
            'total' => 'Total',
            'select_supplier' => 'Sélectionner un fournisseur',
            'auto_generated_empty' => 'Généré automatiquement si vide',
            'please_select_product' => 'Veuillez sélectionner un produit',
            'unit_cost' => 'Coût unitaire',
            'purchase_items' => 'Articles achetés',
            'purchase_date' => 'Date d’achat',
            'reference_number' => 'Numéro de référence',
            'create_purchase' => 'Créer un achat',
            'search_customers' => 'Rechercher des clients...',
            'search_suppliers' => 'Rechercher des fournisseurs...',
            'search_name_email' => 'Rechercher par nom ou e-mail...',
            'all' => 'Tous',
            'save_customer' => 'Enregistrer le client',
            'save_supplier' => 'Enregistrer le fournisseur',
            'company_name' => 'Nom de l’entreprise',
            'contact_person' => 'Personne à contacter',
            'website' => 'Site web',
            'first_name' => 'Prénom',
            'last_name' => 'Nom de famille',
            'role' => 'Rôle',
            'select_role' => 'Sélectionner un rôle',
            'password' => 'Mot de passe',
            'confirm_password' => 'Confirmer le mot de passe',
            'create_user' => 'Créer un utilisateur',
            'add_customer' => 'Ajouter un client',
            'add_supplier' => 'Ajouter un fournisseur',
            'add_user' => 'Ajouter un utilisateur',
            'dashboard' => 'Tableau de bord',
            'products' => 'Produits',
            'suppliers' => 'Fournisseurs',
            'categories' => 'Catégories',
            'inventory' => 'Stock',
            'sales' => 'Ventes',
            'purchases' => 'Achats',
            'total_purchases' => 'Total des achats',
            'daily_purchases' => 'Achats quotidiens',
            'top_suppliers' => 'Meilleurs fournisseurs',
            'customers' => 'Clients',
            'reports' => 'Rapports',
            'users' => 'Utilisateurs',
            'settings' => 'Paramètres',
            'profile' => 'Profil',
            'logout' => 'Déconnexion',
            'business_workspace' => 'ESPACE COMMERCIAL',
            'notifications' => 'Notifications',
            'no_notifications' => 'Aucune nouvelle notification',
            'business_settings' => 'Paramètres de l’entreprise',
            'business_name' => 'Nom de l’entreprise',
            'address' => 'Adresse',
            'phone' => 'Téléphone',
            'email' => 'E-mail',
            'tax_number' => 'Numéro fiscal',
            'currency' => 'Devise',
            'currency_conversion' => 'Conversion de devise',
            'current_currency' => 'Devise actuelle',
            'target_currency' => 'Nouvelle devise',
            'exchange_rate' => 'Taux de change',
            'preview_conversion' => 'Prévisualiser la conversion',
            'confirm_conversion' => 'Confirmer la conversion',
            'conversion_warning' => 'Cette action convertit les données financières existantes et doit être confirmée avec attention.',
            'no_conversion_yet' => 'Aucune conversion de devise n’a encore été effectuée.',
            'select_target_currency' => 'Sélectionner la nouvelle devise',
            'conversion_history' => 'Historique des conversions',
            'display_language' => 'Langue d’affichage',
            'language_applies' => 'Cette langue s’applique à tous les utilisateurs de cette entreprise.',
            'save_changes' => 'Enregistrer les modifications',
            'all_rights_reserved' => 'Tous droits réservés.',
            'total_products' => 'Nombre total de produits',
            'today_sales' => 'Ventes du jour',
            'inventory_value' => 'Valeur du stock',
            'low_stock' => 'Stock faible',
            'yesterday' => 'par rapport à hier',
            'sales_overview' => 'Aperçu des ventes (30 derniers jours)',
            'view_reports' => 'Voir les rapports',
            'low_stock_alerts' => 'Alertes de stock faible',
            'no_low_stock' => 'Aucun produit en stock faible',
            'top_selling_products' => 'Produits les plus vendus',
            'product' => 'Produit',
            'quantity_sold' => 'Quantité vendue',
            'revenue' => 'Chiffre d’affaires',
            'no_sales_data' => 'Aucune donnée de vente pour le moment',
            'recent_activity' => 'Activité récente',
            'no_recent_activity' => 'Aucune activité récente',
            'by' => 'par',
            'sales_chart_label' => 'Ventes',
            'manage_categories' => 'Gérer les catégories',
            'add_category' => 'Ajouter une catégorie',
            'category_name' => 'Nom',
            'category_description' => 'Description',
            'category_products' => 'Produits',
            'category_actions' => 'Actions',
            'no_categories' => 'Aucune catégorie trouvée',
            'delete_category_confirm' => 'Supprimer cette catégorie ?',
            'cancel' => 'Annuler',
            'save' => 'Enregistrer',
            'edit_category' => 'Modifier la catégorie',
            'update' => 'Mettre à jour',
            'out_of_stock' => 'Rupture de stock',
            'search_inventory' => 'Rechercher dans le stock...',
            'stock_movements' => 'Mouvements de stock',
            'current_stock' => 'Stock actuel',
            'minimum_stock' => 'Stock minimum',
            'ok' => 'OK',
            'adjust' => 'Ajuster',
            'adjust_stock' => 'Ajuster le stock',
            'adjustment_type' => 'Type d’ajustement',
            'add_stock' => 'Ajouter du stock (+)',
            'remove_stock' => 'Retirer du stock (-)',
            'quantity' => 'Quantité',
            'reason' => 'Motif',
            'stock_reason_placeholder' => 'Ex. : marchandises endommagées, don...',
            'stock_movements_title' => 'Mouvements de stock',
            'search_reference_product' => 'Rechercher une référence ou un produit...',
            'back_inventory' => 'Retour au stock',
            'date' => 'Date',
            'type' => 'Type',
            'reference' => 'Référence',
            'user' => 'Utilisateur',
            'no_stock_movements' => 'Aucun mouvement de stock trouvé',
            'stock_in' => 'Entrée',
            'stock_out' => 'Sortie',
            'invoice_customer_search' => 'N° de facture ou client...',
            'all_status' => 'Tous les statuts',
            'completed' => 'Terminé',
            'pending' => 'En attente',
            'cancelled' => 'Annulé',
            'new_sale' => 'Nouvelle vente',
            'invoice_number' => 'N° de facture',
            'customer' => 'Client',
            'total' => 'Total',
            'walk_in' => 'Client de passage',
            'no_sales_found' => 'Aucune vente trouvée',
            'add_items' => 'Ajouter des articles',
            'select_product' => 'Sélectionner un produit',
            'choose_product' => 'Choisissez un produit...',
            'add_to_sale' => 'Ajouter à la vente',
            'sale_items' => 'Articles de la vente',
            'price' => 'Prix',
            'subtotal' => 'Sous-total',
            'sale_details' => 'Détails de la vente',
            'walk_in_customer' => 'Client de passage',
            'sale_date' => 'Date de vente',
            'notes' => 'Notes',
            'complete_sale' => 'Finaliser la vente',
            'sale' => 'Vente',
            'unit_price' => 'Prix unitaire',
            'qty' => 'Qté',
            'back_to_sales' => 'Retour aux ventes',
            'print_invoice' => 'Imprimer la facture',
            'invoice' => 'Facture',
            'sales_invoice' => 'Facture de vente',
            'back_to_sale' => 'Retour à la vente',
            'bill_to' => 'Facturer à',
            'invoice_details' => 'Détails de la facture',
            'status' => 'Statut',
            'item' => 'Article',
            'discount' => 'Remise',
            'tax' => 'Taxe',
            'grand_total' => 'Total général',
            'thank_you' => 'Merci de votre confiance !',
            'select_product_alert' => 'Veuillez sélectionner un produit',
            'insufficient_stock_alert' => 'Stock insuffisant ! Disponible : ',
            'search_products' => 'Rechercher des produits...',
            'all_categories' => 'Toutes les catégories',
            'active' => 'Actif',
            'inactive' => 'Inactif',
            'add_product' => 'Ajouter un produit',
            'edit_product' => 'Modifier le produit',
            'product_name' => 'Nom du produit',
            'select_category' => 'Sélectionner une catégorie',
            'barcode' => 'Code-barres',
            'purchase_price' => "Prix d'achat",
            'selling_price' => 'Prix de vente',
            'initial_stock' => 'Stock initial',
            'minimum_stock_level' => 'Niveau de stock minimum',
            'product_image' => 'Image du produit',
            'description' => 'Description',
            'save_product' => 'Enregistrer le produit',
            'update_product' => 'Mettre à jour le produit',
            'product_details' => 'Détails du produit',
            'total_sold' => 'Total vendu',
            'total_purchased' => 'Total acheté',
            'view_inventory' => "Voir l'inventaire",
            'manage_products_description' => 'Gérez vos produits, vos prix et vos niveaux de stock.',
            'sku' => 'Référence (SKU)',
            'stock' => 'Stock',
            'actions' => 'Actions',
            'company' => 'Entreprise',
            'contact' => 'Contact',
            'no_suppliers_found' => 'Aucun fournisseur trouvé',
            'edit_supplier' => 'Modifier le fournisseur',
            'supplier_details' => 'Détails du fournisseur',
            'update_supplier' => 'Mettre à jour le fournisseur',
            'back' => 'Retour',
            'edit' => 'Modifier',
            'name' => 'Nom',
            'joined' => "Date d'inscription",
            'no_customers_found' => 'Aucun client trouvé',
            'delete_product' => 'Supprimer ce produit ?',
            'no_products_found' => 'Aucun produit trouvé',
            'search_purchases' => 'N° de référence ou fournisseur...',
            'supplier' => 'Fournisseur',
            'new_purchase' => 'Nouvel achat',
            'ordered' => 'Commandé',
            'partial' => 'Partiel',
            'received' => 'Reçu',
            'receive' => 'Réceptionner',
            'receive_purchase_confirm' => 'Confirmer la réception complète de cet achat ?',
            'cancel_purchase_confirm' => 'Annuler cet achat ?',
            'no_purchases_found' => 'Aucun achat trouvé',
            'sales_report' => 'Rapport des ventes',
            'total_sales' => 'Ventes totales',
            'total_orders' => 'Nombre total de commandes',
            'avg_order' => 'Valeur moyenne des commandes',
            'total_items' => 'Nombre total d’articles',
            'daily_sales' => 'Ventes quotidiennes',
            'top_products' => 'Meilleurs produits',
            'sales_by_category' => 'Ventes par catégorie',
            'category' => 'Catégorie',
            'uncategorized' => 'Non catégorisé',
            'sales_report_description' => 'Consultez les tendances des ventes, les revenus et les produits les plus vendus.',
            'purchase_report' => 'Rapport des achats',
            'purchase_report_description' => 'Suivez les commandes d’achat, les performances des fournisseurs et les coûts.',
            'stock_report' => 'Rapport du stock',
            'stock_value' => 'Valeur du stock',
            'low_stock_items' => 'Produits en stock faible',
            'movements_today' => 'Mouvements du jour',
            'minimum' => 'Minimum',
            'all_stock_healthy' => 'Tous les niveaux de stock sont satisfaisants',
            'recent_stock_movements' => 'Mouvements de stock récents',
            'na' => 'N/D',
            'stock_report_description' => 'Suivez les niveaux de stock, leur valeur et l’historique des mouvements.',
            'purchase_details' => 'Détails de l’achat',
            'received_quantity' => 'Quantité reçue',
            'back_to_purchases' => 'Retour aux achats',
        ],
    ];

    return $translations[$language][$key]
        ?? $translations['en'][$key]
        ?? $key;
}

function e(string $text): string {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

function asset(string $path): string {
    return PUBLIC_URL . '/assets/' . ltrim($path, '/');
}

function url(string $path = ''): string {
    return APP_URL . '/' . ltrim($path, '/');
}

function redirect(string $path): void {
    header("Location: " . url($path));
    exit;
}

function csrf_token(): string {
    if (empty($_SESSION[CSRF_TOKEN_NAME])) {
        $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
    }
    return $_SESSION[CSRF_TOKEN_NAME];
}

function csrf_field(): string {
    $token = csrf_token();
    return '<input type="hidden" name="' . CSRF_TOKEN_NAME . '" value="' . e($token) . '">';
}

function validate_csrf(): bool {
    $token = $_POST[CSRF_TOKEN_NAME] ?? '';
    $sessionToken = $_SESSION[CSRF_TOKEN_NAME] ?? '';
    if (empty($token) || empty($sessionToken) || !hash_equals($sessionToken, $token)) {
        return false;
    }
    return true;
}

function format_currency(float $amount, ?string $currency = null): string {
    $currency = strtoupper(trim($currency ?? ($GLOBALS['app_currency'] ?? 'USD')));

    $formats = [
        'USD' => ['symbol' => '$', 'decimals' => 2],
        'EUR' => ['symbol' => '€', 'decimals' => 2],
        'GBP' => ['symbol' => '£', 'decimals' => 2],
        'CAD' => ['symbol' => 'CA$', 'decimals' => 2],
        'AUD' => ['symbol' => 'A$', 'decimals' => 2],
        'RWF' => ['symbol' => 'RWF ', 'decimals' => 0],
    ];

    if (!isset($formats[$currency])) {
        $currency = 'USD';
    }

    return $formats[$currency]['symbol'] . number_format(
        $amount,
        $formats[$currency]['decimals'],
        '.',
        ','
    );
}

function format_date(string $date): string {
    return date(DEFAULT_DATE_FORMAT, strtotime($date));
}

function flash_message(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array {
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function get_flash_messages(): array {
    $flash = get_flash();
    return $flash !== null ? [$flash] : [];
}

function generate_sku(): string {
    return 'SKU-' . strtoupper(substr(uniqid(), -6));
}

function generate_invoice_number(): string {
    return 'INV-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));
}

function generate_po_number(): string {
    return 'PO-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));
}

function generate_reference(): string {
    return 'REF-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
}

function slugify(string $text): string {
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    $text = preg_replace('~-+~', '-', $text);
    $text = strtolower($text);
    return $text ?: 'n-a';
}

function upload_file(array $file, string $directory = 'images'): ?string {
    if ($file['error'] !== UPLOAD_ERR_OK) return null;
    if ($file['size'] > UPLOAD_MAX_SIZE) return null;

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);

    if (!in_array($mime, UPLOAD_ALLOWED_TYPES)) return null;

    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $ext = strtolower($ext);
    if (!in_array($ext, UPLOAD_ALLOWED_EXTS)) return null;

    $uploadDir = APP_ROOT . '/public/uploads/' . $directory . '/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $filename = bin2hex(random_bytes(8)) . '.' . $ext;
    $filepath = $uploadDir . $filename;

    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return $filename;
    }
    return null;
}

function old(string $key, $default = ''): string {
    return e($_SESSION['old_input'][$key] ?? $default);
}

function clear_old_input(): void {
    unset($_SESSION['old_input']);
}

function set_old_input(array $data): void {
    $_SESSION['old_input'] = $data;
}

function get_old_input(): array {
    return $_SESSION['old_input'] ?? [];
}

function paginate(array $items, int $page, int $perPage): array {
    $total = count($items);
    $totalPages = (int) ceil($total / $perPage);
    $page = max(1, min($page, $totalPages));
    $offset = ($page - 1) * $perPage;
    $items = array_slice($items, $offset, $perPage);

    return [
        'items' => $items,
        'page' => $page,
        'perPage' => $perPage,
        'total' => $total,
        'totalPages' => $totalPages,
        'hasPrev' => $page > 1,
        'hasNext' => $page < $totalPages,
    ];
}

function now(): string {
    return date('Y-m-d H:i:s');
}

function today(): string {
    return date('Y-m-d');
}

function dd($var): void {
    echo '<pre>';
    var_dump($var);
    echo '</pre>';
    exit;
}

function is_ajax(): bool {
    return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

function json_response(array $data, int $status = 200): void {
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}
function flash(string $type): ?string
{
    if (
        isset($_SESSION['flash']) &&
        is_array($_SESSION['flash']) &&
        ($_SESSION['flash']['type'] ?? '') === $type
    ) {
        $message = $_SESSION['flash']['message'] ?? '';
        unset($_SESSION['flash']);

        return $message;
    }

    return null;
}

function has_error(string $field): bool
{
    return !empty($_SESSION['errors'][$field]);
}

function show_error(string $field): string
{
    if (!has_error($field)) {
        return '';
    }

    return '<div class="invalid-feedback d-block">'
        . e((string) $_SESSION['errors'][$field])
        . '</div>';
}


function current_route(string $route): bool
{
    $currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $route = '/' . trim($route, '/');

    if ($route === '/') {
        return $currentPath === '/';
    }

    return $currentPath === $route
        || str_starts_with($currentPath, $route . '/');
}


function is_admin(): bool
{
    $roleName = strtolower(trim((string) ($_SESSION['role_name'] ?? '')));

    if ($roleName !== '') {
        return $roleName === 'admin';
    }

    return (int) ($_SESSION['role_id'] ?? 0) === 1;
}


function is_manager(): bool
{
    $roleName = strtolower(trim((string) ($_SESSION['role_name'] ?? '')));

    if ($roleName !== '') {
        return in_array($roleName, ['admin', 'manager'], true);
    }

    return in_array((int) ($_SESSION['role_id'] ?? 0), [1, 2], true);
}


function pagination(
    int $totalPages,
    int $currentPage,
    int $total,
    callable $urlGenerator
): string {
    if ($totalPages <= 1) {
        return '';
    }

    $currentPage = max(1, min($currentPage, $totalPages));

    $html = '<nav aria-label="Product pages"><ul class="pagination pagination-sm mb-0">';

    $previousDisabled = $currentPage <= 1 ? ' disabled' : '';
    $previousUrl = $currentPage > 1
        ? e($urlGenerator($currentPage - 1))
        : '#';

    $html .= '<li class="page-item' . $previousDisabled . '">';
    $html .= '<a class="page-link" href="' . $previousUrl . '">Previous</a></li>';

    for ($page = 1; $page <= $totalPages; $page++) {
        $active = $page === $currentPage ? ' active' : '';
        $url = e($urlGenerator($page));

        $html .= '<li class="page-item' . $active . '">';
        $html .= '<a class="page-link" href="' . $url . '">' . $page . '</a></li>';
    }

    $nextDisabled = $currentPage >= $totalPages ? ' disabled' : '';
    $nextUrl = $currentPage < $totalPages
        ? e($urlGenerator($currentPage + 1))
        : '#';

    $html .= '<li class="page-item' . $nextDisabled . '">';
    $html .= '<a class="page-link" href="' . $nextUrl . '">Next</a></li>';

    $html .= '</ul></nav>';

    return $html;
}


function time_ago(string $datetime): string
{
    $timestamp = strtotime($datetime);

    if ($timestamp === false) {
        return 'Unknown time';
    }

    $seconds = max(0, time() - $timestamp);

    if ($seconds < 60) {
        return 'Just now';
    }

    if ($seconds < 3600) {
        $minutes = (int) floor($seconds / 60);
        return $minutes . ' minute' . ($minutes === 1 ? '' : 's') . ' ago';
    }

    if ($seconds < 86400) {
        $hours = (int) floor($seconds / 3600);
        return $hours . ' hour' . ($hours === 1 ? '' : 's') . ' ago';
    }

    if ($seconds < 604800) {
        $days = (int) floor($seconds / 86400);
        return $days . ' day' . ($days === 1 ? '' : 's') . ' ago';
    }

    if ($seconds < 2592000) {
        $weeks = (int) floor($seconds / 604800);
        return $weeks . ' week' . ($weeks === 1 ? '' : 's') . ' ago';
    }

    if ($seconds < 31536000) {
        $months = (int) floor($seconds / 2592000);
        return $months . ' month' . ($months === 1 ? '' : 's') . ' ago';
    }

    $years = (int) floor($seconds / 31536000);
    return $years . ' year' . ($years === 1 ? '' : 's') . ' ago';
}
