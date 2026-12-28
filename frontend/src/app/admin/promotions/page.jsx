import { promotions } from "@/data/mock";
import { formatPrice, formatDate } from "@/lib/format";
import PageHeader from "@/components/admin/PageHeader";
import Table from "@/components/admin/Table";

export const metadata = { title: "Quản lý khuyến mãi" };

// Tình trạng của mã tại thời điểm hiện tại
function stateOf(p) {
  const now = new Date();
  if (p.status !== 1) return ["Tạm tắt", "bg-red-100 text-red-700"];
  if (now < new Date(p.start_date)) return ["Sắp diễn ra", "bg-blue-100 text-blue-700"];
  if (now > new Date(p.end_date) || p.used_count >= p.quantity) return ["Hết hạn", "bg-gray-200 text-gray-600"];
  return ["Đang chạy", "bg-green-100 text-green-700"];
}

export default function AdminPromotionsPage() {
  return (
    <div>
      <PageHeader title="Quản lý khuyến mãi" actionHref="/admin/promotions/create" actionLabel="+ Thêm mã" />
      <Table headers={["Mã", "Tên chương trình", "Mức giảm", "Đơn tối thiểu", "Đã dùng", "Thời gian", "Tình trạng"]}>
        {promotions.map((p) => {
          const [label, color] = stateOf(p);
          return (
            <tr key={p.id}>
              <td className="font-mono font-semibold">{p.code}</td>
              <td>{p.name}</td>
              <td>{p.discount_type === "percent" ? `${p.discount_value}%` : formatPrice(p.discount_value)}</td>
              <td>{formatPrice(p.min_order_value)}</td>
              <td>{p.used_count}/{p.quantity}</td>
              <td className="whitespace-nowrap text-xs">{formatDate(p.start_date)}<br />{formatDate(p.end_date)}</td>
              <td><span className={`rounded-full px-2 py-0.5 text-xs ${color}`}>{label}</span></td>
            </tr>
          );
        })}
      </Table>
    </div>
  );
}
