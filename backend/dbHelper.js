import mongoose from 'mongoose';
import fs from 'fs/promises';
import path from 'path';
import { fileURLToPath } from 'url';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

const DATA_DIR = path.join(__dirname, 'data');
const PRODUCTS_FILE = path.join(DATA_DIR, 'products.json');
const ORDERS_FILE = path.join(DATA_DIR, 'orders.json');

// Ensure data folder and fallback files exist
async function ensureFallbackStorage() {
  try {
    await fs.mkdir(DATA_DIR, { recursive: true });
    
    try {
      await fs.access(PRODUCTS_FILE);
    } catch {
      // Create with sample products
      const sampleProducts = [
        {
          id: "p1",
          name: "Premium Almonds (Badam)",
          description: "High quality premium almonds, rich in nutrients and vitamins. Perfectly vacuum packed.",
          price: 450,
          category: "Dry Fruits",
          image: "uploads/sample_almonds.jpg",
          inStock: true
        },
        {
          id: "p2",
          name: "Cashews (Kaju)",
          description: "Crispy and creamy handpicked whole cashew nuts. Great for snacking or sweets.",
          price: 500,
          category: "Dry Fruits",
          image: "uploads/sample_cashews.jpg",
          inStock: true
        },
        {
          id: "p3",
          name: "Cool Drinks Combo",
          description: "Refreshing pack of chilled beverages, perfect for hot summer days.",
          price: 120,
          category: "Cool Drinks",
          image: "uploads/sample_cooldrinks.jpg",
          inStock: true
        },
        {
          id: "p4",
          name: "Masala Potato Chips",
          description: "Spicy and crunchy snacks to enjoy with tea or cool drinks.",
          price: 40,
          category: "Snacks",
          image: "uploads/sample_snacks.jpg",
          inStock: true
        },
        {
          id: "p5",
          name: "Narasannapeta Special Vadiyalu",
          description: "Traditional sun-dried papads & vadiyalu made with quality ingredients. Sourced directly.",
          price: 80,
          category: "Special Appadalu & Vadiyalu",
          image: "uploads/sample_vadiyalu.jpg",
          inStock: true
        }
      ];
      await fs.writeFile(PRODUCTS_FILE, JSON.stringify(sampleProducts, null, 2));
    }

    try {
      await fs.access(ORDERS_FILE);
    } catch {
      await fs.writeFile(ORDERS_FILE, JSON.stringify([], null, 2));
    }
  } catch (error) {
    console.error("Error setting up fallback storage:", error);
  }
}

// MongoDB Schemas
const productSchema = new mongoose.Schema({
  name: { type: String, required: true },
  description: { type: String, required: true },
  price: { type: Number, required: true },
  category: { type: String, required: true },
  image: { type: String, required: true },
  inStock: { type: Boolean, default: true }
}, { timestamps: true });

const orderSchema = new mongoose.Schema({
  customerName: { type: String, required: true },
  customerPhone: { type: String, required: true },
  customerAddress: { type: String, required: true },
  items: [{
    productId: { type: String, required: true },
    name: { type: String, required: true },
    price: { type: Number, required: true },
    quantity: { type: Number, required: true }
  }],
  totalAmount: { type: Number, required: true },
  status: { type: String, default: 'Pending' }
}, { timestamps: true });

const Product = mongoose.models.Product || mongoose.model('Product', productSchema);
const Order = mongoose.models.Order || mongoose.model('Order', orderSchema);

let isMongoConnected = false;

export async function connectDB(mongoUri) {
  await ensureFallbackStorage();
  
  if (!mongoUri) {
    console.warn("⚠️ No MongoDB URI provided in environment. Running in JSON file database mode.");
    return false;
  }

  try {
    // 3-second timeout for connection attempt to avoid hanging
    const connectPromise = mongoose.connect(mongoUri);
    const timeoutPromise = new Promise((_, reject) => 
      setTimeout(() => reject(new Error("Connection timeout")), 3000)
    );

    await Promise.race([connectPromise, timeoutPromise]);
    isMongoConnected = true;
    console.log("🚀 MongoDB Connected successfully!");
    return true;
  } catch (error) {
    console.warn("⚠️ MongoDB connection failed. Falling back to Local JSON Database.");
    console.warn("Reason:", error.message);
    isMongoConnected = false;
    return false;
  }
}

