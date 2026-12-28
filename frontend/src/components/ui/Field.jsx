// Nhãn + ô nhập liệu, dùng chung cho mọi form
// Nhãn + ô nhập liệu + dòng báo lỗi (nếu có), dùng chung cho mọi form
export default function Field({ label, error, children }) {
  return (
    <label className="block">
      <span className="mb-1 block text-sm font-medium">{label}</span>
      {children}
      {error && <span className="mt-1 block text-xs text-accent">{error}</span>}
    </label>
  );
}
