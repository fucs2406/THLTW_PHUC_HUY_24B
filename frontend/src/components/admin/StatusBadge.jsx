import { ORDER_STATUS } from "@/data/mock";

const orderColors = [
  "bg-yellow-100 text-yellow-700", // 0 Chờ xác nhận
  "bg-blue-100 text-blue-700",     // 1 Đã xác nhận
  "bg-indigo-100 text-indigo-700", // 2 Đang giao
  "bg-green-100 text-green-700",   // 3 Hoàn tất
  "bg-gray-200 text-gray-600",     // 4 Đã hủy
];

// type="order": hiển thị trạng thái đơn hàng; mặc định: Hiện / Ẩn (status 1/0)
export default function StatusBadge({ status, type }) {
  const label = type === "order" ? ORDER_STATUS[status] : status === 1 ? "Hiển thị" : "Ẩn";
  const color = type === "order" ? orderColors[status] : status === 1 ? orderColors[3] : orderColors[4];
  return <span className={`rounded-full px-2 py-0.5 text-xs font-medium ${color}`}>{label}</span>;
}
