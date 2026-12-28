import Link from "next/link";

export default function Topbar() {
  return (
    <header className="flex items-center justify-between border-b bg-white px-6 py-3">
      <Link href="/" className="text-sm text-gray-500 hover:text-brand">← Xem trang shop</Link>
      <div className="flex items-center gap-3 text-sm">
        <span>Xin chào, <b>admin</b></span>
        <button className="btn-outline py-1">Đăng xuất</button>
      </div>
    </header>
  );
}
