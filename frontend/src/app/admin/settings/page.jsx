import { settings } from "@/data/mock";
import PageHeader from "@/components/admin/PageHeader";
import DemoForm from "@/components/ui/DemoForm";
import Field from "@/components/ui/Field";

export const metadata = { title: "Cấu hình website" };

const FIELDS = [
  { key: "site_name", label: "Tên website" },
  { key: "hotline", label: "Hotline" },
  { key: "email", label: "Email liên hệ" },
  { key: "address", label: "Địa chỉ" },
  { key: "facebook", label: "Facebook" },
  { key: "shipping_fee", label: "Phí vận chuyển (đ)", type: "number" },
  { key: "free_shipping_from", label: "Miễn phí vận chuyển từ (đ)", type: "number" },
];

export default function AdminSettingsPage() {
  return (
    <div>
      <PageHeader title="Cấu hình website" />
      <DemoForm className="max-w-2xl space-y-4 rounded-lg border bg-white p-6" message="Đã lưu cấu hình (dữ liệu tĩnh).">
        <div className="grid gap-4 sm:grid-cols-2">
          {FIELDS.map((f) => (
            <Field key={f.key} label={f.label}>
              <input type={f.type ?? "text"} name={`settings[${f.key}]`} defaultValue={settings[f.key]} className="input" />
            </Field>
          ))}
        </div>
        <Field label="Logo"><input type="file" name="logo" accept="image/*" className="input" /></Field>
        <button className="btn">Lưu cấu hình</button>
      </DemoForm>
    </div>
  );
}
