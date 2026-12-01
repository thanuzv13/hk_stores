import express from 'express';
import cors from 'cors';
import multer from 'multer';
import path from 'path';
import fs from 'fs/promises';
import { fileURLToPath } from 'url';
import dotenv from 'dotenv';
import { connectDB, dbHelper } from './dbHelper.js';

dotenv.config();

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

const app = express();
const PORT = process.env.PORT || 5001;

// Enable CORS for frontend connection (typically http://localhost:5173)
app.use(cors());
app.use(express.json());

// Set up image upload folder statically
const uploadsDir = path.join(__dirname, 'uploads');
app.use('/uploads', express.static(uploadsDir));

// Ensure uploads folder exists
try {
  await fs.mkdir(uploadsDir, { recursive: true });
} catch (err) {
  console.error("Failed to create uploads directory:", err);
}

// Multer Disk Storage Configuration for product photos
const storage = multer.diskStorage({
  destination: function (req, file, cb) {
    cb(null, uploadsDir);
  },
  filename: function (req, file, cb) {
    const uniqueSuffix = Date.now() + '-' + Math.round(Math.random() * 1e9);
    const ext = path.extname(file.originalname);
    cb(null, 'product-' + uniqueSuffix + ext);
  }
});

const upload = multer({ 
  storage: storage,
  fileFilter: (req, file, cb) => {
    // accept image files only
    if (!file.mimetype.startsWith('image/')) {
      return cb(new Error('Only image files are allowed!'), false);
    }
    cb(null, true);
  }
});

// API Routes

// 1. Get all products
app.get('/api/products', async (req, res) => {
  try {
    const products = await dbHelper.getProducts();
    res.json(products);
  } catch (error) {
    console.error("GET /api/products error:", error);
    res.status(500).json({ message: "Error fetching products", error: error.message });
  }
});

// 2. Get single product
app.get('/api/products/:id', async (req, res) => {
  try {
    const product = await dbHelper.getProductById(req.params.id);
    if (!product) return res.status(404).json({ message: "Product not found" });
    res.json(product);
  } catch (error) {
    res.status(500).json({ message: "Error fetching product", error: error.message });
  }
});

// 3. Create a product (Admin only)
app.post('/api/products', upload.single('photo'), async (req, res) => {
  try {
    const { name, description, price, category, inStock } = req.body;
    
    if (!name || !description || !price || !category) {
      return res.status(400).json({ message: "Please provide all required fields (name, description, price, category)" });
    }

    if (!req.file) {
      return res.status(400).json({ message: "Please upload a product photo" });
    }

    // Save relative URL path for image
    const imageRelativePath = 'uploads/' + req.file.filename;

    const newProduct = await dbHelper.createProduct({
      name,
      description,
      price: Number(price),
      category,
      image: imageRelativePath,
      inStock: inStock === 'false' ? false : true
    });

    res.status(201).json(newProduct);
  } catch (error) {
    console.error("POST /api/products error:", error);
    res.status(500).json({ message: "Error creating product", error: error.message });
  }
});

// 4. Update a product (Admin only)
app.put('/api/products/:id', upload.single('photo'), async (req, res) => {
  try {
    const { name, description, price, category, inStock } = req.body;
    const updateData = {};

    if (name) updateData.name = name;
    if (description) updateData.description = description;
    if (price) updateData.price = Number(price);
    if (category) updateData.category = category;
    if (inStock !== undefined) updateData.inStock = inStock === 'false' ? false : true;

    // If new photo is uploaded, replace image field
    if (req.file) {
      updateData.image = 'uploads/' + req.file.filename;
      
      // Attempt to delete old photo file in background
      try {
        const oldProduct = await dbHelper.getProductById(req.params.id);
        if (oldProduct && oldProduct.image && !oldProduct.image.startsWith('uploads/sample_')) {
          const oldPath = path.join(__dirname, oldProduct.image);
          await fs.unlink(oldPath);
        }
      } catch (err) {
        console.warn("Could not delete old product image file:", err.message);
      }
    }

    const updated = await dbHelper.updateProduct(req.params.id, updateData);
    if (!updated) return res.status(404).json({ message: "Product not found" });

    res.json(updated);
  } catch (error) {
    console.error("PUT /api/products/:id error:", error);
    res.status(500).json({ message: "Error updating product", error: error.message });
  }
});

// 5. Delete a product (Admin only)
app.delete('/api/products/:id', async (req, res) => {
  try {
    // Fetch product to delete its file image
    const product = await dbHelper.getProductById(req.params.id);
    if (product && product.image && !product.image.startsWith('uploads/sample_')) {
      try {
        const filePath = path.join(__dirname, product.image);
        await fs.unlink(filePath);
      } catch (err) {
        console.warn("Could not delete product image file on cleanup:", err.message);
      }
    }

    const success = await dbHelper.deleteProduct(req.params.id);
    if (!success) return res.status(404).json({ message: "Product not found" });

    res.json({ message: "Product deleted successfully" });
  } catch (error) {
    console.error("DELETE /api/products error:", error);
    res.status(500).json({ message: "Error deleting product", error: error.message });
  }
});

// 6. Get all orders (Admin only)
app.get('/api/orders', async (req, res) => {
  try {
    const orders = await dbHelper.getOrders();
    res.json(orders);
  } catch (error) {
    res.status(500).json({ message: "Error fetching orders", error: error.message });
  }
});

// 7. Place an order (User checkout)
app.post('/api/orders', async (req, res) => {
  try {
    const { customerName, customerPhone, customerAddress, items, totalAmount } = req.body;

    if (!customerName || !customerPhone || !customerAddress || !items || !items.length || !totalAmount) {
      return res.status(400).json({ message: "Missing required order details" });
    }

    const order = await dbHelper.createOrder({
      customerName,
      customerPhone,
      customerAddress,
      items,
      totalAmount: Number(totalAmount)
    });

    res.status(201).json(order);
  } catch (error) {
    console.error("POST /api/orders error:", error);
    res.status(500).json({ message: "Error placing order", error: error.message });
  }
});

// Health check endpoint
app.get('/api/health', (req, res) => {
  res.json({ status: 'OK', database: mongoose.connection.readyState === 1 ? 'MongoDB' : 'JSON File Fallback' });
});

// Start Server
const MONGO_URI = process.env.MONGODB_URI || 'mongodb://127.0.0.1:27017/hkstores';
connectDB(MONGO_URI).then(() => {
  app.listen(PORT, () => {
    console.log(`📡 HK Stores Express Server running on port ${PORT}`);
  });
});
