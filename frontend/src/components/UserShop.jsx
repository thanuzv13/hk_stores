import React, { useState, useEffect } from 'react';
import { ShoppingCart, Search, Trash2, Plus, Minus, X, CheckCircle, Package } from 'lucide-react';

const API_BASE = 'https://hk-stores.onrender.com';

export default function UserShop({ products, refreshProducts }) {
  const [selectedCategory, setSelectedCategory] = useState('All');
  const [searchQuery, setSearchQuery] = useState('');
  const [cart, setCart] = useState([]);
  const [isCartOpen, setIsCartOpen] = useState(false);
  
  // Checkout form state
  const [checkoutName, setCheckoutName] = useState('');
  const [checkoutPhone, setCheckoutPhone] = useState('');
  const [checkoutAddress, setCheckoutAddress] = useState('');
  const [orderSuccess, setOrderSuccess] = useState(null);
  const [isSubmitting, setIsSubmitting] = useState(false);

  const categories = ['All', 'Dry Fruits', 'Cool Drinks', 'Snacks', 'Special Appadalu & Vadiyalu'];

  // Load cart from localStorage on mount
  useEffect(() => {
    const savedCart = localStorage.getItem('hkstores_cart');
    if (savedCart) {
      try {
        setCart(JSON.parse(savedCart));
      } catch (e) {
        console.error(e);
      }
    }
  }, []);

  // Save cart to localStorage when updated
  const saveCart = (newCart) => {
    setCart(newCart);
    localStorage.setItem('hkstores_cart', JSON.stringify(newCart));
  };

  const addToCart = (product) => {
    const existing = cart.find(item => item.id === product.id);
    if (existing) {
      const updated = cart.map(item => 
        item.id === product.id ? { ...item, quantity: item.quantity + 1 } : item
      );
      saveCart(updated);
    } else {
      const updated = [...cart, { ...product, quantity: 1 }];
      saveCart(updated);
    }
    setIsCartOpen(true);
  };

  const updateQuantity = (productId, amount) => {
    const updated = cart.map(item => {
      if (item.id === productId) {
        const newQty = item.quantity + amount;
        return newQty > 0 ? { ...item, quantity: newQty } : null;
      }
      return item;
    }).filter(Boolean);
    saveCart(updated);
  };

  const removeFromCart = (productId) => {
    const updated = cart.filter(item => item.id !== productId);
    saveCart(updated);
  };

  const cartCount = cart.reduce((total, item) => total + item.quantity, 0);
  const cartTotal = cart.reduce((total, item) => total + (item.price * item.quantity), 0);

  // Filter products
  const filteredProducts = products.filter(product => {
    const matchesCategory = selectedCategory === 'All' || product.category === selectedCategory;
    const matchesSearch = product.name.toLowerCase().includes(searchQuery.toLowerCase()) || 
                          product.description.toLowerCase().includes(searchQuery.toLowerCase());
    return matchesCategory && matchesSearch && product.inStock;
  });

  const handleCheckout = async (e) => {
    e.preventDefault();
    if (!checkoutName || !checkoutPhone || !checkoutAddress) {
      alert("Please fill in all details");
      return;
    }

    setIsSubmitting(true);
    try {
      const response = await fetch(`${API_BASE}/api/orders`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          customerName: checkoutName,
          customerPhone: checkoutPhone,
          customerAddress: checkoutAddress,
          items: cart.map(item => ({
            productId: item.id,
            name: item.name,
            price: item.price,
            quantity: item.quantity
          })),
          totalAmount: cartTotal
        })
      });

      if (!response.ok) throw new Error("Order creation failed");

      const data = await response.json();
      setOrderSuccess(data);
      saveCart([]); // clear cart
      setCheckoutName('');
      setCheckoutPhone('');
      setCheckoutAddress('');
    } catch (error) {
      console.error(error);
      alert("Something went wrong. Please try again.");
    } finally {
      setIsSubmitting(false);
    }
  };

  return (
    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 relative">
      
      {/* Category Tabs & Search Bar */}
      <div className="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        {/* Categories */}
        <div className="flex flex-wrap gap-2">
          {categories.map(cat => (
            <button
              key={cat}
              onClick={() => setSelectedCategory(cat)}
              className={`px-4 py-2 rounded-full text-sm font-medium transition-all duration-200 cursor-pointer ${
                selectedCategory === cat
                  ? 'bg-amber-600 text-white shadow-md'
                  : 'bg-white text-gray-700 hover:bg-gray-100 border border-gray-200'
              }`}
            >
              {cat}
            </button>
          ))}
        </div>

        {/* Search */}
        <div className="relative w-full md:w-80">
          <input
            type="text"
            placeholder="Search products..."
            value={searchQuery}
            onChange={(e) => setSearchQuery(e.target.value)}
            className="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent bg-white text-gray-800"
          />
          <Search className="absolute left-3 top-2.5 text-gray-400 w-5 h-5" />
        </div>
      </div>

      {/* Main Content Grid (Products list) */}
      {filteredProducts.length === 0 ? (
        <div className="text-center py-12">
          <Package className="w-16 h-16 mx-auto text-gray-300 mb-4" />
          <h3 className="text-lg font-medium text-gray-900">No products found</h3>
          <p className="text-gray-500">Try checking another category or adjusting your search term.</p>
        </div>
      ) : (
        <div className="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
          {filteredProducts.map(product => {
            // Determine image source
            const imgUrl = product.image.startsWith('uploads/sample_') 
              ? `${API_BASE}/${product.image}`
              : (product.image.startsWith('http') ? product.image : `${API_BASE}/${product.image}`);
              
            return (
              <div key={product.id} className="bg-white rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow duration-200 overflow-hidden flex flex-col justify-between">
                <div>
                  <div className="relative aspect-square w-full bg-gray-50 overflow-hidden">
                    <img 
                      src={imgUrl} 
                      alt={product.name} 
                      className="w-full h-full object-cover transform hover:scale-105 transition-transform duration-300"
                      onError={(e) => {
                        e.target.onerror = null;
                        e.target.src = 'https://placehold.co/400?text=' + encodeURIComponent(product.name);
                      }}
                    />
                    <span className="absolute top-2 right-2 bg-amber-100 text-amber-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">
                      {product.category}
                    </span>
                  </div>
                  <div className="p-4">
                    <h3 className="font-semibold text-gray-900 text-lg line-clamp-1">{product.name}</h3>
                    <p className="text-gray-500 text-sm mt-1 line-clamp-2 min-h-[40px]">{product.description}</p>
                  </div>
                </div>
                <div className="p-4 pt-0">
                  <div className="flex items-center justify-between mt-3">
                    <span className="text-xl font-bold text-gray-900">₹{product.price}</span>
                    <button
                      onClick={() => addToCart(product)}
                      className="bg-amber-600 hover:bg-amber-700 text-white font-medium text-sm py-2 px-4 rounded-lg flex items-center gap-1.5 transition-all shadow-sm cursor-pointer"
                    >
                      <ShoppingCart className="w-4 h-4" /> Add
                    </button>
                  </div>
                </div>
              </div>
            );
          })}
        </div>
      )}

      {/* Floating Cart Button */}
      {cartCount > 0 && !isCartOpen && (
        <button
          onClick={() => setIsCartOpen(true)}
          className="fixed bottom-6 right-6 bg-amber-600 hover:bg-amber-700 text-white p-4 rounded-full shadow-2xl flex items-center gap-2 cursor-pointer z-40 transition-transform hover:scale-105"
        >
          <div className="relative">
            <ShoppingCart className="w-6 h-6" />
            <span className="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-bold">
              {cartCount}
            </span>
          </div>
          <span className="font-semibold pr-1">₹{cartTotal}</span>
        </button>
      )}

      {/* Cart Sidebar Overlay */}
      {isCartOpen && (
        <div className="fixed inset-0 z-50 overflow-hidden" aria-labelledby="slide-over-title" role="dialog" aria-modal="true">
          <div className="absolute inset-0 overflow-hidden">
            {/* Backdrop */}
            <div 
              onClick={() => setIsCartOpen(false)}
              className="absolute inset-0 bg-gray-500 bg-opacity-75 transition-opacity" 
            />

            <div className="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10">
              <div className="pointer-events-auto w-screen max-w-md">
                <div className="flex h-full flex-col overflow-y-scroll bg-white shadow-xl">
                  {/* Cart Header */}
                  <div className="flex items-start justify-between p-6 border-b border-gray-100">
                    <h2 className="text-lg font-semibold text-gray-900" id="slide-over-title">
                      Shopping Cart ({cartCount} items)
                    </h2>
                    <button 
                      onClick={() => setIsCartOpen(false)}
                      className="text-gray-400 hover:text-gray-500 cursor-pointer p-1"
                    >
                      <X className="w-6 h-6" />
                    </button>
                  </div>

                  {/* Cart Body */}
                  <div className="flex-1 py-6 overflow-y-auto px-4 sm:px-6">
                    {cart.length === 0 ? (
                      <div className="text-center py-20">
                        <ShoppingCart className="w-16 h-16 mx-auto text-gray-300 mb-4" />
                        <p className="text-gray-500 font-medium">Your cart is empty</p>
                        <button 
                          onClick={() => setIsCartOpen(false)}
                          className="mt-4 text-amber-600 hover:text-amber-700 font-medium text-sm cursor-pointer"
                        >
                          Start Shopping
                        </button>
                      </div>
                    ) : (
                      <div className="flow-root">
                        <ul className="-my-6 divide-y divide-gray-100">
                          {cart.map((item) => {
                            const imgUrl = item.image.startsWith('uploads/sample_') 
                              ? `${API_BASE}/${item.image}`
                              : (item.image.startsWith('http') ? item.image : `${API_BASE}/${item.image}`);
                            return (
                              <li key={item.id} className="flex py-6">
                                <div className="h-16 w-16 flex-shrink-0 overflow-hidden rounded-md border border-gray-200 bg-gray-50">
                                  <img 
                                    src={imgUrl} 
                                    alt={item.name} 
                                    className="h-full w-full object-cover"
                                    onError={(e) => {
                                      e.target.onerror = null;
                                      e.target.src = 'https://placehold.co/100?text=' + encodeURIComponent(item.name);
                                    }}
                                  />
                                </div>

                                <div className="ml-4 flex flex-1 flex-col">
                                  <div>
                                    <div className="flex justify-between text-base font-medium text-gray-900">
                                      <h3 className="line-clamp-1">{item.name}</h3>
                                      <p className="ml-4 font-bold text-gray-900">₹{item.price * item.quantity}</p>
                                    </div>
                                    <p className="mt-1 text-sm text-gray-500">{item.category}</p>
                                  </div>
                                  <div className="flex flex-1 items-end justify-between text-sm">
                                    <div className="flex items-center border border-gray-200 rounded-md">
                                      <button 
                                        onClick={() => updateQuantity(item.id, -1)}
                                        className="px-2 py-1 text-gray-500 hover:bg-gray-100 cursor-pointer"
                                      >
                                        <Minus className="w-3.5 h-3.5" />
                                      </button>
                                      <span className="px-3 font-semibold text-gray-700 text-sm">{item.quantity}</span>
                                      <button 
                                        onClick={() => updateQuantity(item.id, 1)}
                                        className="px-2 py-1 text-gray-500 hover:bg-gray-100 cursor-pointer"
                                      >
                                        <Plus className="w-3.5 h-3.5" />
                                      </button>
                                    </div>

                                    <div className="flex">
                                      <button 
                                        type="button" 
                                        onClick={() => removeFromCart(item.id)}
                                        className="font-medium text-red-500 hover:text-red-600 flex items-center gap-1 cursor-pointer"
                                      >
                                        <Trash2 className="w-4 h-4" /> Remove
                                      </button>
                                    </div>
                                  </div>
                                </div>
                              </li>
                            );
                          })}
                        </ul>
                      </div>
                    )}
                  </div>

                  {/* Checkout & Summary Footer */}
                  {cart.length > 0 && (
                    <div className="border-t border-gray-100 p-6 bg-gray-50">
                      <div className="flex justify-between text-base font-bold text-gray-900 mb-4">
                        <p>Subtotal</p>
                        <p className="text-xl">₹{cartTotal}</p>
                      </div>

                      {/* Checkout Form */}
                      <form onSubmit={handleCheckout} className="space-y-3 mt-4">
                        <h3 className="text-sm font-semibold text-gray-700 uppercase tracking-wider mb-2">Delivery Information</h3>
                        <div>
                          <input
                            type="text"
                            required
                            placeholder="Full Name"
                            value={checkoutName}
                            onChange={(e) => setCheckoutName(e.target.value)}
                            className="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:ring-amber-500 focus:border-amber-500 bg-white text-gray-800"
                          />
                        </div>
                        <div>
                          <input
                            type="tel"
                            required
                            placeholder="Mobile Number"
                            value={checkoutPhone}
                            onChange={(e) => setCheckoutPhone(e.target.value)}
                            className="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:ring-amber-500 focus:border-amber-500 bg-white text-gray-800"
                          />
                        </div>
                        <div>
                          <textarea
                            required
                            rows="2"
                            placeholder="Complete Delivery Address"
                            value={checkoutAddress}
                            onChange={(e) => setCheckoutAddress(e.target.value)}
                            className="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:ring-amber-500 focus:border-amber-500 bg-white text-gray-800"
                          />
                        </div>

                        <div className="mt-6">
                          <button
                            type="submit"
                            disabled={isSubmitting}
                            className="w-full bg-amber-600 hover:bg-amber-700 text-white font-medium py-3 rounded-lg flex items-center justify-center gap-2 shadow transition-colors cursor-pointer disabled:opacity-50"
                          >
                            {isSubmitting ? "Placing Order..." : `Place Order (₹${cartTotal})`}
                          </button>
                        </div>
                      </form>
                    </div>
                  )}
                </div>
              </div>
            </div>
          </div>
        </div>
      )}

      {/* Success Notification Modal */}
      {orderSuccess && (
        <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black bg-opacity-50">
          <div className="bg-white rounded-2xl p-8 max-w-sm w-full text-center shadow-2xl transform transition-all">
            <CheckCircle className="w-16 h-16 text-green-500 mx-auto mb-4" />
            <h3 className="text-2xl font-bold text-gray-900 mb-2">Order Placed!</h3>
            <p className="text-gray-500 text-sm mb-6">
              Thank you, <strong className="text-gray-800">{orderSuccess.customerName}</strong>. Your order has been placed successfully.
            </p>
            <div className="bg-gray-50 p-4 rounded-xl mb-6 text-left text-xs text-gray-600">
              <p className="font-semibold text-gray-700 text-sm mb-2">Order Summary</p>
              <div className="max-h-24 overflow-y-auto space-y-1">
                {orderSuccess.items.map((item, idx) => (
                  <div key={idx} className="flex justify-between">
                    <span>{item.name} x {item.quantity}</span>
                    <span className="font-semibold">₹{item.price * item.quantity}</span>
                  </div>
                ))}
              </div>
              <div className="border-t border-gray-200 mt-2 pt-2 flex justify-between font-bold text-gray-800 text-sm">
                <span>Total Amount</span>
                <span>₹{orderSuccess.totalAmount}</span>
              </div>
            </div>
            <button
              onClick={() => {
                setOrderSuccess(null);
                refreshProducts(); // refresh products availability
              }}
              className="w-full bg-amber-600 hover:bg-amber-700 text-white font-medium py-2.5 rounded-lg transition-colors cursor-pointer"
            >
              Continue Shopping
            </button>
          </div>
        </div>
      )}
    </div>
  );
}
