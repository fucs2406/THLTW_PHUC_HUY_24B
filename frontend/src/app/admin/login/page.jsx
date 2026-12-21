import DemoForm from "@/components/ui/DemoForm";
import Field from "@/components/ui/Field";

export const metadata = { title: "Đăng nhập quản trị" };

export default function AdminLoginPage() {
  return (
    <div className="w-full max-w-sm rounded-lg border bg-white p-6 shadow-sm">
      <h1 className="mb-1 text-center text-2xl font-bold text-brand">E-Shop Admin</h1>
      <p className="mb-6 text-center text-sm text-gray-500">Đăng nhập khu vực quản trị</p>
      <DemoForm className="space-y-4" message="Đăng nhập quản trị sẽ nối API ở Buổi 5.">
        <Field label="Tên đăng nhập"><input name="username" required className="input" /></Field>
        <Field label="Mật khẩu"><input type="password" name="password" required className="input" /></Field>
        <button className="btn w-full">Đăng nhập</button>
      </DemoForm>
    </div>
  );
}
