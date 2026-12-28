import { settings } from "@/data/mock";
import DemoForm from "@/components/ui/DemoForm";
import Field from "@/components/ui/Field";

export const metadata = { title: "Liên hệ" };

export default function ContactPage() {
  return (
    <div className="grid gap-6 md:grid-cols-[1fr_1.5fr]">
      <section className="space-y-2 rounded-lg border bg-white p-6 text-sm">
        <h1 className="mb-2 text-2xl font-bold">Liên hệ</h1>
        <p><b>Địa chỉ:</b> {settings.address}</p>
        <p><b>Hotline:</b> {settings.hotline}</p>
        <p><b>Email:</b> {settings.email}</p>
      </section>

      <DemoForm className="space-y-4 rounded-lg border bg-white p-6" message="Gửi liên hệ sẽ nối API ở Buổi 4.">
        <div className="grid gap-4 sm:grid-cols-2">
          <Field label="Họ tên"><input name="full_name" required className="input" /></Field>
          <Field label="Email"><input type="email" name="email" required className="input" /></Field>
        </div>
        <div className="grid gap-4 sm:grid-cols-2">
          <Field label="Số điện thoại"><input name="phone" className="input" /></Field>
          <Field label="Tiêu đề"><input name="subject" className="input" /></Field>
        </div>
        <Field label="Nội dung"><textarea name="message" rows={5} required className="input" /></Field>
        <button className="btn">Gửi liên hệ</button>
      </DemoForm>
    </div>
  );
}
