import { members } from "@/data/mock";
import AccountNav from "@/components/shop/AccountNav";
import DemoForm from "@/components/ui/DemoForm";
import Field from "@/components/ui/Field";

export const metadata = { title: "Tài khoản" };

export default function AccountPage() {
  const me = members[0]; // Buổi 1: coi như thành viên id = 1 đang đăng nhập

  return (
    <div className="grid gap-6 md:grid-cols-[220px_1fr]">
      <AccountNav active="/account" />
      <div className="space-y-6">
        <DemoForm className="space-y-4 rounded-lg border bg-white p-6" message="Cập nhật sẽ nối API ở Buổi 5.">
          <h1 className="text-xl font-bold">Thông tin tài khoản</h1>
          <Field label="Email"><input value={me.email} disabled className="input bg-gray-100" /></Field>
          <Field label="Họ và tên"><input name="full_name" defaultValue={me.full_name} required className="input" /></Field>
          <div className="grid gap-4 sm:grid-cols-2">
            <Field label="Số điện thoại"><input name="phone" defaultValue={me.phone} className="input" /></Field>
            <Field label="Địa chỉ"><input name="address" className="input" /></Field>
          </div>
          <button className="btn">Lưu thay đổi</button>
        </DemoForm>

        <DemoForm className="space-y-4 rounded-lg border bg-white p-6" message="Đổi mật khẩu sẽ nối API ở Buổi 5.">
          <h2 className="text-xl font-bold">Đổi mật khẩu</h2>
          <Field label="Mật khẩu hiện tại"><input type="password" name="current_password" required className="input" /></Field>
          <div className="grid gap-4 sm:grid-cols-2">
            <Field label="Mật khẩu mới"><input type="password" name="password" required minLength={6} className="input" /></Field>
            <Field label="Nhập lại mật khẩu mới"><input type="password" name="password_confirmation" required className="input" /></Field>
          </div>
          <button className="btn">Đổi mật khẩu</button>
        </DemoForm>
      </div>
    </div>
  );
}
