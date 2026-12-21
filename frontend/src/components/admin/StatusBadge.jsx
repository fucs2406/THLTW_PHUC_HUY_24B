// Hiển thị trạng thái Hiển thị / Ẩn (status 1/0)
export default function StatusBadge({ status }) {
  const active = status === 1;
  const label = active ? "Hiển thị" : "Ẩn";
  const color = active ? "bg-green-100 text-green-700" : "bg-gray-200 text-gray-600";
  return <span className={`rounded-full px-2 py-0.5 text-xs font-medium ${color}`}>{label}</span>;
}
