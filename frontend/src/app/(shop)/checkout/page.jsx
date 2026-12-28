import { getCartLines } from "@/data/mock";
import { formatPrice } from "@/lib/format";
import DemoForm from "@/components/ui/DemoForm";
import Field from "@/components/ui/Field";

export const metadata = { title: "Thanh toán" };

const SHIPPING_FEE = 30000;

// Các trường lấy theo bảng orders (receiver_*, note, payment_method)
export default function CheckoutPage() {
  const lines = getCartLines();
  const subtotal = lines.reduce((sum, l) => sum + l.subtotal, 0);

  return (
    <DemoForm className="space-y-4" message="Đặt hàng sẽ nối API ở buổi sau.">
      <div className="grid gap-6 md:grid-cols-[1fr_340px]">
        <section className="space-y-4 rounded-lg border bg-white p-6">
          <h1 className="text-xl font-bold">Thông tin giao hàng</h1>
          <Field label="Họ tên người nhận"><input name="receiver_name" required className="input" /></Field>
          <div className="grid gap-4 sm:grid-cols-2">
            <Field label="Số điện thoại"><input name="receiver_phone" required className="input" /></Field>
            <Field label="Email"><input type="email" name="receiver_email" className="input" /></Field>
          </div>
          <Field label="Địa chỉ giao hàng"><input name="receiver_address" required className="input" /></Field>
          <Field label="Ghi chú"><textarea name="note" rows={3} className="input" /></Field>

          <div>
            <p className="mb-2 text-sm font-medium">Phương thức thanh toán</p>
            <label className="flex items-center gap-2 text-sm"><input type="radio" name="payment_method" value="COD" defaultChecked /> Thanh toán khi nhận hàng (COD)</label>
            <label className="flex items-center gap-2 text-sm"><input type="radio" name="payment_method" value="banking" /> Chuyển khoản ngân hàng</label>
            <label className="flex items-center gap-2 text-sm"><input type="radio" name="payment_method" value="momo" /> Ví MoMo</label>
          </div>
        </section>

        <aside className="h-fit space-y-3 rounded-lg border bg-white p-4 text-sm">
          <h2 className="font-semibold">Đơn hàng của bạn</h2>
          {lines.map((l) => (
            <div key={l.product_id} className="flex justify-between gap-2">
              <span>{l.product.name} × {l.quantity}</span><span>{formatPrice(l.subtotal)}</span>
            </div>
          ))}
          <div className="flex justify-between border-t pt-3"><span>Tạm tính</span><span>{formatPrice(subtotal)}</span></div>
          <div className="flex justify-between"><span>Phí vận chuyển</span><span>{formatPrice(SHIPPING_FEE)}</span></div>
          <div className="flex justify-between border-t pt-3 text-base font-semibold">
            <span>Tổng cộng</span><span className="text-accent">{formatPrice(subtotal + SHIPPING_FEE)}</span>
          </div>
          <button className="btn w-full">Đặt hàng</button>
        </aside>
      </div>
    </DemoForm>
  );
}
