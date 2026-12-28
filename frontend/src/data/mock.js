// Dữ liệu tĩnh cho Buổi 1. Tên trường trùng với các bảng trong CSDL
// (categories, brands, products, members, orders) để buổi sau chỉ cần
// thay nguồn dữ liệu bằng API, không phải sửa giao diện.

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

export const members = [
  { id: 1, full_name: "Nguyễn Văn An", email: "an.nguyen@gmail.com", phone: "0901234567", status: 1, created_at: "2026-08-01T08:00:00" },
  { id: 2, full_name: "Trần Thị Bình", email: "binh.tran@gmail.com", phone: "0912345678", status: 1, created_at: "2026-08-05T10:30:00" },
  { id: 3, full_name: "Lê Minh Châu", email: "chau.le@gmail.com", phone: "0923456789", status: 0, created_at: "2026-08-12T14:15:00" },
  { id: 4, full_name: "Phạm Quốc Dũng", email: "dung.pham@gmail.com", phone: "0934567890", status: 1, created_at: "2026-09-02T09:45:00" },
  { id: 5, full_name: "Võ Thu Hà", email: "ha.vo@gmail.com", phone: "0945678901", status: 1, created_at: "2026-09-10T16:20:00" },
  { id: 6, full_name: "Đặng Gia Huy", email: "huy.dang@gmail.com", phone: "0956789012", status: 1, created_at: "2026-09-18T11:05:00" },
];

// status đơn hàng: 0 Chờ xác nhận, 1 Đã xác nhận, 2 Đang giao, 3 Hoàn tất, 4 Đã hủy
export const ORDER_STATUS = ["Chờ xác nhận", "Đã xác nhận", "Đang giao", "Hoàn tất", "Đã hủy"];

export const orders = [
  { id: 1, order_code: "DH20260920001", receiver_name: "Nguyễn Văn An", receiver_phone: "0901234567", total: 21490000, payment_method: "COD", status: 3, created_at: "2026-09-20T09:15:00" },
  { id: 2, order_code: "DH20260921002", receiver_name: "Trần Thị Bình", receiver_phone: "0912345678", total: 4990000, payment_method: "banking", status: 2, created_at: "2026-09-21T14:02:00" },
  { id: 3, order_code: "DH20260922003", receiver_name: "Lê Minh Châu", receiver_phone: "0923456789", total: 28180000, payment_method: "COD", status: 1, created_at: "2026-09-22T10:40:00" },
  { id: 4, order_code: "DH20260922004", receiver_name: "Phạm Quốc Dũng", receiver_phone: "0934567890", total: 790000, payment_method: "momo", status: 4, created_at: "2026-09-22T16:25:00" },
  { id: 5, order_code: "DH20260923005", receiver_name: "Võ Thu Hà", receiver_phone: "0945678901", total: 15490000, payment_method: "COD", status: 0, created_at: "2026-09-23T08:05:00" },
  { id: 6, order_code: "DH20260924006", receiver_name: "Đặng Gia Huy", receiver_phone: "0956789012", total: 2190000, payment_method: "banking", status: 0, created_at: "2026-09-24T19:30:00" },
];

// Giỏ hàng mẫu: mỗi dòng giống bảng cart_items (product_id, quantity, price)
export const cartItems = [
  { product_id: 1, quantity: 1, price: 21490000 },
  { product_id: 14, quantity: 2, price: 5490000 },
];

// ---- Các hàm truy vấn dữ liệu mẫu ----

export function getProductBySlug(slug) {
  return products.find((p) => p.slug === slug && p.status === 1);
}

export function getProductById(id) {
  return products.find((p) => p.id === Number(id));
}

export function getCategoryName(id) {
  return categories.find((c) => c.id === id)?.name ?? "—";
}

export function getBrandName(id) {
  return brands.find((b) => b.id === id)?.name ?? "—";
}

export function getCartLines() {
  return cartItems.map((item) => ({
    ...item,
    product: getProductById(item.product_id),
    subtotal: item.price * item.quantity,
  }));
}

// ---- Dữ liệu cho các trang phần B ----
export const settings = {
  site_name: "E-Shop",
  hotline: "1900 1234",
  email: "hotro@eshop.vn",
  address: "12 Nguyễn Văn Bảo, Gò Vấp, TP.HCM",
  facebook: "https://facebook.com/eshop",
  shipping_fee: 30000,
  free_shipping_from: 500000,
};

export const orderItems = [
  { id: 1, order_id: 1, product_id: 1, product_name: "iPhone 16 128GB", price: 21490000, quantity: 1, subtotal: 21490000 },
  { id: 2, order_id: 3, product_id: 5, product_name: "MacBook Air M3 13 inch", price: 25990000, quantity: 1, subtotal: 25990000 },
  { id: 3, order_id: 3, product_id: 12, product_name: "Chuột Logitech MX Master 3S", price: 2190000, quantity: 1, subtotal: 2190000 },
  { id: 4, order_id: 5, product_id: 9, product_name: "iPad Air M2 11 inch", price: 15490000, quantity: 1, subtotal: 15490000 },
];

export const postCategories = [
  { id: 1, name: "Tin công nghệ", slug: "tin-cong-nghe", status: 1 },
  { id: 2, name: "Khuyến mãi", slug: "khuyen-mai", status: 1 },
  { id: 3, name: "Hướng dẫn", slug: "huong-dan", status: 1 },
];

