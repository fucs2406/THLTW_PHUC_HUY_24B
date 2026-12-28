import Link from "next/link";
import { orders, ORDER_STATUS } from "@/data/mock";
import { paginate } from "@/lib/paginate";
import { formatPrice, formatDate } from "@/lib/format";
import PageHeader from "@/components/admin/PageHeader";
import SearchForm from "@/components/admin/SearchForm";
import StatusBadge from "@/components/admin/StatusBadge";
import Table from "@/components/admin/Table";
import Pagination from "@/components/ui/Pagination";

export const metadata = { title: "Quản lý đơn hàng" };

export default async function AdminOrdersPage({ searchParams }) {
  const { q = "", status = "", page } = await searchParams;
  const filtered = orders
    .filter((o) => `${o.order_code} ${o.receiver_name}`.toLowerCase().includes(q.toLowerCase()))
    .filter((o) => status === "" || o.status === Number(status))
    .sort((a, b) => b.id - a.id);
  const { data, meta } = paginate(filtered, page, 5);

  return (
    <div>
      <PageHeader title="Quản lý đơn hàng" />
      <SearchForm action="/admin/orders" defaultValue={q} placeholder="Mã đơn, tên khách...">
        <select name="status" defaultValue={status} className="input max-w-48">
          <option value="">Tất cả trạng thái</option>
          {ORDER_STATUS.map((label, i) => <option key={i} value={i}>{label}</option>)}
        </select>
      </SearchForm>

      <Table headers={["Mã đơn", "Người nhận", "Điện thoại", "Tổng tiền", "Thanh toán", "Ngày đặt", "Trạng thái", "Thao tác"]}>
        {data.map((o) => (
          <tr key={o.id}>
            <td className="font-medium">{o.order_code}</td>
            <td>{o.receiver_name}</td>
            <td>{o.receiver_phone}</td>
            <td>{formatPrice(o.total)}</td>
            <td className="uppercase">{o.payment_method}</td>
            <td>{formatDate(o.created_at)}</td>
            <td><StatusBadge status={o.status} type="order" /></td>
            <td><Link href={`/admin/orders/${o.id}`} className="text-brand">Chi tiết</Link></td>
          </tr>
        ))}
      </Table>

      <Pagination meta={meta} basePath="/admin/orders" query={{ q, status }} />
    </div>
  );
}
