import Link from "next/link";
import { orders } from "@/data/mock";
import { formatPrice, formatDate } from "@/lib/format";
import AccountNav from "@/components/shop/AccountNav";
import StatusBadge from "@/components/admin/StatusBadge";
import Table from "@/components/admin/Table";

export const metadata = { title: "Đơn hàng của tôi" };

export default function MyOrdersPage() {
  const myOrders = orders.slice(0, 3); // Buổi 1: lấy 3 đơn mẫu; Buổi 6 gọi API GET /orders

  return (
    <div className="grid gap-6 md:grid-cols-[220px_1fr]">
      <AccountNav active="/account/orders" />
      <section>
        <h1 className="mb-4 text-xl font-bold">Đơn hàng của tôi</h1>
        <Table headers={["Mã đơn", "Ngày đặt", "Tổng tiền", "Trạng thái", ""]}>
          {myOrders.map((o) => (
            <tr key={o.id}>
              <td className="font-medium">{o.order_code}</td>
              <td>{formatDate(o.created_at)}</td>
              <td>{formatPrice(o.total)}</td>
              <td><StatusBadge status={o.status} type="order" /></td>
              <td><Link href={`/account/orders/${o.order_code}`} className="text-brand">Chi tiết</Link></td>
            </tr>
          ))}
        </Table>
      </section>
    </div>
  );
}
