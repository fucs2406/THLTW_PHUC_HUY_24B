import Link from "next/link";
import { banners } from "@/data/mock";
import PageHeader from "@/components/admin/PageHeader";
import StatusBadge from "@/components/admin/StatusBadge";
import Table from "@/components/admin/Table";
import DemoForm from "@/components/ui/DemoForm";
import Field from "@/components/ui/Field";

export const metadata = { title: "Quản lý banner" };

export default async function AdminBannersPage({ searchParams }) {
  const { edit } = await searchParams;
  const editing = banners.find((b) => b.id === Number(edit));

  return (
    <div>
      <PageHeader title="Quản lý banner" />
      <div className="grid items-start gap-6 lg:grid-cols-[320px_1fr]">
        <DemoForm key={editing?.id ?? "new"} className="h-fit space-y-4 rounded-lg border bg-white p-5">
          <h2 className="font-semibold">{editing ? "Sửa banner" : "Thêm banner"}</h2>
          <Field label="Tiêu đề"><input name="title" defaultValue={editing?.title} required className="input" /></Field>
          <Field label="Ảnh"><input type="file" name="image" accept="image/*" className="input" /></Field>
          <Field label="Liên kết"><input name="link" defaultValue={editing?.link} className="input" /></Field>
          <Field label="Vị trí">
            <select name="position" defaultValue={editing?.position ?? "slider"} className="input">
              <option value="slider">Slider trang chủ</option>
              <option value="sidebar">Cột bên</option>
              <option value="footer">Chân trang</option>
            </select>
          </Field>
          <button className="btn">{editing ? "Cập nhật" : "Thêm mới"}</button>
        </DemoForm>

        <Table headers={["Thứ tự", "Tiêu đề", "Vị trí", "Liên kết", "Trạng thái", "Thao tác"]}>
          {banners.map((b) => (
            <tr key={b.id}>
              <td>{b.sort_order}</td>
              <td className="font-medium">{b.title}</td>
              <td>{b.position}</td>
              <td>{b.link}</td>
              <td><StatusBadge status={b.status} /></td>
              <td className="space-x-3">
                <Link href={`/admin/banners?edit=${b.id}`} className="text-brand">Sửa</Link>
                <button className="text-accent">Xóa</button>
              </td>
            </tr>
          ))}
        </Table>
      </div>
    </div>
  );
}
