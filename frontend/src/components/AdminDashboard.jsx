import React, { useState, useEffect } from 'react';
import { Plus, Edit, Trash2, Check, X, FileCheck, Package, ShoppingBag, Eye } from 'lucide-react';

const API_BASE = 'https://hk-stores.onrender.com';

export const categories = ['Dry Fruits', 'Cool Drinks', 'Snacks', 'Special Appadalu & Vadiyalu'];

export default function AdminDashboard({ products, refreshProducts }) {
  const [activeTab, setActiveTab] = useState('products'); // 'products' or 'orders'
  const [orders, setOrders] = useState([]);
  
  // Product Form states
  const [isFormOpen, setIsFormOpen] = useState(false);
  const [editProduct, setEditProduct] = useState(null); // null for Add, product object for Edit
  
  const [name, setName] = useState('');
  const [price, setPrice] = useState('');
  const [category, setCategory] = useState(categories[0]);
  const [description, setDescription] = useState('');
  const [photoFile, setPhotoFile] = useState(null);
  const [photoPreview, setPhotoPreview] = useState(null);
  const [inStock, setInStock] = useState(true);
  
  const [isSubmitting, setIsSubmitting] = useState(false);

  // Fetch orders when orders tab becomes active
  useEffect(() => {
    if (activeTab === 'orders') {
      fetchOrders();
    }
  }, [activeTab]);

  const fetchOrders = async () => {
    try {
      const response = await fetch(`${API_BASE}/api/orders`);
      if (response.ok) {
        const data = await response.json();
        setOrders(data);
      }
    } catch (error) {
      console.error("Error fetching orders:", error);
    }
  };

  const openAddForm = () => {
    setEditProduct(null);
    setName('');
    setPrice('');
    setCategory(categories[0]);
    setDescription('');
    setPhotoFile(null);
    setPhotoPreview(null);
    setInStock(true);
    setIsFormOpen(true);
  };

  const openEditForm = (product) => {
    setEditProduct(product);
    setName(product.name);
    setPrice(product.price);
    setCategory(product.category);
    setDescription(product.description);
    setPhotoFile(null);
    setInStock(product.inStock !== false);
    
    // Set preview
    const imgUrl = product.image.startsWith('uploads/sample_') 
      ? `${API_BASE}/${product.image}`
      : (product.image.startsWith('http') ? product.image : `${API_BASE}/${product.image}`);
    setPhotoPreview(imgUrl);
    
    setIsFormOpen(true);
  };

  const handlePhotoChange = (e) => {
    const file = e.target.files[0];
    if (file) {
      setPhotoFile(file);
      setPhotoPreview(URL.createObjectURL(file));
    }
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    if (!name || !price || !category || !description || (!photoFile && !editProduct)) {
      alert("Please enter all required fields and upload a photo.");
      return;
    }

    setIsSubmitting(true);
    
    // Multer expects a FormData object for file uploads
    const formData = new FormData();
    formData.append('name', name);
    formData.append('price', price);
    formData.append('category', category);
    formData.append('description', description);
    formData.append('inStock', inStock);
    if (photoFile) {
      formData.append('photo', photoFile);
    }

    try {
      let url = `${API_BASE}/api/products`;
      let method = 'POST';

      if (editProduct) {
        url = `${API_BASE}/api/products/${editProduct.id}`;
        method = 'PUT';
      }

      const response = await fetch(url, {
        method,
        body: formData
      });

      if (!response.ok) {
        const errorData = await response.json();
        throw new Error(errorData.message || "Operation failed");
      }

      setIsFormOpen(false);
      refreshProducts();
      alert(editProduct ? "Product updated successfully!" : "Product added successfully!");
    } catch (error) {
      console.error(error);
      alert("Error: " + error.message);
    } finally {
      setIsSubmitting(false);
    }
  };

  const handleDelete = async (productId) => {
    if (!confirm("Are you sure you want to delete this product?")) return;

    try {
      const response = await fetch(`${API_BASE}/api/products/${productId}`, {
        method: 'DELETE'
      });

      if (response.ok) {
        refreshProducts();
        alert("Product deleted successfully");
      } else {
        alert("Failed to delete product");
      }
    } catch (error) {
      console.error(error);
      alert("Error deleting product");
    }
  };

  return (
    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      
      {/* Admin Subheader Navigation */}
      <div className="flex border-b border-gray-200 mb-8">
        <button
          onClick={() => setActiveTab('products')}
          className={`pb-4 px-6 text-sm font-semibold flex items-center gap-2 cursor-pointer border-b-2 transition-all ${
            activeTab === 'products'
              ? 'border-amber-600 text-amber-600'
              : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'
          }`}
        >
          <Package className="w-5 h-5" /> Manage Products
        </button>
        <button
          onClick={() => setActiveTab('orders')}
          className={`pb-4 px-6 text-sm font-semibold flex items-center gap-2 cursor-pointer border-b-2 transition-all ${
            activeTab === 'orders'
              ? 'border-amber-600 text-amber-600'
              : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'
          }`}
        >
          <ShoppingBag className="w-5 h-5" /> Orders History
        </button>
      </div>

      {/* PRODUCTS TAB */}
      {activeTab === 'products' && (
        <div>
          <div className="flex justify-between items-center mb-6">
            <h2 className="text-xl font-bold text-gray-900">Product List</h2>
            <button
              onClick={openAddForm}
              className="bg-amber-600 hover:bg-amber-700 text-white font-medium py-2 px-4 rounded-lg flex items-center gap-1.5 transition-colors shadow-sm cursor-pointer"
            >
              <Plus className="w-5 h-5" /> Add New Product
            </button>
          </div>

          <div className="bg-white shadow border border-gray-100 rounded-xl overflow-hidden">
            <div className="overflow-x-auto">
              <table className="min-w-full divide-y divide-gray-200 text-left">
                <thead className="bg-gray-50">
                  <tr>
                    <th className="px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Photo</th>
                    <th className="px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Product Info</th>
                    <th className="px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Category</th>
                    <th className="px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Price</th>
                    <th className="px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Stock</th>
                    <th className="px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider text-right">Actions</th>
                  </tr>
                </thead>
                <tbody className="bg-white divide-y divide-gray-100">
                  {products.length === 0 ? (
                    <tr>
                      <td colSpan="6" className="text-center py-8 text-gray-500">
                        No products available. Click "Add New Product" to list your first item.
                      </td>
                    </tr>
                  ) : (
                    products.map(product => {
                      const imgUrl = product.image.startsWith('uploads/sample_') 
                        ? `${API_BASE}/${product.image}`
                        : (product.image.startsWith('http') ? product.image : `${API_BASE}/${product.image}`);
                      return (
                        <tr key={product.id} className="hover:bg-gray-50/50">
                          <td className="px-6 py-4 whitespace-nowrap">
                            <div className="h-12 w-12 rounded-lg overflow-hidden border border-gray-200 bg-gray-50">
                              <img 
                                src={imgUrl} 
                                alt={product.name} 
                                className="w-full h-full object-cover" 
                                onError={(e) => {
                                  e.target.onerror = null;
                                  e.target.src = 'https://placehold.co/100?text=' + encodeURIComponent(product.name);
                                }}
                              />
                            </div>
                          </td>
                          <td className="px-6 py-4">
                            <div className="text-sm font-semibold text-gray-900">{product.name}</div>
                            <div className="text-xs text-gray-500 line-clamp-1 max-w-sm mt-0.5">{product.description}</div>
                          </td>
                          <td className="px-6 py-4 whitespace-nowrap">
                            <span className="px-2.5 py-1 text-xs font-medium bg-amber-50 text-amber-800 rounded-full border border-amber-100">
                              {product.category}
                            </span>
                          </td>
                          <td className="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">
                            ₹{product.price}
                          </td>
                          <td className="px-6 py-4 whitespace-nowrap">
                            <span className={`px-2 py-0.5 text-xs font-semibold rounded-full ${
                              product.inStock 
                                ? 'bg-green-100 text-green-800' 
                                : 'bg-red-100 text-red-800'
                            }`}>
                              {product.inStock ? 'In Stock' : 'Out of Stock'}
                            </span>
                          </td>
                          <td className="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <div className="flex justify-end gap-2">
                              <button
                                onClick={() => openEditForm(product)}
                                className="text-amber-600 hover:text-amber-700 bg-amber-50 hover:bg-amber-100 p-2 rounded-lg transition-colors cursor-pointer"
                                title="Edit Product"
                              >
                                <Edit className="w-4 h-4" />
                              </button>
                              <button
                                onClick={() => handleDelete(product.id)}
                                className="text-red-600 hover:text-red-700 bg-red-50 hover:bg-red-100 p-2 rounded-lg transition-colors cursor-pointer"
                                title="Delete Product"
                              >
                                <Trash2 className="w-4 h-4" />
                              </button>
                            </div>
                          </td>
                        </tr>
                      );
                    })
                  )}
                </tbody>
              </table>
            </div>
          </div>
        </div>
      )}

      {/* ORDERS TAB */}
      {activeTab === 'orders' && (
        <div>
          <h2 className="text-xl font-bold text-gray-900 mb-6">Customer Orders</h2>

          {orders.length === 0 ? (
            <div className="bg-white shadow border border-gray-100 rounded-xl p-8 text-center text-gray-500">
              <ShoppingBag className="w-12 h-12 mx-auto text-gray-300 mb-4" />
              <p className="font-medium text-lg text-gray-700">No orders placed yet</p>
              <p className="text-gray-400 text-sm mt-1">Orders placed by customers on the shop page will show up here.</p>
            </div>
          ) : (
            <div className="space-y-6">
              {orders.map((order) => (
                <div key={order.id} className="bg-white border border-gray-100 shadow-sm rounded-xl overflow-hidden">
                  {/* Order Card Header */}
                  <div className="bg-gray-50/75 border-b border-gray-100 px-6 py-4 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-2">
                    <div>
                      <span className="text-xs text-gray-400 uppercase tracking-wider font-semibold">Order ID</span>
                      <p className="text-sm font-mono font-bold text-gray-700">{order.id}</p>
                    </div>
                    <div className="text-left sm:text-right">
                      <span className="text-xs text-gray-400 uppercase tracking-wider font-semibold">Order Date</span>
                      <p className="text-sm text-gray-700">{new Date(order.createdAt).toLocaleString()}</p>
                    </div>
                    <span className="self-start sm:self-center px-3 py-1 text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-100 rounded-full">
                      {order.status || 'Pending'}
                    </span>
                  </div>

                  {/* Order Details Body */}
                  <div className="p-6 grid grid-cols-1 md:grid-cols-3 gap-6">
                    {/* Customer Info */}
                    <div className="space-y-2">
                      <h4 className="text-xs font-semibold text-gray-500 uppercase tracking-wider">Customer Details</h4>
                      <p className="text-sm font-bold text-gray-800">{order.customerName}</p>
                      <p className="text-sm text-gray-600">📞 {order.customerPhone}</p>
                      <div className="text-sm text-gray-600">
                        <span className="font-medium">Address:</span>
                        <p className="mt-1 bg-gray-50 p-2.5 rounded-lg border border-gray-200 text-xs italic">{order.customerAddress}</p>
                      </div>
                    </div>

                    {/* Order Items */}
                    <div className="md:col-span-2 space-y-2">
                      <h4 className="text-xs font-semibold text-gray-500 uppercase tracking-wider">Ordered Items</h4>
                      <div className="border border-gray-100 rounded-lg overflow-hidden">
                        <table className="min-w-full divide-y divide-gray-100 text-left text-sm">
                          <thead className="bg-gray-50/50">
                            <tr>
                              <th className="px-4 py-2 font-semibold text-gray-500">Item</th>
                              <th className="px-4 py-2 font-semibold text-gray-500 text-center">Qty</th>
                              <th className="px-4 py-2 font-semibold text-gray-500 text-right">Price</th>
                            </tr>
                          </thead>
                          <tbody className="divide-y divide-gray-100 bg-white">
                            {order.items.map((item, idx) => (
                              <tr key={idx}>
                                <td className="px-4 py-2 text-gray-800">{item.name}</td>
                                <td className="px-4 py-2 text-gray-700 text-center">{item.quantity}</td>
                                <td className="px-4 py-2 text-gray-800 font-medium text-right">₹{item.price * item.quantity}</td>
                              </tr>
                            ))}
                          </tbody>
                        </table>
                      </div>
                      <div className="flex justify-between items-center pt-2 font-bold text-gray-800">
                        <span>Total Amount Paid</span>
                        <span className="text-lg text-amber-700">₹{order.totalAmount}</span>
                      </div>
                    </div>
                  </div>
                </div>
              ))}
            </div>
          )}
        </div>
      )}

      {/* PRODUCT FORM MODAL */}
      {isFormOpen && (
        <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black bg-opacity-50 overflow-y-auto">
          <div className="bg-white rounded-2xl max-w-lg w-full shadow-2xl overflow-hidden transform transition-all my-8">
            {/* Modal Header */}
            <div className="px-6 py-4 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
              <h3 className="text-lg font-bold text-gray-900">
                {editProduct ? "Modify Product Details" : "Add New Product"}
              </h3>
              <button 
                onClick={() => setIsFormOpen(false)}
                className="text-gray-400 hover:text-gray-500 cursor-pointer p-1"
              >
                <X className="w-6 h-6" />
              </button>
            </div>

            {/* Modal Body / Form */}
            <form onSubmit={handleSubmit} className="p-6 space-y-4">
              <div>
                <label className="block text-sm font-semibold text-gray-700 mb-1">Product Title *</label>
                <input
                  type="text"
                  required
                  placeholder="e.g. Premium Cashews"
                  value={name}
                  onChange={(e) => setName(e.target.value)}
                  className="w-full px-3.5 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent bg-white text-gray-800"
                />
              </div>

              <div className="grid grid-cols-2 gap-4">
                <div>
                  <label className="block text-sm font-semibold text-gray-700 mb-1">Price (₹) *</label>
                  <input
                    type="number"
                    required
                    min="1"
                    placeholder="e.g. 250"
                    value={price}
                    onChange={(e) => setPrice(e.target.value)}
                    className="w-full px-3.5 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent bg-white text-gray-800"
                  />
                </div>
                <div>
                  <label className="block text-sm font-semibold text-gray-700 mb-1">Category *</label>
                  <select
                    value={category}
                    onChange={(e) => setCategory(e.target.value)}
                    className="w-full px-3.5 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent bg-white text-gray-800"
                  >
                    {categories.map(cat => (
                      <option key={cat} value={cat}>{cat}</option>
                    ))}
                  </select>
                </div>
              </div>

              <div>
                <label className="block text-sm font-semibold text-gray-700 mb-1">Product Description *</label>
                <textarea
                  required
                  rows="3"
                  placeholder="Provide product details, weight, packaging quality etc."
                  value={description}
                  onChange={(e) => setDescription(e.target.value)}
                  className="w-full px-3.5 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent bg-white text-gray-800"
                />
              </div>

              {/* Photo Upload */}
              <div>
                <label className="block text-sm font-semibold text-gray-700 mb-1">
                  Product Image * {!editProduct && <span className="text-xs font-normal text-gray-500">(Required)</span>}
                </label>
                
                <div className="flex items-center gap-4">
                  {photoPreview && (
                    <div className="h-20 w-20 rounded-lg overflow-hidden border border-gray-200 bg-gray-50 flex-shrink-0">
                      <img src={photoPreview} alt="Preview" className="w-full h-full object-cover" />
                    </div>
                  )}
                  
                  <div className="flex-1">
                    <input
                      type="file"
                      accept="image/*"
                      onChange={handlePhotoChange}
                      required={!editProduct} // Photo is mandatory for new products
                      className="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-amber-50 file:text-amber-700 hover:file:bg-amber-100 cursor-pointer"
                    />
                  </div>
                </div>
              </div>

              {/* Stock toggle */}
              <div className="flex items-center gap-2 pt-2">
                <input
                  type="checkbox"
                  id="inStockCheckbox"
                  checked={inStock}
                  onChange={(e) => setInStock(e.target.checked)}
                  className="h-4.5 w-4.5 rounded border-gray-300 text-amber-600 focus:ring-amber-500 cursor-pointer"
                />
                <label htmlFor="inStockCheckbox" className="text-sm font-medium text-gray-700 cursor-pointer">
                  Item is In Stock (Available for purchase)
                </label>
              </div>

              {/* Form Actions */}
              <div className="border-t border-gray-100 pt-4 mt-6 flex justify-end gap-3">
                <button
                  type="button"
                  onClick={() => setIsFormOpen(false)}
                  className="px-4 py-2 border border-gray-300 rounded-lg text-sm font-semibold text-gray-700 hover:bg-gray-50 transition-colors cursor-pointer"
                >
                  Cancel
                </button>
                <button
                  type="submit"
                  disabled={isSubmitting}
                  className="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white rounded-lg text-sm font-semibold shadow transition-colors flex items-center gap-1.5 cursor-pointer disabled:opacity-50"
                >
                  {isSubmitting ? "Processing..." : (editProduct ? "Save Changes" : "Create Product")}
                </button>
              </div>
            </form>
          </div>
        </div>
      )}
    </div>
  );
}
