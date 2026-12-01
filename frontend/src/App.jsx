import React, { useState, useEffect } from 'react';
import { Shield, ShoppingBag, Loader2, Phone, MapPin, Sparkles } from 'lucide-react';
import UserShop from './components/UserShop';
import AdminDashboard from './components/AdminDashboard';
import logo from './assets/logo.png';

const API_BASE = 'https://hk-stores.onrender.com';

export default function App() {
  const [view, setView] = useState('user'); // 'user' or 'admin'
  const [products, setProducts] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);

  const fetchProducts = async () => {
    try {
      setLoading(true);
      const response = await fetch(`${API_BASE}/api/products`);
      if (!response.ok) throw new Error("Failed to load products");
      const data = await response.json();
      setProducts(data);
      setError(null);
    } catch (err) {
      console.error(err);
      setError("Could not connect to the backend server. Make sure it is running.");
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    fetchProducts();
  }, []);

  return (
    <div className="min-h-screen flex flex-col bg-gray-50 text-gray-800">
      {/* HEADER */}
      <header className="bg-white border-b border-gray-100 shadow-sm sticky top-0 z-30">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex items-center justify-between">
          {/* Logo & Brand */}
          <div className="flex items-center gap-3">
            <img 
              src={logo} 
              alt="HK Stores Logo" 
              className="h-12 w-auto object-contain"
              onError={(e) => {
                // If logo fails to load initially, hide the image and let text speak for itself
                e.target.style.display = 'none';
              }} 
            />
            <div>
              <div className="flex items-center gap-1.5">
                <h1 className="text-2xl font-black text-amber-600 m-0 tracking-tight flex items-center gap-1 font-serif">
                  HK <span className="text-red-600">Stores</span>
                </h1>
                <Sparkles className="w-4 h-4 text-amber-500 fill-amber-500" />
              </div>
              <p className="text-xs font-semibold text-gray-500 m-0">Quality Dry Fruits, Cool Drinks & Snacks</p>
            </div>
          </div>

          {/* Admin / User View Toggle */}
          <div>
            {view === 'user' ? (
              <button
                onClick={() => setView('admin')}
                className="bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-2 px-4 rounded-lg text-sm flex items-center gap-2 cursor-pointer transition-colors"
              >
                <Shield className="w-4 h-4 text-gray-500" /> Admin Console
              </button>
            ) : (
              <button
                onClick={() => setView('user')}
                className="bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200 font-semibold py-2 px-4 rounded-lg text-sm flex items-center gap-2 cursor-pointer transition-colors"
              >
                <ShoppingBag className="w-4 h-4 text-amber-600" /> Go to Shop
              </button>
            )}
          </div>
        </div>
      </header>

      {/* ERROR MESSAGE */}
      {error && (
        <div className="max-w-4xl mx-auto mt-6 px-4 w-full">
          <div className="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-center shadow-sm">
            <p className="font-semibold">{error}</p>
            <button 
              onClick={fetchProducts}
              className="mt-2 text-xs font-bold underline hover:text-red-800 block mx-auto cursor-pointer"
            >
              Retry Connection
            </button>
          </div>
        </div>
      )}

      {/* MAIN CONTAINER */}
      <main className="flex-grow">
        {loading ? (
          <div className="flex flex-col items-center justify-center py-32 gap-3">
            <Loader2 className="w-10 h-10 text-amber-600 animate-spin" />
            <p className="text-gray-500 font-medium text-sm">Fetching catalog from HK Stores...</p>
          </div>
        ) : (
          view === 'user' ? (
            <UserShop products={products} refreshProducts={fetchProducts} />
          ) : (
            <AdminDashboard products={products} refreshProducts={fetchProducts} />
          )
        )}
      </main>

      {/* FOOTER */}
      <footer className="bg-neutral-900 text-neutral-300 border-t border-neutral-800 mt-12">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
          <div className="grid grid-cols-1 md:grid-cols-3 gap-8 border-b border-neutral-800 pb-8">
            
            {/* Store Information */}
            <div>
              <h3 className="text-white text-lg font-bold mb-3 font-serif">HK Stores</h3>
              <p className="text-neutral-400 text-sm mb-4">
                Grand Opening since 29th April 2018. Your premium neighborhood shop for fresh dry fruits, cold drinks, snacks, and authentic Telugu specials.
              </p>
              <p className="text-neutral-400 text-xs">Prop: <strong className="text-white">V.N.B. Rao</strong></p>
            </div>

            {/* Menu/Categories */}
            <div>
              <h3 className="text-white text-sm font-bold uppercase tracking-wider mb-3">Our Specialties</h3>
              <ul className="space-y-2 text-sm text-neutral-400">
                <li>• Premium Dry Fruits</li>
                <li>• Chilled Cool Drinks & Beverages</li>
                <li>• Crispy Snacks & Savouries</li>
                <li>• Narasannapeta Special Appadalu & Vadiyalu</li>
              </ul>
            </div>

            {/* Contact Details */}
            <div>
              <h3 className="text-white text-sm font-bold uppercase tracking-wider mb-3">Visit / Contact Us</h3>
              <ul className="space-y-3 text-sm text-neutral-400">
                <li className="flex items-start gap-2">
                  <MapPin className="w-5 h-5 text-amber-500 flex-shrink-0 mt-0.5" />
                  <span>
                    Palakonda Road, Near Balaga Andhra Bank,<br />
                    Srikakulam, Andhra Pradesh
                  </span>
                </li>
                <li className="flex items-center gap-2">
                  <Phone className="w-5 h-5 text-amber-500 flex-shrink-0" />
                  <span>Mobile: +91 9441053267</span>
                </li>
              </ul>
            </div>

          </div>

          <div className="pt-6 text-center text-xs text-neutral-500 flex flex-col sm:flex-row justify-between items-center gap-4">
            <p>© {new Date().getFullYear()} HK Stores. All rights reserved.</p>
            <p>Made with ❤️ in MERN Stack</p>
          </div>
        </div>
      </footer>
    </div>
  );
}
