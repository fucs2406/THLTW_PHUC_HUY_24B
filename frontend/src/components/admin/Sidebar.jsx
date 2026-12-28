"use client";

import Link from "next/link";
import { usePathname } from "next/navigation";

// Menu quản trị chia nhóm
const groups = [
  { title: "", items: [{ href: "/admin", label: "Tổng quan" }] },
  {
    title: "Bán hàng",
    items: [
      { href: "/admin/orders", label: "Đơn hàng" },
      { href: "/admin/promotions", label: "Khuyến mãi" },
      { href: "/admin/users", label: "Thành viên" },
    ],
  },
  {
    title: "Sản phẩm",
    items: [
      { href: "/admin/products", label: "Sản phẩm" },
      { href: "/admin/categories", label: "Danh mục" },
      { href: "/admin/brands", label: "Thương hiệu" },
      { href: "/admin/stock", label: "Kho hàng" },
    ],
  },
  {
    title: "Nội dung",
    items: [
      { href: "/admin/post-categories", label: "Chủ đề bài viết" },
      { href: "/admin/posts", label: "Bài viết" },
      { href: "/admin/pages", label: "Trang đơn" },
      { href: "/admin/menus", label: "Menu" },
      { href: "/admin/banners", label: "Banner" },
    ],
  },
  {
    title: "Hệ thống",
    items: [
      { href: "/admin/contacts", label: "Liên hệ" },
      { href: "/admin/settings", label: "Cấu hình" },
    ],
  },
];

export default function Sidebar() {
  const pathname = usePathname(); // cần "use client" để dùng hook này
  const isActive = (href) => (href === "/admin" ? pathname === "/admin" : pathname.startsWith(href));

  return (
    <aside className="w-56 shrink-0 bg-gray-900 text-gray-300">
      <div className="px-5 py-4 text-lg font-bold text-white">E-Shop Admin</div>
      <nav className="space-y-4 px-3 pb-6">
        {groups.map((g) => (
          <div key={g.title || "home"}>
            {g.title && <p className="mb-1 px-3 text-xs uppercase tracking-wide text-gray-500">{g.title}</p>}
            {g.items.map((item) => (
              <Link
                key={item.href}
                href={item.href}
                className={`block rounded-md px-3 py-2 text-sm ${isActive(item.href) ? "bg-brand text-white" : "hover:bg-gray-800"}`}
              >
                {item.label}
              </Link>
            ))}
          </div>
        ))}
      </nav>
    </aside>
  );
}
