import { contacts } from "@/data/mock";
import { formatDate } from "@/lib/format";
import PageHeader from "@/components/admin/PageHeader";
import SearchForm from "@/components/admin/SearchForm";
import Table from "@/components/admin/Table";

export const metadata = { title: "Quản lý liên hệ" };

export default async function AdminContactsPage({ searchParams }) {
  const { q = "", status = "" } = await searchParams;
  const list = contacts
    .filter((c) => `${c.full_name} ${c.email} ${c.subject}`.toLowerCase().includes(q.toLowerCase()))
    .filter((c) => status === "" || c.status === Number(status));

  return (
    <div>
      <PageHeader title="Quản lý liên hệ" />
      <SearchForm action="/admin/contacts" defaultValue={q} placeholder="Tên, email, tiêu đề...">
        <select name="status" defaultValue={status} className="input max-w-48">
          <option value="">Tất cả</option>
          <option value="0">Chưa xử lý</option>
          <option value="1">Đã xử lý</option>
        </select>
      </SearchForm>
      <Table headers={["Ngày gửi", "Người gửi", "Tiêu đề", "Nội dung", "Trạng thái"]}>
        {list.map((c) => (
          <tr key={c.id}>
            <td className="whitespace-nowrap">{formatDate(c.created_at)}</td>
            <td><b>{c.full_name}</b><br /><span className="text-xs text-gray-500">{c.email}</span></td>
            <td>{c.subject}</td>
            <td className="max-w-xs truncate">{c.message}</td>
            <td>
              <span className={`rounded-full px-2 py-0.5 text-xs ${c.status === 1 ? "bg-green-100 text-green-700" : "bg-yellow-100 text-yellow-700"}`}>
                {c.status === 1 ? "Đã xử lý" : "Chưa xử lý"}
              </span>
            </td>
          </tr>
        ))}
      </Table>
    </div>
  );
}
