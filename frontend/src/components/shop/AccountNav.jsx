import Link from "next/link";

const items = [
  { href: "/account", label: "Thông tin tài khoản" },
  { href: "/account/orders", label: "Đơn hàng của tôi" },
];

export default function AccountNav({ active }) {
  return (
    <nav className="h-fit space-y-1 rounded-lg border bg-white p-3 text-sm">
      {items.map((i) => (
        <Link key={i.href} href={i.href}
          className={`block rounded-md px-3 py-2 ${active === i.href ? "bg-brand text-white" : "hover:bg-gray-100"}`}>
          {i.label}
        </Link>
      ))}
    </nav>
  );
}
