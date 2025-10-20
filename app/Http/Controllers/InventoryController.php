<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Product;

class InventoryController extends Controller
{
    public function page()
    {
        $services = Service::active()->get();
        $products = Product::active()->get();
        
        // Get archived items count for the badge
        $archivedServicesCount = Service::archived()->count();
        $archivedProductsCount = Product::archived()->count();

        return view('inventory.index', compact('services', 'products', 'archivedServicesCount', 'archivedProductsCount'));
    }

    public function archived()
    {
        $archivedServices = Service::archived()->get();
        $archivedProducts = Product::archived()->get();

        return view('inventory.archived', compact('archivedServices', 'archivedProducts'));
    }
}