export const posts = [
  { id: 1, post_category_id: 1, title: "iPhone 16 có gì mới?", slug: "iphone-16-co-gi-moi", summary: "Tổng hợp các điểm mới đáng chú ý trên iPhone 16.", content: "<p>iPhone 16 dùng chip A18, thêm nút Camera Control...</p>", thumbnail: null, view_count: 120, status: 1, published_at: "2026-09-10T08:00:00" },
  { id: 2, post_category_id: 2, title: "Giảm đến 10% cho laptop mùa tựu trường", slug: "giam-gia-laptop-tuu-truong", summary: "Nhập mã GIAM10 để được giảm giá khi mua laptop.", content: "<p>Chương trình áp dụng đến hết tháng 12...</p>", thumbnail: null, view_count: 85, status: 1, published_at: "2026-09-15T08:00:00" },
  { id: 3, post_category_id: 3, title: "Cách chọn tai nghe chống ồn", slug: "cach-chon-tai-nghe-chong-on", summary: "Những tiêu chí cần biết trước khi mua tai nghe.", content: "<p>Chống ồn chủ động (ANC) là...</p>", thumbnail: null, view_count: 40, status: 1, published_at: "2026-09-20T08:00:00" },
  { id: 4, post_category_id: 1, title: "So sánh MacBook Air M3 và M4", slug: "so-sanh-macbook-air-m3-m4", summary: "Nên mua bản nào?", content: "<p>Bài viết đang soạn...</p>", thumbnail: null, view_count: 0, status: 0, published_at: null },
];

export const pages = [
  { id: 1, title: "Giới thiệu", slug: "gioi-thieu", content: "<p>E-Shop là website bán hàng công nghệ...</p>", status: 1, updated_at: "2026-09-01T08:00:00" },
  { id: 2, title: "Chính sách đổi trả", slug: "chinh-sach-doi-tra", content: "<p>Đổi trả trong 7 ngày nếu sản phẩm lỗi do nhà sản xuất...</p>", status: 1, updated_at: "2026-09-01T08:00:00" },
  { id: 3, title: "Hướng dẫn mua hàng", slug: "huong-dan-mua-hang", content: "<p>Bước 1: chọn sản phẩm. Bước 2: thêm vào giỏ...</p>", status: 1, updated_at: "2026-09-01T08:00:00" },
];

// position: header | footer | sidebar; parent_id: menu cha (menu 2 cấp)
export const menus = [
  { id: 1, parent_id: null, name: "Trang chủ", link: "/", position: "header", sort_order: 1, status: 1 },
  { id: 2, parent_id: null, name: "Sản phẩm", link: "/products", position: "header", sort_order: 2, status: 1 },
  { id: 3, parent_id: null, name: "Tin tức", link: "/posts", position: "header", sort_order: 3, status: 1 },
  { id: 4, parent_id: null, name: "Liên hệ", link: "/contact", position: "header", sort_order: 4, status: 1 },
  { id: 5, parent_id: null, name: "Giới thiệu", link: "/pages/gioi-thieu", position: "footer", sort_order: 1, status: 1 },
  { id: 6, parent_id: null, name: "Chính sách đổi trả", link: "/pages/chinh-sach-doi-tra", position: "footer", sort_order: 2, status: 1 },
  { id: 7, parent_id: null, name: "Hướng dẫn mua hàng", link: "/pages/huong-dan-mua-hang", position: "footer", sort_order: 3, status: 1 },
];

export const banners = [
  { id: 1, title: "Công nghệ chính hãng – Giá tốt mỗi ngày", image: null, link: "/products", position: "slider", sort_order: 1, status: 1 },
  { id: 2, title: "Laptop mùa tựu trường giảm đến 10%", image: null, link: "/products?category=laptop", position: "slider", sort_order: 2, status: 1 },
];

// discount_type: percent (theo %) | fixed (số tiền)
export const promotions = [
  { id: 1, code: "GIAM10", name: "Giảm 10% tối đa 200.000đ", discount_type: "percent", discount_value: 10, max_discount: 200000, min_order_value: 500000, quantity: 100, used_count: 12, start_date: "2026-09-01T00:00:00", end_date: "2026-12-31T23:59:59", status: 1 },
  { id: 2, code: "FREESHIP", name: "Giảm 30.000đ", discount_type: "fixed", discount_value: 30000, max_discount: null, min_order_value: 0, quantity: 50, used_count: 50, start_date: "2026-08-01T00:00:00", end_date: "2026-08-31T23:59:59", status: 1 },
];

export const contacts = [
  { id: 1, full_name: "Ngô Thị Lan", email: "lan.ngo@gmail.com", phone: "0967890123", subject: "Tư vấn laptop", message: "Mình cần laptop học lập trình, tầm 15 triệu.", status: 0, reply_note: null, created_at: "2026-09-25T10:00:00" },
  { id: 2, full_name: "Bùi Văn Nam", email: "nam.bui@gmail.com", phone: null, subject: "Bảo hành", message: "Chuột bị lỗi click đúp.", status: 1, reply_note: "Đã gọi hướng dẫn gửi bảo hành.", created_at: "2026-09-20T15:30:00" },
];

// type: in (phiếu nhập) | out (phiếu xuất)
export const stockReceipts = [
  { id: 1, code: "PN2609200001", type: "in", supplier: "Công ty ABC", reason: null, total_amount: 200000000, admin: "Quản trị viên", created_at: "2026-09-20T09:00:00" },
  { id: 2, code: "PX2609220001", type: "out", supplier: null, reason: "Hàng lỗi trả nhà cung cấp", total_amount: 0, admin: "Quản trị viên", created_at: "2026-09-22T14:00:00" },
];

export function getOrderItems(orderId) {
  return orderItems.filter((i) => i.order_id === Number(orderId));
}
