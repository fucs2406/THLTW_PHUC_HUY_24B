import Link from "next/link";
import { getCartLines } from "@/data/mock";
import { formatPrice } from "@/lib/format";

export const metadata = { title: "Giỏ hàng" };

export default function CartPage() {
  const lines = getCartLines();
  const total = lines.reduce((sum, l) => sum + l.subtotal, 0);

  if (lines.length === 0) {
    return <p className="py-10 text-center">Giỏ hàng trống. <Link href="/products" className="text-brand">Mua sắm ngay</Link></p>;
  }

  return (
    <div className="grid gap-6 md:grid-cols-[1fr_300px]">
      <section className="overflow-x-auto rounded-lg border bg-white">
        <table className="w-full text-sm">
          <thead className="bg-gray-50 text-left">
            <tr>
              <th className="p-3">Sản phẩm</th><th className="p-3">Đơn giá</th>
              <th className="p-3">Số lượng</th><th className="p-3">Thành tiền</th><th className="p-3"></th>
            </tr>
          </thead>
          <tbody>
            {lines.map((l) => (
              <tr key={l.product_id} className="border-t">
                <td className="p-3">
                  <Link href={`/products/${l.product.slug}`} className="font-medium hover:text-brand">{l.product.name}</Link>
                </td>
                <td className="p-3">{formatPrice(l.price)}</td>
                <td className="p-3"><input type="number" min={1} defaultValue={l.quantity} className="input w-20" /></td>
                <td className="p-3 font-semibold">{formatPrice(l.subtotal)}</td>
                <td className="p-3"><button className="text-accent">Xóa</button></td>
              </tr>
            ))}
          </tbody>
        </table>
      </section>

      <aside className="h-fit space-y-4 rounded-lg border bg-white p-4">
        <h2 className="font-semibold">Tóm tắt đơn hàng</h2>
        <div className="flex justify-between text-sm"><span>Tạm tính</span><span>{formatPrice(total)}</span></div>
        <div className="flex justify-between border-t pt-3 font-semibold">
          <span>Tổng cộng</span><span className="text-accent">{formatPrice(total)}</span>
        </div>
        <Link href="/checkout" className="btn w-full">Tiến hành thanh toán</Link>
        <Link href="/products" className="btn-outline w-full">Tiếp tục mua sắm</Link>
      </aside>
    </div>
  );
}
