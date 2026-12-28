import DemoForm from "@/components/ui/DemoForm";
import Field from "@/components/ui/Field";

export const metadata = { title: "Đặt lại mật khẩu" };

export default async function ResetPasswordPage({ searchParams }) {
  const { token = "", email = "" } = await searchParams;

  return (
    <div className="mx-auto max-w-md rounded-lg border bg-white p-6">
      <h1 className="mb-6 text-2xl font-bold">Đặt lại mật khẩu</h1>
      <DemoForm className="space-y-4" message="Đặt lại mật khẩu sẽ nối API ở Buổi 5.">
        <input type="hidden" name="token" value={token} />
        <Field label="Email"><input type="email" name="email" defaultValue={email} required className="input" /></Field>
        <Field label="Mật khẩu mới"><input type="password" name="password" required minLength={6} className="input" /></Field>
        <Field label="Nhập lại mật khẩu mới"><input type="password" name="password_confirmation" required className="input" /></Field>
        <button className="btn w-full">Đặt lại mật khẩu</button>
      </DemoForm>
    </div>
  );
}
