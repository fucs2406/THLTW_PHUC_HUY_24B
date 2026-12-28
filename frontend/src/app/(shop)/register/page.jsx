import Link from "next/link";
import DemoForm from "@/components/ui/DemoForm";
import Field from "@/components/ui/Field";

export const metadata = { title: "Đăng ký thành viên" };

// Các trường lấy theo bảng members
export default function RegisterPage() {
  return (
    <div className="mx-auto max-w-md rounded-lg border bg-white p-6">
      <h1 className="mb-6 text-2xl font-bold">Đăng ký thành viên</h1>
      <DemoForm className="space-y-4" message="Đăng ký sẽ nối API ở buổi sau.">
        <Field label="Họ và tên"><input name="full_name" required className="input" /></Field>
        <Field label="Email"><input type="email" name="email" required className="input" /></Field>
        <Field label="Số điện thoại"><input name="phone" className="input" /></Field>
        <Field label="Địa chỉ"><input name="address" className="input" /></Field>
        <Field label="Mật khẩu"><input type="password" name="password" required minLength={6} className="input" /></Field>
        <Field label="Nhập lại mật khẩu"><input type="password" name="password_confirmation" required className="input" /></Field>
        <button className="btn w-full">Đăng ký</button>
      </DemoForm>
      <p className="mt-4 text-center text-sm">
        Đã có tài khoản? <Link href="/login" className="text-brand">Đăng nhập</Link>
      </p>
    </div>
  );
}
