// Ô tìm kiếm dạng GET cho các trang quản lý; children: bộ lọc thêm (nếu có)
export default function SearchForm({ action, defaultValue, placeholder = "Tìm kiếm...", children }) {
  return (
    <form action={action} className="mb-4 flex gap-2">
      <input name="q" defaultValue={defaultValue} placeholder={placeholder} className="input max-w-xs" />
      {children}
      <button className="btn-outline">Lọc</button>
    </form>
  );
}
