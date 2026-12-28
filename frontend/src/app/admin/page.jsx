import { products, members, orders } from "@/data/mock";
import { formatPrice, formatDate } from "@/lib/format";
import StatCard from "@/components/admin/StatCard";
import StatusBadge from "@/components/admin/StatusBadge";
import Table from "@/components/admin/Table";

export default function AdminHomePage() {
  const revenue = orders.filter((o) => o.status === 3).reduce((sum, o) => sum + o.total, 0);
  const pending = orders.filter((o) => o.status === 0).length;
  const recent = [...orders].sort((a, b) => b.id - a.id).slice(0, 5);

  return (
    <div className="space-y-6">
      <h1 className="text-2xl font-bold">Tổng quan</h1>

      <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <StatCard label="Doanh thu (đơn hoàn tất)" value={formatPrice(revenue)} />
        <StatCard label="Đơn chờ xác nhận" value={pending} />
        <StatCard label="Sản phẩm" value={products.length} />
        <StatCard label="Thành viên" value={members.length} />
      </div>

      <section>
        <h2 className="mb-3 text-lg font-semibold">Đơn hàng gần đây</h2>
        <Table headers={["Mã đơn", "Khách hàng", "Tổng tiền", "Ngày đặt", "Trạng thái"]}>
          {recent.map((o) => (
            <tr key={o.id}>
              <td className="font-medium">{o.order_code}</td>
              <td>{o.receiver_name}</td>
              <td>{formatPrice(o.total)}</td>
              <td>{formatDate(o.created_at)}</td>
              <td><StatusBadge status={o.status} type="order" /></td>
            </tr>
          ))}
        </Table>
      </section>
    </div>
  );
}
