import { notFound } from "next/navigation";
import { orders, getOrderItems } from "@/data/mock";
import { formatPrice, formatDate } from "@/lib/format";
import AccountNav from "@/components/shop/AccountNav";
import StatusBadge from "@/components/admin/StatusBadge";
import Table from "@/components/admin/Table";

export const metadata = { title: "Chi tiết đơn hàng" };

export default async function MyOrderDetailPage({ params }) {
  const { code } = await params;
  const order = orders.find((o) => o.order_code === code);
  if (!order) notFound();
  const items = getOrderItems(order.id);

  return (
    <div className="grid gap-6 md:grid-cols-[220px_1fr]">
      <AccountNav active="/account/orders" />
      <section className="space-y-4">
        <div className="flex items-center justify-between">
          <h1 className="text-xl font-bold">Đơn hàng {order.order_code}</h1>
          <StatusBadge status={order.status} type="order" />
        </div>
        <p className="text-sm text-gray-600">
          Ngày đặt: {formatDate(order.created_at)} · Người nhận: {order.receiver_name} – {order.receiver_phone}
        </p>
        <Table headers={["Sản phẩm", "Đơn giá", "SL", "Thành tiền"]}>
          {items.map((i) => (
            <tr key={i.id}>
              <td>{i.product_name}</td>
              <td>{formatPrice(i.price)}</td>
              <td>{i.quantity}</td>
              <td>{formatPrice(i.subtotal)}</td>
            </tr>
          ))}
        </Table>
        <p className="text-right text-lg">Tổng cộng: <b className="text-accent">{formatPrice(order.total)}</b></p>
        {order.status === 0 && <button className="btn-outline text-accent">Hủy đơn hàng</button>}
      </section>
    </div>
  );
}
