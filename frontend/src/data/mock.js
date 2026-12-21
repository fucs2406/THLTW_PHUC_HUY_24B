// Dữ liệu tĩnh cho Admin (Tổng quan, Danh mục, Thương hiệu, Sản phẩm).
// Tên trường trùng với các bảng trong CSDL để buổi sau nối API Laravel.

export const categories = [
  { id: 1, parent_id: null, name: "Điện thoại", slug: "dien-thoai", status: 1 },
  { id: 2, parent_id: null, name: "Laptop", slug: "laptop", status: 1 },
  { id: 3, parent_id: null, name: "Máy tính bảng", slug: "may-tinh-bang", status: 1 },
  { id: 4, parent_id: null, name: "Phụ kiện", slug: "phu-kien", status: 1 },
];

export const brands = [
  { id: 1, name: "Apple", slug: "apple", status: 1 },
  { id: 2, name: "Samsung", slug: "samsung", status: 1 },
  { id: 3, name: "Xiaomi", slug: "xiaomi", status: 1 },
  { id: 4, name: "Asus", slug: "asus", status: 1 },
  { id: 5, name: "Logitech", slug: "logitech", status: 0 },
];

export const products = [
  { id: 1, category_id: 1, brand_id: 1, sku: "DT001", name: "iPhone 16 128GB", slug: "iphone-16-128gb", price: 22990000, sale_price: 21490000, quantity: 25, thumbnail: null, short_description: "Chip A18, camera 48MP.", is_featured: 1, status: 1 },
  { id: 2, category_id: 1, brand_id: 2, sku: "DT002", name: "Samsung Galaxy S25", slug: "samsung-galaxy-s25", price: 19990000, sale_price: null, quantity: 18, thumbnail: null, short_description: "Màn hình 6.2 inch, Snapdragon 8 Elite.", is_featured: 1, status: 1 },
  { id: 3, category_id: 1, brand_id: 3, sku: "DT003", name: "Xiaomi Redmi Note 14", slug: "xiaomi-redmi-note-14", price: 5490000, sale_price: 4990000, quantity: 40, thumbnail: null, short_description: "Pin 5500mAh, sạc nhanh 45W.", is_featured: 1, status: 1 },
  { id: 4, category_id: 1, brand_id: 2, sku: "DT004", name: "Samsung Galaxy A56", slug: "samsung-galaxy-a56", price: 9990000, sale_price: null, quantity: 0, thumbnail: null, short_description: "Kháng nước IP67.", is_featured: 0, status: 1 },
  { id: 5, category_id: 2, brand_id: 1, sku: "LT001", name: "MacBook Air M3 13 inch", slug: "macbook-air-m3", price: 27990000, sale_price: 25990000, quantity: 12, thumbnail: null, short_description: "Mỏng nhẹ 1.24kg, pin 18 giờ.", is_featured: 1, status: 1 },
  { id: 6, category_id: 2, brand_id: 4, sku: "LT002", name: "Asus Vivobook 15", slug: "asus-vivobook-15", price: 14490000, sale_price: null, quantity: 20, thumbnail: null, short_description: "Core i5, RAM 16GB, SSD 512GB.", is_featured: 0, status: 1 },
  { id: 7, category_id: 2, brand_id: 4, sku: "LT003", name: "Asus ROG Strix G16", slug: "asus-rog-strix-g16", price: 35990000, sale_price: 32990000, quantity: 6, thumbnail: null, short_description: "RTX 4060, màn 165Hz.", is_featured: 1, status: 1 },
  { id: 8, category_id: 2, brand_id: 1, sku: "LT004", name: "MacBook Pro M4 14 inch", slug: "macbook-pro-m4", price: 39990000, sale_price: null, quantity: 8, thumbnail: null, short_description: "Màn Liquid Retina XDR.", is_featured: 0, status: 1 },
  { id: 9, category_id: 3, brand_id: 1, sku: "TB001", name: "iPad Air M2 11 inch", slug: "ipad-air-m2", price: 16990000, sale_price: 15490000, quantity: 15, thumbnail: null, short_description: "Hỗ trợ Apple Pencil Pro.", is_featured: 1, status: 1 },
  { id: 10, category_id: 3, brand_id: 2, sku: "TB002", name: "Samsung Galaxy Tab S10", slug: "samsung-galaxy-tab-s10", price: 18990000, sale_price: null, quantity: 10, thumbnail: null, short_description: "Kèm bút S Pen.", is_featured: 0, status: 1 },
  { id: 11, category_id: 3, brand_id: 3, sku: "TB003", name: "Xiaomi Pad 7", slug: "xiaomi-pad-7", price: 8990000, sale_price: 8490000, quantity: 22, thumbnail: null, short_description: "Màn 3.2K, 144Hz.", is_featured: 0, status: 1 },
  { id: 12, category_id: 4, brand_id: 5, sku: "PK001", name: "Chuột Logitech MX Master 3S", slug: "chuot-logitech-mx-master-3s", price: 2490000, sale_price: 2190000, quantity: 35, thumbnail: null, short_description: "Cảm biến 8000 DPI, sạc USB-C.", is_featured: 0, status: 1 },
  { id: 13, category_id: 4, brand_id: 5, sku: "PK002", name: "Bàn phím Logitech K380", slug: "ban-phim-logitech-k380", price: 790000, sale_price: null, quantity: 50, thumbnail: null, short_description: "Bluetooth, kết nối 3 thiết bị.", is_featured: 0, status: 1 },
  { id: 14, category_id: 4, brand_id: 1, sku: "PK003", name: "AirPods Pro 2", slug: "airpods-pro-2", price: 6190000, sale_price: 5490000, quantity: 30, thumbnail: null, short_description: "Chống ồn chủ động, cổng USB-C.", is_featured: 1, status: 1 },
  { id: 15, category_id: 4, brand_id: 2, sku: "PK004", name: "Sạc nhanh Samsung 45W", slug: "sac-nhanh-samsung-45w", price: 990000, sale_price: null, quantity: 60, thumbnail: null, short_description: "Super Fast Charging 2.0.", is_featured: 0, status: 1 },
  { id: 16, category_id: 4, brand_id: 3, sku: "PK005", name: "Pin dự phòng Xiaomi 20000mAh", slug: "pin-du-phong-xiaomi-20000", price: 690000, sale_price: 590000, quantity: 0, thumbnail: null, short_description: "Sạc 2 chiều 22.5W.", is_featured: 0, status: 0 },
];

export function getProductById(id) {
  return products.find((p) => p.id === Number(id));
}

export function getCategoryName(id) {
  return categories.find((c) => c.id === id)?.name ?? "—";
}

export function getBrandName(id) {
  return brands.find((b) => b.id === id)?.name ?? "—";
}
