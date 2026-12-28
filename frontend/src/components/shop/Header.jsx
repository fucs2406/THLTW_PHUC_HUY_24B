import Link from "next/link";
import { categories, cartItems, menus, settings } from "@/data/mock";
import SearchBox from "./SearchBox";

export default function Header() {
  const cartCount = cartItems.reduce((sum, item) => sum + item.quantity, 0);
  const headerMenus = menus.filter((m) => m.position === "header" && m.status === 1);

  return (
    <header className="border-b bg-white">
      <div className="mx-auto flex max-w-6xl items-center gap-6 px-4 py-4">
        <Link href="/" className="text-xl font-bold text-brand">{settings.site_name}</Link>
        <SearchBox />
        <nav className="flex items-center gap-4 text-sm">
          <Link href="/account" className="hover:text-brand">Tài khoản</Link>
          <Link href="/login" className="hover:text-brand">Đăng nhập</Link>
          <Link href="/register" className="hover:text-brand">Đăng ký</Link>
          <Link href="/cart" className="btn">Giỏ hàng ({cartCount})</Link>
        </nav>
      </div>

      {/* Menu đầu trang */}
      <nav className="mx-auto flex max-w-6xl gap-6 px-4 pb-3 text-sm font-medium">
        {headerMenus.map((m) => (
          <Link key={m.id} href={m.link} className="hover:text-brand">{m.name}</Link>
        ))}
      </nav>

      {/* Thanh danh mục */}
      <div className="border-t bg-gray-50">
        <ul className="mx-auto flex max-w-6xl gap-6 overflow-x-auto px-4 py-2 text-sm">
          <li><Link href="/products" className="font-medium hover:text-brand">Tất cả sản phẩm</Link></li>
          {categories.map((c) => (
            <li key={c.id}>
              <Link href={`/products?category=${c.slug}`} className="hover:text-brand">{c.name}</Link>
            </li>
          ))}
        </ul>
      </div>
    </header>
  );
}
