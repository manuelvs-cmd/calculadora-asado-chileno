<?php

namespace App\Http\Controllers;

use App\Models\Friend;
use App\Models\Product;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class FriendController extends Controller
{
    public function index()
    {
        $friends = Friend::with('orderItems.product')->get();
        $products = Product::active()->orderBy('category')->orderBy('name')->get();
        
        // Calcular totales por categoría
        $totals = [
            'vacuno' => OrderItem::whereHas('product', fn($q) => $q->where('category', 'vacuno'))->sum('quantity'),
            'cerdo' => OrderItem::whereHas('product', fn($q) => $q->where('category', 'cerdo'))->sum('quantity'),
            'pollo' => OrderItem::whereHas('product', fn($q) => $q->where('category', 'pollo'))->sum('quantity'),
            'mariscos' => OrderItem::whereHas('product', fn($q) => $q->where('category', 'mariscos'))->sum('quantity'),
            'verduras' => OrderItem::whereHas('product', fn($q) => $q->where('category', 'verduras'))->sum('quantity'),
        ];
        
        // Costo total
        $totalCost = OrderItem::all()->sum('subtotal');
        
        // Agrupar productos por categoría
        $productsByCategory = $products->groupBy('category');
        
        return view('asado', compact('friends', 'products', 'totals', 'totalCost', 'productsByCategory'));
    }
    
    public function storeFriend(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255'
        ]);
        
        Friend::create([
            'name' => $request->name
        ]);
        
        return redirect()->back()->with('success', '¡Amigo agregado exitosamente!');
    }
    
    public function storeOrderItem(Request $request)
    {
        $request->validate([
            'friend_id' => 'required|exists:friends,id',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|numeric|min:0.01|max:50',
            'price_per_unit' => 'required|numeric|min:1|max:100000'
        ]);
        
        OrderItem::updateOrCreate(
            [
                'friend_id' => $request->friend_id,
                'product_id' => $request->product_id
            ],
            [
                'quantity' => $request->quantity,
                'price_per_unit' => $request->price_per_unit
            ]
        );
        
        return redirect()->back()->with('success', '¡Producto agregado exitosamente!');
    }
    
    public function destroyFriend(Friend $friend)
    {
        $friend->delete(); // Los orderItems se eliminan en cascada
        
        return redirect()->back()->with('success', 'Amigo eliminado exitosamente.');
    }
    
    public function destroyOrderItem(OrderItem $orderItem)
    {
        $orderItem->delete();
        
        return redirect()->back()->with('success', 'Producto eliminado exitosamente.');
    }
}
