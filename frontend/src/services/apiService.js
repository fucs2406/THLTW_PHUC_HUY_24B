import api from "@/lib/axios";

// Hàm tạo service dùng chung: truyền vào đường dẫn API của một bảng,
// nhận về object có đủ các hàm xem, thêm, sửa, xóa, thùng rác của bảng đó
function createService(url) {
  return {
    // Danh sách có phân trang: GET {url}?keyword=&page=&per_page=
    getAll: (params) => api.get(url, { params }),

    // Chi tiết 1 dòng (đổ dữ liệu vào form sửa): GET {url}/5
    getById: (id) => api.get(`${url}/${id}`),

    // Thêm: POST {url}. data là FormData (form có file) hoặc object thường
    create: (data) => api.post(url, data),

    // Sửa: form có file và form không có file gửi khác nhau
    update: (id, data) => {
      if (data instanceof FormData) {
        // PHP không đọc được file gửi bằng PUT, nên gửi POST kèm _method=PUT
        data.append("_method", "PUT");
        return api.post(`${url}/${id}`, data);
      }
      return api.put(`${url}/${id}`, data); // object thường: axios tự gửi JSON
    },

    // Xóa mềm (đưa vào thùng rác): DELETE {url}/5
    remove: (id) => api.delete(`${url}/${id}`),

    // ----- Thùng rác -----
    // Danh sách đã xóa mềm: GET {url}/trashed?page=
    getTrashed: (params) => api.get(`${url}/trashed`, { params }),

    // Phục hồi: PATCH {url}/5/restore
    restore: (id) => api.patch(`${url}/${id}/restore`),

    // Xóa vĩnh viễn: DELETE {url}/5/force
    forceDelete: (id) => api.delete(`${url}/${id}/force`),
  };
}

// ----- Mỗi bảng chỉ cần 1 dòng -----
export const productService = createService("/admin/products");
export const categoryService = createService("/admin/categories");
export const brandService = createService("/admin/brands");

// API công khai, chỉ đọc: dùng cho các ô chọn trong form sản phẩm
export const catalogService = {
  // Cây danh mục: [{ id, name, children: [{ id, name }, ...] }, ...]
  getCategories: () => api.get("/categories", { params: { all: 1 } }),

  // Danh sách nhãn hàng đang hoạt động
  getBrands: () => api.get("/brands", { params: { per_page: 100 } }),
};
