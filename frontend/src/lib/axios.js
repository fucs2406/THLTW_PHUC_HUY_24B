import axios from "axios";

// Một "bản axios" dùng chung cho cả dự án: cấu hình sẵn địa chỉ API và header
const api = axios.create({
  baseURL: process.env.NEXT_PUBLIC_API_URL, // http://127.0.0.1:8001/api
  headers: {
    Accept: "application/json", // buộc Laravel luôn trả JSON, kể cả khi lỗi
  },
  timeout: 10000, // quá 10 giây không phản hồi thì báo lỗi
});

export default api;

// Lấy câu thông báo lỗi dễ hiểu từ lỗi axios
export function getErrorMessage(error) {
  if (error.response) {
    // Server có trả lời nhưng mã lỗi 4xx, 5xx
    return error.response.data?.message || `Lỗi ${error.response.status}`;
  }
  // Không nhận được phản hồi: backend chưa chạy, sai địa chỉ, bị chặn CORS...
  return "Không kết nối được API. Kiểm tra backend Laravel đã chạy chưa.";
}

// Lỗi 422 của Laravel: { errors: { price: ["..."] } } -> { price: "..." }
export function getFieldErrors(error) {
  const errors = error.response?.data?.errors || {};
  return Object.fromEntries(Object.entries(errors).map(([field, list]) => [field, list[0]]));
}
