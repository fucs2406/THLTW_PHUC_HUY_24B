import Link from "next/link";
import { menus } from "@/data/mock";
import PageHeader from "@/components/admin/PageHeader";
import StatusBadge from "@/components/admin/StatusBadge";
import Table from "@/components/admin/Table";
import DemoForm from "@/components/ui/DemoForm";
import Field from "@/components/ui/Field";

export const metadata = { title: "Quản lý menu" };

const POSITIONS = { header: "Đầu trang", footer: "Chân trang", sidebar: "Cột bên" };

export default async function AdminMenusPage({ searchParams }) {
  const { position = "header", edit } = await searchParams;
  const list = menus.filter((m) => m.position === position).sort((a, b) => a.sort_order - b.sort_order);
  const editing = menus.find((m) => m.id === Number(edit));

  return (
    <div>
      <PageHeader title="Quản lý menu" />
      <div className="mb-4 flex gap-2">
        {Object.entries(POSITIONS).map(([key, label]) => (
          <Link key={key} href={`/admin/menus?position=${key}`}
            className={key === position ? "btn" : "btn-outline"}>{label}</Link>
        ))}
      </div>

      <div className="grid items-start gap-6 lg:grid-cols-[320px_1fr]">
        <DemoForm key={editing?.id ?? "new"} className="h-fit space-y-4 rounded-lg border bg-white p-5">
          <h2 className="font-semibold">{editing ? `Sửa: ${editing.name}` : "Thêm mục menu"}</h2>
          <Field label="Tên hiển thị"><input name="name" defaultValue={editing?.name} required className="input" /></Field>
          <Field label="Liên kết"><input name="link" defaultValue={editing?.link} placeholder="/products" className="input" /></Field>
          <Field label="Menu cha">
            <select name="parent_id" defaultValue={editing?.parent_id ?? ""} className="input">
              <option value="">-- Không (menu cấp 1) --</option>
              {list.filter((m) => !m.parent_id).map((m) => <option key={m.id} value={m.id}>{m.name}</option>)}
            </select>
          </Field>
          <Field label="Thứ tự"><input type="number" name="sort_order" defaultValue={editing?.sort_order ?? 0} className="input" /></Field>
          <input type="hidden" name="position" value={position} />
          <button className="btn">{editing ? "Cập nhật" : "Thêm mới"}</button>
        </DemoForm>

        <Table headers={["Thứ tự", "Tên", "Liên kết", "Trạng thái", "Thao tác"]}>
          {list.map((m) => (
            <tr key={m.id}>
              <td>{m.sort_order}</td>
              <td className="font-medium">{m.parent_id ? "— " : ""}{m.name}</td>
              <td>{m.link}</td>
              <td><StatusBadge status={m.status} /></td>
              <td className="space-x-3">
                <Link href={`/admin/menus?position=${position}&edit=${m.id}`} className="text-brand">Sửa</Link>
                <button className="text-accent">Xóa</button>
              </td>
            </tr>
          ))}
        </Table>
      </div>
    </div>
  );
}
