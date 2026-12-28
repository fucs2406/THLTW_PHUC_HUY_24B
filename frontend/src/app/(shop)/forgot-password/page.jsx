import Link from "next/link";
import DemoForm from "@/components/ui/DemoForm";
import Field from "@/components/ui/Field";

export const metadata = { title: "Quên mật khẩu" };

export default function ForgotPasswordPage() {
  return (
    <div className="mx-auto max-w-md rounded-lg border bg-white p-6">
      <h1 className="mb-2 text-2xl font-bold">Quên mật khẩu</h1>
      <p className="mb-6 text-sm text-gray-600">Nhập email đã đăng ký, chúng tôi sẽ gửi liên kết đặt lại mật khẩu.</p>
      <DemoForm className="space-y-4" message="Gửi email sẽ nối API ở Buổi 5.">
        <Field label="Email"><input type="email" name="email" required className="input" /></Field>
        <button className="btn w-full">Gửi liên kết</button>
      </DemoForm>
      <p className="mt-4 text-center text-sm"><Link href="/login" className="text-brand">Quay lại đăng nhập</Link></p>
    </div>
  );
}
