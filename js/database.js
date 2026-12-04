// ==========================================
// CLAP SHOPPING — PRODUCT DATABASE
// ==========================================

const PRODUCT_DATABASE = [
  {
    id: 1,
    name: "Sac à dos Moderne",
    price: 15000,
    description: "Sac à dos résistant et élégant pour tous les jours",
    image: "images/product-1.jpg",
    stock: 25,
    category: "Accessoires"
  },
  {
    id: 2,
    name: "Baskets Confort",
    price: 28000,
    description: "Chaussures légères et confortables pour homme et femme",
    image: "images/product-2.jpg",
    stock: 18,
    category: "Chaussures"
  },
  {
    id: 3,
    name: "Montre Classique",
    price: 45000,
    description: "Montre analogique élégante en acier inoxydable",
    image: "images/product-3.jpg",
    stock: 12,
    category: "Accessoires"
  },
  {
    id: 4,
    name: "Robe d'Été",
    price: 22000,
    description: "Robe légère et stylée en coton",
    image: "images/product-4.jpg",
    stock: 30,
    category: "Vêtements"
  },
  {
    id: 5,
    name: "Casque Bluetooth",
    price: 35000,
    description: "Écouteurs sans fil avec réduction de bruit",
    image: "images/product-5.jpg",
    stock: 8,
    category: "Électronique"
  },
  {
    id: 6,
    name: "Pantalon Chino",
    price: 19000,
    description: "Pantalon décontracté coupe moderne",
    image: "images/product-6.jpg",
    stock: 22,
    category: "Vêtements"
  },
  {
    id: 7,
    name: "Pochette en Cuir",
    price: 12000,
    description: "Pochette élégante pour documents ou téléphone",
    image: "images/product-7.jpg",
    stock: 40,
    category: "Accessoires"
  },
  {
    id: 8,
    name: "T-shirt Premium",
    price: 8500,
    description: "T-shirt 100% coton, doux et durable",
    image: "images/product-8.jpg",
    stock: 55,
    category: "Vêtements"
  }
];

// ==========================================
// HELPER FUNCTIONS
// ==========================================

/**
 * Get a single product by its ID
 * @param {number} productId - The product ID to search for
 * @returns {object|undefined} Product object or undefined
 */
function getProductById(productId) {
  return PRODUCT_DATABASE.find(product => product.id === Number(productId));
}

/**
 * Get all products
 * @returns {array} Array of all products
 */
function getAllProducts() {
  return PRODUCT_DATABASE;
}

/**
 * Get products by category
 * @param {string} category - Category name to filter
 * @returns {array} Filtered products array
 */
function getProductsByCategory(category) {
  return PRODUCT_DATABASE.filter(product => product.category === category);
}

/**
 * Get all unique categories
 * @returns {array} Array of unique category names
 */
function getAllCategories() {
  return [...new Set(PRODUCT_DATABASE.map(p => p.category))];
}

/**
 * Search products by name or description
 * @param {string} query - Search term
 * @returns {array} Matching products
 */
function searchProducts(query) {
  const term = query.toLowerCase();
  return PRODUCT_DATABASE.filter(product =>
    product.name.toLowerCase().includes(term) ||
    product.description.toLowerCase().includes(term)
  );
}
