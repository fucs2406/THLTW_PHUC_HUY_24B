import Link from "next/link";
import { orders } from "@/data/mock";
import { formatPrice } from "@/lib/format";

export const metadata = { title: "Đặt hàng thành công" };

const PAYMENT_TEXT = {
  COD: "Bạn sẽ thanh toán bằng tiền mặt khi nhận hàng.",
  banking: "Vui lòng chuyển khoản theo thông tin bên dưới. Đơn được xử lý sau khi shop nhận tiền.",
  momo: "Đơn hàng được thanh toán qua ví MoMo.",
};

export default async function CheckoutSuccessPage({ searchParams }) {
  const { code } = await searchParams;
  const order = orders.find((o) => o.order_code === code) ?? orders[1]; // Buổi 1: không có thì lấy đơn mẫu

  return (
    <div className="mx-auto max-w-lg space-y-4 rounded-lg border bg-white p-6 text-center">
      <p className="text-5xl text-green-600">✓</p>
      <h1 className="text-2xl font-bold">Đặt hàng thành công</h1>
      <p>Mã đơn hàng: <b>{order.order_code}</b> · Tổng tiền: <b className="text-accent">{formatPrice(order.total)}</b></p>
      <p className="text-sm text-gray-600">{PAYMENT_TEXT[order.payment_method]}</p>

      {order.payment_method === "banking" && (
        <div className="rounded-md border border-dashed p-4 text-left text-sm">
          <p>Ngân hàng: <b>Vietcombank</b> · Số tài khoản: <b>0123456789</b></p>
          <p>Nội dung chuyển khoản: <b>{order.order_code}</b></p>
          <p className="mt-2 text-gray-500">(Buổi 6: hiển thị mã VietQR để quét bằng ứng dụng ngân hàng)</p>
        </div>
      )}

      <div className="flex justify-center gap-2">
        <Link href="/account/orders" className="btn">Xem đơn hàng</Link>
        <Link href="/products" className="btn-outline">Tiếp tục mua sắm</Link>
      </div>
    </div>
  );
}
