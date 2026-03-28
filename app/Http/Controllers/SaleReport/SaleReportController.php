<?php

namespace App\Http\Controllers\SaleReport;
use App\Models\ExternalSale;
use Illuminate\Support\Facades\DB; // ✅ Required for DB::raw()
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\News;
use App\Models\Logos;
use App\Models\Activity;
use App\Models\Order;
use App\Models\OrderItem;


class SaleReportController extends Controller
{
    public function Sale_Report()
    {
        // Existing data
    $totalProducts = Product::count();
    $totalBrands = Category::count();
    $totalNews = News::count();
    $totalLogos = Logos::count();
    $latestProducts = Product::latest()->take(5)->get();

    // ✅ New: Sales Data
    $totalOrders = Order::count();
    $totalRevenue = Order::sum('total');
    $recentOrders = Order::with('user')->latest()->take(5)->get();

    $topProducts = OrderItem::select('product_id', DB::raw('SUM(quantity) as total_sold'))
        ->groupBy('product_id')
        ->orderByDesc('total_sold')
        ->take(5)
        ->with('product')
        ->get();

    // Activity log (if needed)
    $logs = DB::table('activity_users')->latest()->take(50)->get();
    
    $ordersByDate = Order::selectRaw('DATE(created_at) as date, COUNT(*) as count')
    ->groupBy('date')
    ->orderBy('date', 'asc')
    ->get();

$revenueByDate = Order::selectRaw('DATE(created_at) as date, SUM(total) as total')
    ->groupBy('date')
    ->orderBy('date', 'asc')
    ->get();

   return view('sale-report.sale_report', compact(
    'totalProducts',
    'totalBrands',
    'totalNews',
    'totalLogos',
    'latestProducts',
    'totalOrders',
    'totalRevenue',
    'topProducts',
    'recentOrders',
    'ordersByDate',
    'revenueByDate'
));

    }
   
}
