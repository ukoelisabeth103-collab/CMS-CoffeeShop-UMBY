// Di CoffeeShopController.php
public function menu() {
    return view('menu', ['products' => Product::all()]);
}
