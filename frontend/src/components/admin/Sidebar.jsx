"use client";

import Link from "next/link";
import { usePathname } from "next/navigation";

// Menu quản trị
const groups = [
  { title: "", items: [{ href: "/admin", label: "Tổng quan" }] },
  {
    title: "Quản lý",
    items: [
      { href: "/admin/products", label: "Sản phẩm" },
      { href: "/admin/categories", label: "Danh mục" },
      { href: "/admin/brands", label: "Thương hiệu" },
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
