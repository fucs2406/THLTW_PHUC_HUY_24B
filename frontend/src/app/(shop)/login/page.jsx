import Link from "next/link";
import DemoForm from "@/components/ui/DemoForm";
import Field from "@/components/ui/Field";

export const metadata = { title: "Đăng nhập" };

export default function LoginPage() {
  return (
    <div className="mx-auto max-w-md rounded-lg border bg-white p-6">
      <h1 className="mb-6 text-2xl font-bold">Đăng nhập</h1>
      <DemoForm className="space-y-4" message="Đăng nhập sẽ nối API ở buổi sau.">
        <Field label="Email"><input type="email" name="email" required className="input" /></Field>
        <Field label="Mật khẩu"><input type="password" name="password" required className="input" /></Field>
        <Link href="/forgot-password" className="block text-right text-sm text-brand">Quên mật khẩu?</Link>
        <button className="btn w-full">Đăng nhập</button>
      </DemoForm>
      <p className="mt-4 text-center text-sm">
        Chưa có tài khoản? <Link href="/register" className="text-brand">Đăng ký</Link>
      </p>
    </div>
  );
}
