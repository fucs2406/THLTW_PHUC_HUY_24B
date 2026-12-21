// Nhãn + ô nhập liệu, dùng chung cho mọi form
export default function Field({ label, children }) {
  return (
    <label className="block">
      <span className="mb-1 block text-sm font-medium">{label}</span>
      {children}
    </label>
  );
}