// Products Helper API
export const dbHelper = {
  // Get all products
  getProducts: async () => {
    if (isMongoConnected) {
      const dbProducts = await Product.find({});
      // Normalize _id to id for uniform API usage
      return dbProducts.map(p => ({
        id: p._id.toString(),
        name: p.name,
        description: p.description,
        price: p.price,
        category: p.category,
        image: p.image,
        inStock: p.inStock,
        createdAt: p.createdAt
      }));
    } else {
      const data = await fs.readFile(PRODUCTS_FILE, 'utf8');
      return JSON.parse(data);
    }
  },

  // Get single product
  getProductById: async (id) => {
    if (isMongoConnected) {
      const p = await Product.findById(id);
      if (!p) return null;
      return {
        id: p._id.toString(),
        name: p.name,
        description: p.description,
        price: p.price,
        category: p.category,
        image: p.image,
        inStock: p.inStock
      };
    } else {
      const data = await fs.readFile(PRODUCTS_FILE, 'utf8');
      const products = JSON.parse(data);
      return products.find(p => p.id === id) || null;
    }
  },

  // Create new product
  createProduct: async (productData) => {
    if (isMongoConnected) {
      const p = new Product({
        name: productData.name,
        description: productData.description,
        price: Number(productData.price),
        category: productData.category,
        image: productData.image,
        inStock: productData.inStock !== undefined ? productData.inStock : true
      });
      const saved = await p.save();
      return {
        id: saved._id.toString(),
        name: saved.name,
        description: saved.description,
        price: saved.price,
        category: saved.category,
        image: saved.image,
        inStock: saved.inStock
      };
    } else {
      const data = await fs.readFile(PRODUCTS_FILE, 'utf8');
      const products = JSON.parse(data);
      const newProduct = {
        id: 'p_' + Date.now() + Math.random().toString(36).substring(2, 6),
        name: productData.name,
        description: productData.description,
        price: Number(productData.price),
        category: productData.category,
        image: productData.image,
        inStock: productData.inStock !== undefined ? productData.inStock : true,
        createdAt: new Date().toISOString()
      };
      products.push(newProduct);
      await fs.writeFile(PRODUCTS_FILE, JSON.stringify(products, null, 2));
      return newProduct;
    }
  },

  // Update a product
  updateProduct: async (id, updateData) => {
    if (isMongoConnected) {
      const fields = { ...updateData };
      if (fields.price) fields.price = Number(fields.price);
      
      const p = await Product.findByIdAndUpdate(id, fields, { new: true });
      if (!p) return null;
      return {
        id: p._id.toString(),
        name: p.name,
        description: p.description,
        price: p.price,
        category: p.category,
        image: p.image,
        inStock: p.inStock
      };
    } else {
      const data = await fs.readFile(PRODUCTS_FILE, 'utf8');
      const products = JSON.parse(data);
      const index = products.findIndex(p => p.id === id);
      if (index === -1) return null;
      
      const updatedProduct = {
        ...products[index],
        ...updateData,
        price: updateData.price ? Number(updateData.price) : products[index].price,
        updatedAt: new Date().toISOString()
      };
      products[index] = updatedProduct;
      await fs.writeFile(PRODUCTS_FILE, JSON.stringify(products, null, 2));
      return updatedProduct;
    }
  },

  // Delete a product
  deleteProduct: async (id) => {
    if (isMongoConnected) {
      const deleted = await Product.findByIdAndDelete(id);
      return deleted ? true : false;
    } else {
      const data = await fs.readFile(PRODUCTS_FILE, 'utf8');
      const products = JSON.parse(data);
      const filtered = products.filter(p => p.id !== id);
      if (filtered.length === products.length) return false;
      await fs.writeFile(PRODUCTS_FILE, JSON.stringify(filtered, null, 2));
      return true;
    }
  },

  // Get all orders
  getOrders: async () => {
    if (isMongoConnected) {
      const dbOrders = await Order.find({}).sort({ createdAt: -1 });
      return dbOrders.map(o => ({
        id: o._id.toString(),
        customerName: o.customerName,
        customerPhone: o.customerPhone,
        customerAddress: o.customerAddress,
        items: o.items,
        totalAmount: o.totalAmount,
        status: o.status,
        createdAt: o.createdAt
      }));
    } else {
      const data = await fs.readFile(ORDERS_FILE, 'utf8');
      const orders = JSON.parse(data);
      return orders.sort((a, b) => new Date(b.createdAt) - new Date(a.createdAt));
    }
  },

  // Create an order
  createOrder: async (orderData) => {
    if (isMongoConnected) {
      const o = new Order({
        customerName: orderData.customerName,
        customerPhone: orderData.customerPhone,
        customerAddress: orderData.customerAddress,
        items: orderData.items,
        totalAmount: Number(orderData.totalAmount),
        status: 'Pending'
      });
      const saved = await o.save();
      return {
        id: saved._id.toString(),
        customerName: saved.customerName,
        customerPhone: saved.customerPhone,
        customerAddress: saved.customerAddress,
        items: saved.items,
        totalAmount: saved.totalAmount,
        status: saved.status,
        createdAt: saved.createdAt
      };
    } else {
      const data = await fs.readFile(ORDERS_FILE, 'utf8');
      const orders = JSON.parse(data);
      const newOrder = {
        id: 'o_' + Date.now() + Math.random().toString(36).substring(2, 6),
        customerName: orderData.customerName,
        customerPhone: orderData.customerPhone,
        customerAddress: orderData.customerAddress,
        items: orderData.items,
        totalAmount: Number(orderData.totalAmount),
        status: 'Pending',
        createdAt: new Date().toISOString()
      };
      orders.push(newOrder);
      await fs.writeFile(ORDERS_FILE, JSON.stringify(orders, null, 2));
      return newOrder;
    }
  }
};
