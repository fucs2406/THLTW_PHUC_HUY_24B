// Hộp thông báo: type="success" (xanh lá) hoặc "error" (đỏ)
export default function Alert({ type = "success", children }) {
  if (!children) return null;
  const color = type === "error" ? "bg-red-50 text-red-700" : "bg-green-50 text-green-700";
  return <p className={`mb-4 rounded-md px-3 py-2 text-sm ${color}`}>{children}</p>;
}
